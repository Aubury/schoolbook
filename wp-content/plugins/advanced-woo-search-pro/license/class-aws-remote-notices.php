<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! class_exists( 'AWS_Remote_Notices' ) ) :

    /**
     * Class for pro plugin updates
     */
    class AWS_Remote_Notices {

        /**
         * @var AWS_Remote_Notices The single instance of the class
         */
        protected static $_instance = null;

        /*
         * Custom data
         */
        private $data = array();

        /*
         * Notice key that asks for a counter on the plugin menu
         *
         * Off unless the portal sets it. A notice that is shown everywhere has no use for it:
         * the counter exists to bring someone to the page where the banner waits, so it is only
         * honoured for a notice that keeps to pages of its own.
         */
        private $counter_key = 'menu_counter';

        /*
         * User meta holding the notices whose counter this user has already worked off
         *
         * Kept apart from the dismissed ones on purpose: closing a banner and walking into the
         * page it was pointing at are two different events, and only the first one says the
         * offer was turned down.
         */
        private $seen_meta = 'aws_pro_seen_remote_notices';

        /*
         * How long a dismissed or worked off notice stays quiet, 180 days
         */
        private $quiet_time = 15552000;

        /*
         * Pages of the plugin, any of which clears the counter
         */
        private $plugin_pages = array( 'aws-options', 'aws-performance', 'aws-options-updates' );

        /*
         * Conditions that tie a notice to certain pages, which the counter must ignore: it is
         * drawn on every page of wp-admin precisely because the banner is not
         */
        private $page_conditions = array( 'get_page_include', 'get_page_exclude', 'screen_id_include', 'post_type' );

        /**
         * Main AWS_Remote_Notices Instance
         *
         * Ensures only one instance of AWS_Remote_Notices is loaded or can be loaded.
         *
         * @static
         * @return AWS_Remote_Notices - Main instance
         */
        public static function instance() {
            if ( is_null( self::$_instance ) ) {
                self::$_instance = new self();
            }
            return self::$_instance;
        }

        /*
         * Constructor
         */
        private function __construct() {

            if ( defined( 'DOING_AJAX' ) && DOING_AJAX ) {
                return;
            }

            // Get remote information
            add_filter( 'aws_remote_information', array( $this, 'remote_information' ) );

            // Show notices
            add_action( 'admin_notices', array( $this, 'add_remote_notices' ) );

            // Hide notices
            add_action( 'admin_init', array( $this, 'hide_notices' ) );

            // the counter is cleared before the menu is drawn, so it is already gone on the very
            // load that brings the user to the plugin
            add_action( 'admin_init', array( $this, 'mark_pages_seen' ), 9 );

            // ?aws_notice_counter=reset puts this user back to never having seen any of it
            add_action( 'admin_init', array( $this, 'reset_seen_notices' ), 11 );

        }

        /*
         * Show remote admin notices
         */
        public function add_remote_notices() {

            $notices = $this->get_remote_notices();
            $filtered_notices = array();

            if ( $notices && is_array( $notices ) ) {

                $hide_option = $this->get_hiden_remote_notices();
                $has_one_notice = false;

                // check transitent. notices has cooldown period
                if ( get_transient('aws_pro_remote_notices_cooldown' ) ) {
                    return;
                }

                foreach ( $notices as $notice ) {

                    $notice_id = $notice['id'];

                    if ( ! current_user_can( 'manage_options' ) ) {
                        continue;
                    }

                    // allow to show only one notice per time
                    if ( $has_one_notice ) {
                        break;
                    }

                    // hide already dissmissed notices
                    if ( $hide_option && is_array( $hide_option ) && isset( $hide_option[$notice_id] ) ) {
                        // hide if its was dismissed less than 6 months ago
                        $notice_dismiss_time = intval( $hide_option[$notice_id] );
                        if ( ! $notice_dismiss_time || ( current_time( 'timestamp' ) - $notice_dismiss_time ) < $this->quiet_time ) {
                            continue;
                        }
                    }

                    // check notice display conditions ( if exists )
                    if ( isset( $notice['conditions'] ) ) {
                        $exclude = $this->check_notice_conditions( $notice['conditions'] );
                        if ( $exclude ) {
                            continue;
                        }
                    }

                    if ( isset( $notice['title'] ) ) {
                        $notice['title'] = $this->set_text_vars( $notice['title'] );
                    }

                    if ( isset( $notice['message'] ) ) {
                        $notice['message'] = $this->set_text_vars( $notice['message'] );
                    }

                    $filtered_notices[] = $notice;
                    $has_one_notice = true;

                }
            }

            $html = AWS_License_Helpers::generate_global_notice_html( $filtered_notices );

            echo $html;

        }

        /*
         * Check is notice is meet its display conditions
         */
        private function check_notice_conditions( $conditions ) {

            $exclude = false;

            if ( isset( $conditions['get_page_include'] ) && is_array( $conditions['get_page_include'] ) ) {
                if ( ! isset( $_GET['page'] ) || ! in_array( $_GET['page'], $conditions['get_page_include'] ) ) {
                    $exclude = true;
                }
            }

            if ( isset( $conditions['get_page_exclude'] ) && is_array( $conditions['get_page_exclude'] ) ) {
                if ( isset( $_GET['page'] ) && in_array( $_GET['page'], $conditions['get_page_exclude'] ) ) {
                    $exclude = true;
                }
            }

            if ( isset( $conditions['screen_id_include'] ) && is_array( $conditions['screen_id_include'] ) ) {
                $screen = get_current_screen();
                if ( ! ( $screen && in_array( $screen->id, $conditions['screen_id_include'] ) ) ) {
                    $exclude = true;
                }
            }

            if ( isset( $conditions['post_type'] ) && is_array( $conditions['post_type'] ) ) {
                $screen = get_current_screen();
                if ( ! ( $screen && $screen->post_type && in_array( $screen->post_type, $conditions['post_type'] ) ) ) {
                    $exclude = true;
                }
            }

            if ( isset( $conditions['lic_status_include'] ) && is_array( $conditions['lic_status_include'] ) ) {
                $plugin_info = AWS_PRO()->license->updater->get_plugin_info();
                if ( ! ( $plugin_info && $plugin_info->license_status && in_array( $plugin_info->license_status, $conditions['lic_status_include'] ) ) ) {
                    $exclude = true;
                }
            }

            if ( isset( $conditions['is_lic_active'] ) && $conditions['is_lic_active'] ) {
                $license_key = AWS_PRO()->license->get_license_key();
                if ( ( $conditions['is_lic_active'] === 'true' && ! $license_key ) || ( $conditions['is_lic_active'] === 'false' && $license_key ) ) {
                    $exclude = true;
                }
            }

            if ( isset( $conditions['class_exists'] ) && $conditions['class_exists'] ) {
                if ( ! class_exists( $conditions['class_exists'] ) ) {
                    $exclude = true;
                }
            }

            if ( isset( $conditions['defined'] ) && $conditions['defined'] ) {
                if ( ! defined( $conditions['defined'] ) ) {
                    $exclude = true;
                }
            }

            return $exclude;

        }

        /*
         * Set text vars for notice text
         */
        private function set_text_vars( $text ) {

            $plugin_info = AWS_PRO()->license->updater->get_plugin_remote_info_option();

            $woo_version = '';
            if ( function_exists( 'WC' ) && WC() ) {
                $woo_version = WC()->version;
            }

            $wp_version = '';
            if ( function_exists( 'get_bloginfo' ) ) {
                $wp_version = get_bloginfo( 'version' );
            }

            $plugin_installed_ver = AWS_PRO_VERSION;

            $latest_ver = '';
            if ( $plugin_info  && property_exists( $plugin_info, 'new_version' ) ) {
                $latest_ver = $plugin_info->new_version;

            }

            $missed_updates = '';
            if ( $plugin_info && property_exists( $plugin_info, 'updates_missed' ) ) {
                $missed_updates = intval( $plugin_info->updates_missed );
            }

            $missed_months = '';
            if ( $missed_updates ) {
                $missed_months = round( $missed_updates * 14 / 30, 0 );
            }

            $theme_name = '';
            if ( function_exists( 'wp_get_theme' ) ) {
                $theme = wp_get_theme();
                if ( $theme ) {
                    $theme_name = $theme->get( 'Name' );
                }
            }

            $possible_plugins_issues = $this->get_possible_plugins_issues_list();

            $text_vars = array(
                '{woo_version}' => $woo_version,
                '{wp_version}' => $wp_version,
                '{plugin_installed_ver}' => $plugin_installed_ver,
                '{latest_ver}' => $latest_ver,
                '{missed_updates}' => $missed_updates,
                '{missed_months}' => $missed_months,
                '{theme_name}' => $theme_name,
                '{possible_plugins_issues}' => $possible_plugins_issues,
            );

            foreach ( $text_vars as $key => $val ) {
                $text = str_replace( $key, $val, $text );
            }

            return $text;

        }

        /*
         * Get list of plugins with possible compatibility issues
         */
        private function get_possible_plugins_issues_list() {

            if ( isset( $data['active_plugins'] ) ) {
                $active_plugins = $data['active_plugins'];
            } else {
                $active_plugins = get_option( 'active_plugins', array() );
                if ( is_multisite() ) {
                    $network_active_plugins = get_site_option( 'active_sitewide_plugins', array() );
                    $active_plugins = array_merge( $active_plugins, array_keys( $network_active_plugins ) );
                }
                $data['active_plugins'] = $active_plugins;
            }

            $text = '';
            $plugins_list = array();

            if ( class_exists('ACF') ) {
                $plugins_list[] = 'Advanced Custom Fields ( ACF )';
            }
            if ( class_exists( 'WCFMmp' ) ) {
                $plugins_list[] = 'WCFM Multivendor Marketplace';
            }
            if ( class_exists( 'YITH_WCWL' ) ) {
                $plugins_list[] = 'YITH WooCommerce Wishlist';
            }
            if ( class_exists( 'WooCommerceWholeSalePrices' ) ) {
                $plugins_list[] = 'Wholesale Prices';
            }
            if ( class_exists( 'UM_Functions' ) ) {
                $plugins_list[] = 'Ultimate Member';
            }
            if ( class_exists( 'PWB_PLUGIN_VERSION' ) ) {
                $plugins_list[] = 'Perfect Brands for WooCommerce';
            }
            if ( defined( 'TINVWL_FVERSION' ) ) {
                $plugins_list[] = 'TI WooCommerce Wishlist';
            }
            if ( class_exists( 'WeDevs_Dokan' ) ) {
                $plugins_list[] = 'Dokan – WooCommerce Multivendor Marketplace';
            }
            if ( defined( 'WCMp_PLUGIN_VERSION' ) || defined( 'MVX_PLUGIN_VERSION' ) ) {
                $plugins_list[] = 'MultiVendorX – WooCommerce Multivendor Marketplace';
            }
            if ( class_exists( 'WC_Memberships' ) ) {
                $plugins_list[] = 'WooCommerce Memberships';
            }
            if ( class_exists( 'WC_Memberships' ) ) {
                $plugins_list[] = 'WooCommerce Memberships';
            }
            if ( in_array( 'wc-vendors/class-wc-vendors.php', $active_plugins ) ) {
                $plugins_list[] = 'WC Vendors';
            }
            if ( in_array( 'gtranslate/gtranslate.php', $active_plugins ) ) {
                $plugins_list[] = 'GTranslate';
            }
            if ( defined( 'ICL_SITEPRESS_VERSION' ) ) {
                $plugins_list[] = 'WPML';
            }
            if ( defined( 'WOOF_PLUGIN_NAME' ) ) {
                $plugins_list[] = 'WOOF - WooCommerce Products Filter';
            }
            if ( defined( 'BeRocket_AJAX_filters_version' ) ) {
                $plugins_list[] = 'BeRocket WooCommerce AJAX Products Filter';
            }
            if ( class_exists( 'Alg_WC_EAN' ) ) {
                $plugins_list[] = 'EAN for WooCommerce';
            }

            if ( ! empty( $plugins_list ) ) {
                $plugins_list_text = implode( ', ', $plugins_list );
                $text = '<br><br>Possible compatibility issues with: <b>' . $plugins_list_text . '</b><br>';
            }

            return $text;

        }

        /*
         * Hide admin notices
         */
        public function hide_notices() {

            if ( isset( $_GET['aws_hide_remote_notices'] ) && $_GET['aws_hide_remote_notices'] ) {

                $user_id = $this->get_current_admin_user_id();

                if ( $user_id ) {

                    $notice_id = sanitize_text_field( $_GET['aws_hide_remote_notices'] );
                    $option_current = $this->get_hiden_remote_notices();
                    $option = array();

                    // if notice id already exists - its time will be updated

                    $option[$notice_id] = current_time( 'timestamp' );
                    $option = $option_current && is_array( $option_current ) ? array_merge( $option_current, $option ) : $option;

                    update_user_meta( $user_id, 'aws_pro_hide_remote_notices', $option );

                    // set transient - show remote notices with 6 hours delay
                    set_transient('aws_pro_remote_notices_cooldown', true, 60*60*6 );

                }
            }

        }

        /*
         * Find remote notices data inside the remote response
         */
        public function remote_information( $response ) {

            if ( $response && property_exists( $response, 'notices' ) && is_array( $response->notices ) && ! empty( $response->notices ) ) {
                update_option( 'aws_pro_remote_notices', $response->notices );
            } else {
                delete_option( 'aws_pro_remote_notices' );
            }

            return $response;

        }

        /*
         * Get current admin user ID
         */
        private function get_current_admin_user_id() {
            $user_id = get_current_user_id();
            return $user_id && current_user_can( 'manage_options' ) ? $user_id : null;
        }

        /*
         * Get saved hidden remote notices
         */
        private function get_hiden_remote_notices() {
            $user_id = $this->get_current_admin_user_id();
            if ( ! $user_id ) {
                return array();
            }
            return get_user_meta( $user_id, 'aws_pro_hide_remote_notices', true );
        }

        /*
         * Get saved remote notices
         */
        private function get_remote_notices() {
            return get_option( 'aws_pro_remote_notices' );
        }

        /*
         * Get notices this user has already been brought to
         */
        private function get_seen_remote_notices() {
            $user_id = $this->get_current_admin_user_id();
            if ( ! $user_id ) {
                return array();
            }
            return get_user_meta( $user_id, $this->seen_meta, true );
        }

        /*
         * Is this notice quiet for this user, by the record of a dismissal or of a visit
         *
         * Same rule either way, and the same one the banner follows: a record keeps the notice
         * quiet for 180 days, and a record without a readable time keeps it quiet for good.
         *
         * @param string $notice_id Notice id
         * @param mixed $records Saved records, id => timestamp
         *
         * @return bool
         */
        private function is_notice_quiet( $notice_id, $records ) {

            if ( ! $records || ! is_array( $records ) || ! isset( $records[$notice_id] ) ) {
                return false;
            }

            $time = intval( $records[$notice_id] );

            return ! $time || ( current_time( 'timestamp' ) - $time ) < $this->quiet_time;

        }

        /*
         * Is the notice tied to pages of its own
         *
         * Only an include narrows a notice down to certain pages. An exclude takes a few pages
         * away from a notice that is otherwise shown everywhere, which is not the same thing and
         * is no reason to draw a counter.
         *
         * @param array $notice Notice data
         *
         * @return bool
         */
        private function has_page_conditions( $notice ) {

            if ( empty( $notice['conditions'] ) || ! is_array( $notice['conditions'] ) ) {
                return false;
            }

            foreach ( array( 'get_page_include', 'screen_id_include', 'post_type' ) as $condition ) {
                if ( ! empty( $notice['conditions'][$condition] ) ) {
                    return true;
                }
            }

            return false;

        }

        /*
         * Notices that have a counter waiting for this user
         *
         * The page conditions of a notice are left out on purpose - the counter is drawn on every
         * page of wp-admin, which is the whole point of it - while everything else a notice asks
         * for is checked, so a counter never outlives the banner it stands for.
         *
         * @return array Notice ids
         */
        private function get_counter_notices() {

            $notices = $this->get_remote_notices();

            if ( ! $notices || ! is_array( $notices ) || ! $this->get_current_admin_user_id() ) {
                return array();
            }

            // a dismissal anywhere silences every banner for six hours, so there is nothing for a
            // counter to point at until it passes
            if ( get_transient( 'aws_pro_remote_notices_cooldown' ) ) {
                return array();
            }

            $hidden = $this->get_hiden_remote_notices();
            $seen   = $this->get_seen_remote_notices();
            $found  = array();

            foreach ( $notices as $notice ) {

                if ( ! is_array( $notice ) || empty( $notice['id'] ) || empty( $notice[ $this->counter_key ] ) ) {
                    continue;
                }

                if ( ! $this->has_page_conditions( $notice ) ) {
                    continue;
                }

                if ( $this->is_notice_quiet( $notice['id'], $hidden ) || $this->is_notice_quiet( $notice['id'], $seen ) ) {
                    continue;
                }

                if ( isset( $notice['conditions'] ) && is_array( $notice['conditions'] ) ) {
                    $conditions = array_diff_key( $notice['conditions'], array_flip( $this->page_conditions ) );
                    if ( $conditions && $this->check_notice_conditions( $conditions ) ) {
                        continue;
                    }
                }

                $found[] = $notice['id'];

            }

            return $found;

        }

        /*
         * How many remote notices ask for a place in the menu counter
         *
         * Read by AWS_License_Notices, which owns the bubble and adds this to its own number.
         *
         * @return int
         */
        public function get_menu_counter() {

            return count( $this->get_counter_notices() );

        }

        /*
         * Is the user on a page of this plugin
         *
         * @return bool
         */
        private function is_plugin_page() {

            $page = empty( $_GET['page'] ) ? '' : sanitize_key( wp_unslash( $_GET['page'] ) );

            return in_array( $page, $this->plugin_pages, true );

        }

        /*
         * Clear the counter once the user is on a page of the plugin
         *
         * Every waiting notice is marked, not only the one the banner happens to show: the banner
         * shows one at a time, so the rest would have no way of ever being worked off.
         */
        public function mark_pages_seen() {

            if ( ! $this->is_plugin_page() ) {
                return;
            }

            // get_counter_notices() keeps quiet during the cooldown, when the user cannot have
            // been shown anything, so nothing is marked off on those loads either
            $notice_ids = $this->get_counter_notices();

            if ( ! $notice_ids ) {
                return;
            }

            $user_id = $this->get_current_admin_user_id();
            $seen    = $this->get_seen_remote_notices();
            $seen    = $seen && is_array( $seen ) ? $seen : array();

            foreach ( $notice_ids as $notice_id ) {
                $seen[$notice_id] = current_time( 'timestamp' );
            }

            update_user_meta( $user_id, $this->seen_meta, $seen );

        }

        /*
         * ?aws_notice_counter=reset - forget everything this user was shown
         *
         * For trying a notice out: the counter, the dismissals and the cooldown go together,
         * because a notice that is still marked as dismissed would never come back on its own.
         */
        public function reset_seen_notices() {

            if ( empty( $_GET['aws_notice_counter'] ) || $_GET['aws_notice_counter'] !== 'reset' ) {
                return;
            }

            $user_id = $this->get_current_admin_user_id();

            if ( ! $user_id ) {
                return;
            }

            delete_user_meta( $user_id, $this->seen_meta );
            delete_user_meta( $user_id, 'aws_pro_hide_remote_notices' );
            delete_transient( 'aws_pro_remote_notices_cooldown' );

        }

    }

endif;

add_action( 'init', 'AWS_Remote_Notices::instance' );