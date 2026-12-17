<?php

if (!defined("ABSPATH")) {
    exit;
}

require_once(WP_PLUGIN_DIR . '/mrkv-liqpay-extended/includes/class-wc-gateway-morkva-liqpay.php');
require_once(WP_PLUGIN_DIR . '/mrkv-liqpay-extended/includes/classes/MorkvaLiqPay.php');

/**
 * Обработка предоплаты через LiqPay при выборе "Оплата при отриманні"
 */

add_action('woocommerce_checkout_order_processed', 'redirect_to_liqpay_for_prepayment');
function redirect_to_liqpay_for_prepayment($order_id) {
    $order = wc_get_order($order_id);
    $total = $order->get_total();

    if ($total >= 300 && isset($_POST['payment_method']) && $_POST['payment_method'] === 'cod') {
        $prepayment = 200;

        $gateway_morkva_liqpay = new WC_Gateway_Morkva_Liqpay();

        WC()->session->set( 'order_awaiting_payment', $order_id );
        WC()->session->save_data();

        // Process Payment.
        $result = process_payment( $order_id );

        // Redirect to success/confirmation/payment page.
        if ( isset( $result['result'] ) && 'success' === $result['result'] ) {
            $result['order_id'] = $order_id;

            $result = apply_filters( 'woocommerce_payment_successful_result', $result, $order_id );

            if ( ! wp_doing_ajax() ) {
                // phpcs:ignore WordPress.Security.SafeRedirect.wp_redirect_wp_redirect
                wp_redirect( $result['redirect'] );
                exit;
            }

            // Using wp_send_json will gracefully handle any problem encoding data.
            wp_send_json( $result );
        }
    }
}


/**
 * Process the payment and return the result.
 *
 * @param int $order_id Order ID
 * @return array
 */
function process_payment($order_id) {
    $prepayment = 200;
    # Get order data by id
    $order = wc_get_order($order_id);
    $gateway_morkva_liqpay = new WC_Gateway_Morkva_Liqpay();

    # Check order total
    if ($order->get_total() > 0)
    {
        # Send email notification
        pending_new_order_notification($order->get_id());
    }

    # Remove cart data
    WC()->cart->empty_cart();

    # Check test mode
    if ($gateway_morkva_liqpay->get_option( 'test_enabled_admin' ) == 'yes'
        && ( current_user_can('editor') || current_user_can('administrator') )
    ) {
        # Use test keys
        $morkva_liqPay = new MorkvaLiqPay($gateway_morkva_liqpay->get_option('test_public_key'),
            $gateway_morkva_liqpay->get_option('test_private_key'));

    } elseif ($gateway_morkva_liqpay->get_option( 'test_enabled' ) == 'yes'
        && $gateway_morkva_liqpay->get_option( 'test_enabled_admin' ) != 'yes') {
        # Use test keys
        $morkva_liqPay = new MorkvaLiqPay($gateway_morkva_liqpay->get_option('test_public_key'),
            $gateway_morkva_liqpay->get_option('test_private_key'));

    } else {
        # Use main keys
        $morkva_liqPay = new MorkvaLiqPay($gateway_morkva_liqpay->get_option('public_key'),
            $gateway_morkva_liqpay->get_option('private_key'));
    }

    $action_pay = ($gateway_morkva_liqpay->get_option( 'use_holds' ) == 'yes') ? 'hold' : 'pay';

    # Create argument of query
    $arrayData = array(
        'version' => '3',
        'action' => $action_pay,
        'amount' => $prepayment,
        'currency' => $order->get_currency(),
        'description' => __('Передплата замовлення № ', 'mrkv-liqpay-extended') . $order_id,
        'order_id' => $order->get_id(),
        'result_url' => $gateway_morkva_liqpay->get_return_url($order),
        'language' => 'uk',
        'server_url' => WC()->api_request_url( 'WC_Gateway_Morkva_Liqpay' )
    );

    error_log( '[Schoolbook process_payment] server_url=' . $arrayData['server_url'] );

    update_post_meta($order->get_id(), 'mrkv_liqpay_accuiring_action', $action_pay);
    $order->update_meta_data( 'mrkv_liqpay_accuiring_action',  $action_pay);
    $order->save();

    # Create result link
    $url = $morkva_liqPay->cnb_link($arrayData);

    $logger = wc_get_logger();
    $context = array( 'source' => 'mrkv-liqpay-extended' );

    $log_message = "--- Liqpay Request Prepayment ---\n";
    $log_message .= "Body: " . wp_json_encode($arrayData, JSON_UNESCAPED_UNICODE) . "\n";

    $log_message .= "Answer: " . wp_json_encode($url, JSON_UNESCAPED_UNICODE) . "\n";
    $log_message .= "------------------------";

    $logger->debug( $log_message, $context );

    # Return result
    return array(
        'result' => 'success',
        'redirect' => $url,
    );
}

/**
 * New order notification function
 *
 * @param $order_id Order id
 */
function pending_new_order_notification($order_id) {
    # Get order data
    $order = wc_get_order($order_id);

    # Only for "pending" order status
    if (!$order->has_status('pending')) return;

    # Get an instance of the WC_Email_New_Order object
    $wc_email = WC()->mailer()->get_emails()['WC_Email_New_Order'];

    # Create email data
    $wc_email->settings['subject'] = '{site_title} - ' . __('Нове замовлення', 'mrkv-liqpay-extended') . ' ({order_number}) - {order_date}';
    $wc_email->settings['heading'] = __('Нове замовлення', 'mrkv-liqpay-extended');

    # Send email
    $wc_email->trigger($order_id);
}

add_action('woocommerce_thankyou', 'show_modal_on_success_payment', 10, 1);
function show_modal_on_success_payment( $order_id ) {
    // Получаем объект заказа
    $order = wc_get_order( $order_id );

    $payment_status = $order->get_status();

    $custom_preorder_countdown = null;
    $flag = false;
    // Проходим по товарам в заказе
    foreach( $order->get_items() as $item_id => $item ) {
        $product_id = $item->get_product_id(); // Получаем ID товара
        $product = wc_get_product( $product_id );

        if ($product->is_on_backorder()) {
            $custom_preorder_countdown = get_post_meta($product_id, '_custom_preorder_countdown', true);
            $flag = true;
            break;
        }
    }

    $order_status = $order->get_status(); //processing

    if ( $flag && $order_status == 'processing') {
        // Выводим JavaScript для модального окна
        ?>
        <style>
            .modal.show {
                background-color: rgba(0,0,0,0.7);
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .modal {
                display: none;
            }

            .modal .modal-content {
                max-width: 90%;
                width: 560px;
            }
        </style>

        <!-- Само модальное окно -->
        <div class="modal fade show" tabindex="-1" aria-hidden="true" id="custom-modal"
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h3 class="modal-title text-center" id="preorderModalLabel">
                        ДЯКУЄМО, ВАШЕ ЗАМОВЛЕННЯ ЗАПЛАНОВАНО ДО ВІДПРАВКИ НА<br><span class="fw-bolder"><?php echo date('d.m.Y', strtotime($custom_preorder_countdown)) ?></span>
                    </h3>
                </div>
            </div>
        </div>
        </div>

        <script type="text/javascript">
            jQuery(document).ready(function($) {
                $('.btn-close').on('click', function (e) {
                    e.preventDefault();
                    $('#custom-modal').removeClass('show');
                })
            });
        </script>
        <?php

    }
}

add_action( 'woocommerce_api_wc_gateway_morkva_liqpay', function () {
    $logger  = function_exists( 'wc_get_logger' ) ? wc_get_logger() : null;
    $context = array( 'source' => 'liqpay-custom-debug' );

    if ( empty( $_POST['data'] ) || empty( $_POST['signature'] ) ) {
        if ( $logger ) {
            $logger->warning( 'Empty POST data or signature', $context );
        }
        return;
    }

    $data         = sanitize_text_field( wp_unslash( $_POST['data'] ) );
    $parsed_data  = json_decode( base64_decode( $data ) );

    if ( ! is_object( $parsed_data ) || empty( $parsed_data->order_id ) ) {
        if ( $logger ) {
            $logger->warning( 'Invalid parsed_data or missing order_id: ' . wp_json_encode( $parsed_data ), $context );
        }
        return;
    }

    $order_id = $parsed_data->order_id;
    $status   = $parsed_data->status;

    $order = wc_get_order( $order_id );
    if ( ! $order ) {
        if ( $logger ) {
            $logger->warning( 'Order not found for order_id: ' . $order_id, $context );
        }
        return;
    }

    $order->update_meta_data('payment_status', $status);
    $order->update_meta_data( '_payment_detail', $parsed_data );
    $payment_method = $order->get_payment_method();

    if ( 'cod' === $payment_method ) {
        $prepayment_status = ( 'success' === $status ) ? 'Сплачено' : 'Очікується оплата';
        $order->update_meta_data( '_prepayment_status', $prepayment_status );
    }

    $order->save();

    if ( $logger ) {
        $logger->info(
            'Saved meta for order #' . $order->get_id() .
            ' (raw order_id: ' . $order_id .
            ', method: ' . $payment_method .
            ', status: ' . $status .
            ', prepayment: ' . (string) $order->get_meta( '_prepayment_status' ) . ')',
            $context
        );
    }

}, 20 );

// Срабатывает при переводе заказа в статус "Не удалось" или "Отменён"
add_action( 'woocommerce_order_status_failed', 'track_morkva_liqpay_failed_payment', 20, 2 );
add_action( 'woocommerce_order_status_cancelled', 'track_morkva_liqpay_failed_payment', 20, 2 );
function track_morkva_liqpay_failed_payment( $order_id, $order = null ) {
    if ( ! $order ) {
        $order = wc_get_order( $order_id );
    }
    if ( ! $order || strpos( $order->get_payment_method(), 'liqpay' ) === false ) {
        return;
    }

    // Защита от повторного срабатывания
    if ( $order->get_meta( '_my_liqpay_failed_tracked' ) ) {
        return;
    }

    // Смотрим последнее примечание к заказу — плагин часто пишет туда причину отказа от LiqPay
    $notes = wc_get_order_notes( [
        'order_id' => $order_id,
        'limit'    => 1,
        'orderby'  => 'date_created',
        'order'    => 'DESC',
    ] );
    $reason = ! empty( $notes ) ? $notes[0]->content : 'Оплата не прошла';

    wc_get_logger()->warning(
        sprintf( 'Заказ #%d: ошибка оплаты LiqPay. Статус: %s | Причина: %s', $order_id, $order->get_status(), $reason ),
        [ 'source' => 'my-liqpay-debug' ]
    );

    $order->update_meta_data( '_my_liqpay_failed_tracked', 1 );
    $order->save();
}