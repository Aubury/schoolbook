<?php
defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Woosw_Helper' ) ) {
	class Woosw_Helper {
		protected static $settings = [];
		protected static $localization = [];
		protected static $products = [];
		protected static $key = null;
		protected static $ids = [];
		protected static $owners = [];
		protected static $instance = null;

		public static function instance() {
			if ( is_null( self::$instance ) ) {
				self::$instance = new self();
			}

			return self::$instance;
		}

		function __construct() {
			self::$settings     = (array) get_option( 'woosw_settings', [] );
			self::$localization = (array) get_option( 'woosw_localization', [] );
		}

		public static function get_settings() {
			return apply_filters( 'woosw_get_settings', self::$settings );
		}

		public static function get_setting( $name, $default = false ) {
			if ( ! empty( self::$settings ) && isset( self::$settings[ $name ] ) ) {
				$setting = self::$settings[ $name ];
			} else {
				$setting = get_option( 'woosw_' . $name, $default );
			}

			return apply_filters( 'woosw_get_setting', $setting, $name, $default );
		}

		public static function localization( $key = '', $default = '' ) {
			$str = '';

			if ( ! empty( $key ) && ! empty( self::$localization[ $key ] ) ) {
				$str = self::$localization[ $key ];
			} elseif ( ! empty( $default ) ) {
				$str = $default;
			}

			return esc_html( apply_filters( 'woosw_localization_' . $key, $str ) );
		}

		/**
		 * Cookie attributes shared by every code path that writes the woosw_key cookie
		 * (PHP login/logout/default handlers and the frontend JavaScript).
		 *
		 * @return array
		 */
		public static function get_cookie_config() {
			$secure   = (bool) apply_filters( 'woosw_cookie_secure', wc_site_is_https() && is_ssl() );
			$httponly = (bool) apply_filters( 'woosw_cookie_httponly', false );
			$samesite = ucfirst( strtolower( (string) apply_filters( 'woosw_cookie_samesite', 'Lax' ) ) );

			if ( ! in_array( $samesite, [ 'Lax', 'Strict', 'None' ], true ) ) {
				$samesite = 'Lax';
			}

			// SameSite=None is only accepted by browsers together with Secure
			if ( $samesite === 'None' && ! $secure ) {
				$samesite = 'Lax';
			}

			return [
				'days'     => 7,
				'path'     => (string) apply_filters( 'woosw_cookie_path', COOKIEPATH ? COOKIEPATH : '/' ),
				'domain'   => (string) apply_filters( 'woosw_cookie_domain', COOKIE_DOMAIN ? COOKIE_DOMAIN : '' ),
				'secure'   => $secure,
				'httponly' => $httponly,
				'samesite' => $samesite,
			];
		}

		/**
		 * Write a cookie with the shared Secure/SameSite/HttpOnly attributes.
		 *
		 * @param string   $name   Cookie name.
		 * @param string   $value  Cookie value.
		 * @param int|null $expire Expiry timestamp, null for the default lifetime.
		 * @param bool|null $httponly Force HttpOnly (e.g. for cookies only read by PHP), null to use the shared setting.
		 *
		 * @return bool
		 */
		public static function set_cookie( $name, $value, $expire = null, $httponly = null ) {
			if ( headers_sent() ) {
				return false;
			}

			$config = self::get_cookie_config();

			if ( ! is_null( $httponly ) ) {
				$config['httponly'] = (bool) $httponly;
			}

			$expire = is_null( $expire ) ? time() + ( $config['days'] * DAY_IN_SECONDS ) : (int) $expire;

			if ( PHP_VERSION_ID >= 70300 ) {
				return setcookie( $name, $value, [
					'expires'  => $expire,
					'path'     => $config['path'],
					'domain'   => $config['domain'],
					'secure'   => $config['secure'],
					'httponly' => $config['httponly'],
					'samesite' => $config['samesite'],
				] );
			}

			// PHP < 7.3 has no options array, append SameSite to the path instead
			return setcookie( $name, $value, $expire, $config['path'] . '; SameSite=' . $config['samesite'], $config['domain'], $config['secure'], $config['httponly'] );
		}

		/**
		 * Expire a cookie using the same attributes it was written with.
		 *
		 * @param string    $name     Cookie name.
		 * @param bool|null $httponly Same override that was used when writing.
		 *
		 * @return bool
		 */
		public static function delete_cookie( $name, $httponly = null ) {
			return self::set_cookie( $name, '', time() - HOUR_IN_SECONDS, $httponly );
		}

		/**
		 * Restrict a wishlist key strictly to alphanumeric characters (A-Z, a-z, 0-9).
		 *
		 * @param mixed $key Raw wishlist key.
		 *
		 * @return string
		 */
		public static function sanitize_key( $key ) {
			if ( ! is_scalar( $key ) ) {
				return '';
			}

			$max_len = max( 1, absint( apply_filters( 'woosw_key_max_length', 32 ) ) );
			$clean   = preg_replace( '/[^A-Za-z0-9]/', '', (string) $key );

			return substr( $clean, 0, $max_len );
		}

		/**
		 * Compute an HMAC for a guest ownership token.
		 *
		 * @param string $token Raw hex token.
		 *
		 * @return string
		 */
		protected static function hash_guest_token( $token ) {
			return hash_hmac( 'sha256', $token, wp_salt( 'auth' ) );
		}

		/**
		 * Return the current guest's HttpOnly ownership token, issuing one if needed.
		 *
		 * @return string
		 */
		protected static function get_or_create_guest_token() {
			if ( ! empty( $_COOKIE['woosw_token'] ) ) {
				$token = preg_replace( '/[^a-f0-9]/', '', strtolower( sanitize_text_field( wp_unslash( $_COOKIE['woosw_token'] ) ) ) );

				if ( strlen( $token ) >= 32 ) {
					return substr( $token, 0, 64 );
				}
			}

			if ( headers_sent() ) {
				return '';
			}

			$token = bin2hex( random_bytes( 16 ) );
			self::set_cookie( 'woosw_token', $token, null, true );
			$_COOKIE['woosw_token'] = $token;

			return $token;
		}

		/**
		 * Bind a brand-new unused guest wishlist key to the creator's HttpOnly token cookie.
		 * Never claims a key that already exists in options or usermeta (fail closed for legacy lists).
		 *
		 * @param string $key Wishlist key.
		 *
		 * @return bool
		 */
		public static function claim_guest_key( $key ) {
			if ( is_user_logged_in() ) {
				return false;
			}

			$key = self::sanitize_key( $key );

			if ( empty( $key ) || $key === 'WOOSW' || self::exists_key( $key ) ) {
				return false;
			}

			$token = self::get_or_create_guest_token();

			if ( $token === '' ) {
				return false;
			}

			update_option( 'woosw_token_' . $key, self::hash_guest_token( $token ), false );

			return true;
		}

		/**
		 * Verify that the current guest holds the HttpOnly token associated with a guest wishlist.
		 * Fails closed when no token hash exists so unclaimed pre-6.3.0 guest wishlists remain read-only.
		 *
		 * @param string $key Wishlist key.
		 *
		 * @return bool
		 */
		public static function verify_guest_token( $key ) {
			$key = self::sanitize_key( $key );

			if ( empty( $key ) ) {
				return false;
			}

			if ( ! apply_filters( 'woosw_verify_guest_token', true, $key ) ) {
				return true;
			}

			$stored_hash = (string) get_option( 'woosw_token_' . $key, '' );

			if ( $stored_hash === '' ) {
				return false;
			}

			if ( empty( $_COOKIE['woosw_token'] ) ) {
				return false;
			}

			$token = preg_replace( '/[^a-f0-9]/', '', strtolower( sanitize_text_field( wp_unslash( $_COOKIE['woosw_token'] ) ) ) );

			if ( strlen( $token ) < 32 ) {
				return false;
			}

			return hash_equals( $stored_hash, self::hash_guest_token( substr( $token, 0, 64 ) ) );
		}

		/**
		 * Check whether a product exists and is accessible to be added to a wishlist.
		 *
		 * @param mixed $product WC_Product instance or false.
		 *
		 * @return bool
		 */
		public static function can_add_product( $product ) {
			if ( ! $product || ! is_a( $product, 'WC_Product' ) ) {
				return false;
			}

			$status = $product->get_status();

			if ( $status !== 'publish' ) {
				if ( $status !== 'private' || ! current_user_can( 'read_post', $product->get_id() ) ) {
					return (bool) apply_filters( 'woosw_can_add_product', false, $product );
				}
			}

			if ( post_password_required( $product->get_id() ) ) {
				return (bool) apply_filters( 'woosw_can_add_product', false, $product );
			}

			if ( $product->is_type( 'variation' ) ) {
				$parent_id = $product->get_parent_id();
				$parent    = $parent_id ? wc_get_product( $parent_id ) : false;

				if ( ! $parent || ! self::can_add_product( $parent ) ) {
					return false;
				}
			}

			return (bool) apply_filters( 'woosw_can_add_product', true, $product );
		}

		public static function generate_key() {
			$key         = '';
			$key_str     = preg_replace( '/[^A-Za-z0-9]/', '', (string) apply_filters( 'woosw_key_characters', 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789' ) );
			$key_str     = $key_str !== '' ? $key_str : 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
			$key_str_len = strlen( $key_str );
			$key_len     = max( 1, min( 32, absint( apply_filters( 'woosw_key_length', 6 ) ) ) );

			for ( $i = 0; $i < $key_len; $i ++ ) {
				$key .= $key_str[ random_int( 0, $key_str_len - 1 ) ];
			}

			$generated = self::sanitize_key( apply_filters( 'woosw_generate_key', $key ) );

			return $generated !== '' ? $generated : $key;
		}

		public static function is_note_enabled() {
			return false;
		}

		public static function is_multiple_enabled() {
			return false;
		}

		public static function is_follow_enabled() {
			return false;
		}

		public static function is_collabable_enabled() {
			return false;
		}

		public static function is_collabable( $key ) {
			return false;
		}

		public static function set_collabable( $key, $status = 'yes' ) {
			$key = self::sanitize_key( $key );

			if ( empty( $key ) ) {
				return false;
			}

			$val = ( $status === 'yes' || $status === '1' || $status === true || $status === 1 ) ? 'yes' : 'no';

			return update_option( 'woosw_collabable_' . $key, $val, false );
		}

		public static function is_owner( $key ) {
			$key = self::sanitize_key( $key );

			if ( empty( $key ) || $key === 'WOOSW' ) {
				return false;
			}

			if ( is_user_logged_in() ) {
				$user_id = get_current_user_id();
				$keys    = self::get_user_keys( $user_id );

				// When woosw_keys exists, rely strictly on it and exclude followed/collaborative entries
				if ( is_array( $keys ) && ! empty( $keys ) ) {
					if ( ! isset( $keys[ $key ] ) ) {
						return false;
					}

					if ( isset( $keys[ $key ]['type'] ) && in_array( $keys[ $key ]['type'], [
							'collab',
							'follow'
						], true ) ) {
						return false;
					}

					return true;
				}

				if ( self::sanitize_key( get_user_meta( $user_id, 'woosw_key', true ) ) === $key ) {
					return true;
				}
			} else {
				if ( self::get_setting( 'disable_unauthenticated', 'no' ) === 'yes' ) {
					return false;
				}

				if ( ! isset( $_COOKIE['woosw_key'] ) ) {
					return false;
				}

				$cookie_key = self::sanitize_key( sanitize_text_field( wp_unslash( $_COOKIE['woosw_key'] ) ) );

				if ( empty( $cookie_key ) || ! hash_equals( $cookie_key, $key ) ) {
					return false;
				}

				// Never treat an unauthenticated cookie as owner of a registered user's wishlist
				if ( self::get_owner_id( $key ) > 0 ) {
					return false;
				}

				return self::verify_guest_token( $key );
			}

			return false;
		}

		public static function can_edit( $key ) {
			if ( self::is_owner( $key ) ) {
				return true;
			}

			if ( self::is_collabable_enabled() && self::is_collabable( $key ) ) {
				return true;
			}

			return false;
		}

		public static function get_user_keys( $user_id = null ) {
			if ( ! $user_id ) {
				$user_id = get_current_user_id();
			}

			if ( ! $user_id ) {
				return [];
			}

			$keys = get_user_meta( $user_id, 'woosw_keys', true );

			if ( ! is_array( $keys ) || empty( $keys ) ) {
				return [];
			}

			$updated = false;

			foreach ( $keys as $k => $wl ) {
				// Remove the lazy cleanup logic for disabled collab wishlists.
				// We keep them in the user's list but they won't be able to edit (enforced by can_edit()).
			}

			if ( $updated ) {
				update_user_meta( $user_id, 'woosw_keys', $keys );

				// If current default key was the removed collab wishlist, reset to primary
				$current_key = get_user_meta( $user_id, 'woosw_key', true );
				if ( ! empty( $current_key ) && ! isset( $keys[ $current_key ] ) ) {
					$new_key = '';
					foreach ( $keys as $remaining_k => $remaining_wl ) {
						if ( isset( $remaining_wl['type'] ) && ( $remaining_wl['type'] === 'primary' ) ) {
							$new_key = $remaining_k;
							break;
						}
					}
					if ( empty( $new_key ) ) {
						reset( $keys );
						$new_key = key( $keys ) ?: '';
					}
					if ( ! empty( $new_key ) ) {
						update_user_meta( $user_id, 'woosw_key', $new_key );

						// Update cookie
						self::set_cookie( 'woosw_key', $new_key );
					}
				}
			}

			return $keys;
		}


		public static function get_page_id() {
			if ( self::get_setting( 'page_id' ) ) {
				return absint( self::get_setting( 'page_id' ) );
			}

			return false;
		}

		public static function get_key( $new = false ) {
			if ( $new ) {
				// get a new key for multiple wishlist
				$key = self::generate_key();

				while ( self::exists_key( $key ) ) {
					$key = self::generate_key();
				}

				return $key;
			} else {
				if ( ! is_null( self::$key ) ) {
					return self::$key;
				}

				if ( ! is_user_logged_in() && ( self::get_setting( 'disable_unauthenticated', 'no' ) === 'yes' ) ) {
					return self::$key = '#';
				}

				if ( is_user_logged_in() && ( ( $user_id = get_current_user_id() ) > 0 ) ) {
					self::get_user_keys( $user_id );
					$key = self::sanitize_key( get_user_meta( $user_id, 'woosw_key', true ) );

					if ( empty( $key ) ) {
						$key = self::generate_key();

						while ( self::exists_key( $key ) ) {
							$key = self::generate_key();
						}

						// set a new key
						update_user_meta( $user_id, 'woosw_key', $key );
						update_option( 'woosw_list_' . $key, [], false );

						// multiple wishlist
						update_user_meta( $user_id, 'woosw_keys', [
							$key => [
								'type' => 'primary',
								'name' => '',
								'time' => '',
							],
						] );
					}

					return self::$key = $key;
				}

				if ( isset( $_COOKIE['woosw_key'] ) ) {
					$cookie_key = self::sanitize_key( sanitize_text_field( wp_unslash( $_COOKIE['woosw_key'] ) ) );

					if ( ! empty( $cookie_key ) && $cookie_key !== 'WOOSW' && self::get_owner_id( $cookie_key ) === 0 && self::verify_guest_token( $cookie_key ) ) {
						return self::$key = $cookie_key;
					}
				}

				return self::$key = 'WOOSW';
			}
		}

		public static function exists_key( $key ) {
			$key = self::sanitize_key( $key );

			if ( empty( $key ) ) {
				return false;
			}

			if ( get_option( 'woosw_list_' . $key ) !== false || get_option( 'woosw_name_' . $key ) !== false || get_option( 'woosw_token_' . $key ) !== false ) {
				return true;
			}

			return self::get_owner_id( $key ) > 0;
		}

		public static function get_ids( $key = null ) {
			if ( ! $key ) {
				$key = self::get_key();
			}

			if ( $key === '#' ) {
				return [];
			}

			$key = self::sanitize_key( $key );

			if ( empty( $key ) ) {
				return [];
			}

			if ( isset( self::$ids[ $key ] ) ) {
				return self::$ids[ $key ];
			}

			return self::$ids[ $key ] = (array) apply_filters( 'woosw_get_ids', get_option( 'woosw_list_' . $key, [] ), $key );
		}

		public static function clear_internal_cache( $key = null ) {
			if ( $key ) {
				$clean_key = self::sanitize_key( $key );
				unset( self::$ids[ $clean_key ], self::$owners[ $clean_key ] );
			} else {
				self::$key    = null;
				self::$ids    = [];
				self::$owners = [];
			}
		}

		public static function get_products() {
			return self::$products;
		}

		public static function set_products( $products ) {
			self::$products = $products;
		}

		public static function get_url( $key = null, $full = false ) {
			$url = home_url( '/' );

			if ( $page_id = self::get_page_id() ) {
				if ( $full ) {
					if ( ! $key ) {
						$key = self::get_key();
					}

					$clean_key = in_array( $key, [ '#', 'WOOSW' ], true ) ? '' : self::sanitize_key( $key );

					if ( $clean_key !== '' && $clean_key !== 'WOOSW' ) {
						if ( get_option( 'permalink_structure' ) !== '' ) {
							$url = trailingslashit( get_permalink( $page_id ) ) . rawurlencode( $clean_key );
						} else {
							$url = add_query_arg( 'woosw_id', rawurlencode( $clean_key ), get_permalink( $page_id ) );
						}
					} else {
						$url = get_permalink( $page_id );
					}
				} else {
					$url = get_permalink( $page_id );
				}
			}

			return esc_url( apply_filters( 'woosw_wishlist_url', $url, $key, $full ) );
		}

		public static function get_count( $key = null ) {
			if ( ! $key ) {
				$key = self::get_key();
			}

			$products = self::get_ids( $key );
			$count    = count( $products );

			return esc_html( apply_filters( 'woosw_wishlist_count', $count, $key ) );
		}

		public static function is_primary( $key ) {
			$key = self::sanitize_key( $key );

			if ( empty( $key ) ) {
				return false;
			}

			$owner_id = self::get_owner_id( $key );

			if ( ! $owner_id ) {
				return false;
			}

			$keys = get_user_meta( $owner_id, 'woosw_keys', true ) ?: [];

			return is_array( $keys ) && isset( $keys[ $key ]['type'] ) && $keys[ $key ]['type'] === 'primary';
		}

		public static function get_owner_id( $key ) {
			$key = self::sanitize_key( $key );

			if ( empty( $key ) || $key === 'WOOSW' ) {
				return 0;
			}

			if ( isset( self::$owners[ $key ] ) ) {
				return self::$owners[ $key ];
			}

			global $wpdb;

			// Match the serialized array-key token so wishlist names cannot spoof key lookups
			if ( ctype_digit( $key ) && (string) (int) $key === $key ) {
				$like_pattern = '%i:' . $wpdb->esc_like( $key ) . ';a:%';
			} else {
				$like_pattern = '%s:' . strlen( $key ) . ':"' . $wpdb->esc_like( $key ) . '";a:%';
			}

			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Lightweight user_id-only lookup across serialized usermeta; result is memoized in self::$owners for the request.
			$result = $wpdb->get_results( $wpdb->prepare(
				'SELECT user_id FROM `' . $wpdb->usermeta . '` WHERE `meta_key` = "woosw_keys" AND `meta_value` LIKE %s LIMIT 500',
				$like_pattern
			) );

			foreach ( $result as $row ) {
				$owner_keys = get_user_meta( (int) $row->user_id, 'woosw_keys', true ) ?: [];

				if ( is_array( $owner_keys ) && isset( $owner_keys[ $key ] ) && ( ! isset( $owner_keys[ $key ]['type'] ) || ! in_array( $owner_keys[ $key ]['type'], [
							'collab',
							'follow'
						], true ) ) ) {
					return self::$owners[ $key ] = (int) $row->user_id;
				}
			}

			// Fallback for legacy single-wishlist accounts without woosw_keys meta
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Lightweight fallback user_id lookup for legacy single-wishlist usermeta; result is memoized in self::$owners.
			$legacy = $wpdb->get_results( $wpdb->prepare(
				'SELECT user_id FROM `' . $wpdb->usermeta . '` WHERE `meta_key` = "woosw_key" AND `meta_value` = %s LIMIT 20',
				$key
			) );

			foreach ( $legacy as $row ) {
				$uid        = (int) $row->user_id;
				$owner_keys = get_user_meta( $uid, 'woosw_keys', true );

				if ( empty( $owner_keys ) || ! is_array( $owner_keys ) ) {
					return self::$owners[ $key ] = $uid;
				}
			}

			return self::$owners[ $key ] = 0;
		}

		public static function get_name( $key ) {
			$key = self::sanitize_key( $key );

			if ( empty( $key ) ) {
				return '';
			}

			$default_name = wp_specialchars_decode( self::localization( 'primary_name', esc_html__( 'Wishlist', 'woo-smart-wishlist' ) ), ENT_QUOTES );
			$owner_id     = self::get_owner_id( $key );

			if ( $owner_id > 0 ) {
				$owner_keys = get_user_meta( $owner_id, 'woosw_keys', true ) ?: [];

				if ( is_array( $owner_keys ) && isset( $owner_keys[ $key ] ) ) {
					$wl = $owner_keys[ $key ];

					if ( ! empty( $wl['name'] ) ) {
						return $wl['name'];
					}
				}

				return $default_name;
			}

			// Only use the guest name option when the wishlist does not belong to any registered user
			$guest_name = get_option( 'woosw_name_' . $key );

			if ( ! empty( $guest_name ) && is_string( $guest_name ) ) {
				return $guest_name;
			}

			return $default_name;
		}

		public static function sanitize_array( $arr ) {
			foreach ( (array) $arr as $k => $v ) {
				if ( is_array( $v ) ) {
					$arr[ $k ] = self::sanitize_array( $v );
				} elseif ( $k === 'color' ) {
					$clean_color = sanitize_hex_color( (string) $v );
					$arr[ $k ]   = $clean_color ? $clean_color : '#5fbd74';
				} else {
					$arr[ $k ] = sanitize_post_field( 'post_content', $v, 0, 'db' );
				}
			}

			return $arr;
		}

		public static function kses_allowed_html() {
			static $allowed_html = null;

			if ( is_null( $allowed_html ) ) {
				$allowed_html = wp_kses_allowed_html( 'post' );
				$common_attrs = [
					'class'    => true,
					'id'       => true,
					'style'    => true,
					'title'    => true,
					'role'     => true,
					'tabindex' => true,
					'aria-*'   => true,
					'data-*'   => true,
				];

				$extra_tags = [
					'bdi'      => $common_attrs,
					'form'     => array_merge( $common_attrs, [
						'action'       => true,
						'method'       => true,
						'enctype'      => true,
						'name'         => true,
						'target'       => true,
						'novalidate'   => true,
						'autocomplete' => true,
					] ),
					'label'    => array_merge( $common_attrs, [
						'for' => true,
					] ),
					'input'    => array_merge( $common_attrs, [
						'type'         => true,
						'name'         => true,
						'value'        => true,
						'placeholder'  => true,
						'autocomplete' => true,
						'checked'      => true,
						'disabled'     => true,
						'readonly'     => true,
						'required'     => true,
						'min'          => true,
						'max'          => true,
						'step'         => true,
						'maxlength'    => true,
						'minlength'    => true,
						'pattern'      => true,
						'size'         => true,
						'inputmode'    => true,
						'multiple'     => true,
						'accept'       => true,
						'alt'          => true,
						'src'          => true,
					] ),
					'select'   => array_merge( $common_attrs, [
						'name'         => true,
						'disabled'     => true,
						'multiple'     => true,
						'required'     => true,
						'size'         => true,
						'autocomplete' => true,
					] ),
					'option'   => array_merge( $common_attrs, [
						'value'    => true,
						'selected' => true,
						'disabled' => true,
						'label'    => true,
					] ),
					'optgroup' => array_merge( $common_attrs, [
						'label'    => true,
						'disabled' => true,
					] ),
					'textarea' => array_merge( $common_attrs, [
						'name'         => true,
						'rows'         => true,
						'cols'         => true,
						'placeholder'  => true,
						'disabled'     => true,
						'readonly'     => true,
						'required'     => true,
						'maxlength'    => true,
						'minlength'    => true,
						'autocomplete' => true,
					] ),
					'button'   => array_merge( $common_attrs, [
						'type'       => true,
						'name'       => true,
						'value'      => true,
						'disabled'   => true,
						'form'       => true,
						'formaction' => true,
						'formmethod' => true,
					] ),
					'svg'      => array_merge( $common_attrs, [
						'xmlns'           => true,
						'width'           => true,
						'height'          => true,
						'viewbox'         => true,
						'viewBox'         => true,
						'fill'            => true,
						'stroke'          => true,
						'stroke-width'    => true,
						'stroke-linecap'  => true,
						'stroke-linejoin' => true,
						'aria-hidden'     => true,
						'focusable'       => true,
					] ),
					'g'        => array_merge( $common_attrs, [
						'fill'      => true,
						'stroke'    => true,
						'transform' => true,
						'opacity'   => true,
					] ),
					'path'     => array_merge( $common_attrs, [
						'd'               => true,
						'fill'            => true,
						'stroke'          => true,
						'stroke-width'    => true,
						'stroke-linecap'  => true,
						'stroke-linejoin' => true,
						'transform'       => true,
						'opacity'         => true,
					] ),
					'circle'   => array_merge( $common_attrs, [
						'cx'           => true,
						'cy'           => true,
						'r'            => true,
						'fill'         => true,
						'stroke'       => true,
						'stroke-width' => true,
					] ),
					'rect'     => array_merge( $common_attrs, [
						'x'            => true,
						'y'            => true,
						'rx'           => true,
						'ry'           => true,
						'width'        => true,
						'height'       => true,
						'fill'         => true,
						'stroke'       => true,
						'stroke-width' => true,
					] ),
					'line'     => array_merge( $common_attrs, [
						'x1'           => true,
						'y1'           => true,
						'x2'           => true,
						'y2'           => true,
						'stroke'       => true,
						'stroke-width' => true,
					] ),
					'polyline' => array_merge( $common_attrs, [
						'points'       => true,
						'fill'         => true,
						'stroke'       => true,
						'stroke-width' => true,
					] ),
					'polygon'  => array_merge( $common_attrs, [
						'points'       => true,
						'fill'         => true,
						'stroke'       => true,
						'stroke-width' => true,
					] ),
				];

				foreach ( $extra_tags as $tag => $attrs ) {
					$allowed_html[ $tag ] = isset( $allowed_html[ $tag ] ) ? array_merge( $allowed_html[ $tag ], $attrs ) : $attrs;
				}
			}

			return apply_filters( 'woosw_kses_allowed_html', $allowed_html );
		}
	}

	return Woosw_Helper::instance();
}
