<?php
/**
 * My Account page
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/myaccount/my-account.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.5.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * My Account navigation.
 *
 * @since 2.6.0
 */
?>

<div class="section">

    <h1 class="entry-title">
        В<span class="color-orange">а</span>ш
        особи<span class="color-blue">с</span>тий
        ка<span class="color-orange">б</span>інет
    </h1>

    <div class="woocommerce-myaccount-section">

        <?php do_action( 'woocommerce_account_navigation' ); ?>

        <div class="woocommerce-MyAccount-content">
            <?php
                /**
                 * My Account content.
                 *
                 * @since 2.6.0
                 */
                do_action( 'woocommerce_account_content' );
            ?>
        </div>
    </div>
</div>

    <!--///////////////////////// Наші рекомендації /////////////////////////    -->

<?php
$front_page_id = (int) get_option('page_on_front');
$slider = carbon_get_post_meta( $front_page_id, 'rcmnd_slider' );
if ( ! empty( $slider ) ): ?>
    <div class="section">
        <div class="container">
            <div class="recommendations-product-page js-slick-slider">
                <h2>Ва<span class="color-blue">м</span>
                    м<span class="color-orange">о</span>же
                    сподо<span class="color-blue">б</span>атися</h2>
                <div class="slider slick-sliders">
                    <?php
                    foreach ( $slider as $cnt => $item ):
                        echo so_render_product($item['rcmnd_product_id']);
                    endforeach;
                    ?>
                </div>
            </div>
        </div>
    </div>
<?php endif;

if ( ! is_account_page() || ! is_user_logged_in() ) {
        return;
    }
    ?>
    <script>
        (function () {
            var nav = document.querySelector('.woocommerce-MyAccount-navigation');
            if (!nav) return;

            var current = nav.querySelector('li.is-active') || nav.querySelector('li');
            current.classList.add('is-current');

            var btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'account-toggle';
            btn.setAttribute('aria-label', 'Меню кабінету');
            btn.setAttribute('aria-expanded', 'false');
            nav.appendChild(btn);
            nav.classList.add('has-toggle');

            btn.addEventListener('click', function () {
                var open = nav.classList.toggle('is-open');
                btn.setAttribute('aria-expanded', open);
            });
        })();
    </script>
<?php
