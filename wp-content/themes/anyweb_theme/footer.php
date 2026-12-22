<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package anyweb
 */

$video_link = carbon_get_theme_option( 'video_link' );
$fb_link = carbon_get_theme_option( 'fb' );
$inst_link = carbon_get_theme_option( 'inst' );
?>


<footer class="footer">
    <div class="footer-before"></div>
    <div class="icon-fox"></div>
    <div class="icon-rabbit"></div>

    <div class="container">

        <div class="footer-content-wrap">

            <div class="footer-logo-block">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="footer-logo">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/image/LOGO_SCHOOL_footer.svg" alt="logo">
                </a>

                <div class="footer-social-block">
                    <?php

                    if ( ! empty( $fb_link ) ) :
                        echo '<a class="fb social_sidebar-icon" 
                                    target="_blank" 
                                    href="' . $fb_link . '" 
                                    rel="nofollow">
                                    <span>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                          <path d="M13 13.5H15.5L16.5 9.5H13V7.5C13 6.47 13 5.5 15 5.5H16.5V2.14C16.174 2.097 14.943 2 13.643 2C10.928 2 9 3.657 9 6.7V9.5H6V13.5H9V22H13V13.5Z" fill="#ffffff"/>
                                        </svg>
                                    </span>
                                 </a>';
                    endif;
                    ?>

                    <?php

                    if ( ! empty( $inst_link ) ) :
                        echo '<a class="inst social_sidebar-icon"
                                 target="_blank"
                                 href="' . $inst_link . '"
                                 rel="nofollow">
                                 <span>
                                     <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                          <path d="M13.0276 2C14.1526 2.003 14.7236 2.009 15.2166 2.023L15.4106 2.03C15.6346 2.038 15.8556 2.048 16.1226 2.06C17.1866 2.11 17.9126 2.278 18.5496 2.525C19.2096 2.779 19.7656 3.123 20.3216 3.678C20.8303 4.17773 21.2238 4.78247 21.4746 5.45C21.7216 6.087 21.8896 6.813 21.9396 7.878C21.9516 8.144 21.9616 8.365 21.9696 8.59L21.9756 8.784C21.9906 9.276 21.9966 9.847 21.9986 10.972L21.9996 11.718V13.028C22.002 13.7574 21.9944 14.4868 21.9766 15.216L21.9706 15.41C21.9626 15.635 21.9526 15.856 21.9406 16.122C21.8906 17.187 21.7206 17.912 21.4746 18.55C21.2238 19.2175 20.8303 19.8223 20.3216 20.322C19.8219 20.8307 19.2171 21.2242 18.5496 21.475C17.9126 21.722 17.1866 21.89 16.1226 21.94L15.4106 21.97L15.2166 21.976C14.7236 21.99 14.1526 21.997 13.0276 21.999L12.2816 22H10.9726C10.2429 22.0026 9.51312 21.9949 8.78359 21.977L8.58959 21.971C8.3522 21.962 8.11487 21.9517 7.87759 21.94C6.81359 21.89 6.08759 21.722 5.44959 21.475C4.78242 21.2241 4.17804 20.8306 3.67859 20.322C3.16954 19.8224 2.7757 19.2176 2.52459 18.55C2.27759 17.913 2.10959 17.187 2.05959 16.122L2.02959 15.41L2.02459 15.216C2.00616 14.4868 1.99782 13.7574 1.99959 13.028V10.972C1.99682 10.2426 2.00416 9.5132 2.02159 8.784L2.02859 8.59C2.03659 8.365 2.04659 8.144 2.05859 7.878C2.10859 6.813 2.27659 6.088 2.52359 5.45C2.77529 4.7822 3.16982 4.17744 3.67959 3.678C4.17875 3.16955 4.78278 2.77607 5.44959 2.525C6.08759 2.278 6.81259 2.11 7.87759 2.06C8.14359 2.048 8.36559 2.038 8.58959 2.03L8.78359 2.024C9.51278 2.00623 10.2422 1.99857 10.9716 2.001L13.0276 2ZM11.9996 7C10.6735 7 9.40174 7.52678 8.46406 8.46447C7.52638 9.40215 6.99959 10.6739 6.99959 12C6.99959 13.3261 7.52638 14.5979 8.46406 15.5355C9.40174 16.4732 10.6735 17 11.9996 17C13.3257 17 14.5974 16.4732 15.5351 15.5355C16.4728 14.5979 16.9996 13.3261 16.9996 12C16.9996 10.6739 16.4728 9.40215 15.5351 8.46447C14.5974 7.52678 13.3257 7 11.9996 7ZM11.9996 9C12.3936 8.99993 12.7837 9.07747 13.1477 9.22817C13.5117 9.37887 13.8424 9.5998 14.1211 9.87833C14.3997 10.1569 14.6207 10.4875 14.7715 10.8515C14.9224 11.2154 15 11.6055 15.0001 11.9995C15.0002 12.3935 14.9226 12.7836 14.7719 13.1476C14.6212 13.5116 14.4003 13.8423 14.1218 14.121C13.8432 14.3996 13.5126 14.6206 13.1486 14.7714C12.7847 14.9223 12.3946 14.9999 12.0006 15C11.2049 15 10.4419 14.6839 9.87927 14.1213C9.31666 13.5587 9.00059 12.7956 9.00059 12C9.00059 11.2044 9.31666 10.4413 9.87927 9.87868C10.4419 9.31607 11.2049 9 12.0006 9M17.2506 5.5C16.9191 5.5 16.6011 5.6317 16.3667 5.86612C16.1323 6.10054 16.0006 6.41848 16.0006 6.75C16.0006 7.08152 16.1323 7.39946 16.3667 7.63388C16.6011 7.8683 16.9191 8 17.2506 8C17.5821 8 17.9001 7.8683 18.1345 7.63388C18.3689 7.39946 18.5006 7.08152 18.5006 6.75C18.5006 6.41848 18.3689 6.10054 18.1345 5.86612C17.9001 5.6317 17.5821 5.5 17.2506 5.5Z" fill="#ffffff"/>
                                     </svg>
                                 </span>
                              </a>';
                    endif;
                    ?>

                    <?php

                    if ( ! empty( $video_link ) ):
                        echo '<a class="ytb social_sidebar-icon"
                                 target="_blank"
                                 href="'. $video_link . '"
                                 rel="nofollow">   
                                <span>
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M12 4C12.855 4 13.732 4.022 14.582 4.058L15.586 4.106L16.547 4.163L17.447 4.224L18.269 4.288C19.1612 4.35589 20.0008 4.73643 20.64 5.3626C21.2791 5.98877 21.6768 6.8204 21.763 7.711L21.803 8.136L21.878 9.046C21.948 9.989 22 11.017 22 12C22 12.983 21.948 14.011 21.878 14.954L21.803 15.864L21.763 16.289C21.6768 17.1798 21.2789 18.0115 20.6396 18.6377C20.0002 19.2639 19.1604 19.6443 18.268 19.712L17.448 19.775L16.548 19.837L15.586 19.894L14.582 19.942C13.7218 19.9793 12.861 19.9986 12 20C11.139 19.9986 10.2782 19.9793 9.418 19.942L8.414 19.894L7.453 19.837L6.553 19.775L5.731 19.712C4.83881 19.6441 3.9992 19.2636 3.36004 18.6374C2.72089 18.0112 2.32319 17.1796 2.237 16.289L2.197 15.864L2.122 14.954C2.04583 13.9711 2.00514 12.9858 2 12C2 11.017 2.052 9.989 2.122 9.046L2.197 8.136L2.237 7.711C2.32316 6.82055 2.72071 5.98905 3.35966 5.36291C3.99861 4.73676 4.83799 4.35612 5.73 4.288L6.551 4.224L7.451 4.163L8.413 4.106L9.417 4.058C10.2775 4.02073 11.1387 4.00139 12 4ZM10 9.575V14.425C10 14.887 10.5 15.175 10.9 14.945L15.1 12.52C15.1914 12.4674 15.2673 12.3916 15.3201 12.3003C15.3729 12.209 15.4007 12.1055 15.4007 12C15.4007 11.8945 15.3729 11.791 15.3201 11.6997C15.2673 11.6084 15.1914 11.5326 15.1 11.48L10.9 9.056C10.8088 9.00332 10.7053 8.9756 10.5999 8.97562C10.4945 8.97563 10.3911 9.00339 10.2998 9.0561C10.2086 9.1088 10.1329 9.1846 10.0802 9.27587C10.0276 9.36713 9.99993 9.47065 10 9.576V9.575Z" fill="white"/>
                                    </svg>
                                </span>
                           </a>';
                    endif;
                    ?>
                </div> <!-- end .footer-social-block -->

            </div> <!-- end .footer-logo-block -->

            <div class="footer-menu-block">

                <div class="footer-column">
                    <h3>Каталог товарів  <span></span></h3>
                    <?php
                    wp_nav_menu(
                        array(
                            'theme_location' => 'category-footer',
                            'menu_id'        => 'category-footer',
                            'menu_class'      => 'footer-list-menu',
                            'container'       => 'nav',
                            'container_class' => 'footer-menu-container',
                            'echo'            => true,

                        )
                    );
                    ?>
                </div> <!-- end .footer-column-->

                <div class="footer-column">
                    <h3>Давайте знайомитись <span></span></h3>

                    <?php
                    wp_nav_menu(
                            array(
                                'theme_location' => 'about-footer',
                                'menu_id'        => 'about-footer',
                                'menu_class'      => 'footer-list-menu',
                                'container'       => 'nav',
                                'container_class' => 'footer-menu-container',
                                'echo'            => true,

                        )
                    );

                    ?>
                </div> <!-- end .footer-column-->

                <div class="footer-column">

                    <h3>Зв’язатися з нами <span></span></h3>

                    <div class="sub-column">
                        <?php
                        $footer_contacts = carbon_get_theme_option( 'footer_contacts' );
                        if ( ! empty( $footer_contacts ) ):
                            echo  wpautop( $footer_contacts);
                        endif;
                        ?>
                    </div> <!-- end .sub-column-->

                </div> <!-- end .footer-column-->

            </div> <!-- end .footer-menu-block-->

        </div> <!-- end .footer-content-wrap-->

        <div class="footer-content-wrap copyright">
            <div class="footer-info-block">
                <div class="site-footer__copy">
                    &copy; <?php bloginfo('name'); ?>,  <?php echo esc_html(date('Y')); ?>
                    <span class="opacity-8">Дизайн Наталя Переходенко</span>
                </div> <!-- end .site-footer__copy-->
            </div> <!-- end .footer-info-block-->

            <div class="footer-column-wrap">
                <div class="footer-column">
                    <?php
                    wp_nav_menu(
                        array(
                            'theme_location' => 'footer__copy_col-1',
                            'menu_class'      => 'footer-list-menu',
                            'container'       => 'nav',
                            'container_class' => 'footer-menu-container',
                            'echo'            => true,

                        )
                    );

                    ?>
                </div> <!-- end .footer-column-->

                <div class="footer-column">
                    <?php
                    wp_nav_menu(
                        array(
                            'theme_location' => 'footer__copy_col-2',
                            'menu_class'      => 'footer-list-menu',
                            'container'       => 'nav',
                            'container_class' => 'footer-menu-container',
                            'echo'            => true,

                        )
                    );

                    ?>
                </div> <!-- end .footer-column-->

                <div class="footer-column">
                    <?php
                    wp_nav_menu(
                        array(
                            'theme_location' => 'footer__copy_col-3',
                            'menu_class'      => 'footer-list-menu',
                            'container'       => 'nav',
                            'container_class' => 'footer-menu-container',
                            'echo'            => true,

                        )
                    );
                    ?>
                </div> <!-- end .footer-column-->

            </div> <!-- end .footer-column-wrap-->
        </div> <!-- end .footer-content-wrap copyright-->

        <div class="footer-walk" style="margin-top: 15px;">
            <div class="paw"></div>
        </div> <!-- end .footer-walk -->
    </div> <!-- end .container -->



	<span id="bcktotop" class="btn-up"></span>
</footer>

<div class="body-mask"></div>

<div class="modal fade" id="modal-main" role="dialog">
    <div class="modal-dialog"></div>
</div> <!-- end .modal -->

</div><!-- #page -->

<?php if ( class_exists( 'WooCommerce' ) && ! is_user_logged_in() ) :
    $account_url = any_web_theme_account_url();
    $registration_enabled = 'yes' === get_option( 'woocommerce_enable_myaccount_registration' );
    $choose_password = 'no' === get_option( 'woocommerce_registration_generate_password' );
    $generate_username = 'no' !== get_option( 'woocommerce_registration_generate_username' );
    $failed_form = get_query_var( 'anyweb_account_failed_form', '' );
    $register_open = $registration_enabled && 'register' === $failed_form;
    $notices = get_query_var( 'anyweb_account_notices', '' );
    $login_str = "В<span class='color-orange'>х</span>ід в осо<span class='color-blue'>б</span>истий каб<span class='color-orange'>і</span>нет";
    $register_str = "Ре<span class='color-blue'>є</span>стра<span class='color-orange'>ц</span>ія";
    $recovery_sent = 'Ли<span class="color-orange">с</span>т над<span class="color-blue">і</span>слано!';
    ?>
    <div class="modal fade account-modal" id="loginModal" tabindex="-1"
         aria-labelledby="accountModalTitle"
         data-open-on-load="<?php echo $failed_form ? '1' : '0'; ?>">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <button type="button" class="mob-close-modal"
                    data-bs-dismiss="modal" aria-label="Закрити">
                <svg width="50" height="50" viewBox="0 0 50 50" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect width="50" height="50" rx="25" fill="#99988C"/>
                    <path d="M3.79331 39.3432C3.25009 38.9187 2.65143 38.0417 2.28005 37.3434C1.44304 35.5894 0.866555 34.1147 0.855469 31.8636C0.855469 31.1207 0.977416 30.1878 1.98072 30.1934C2.96184 30.1934 3.18911 31.0704 3.29997 31.7519C3.45518 32.7406 3.37203 33.6455 3.85428 34.8912C4.33653 36.1369 4.62477 36.6899 5.17908 37.4942C5.61698 38.131 6.10477 38.779 5.50612 39.5108C5.01279 40.1141 4.2811 39.7901 3.79331 39.3488V39.3432Z" fill="white"/>
                    <path d="M12.5358 6.25994C11.8873 6.67889 10.6678 7.39948 10.1578 6.72916C9.63121 6.04208 9.63121 5.5561 10.4904 4.61207C10.9505 4.19312 11.7819 3.55074 12.3418 3.22117C14.0823 2.19335 15.457 1.51186 17.4303 1.07056C18.4281 0.847125 19.6365 1.12642 19.8083 2.09838C19.9691 2.99772 18.7884 3.4055 17.8017 3.66804C16.1333 4.1205 13.0624 5.91919 12.5358 6.25994Z" fill="white"/>
                    <path d="M3.54536 11.661C4.56529 9.80089 5.4799 8.69486 6.5608 7.71732C7.14837 7.19224 7.94102 6.86826 8.53968 7.42685C9.14942 7.99662 9.01638 8.85127 8.46208 9.40987C6.4333 11.4543 5.07525 14.4708 4.50431 15.8281C4.16064 16.6381 3.51764 17.0012 2.73052 16.6102C2.00992 16.2527 2.11524 15.236 2.28153 14.5545C2.28153 14.5545 3.06311 12.5827 3.54536 11.6554V11.661Z" fill="white"/>
                    <path d="M41.9012 10.5547C41.1418 9.82293 41.2859 8.97387 41.818 8.56051C42.7825 7.91812 43.5031 8.42085 44.2348 9.0409C45.737 10.3033 46.7846 11.8897 47.5385 13.6828C47.9099 14.5654 48.6305 15.7664 47.7547 16.392C46.7292 17.0512 45.7924 16.1071 45.166 15.1296C44.7947 14.3923 44.2071 13.4817 43.8357 12.7444C43.2925 11.7948 42.7881 11.158 41.8956 10.5547H41.9012Z" fill="white"/>
                    <path d="M37.9035 6.30147C36.7007 5.26248 35.9357 4.92174 34.3005 4.10619C33.4579 3.68724 32.0666 3.31857 32.7706 2.0338C33.4025 0.877502 34.7495 1.68746 35.592 2.06172C36.6674 2.54211 37.4711 3.21802 38.5188 3.77103C38.6574 3.8995 39.4334 4.29053 40.1207 5.01671C40.7194 5.64792 41.44 6.37969 40.9245 7.15055C40.3591 7.99962 39.5997 7.94935 38.8237 7.13379L37.898 6.2959L37.9035 6.30147Z" fill="white"/>
                    <path d="M41.1749 43.89C40.0552 44.8061 38.7859 45.6384 38.481 45.7837C37.6385 46.1803 36.6573 46.75 36.0753 45.6272C35.4046 44.3313 37.4001 43.2588 37.4001 43.2588C38.2593 42.6834 39.9 41.678 41.0696 40.3262C41.6794 39.6167 42.921 38.4549 43.7857 39.4771C45.0884 41.0132 42.1949 43.0689 41.1749 43.8956V43.89Z" fill="white"/>
                    <path d="M47.9782 34.6701C47.7011 35.4577 47.2466 36.357 46.7532 37.0218C46.1823 37.7926 45.4672 38.53 44.5249 38.0272C43.5382 37.5021 44.0316 36.5134 44.4972 35.6476C45.4118 34.0053 46.2322 32.0502 46.5814 31.028C46.8419 30.246 47.1246 29.6762 48.0503 29.8382C48.9649 30.0002 49.1312 30.8437 48.9815 31.5866C48.8152 32.4077 48.1002 34.3461 47.9782 34.6701Z" fill="white"/>
                    <path d="M11.4372 43.9442C12.3074 44.4079 13.6599 44.8939 13.1333 46.0446C12.7342 46.916 11.415 46.5082 10.5835 45.9384C9.50815 45.2067 8.03924 44.1063 7.37407 43.3801C6.79759 42.7544 5.90515 41.7378 6.74769 41.0563C7.44058 40.4977 8.13347 41.1624 8.83744 41.8551C9.39729 42.3187 10.2398 43.313 11.4372 43.9498V43.9442Z" fill="white"/>
                    <path d="M28.8355 0.204203C29.5839 0.287993 30.4209 0.444412 30.31 1.43872C30.1825 2.57825 29.3788 2.5224 28.1704 2.34923C26.6294 2.00849 25.3323 2.13138 23.7747 2.20958C23.043 2.2431 22.0231 2.39949 21.9289 1.37726C21.8235 0.243309 22.9322 0.181871 23.6583 0.0589796C24.3789 -0.0639118 27.1006 0.0142857 28.8411 0.209795L28.8355 0.204203Z" fill="white"/>
                    <path d="M28.9643 49.557C28.227 49.6296 26.542 50.1826 26.4145 48.8084C26.2814 47.3114 27.7947 47.3672 28.6871 47.155C29.6572 46.9259 30.605 46.6131 31.564 46.345C32.3123 46.1383 33.2269 45.4792 33.7092 46.5628C34.2524 47.7862 33.1382 48.1213 32.34 48.5012C31.2647 49.0151 30.3944 49.3614 28.9587 49.5514L28.9643 49.557Z" fill="white"/>
                    <path d="M47.3288 20.2154C47.2456 19.5786 47.1126 18.8356 47.9219 18.5787C48.8586 18.277 49.3132 18.992 49.4795 19.7126C49.9673 21.7906 50.2112 23.8965 49.7677 26.0304C49.6291 26.6895 49.4628 27.4101 48.6702 27.3822C47.6336 27.3375 47.7057 26.4437 47.7168 25.7175C47.75 23.9915 47.5006 21.4945 47.3343 20.2209L47.3288 20.2154Z" fill="white"/>
                    <path d="M18.3688 46.9629C19.2169 47.2031 20.963 47.784 22.6204 47.7617C23.3022 47.7505 23.984 47.8231 24.0616 48.661C24.1558 49.6162 23.4574 49.9067 22.6702 49.9961C21.0406 50.0463 19.2557 49.7056 17.5318 49.1191C16.6782 48.8286 15.4143 48.2644 15.6859 47.1193C16.0241 45.6781 18.3743 46.9629 18.3743 46.9629H18.3688Z" fill="white"/>
                    <path d="M2.98384 19.0701C3.3386 19.5505 2.80092 21.8463 2.61799 23.1981C2.30758 25.4772 3.00047 27.9462 1.55372 28.0858C-0.00942918 28.2366 -0.00943088 26.3821 0.0016553 25.3878C0.0182846 24.0919 -0.175728 19.6622 1.50383 18.6623C2.24106 18.221 2.7732 18.6399 2.98384 19.0756V19.0701Z" fill="white"/>
                    <path d="M18.3498 19.9984C18.1162 19.7649 17.9996 19.4902 18 19.1742C18.0004 18.8583 18.1168 18.5835 18.3492 18.3498C18.5815 18.1162 18.8562 17.9996 19.1733 18C19.4903 18.0004 19.7651 18.1168 19.9976 18.3492L31.6451 29.9979C31.8787 30.2314 31.9956 30.5064 31.9957 30.8229C31.9958 31.1394 31.8791 31.414 31.6457 31.6465C31.4122 31.879 31.1373 31.9959 30.8208 31.9971C30.5043 31.9983 30.2297 31.8817 29.9972 31.6471L18.3498 19.9984ZM20.0031 31.6528C19.769 31.8857 19.4939 32.0014 19.1779 32C18.862 31.9986 18.5876 31.8813 18.3547 31.6482C18.1218 31.4151 18.0061 31.14 18.0075 30.8229C18.0089 30.5059 18.1262 30.2314 18.3593 29.9996L30.0036 18.348C30.2377 18.1151 30.5131 17.9991 30.8296 18C31.1461 18.0009 31.4202 18.1184 31.652 18.3526C31.8838 18.5868 31.9998 18.8622 32 19.1787C32.0002 19.4953 31.8827 19.7694 31.6474 20.0012L20.0031 31.6528Z" fill="white"/>
                    <path d="M19.1779 32C19.4939 32.0014 19.769 31.8857 20.0031 31.6528L31.6474 20.0012C31.8827 19.7694 32.0002 19.4953 32 19.1787C31.9998 18.8622 31.8838 18.5868 31.652 18.3526C31.4202 18.1184 31.1461 18.0009 30.8296 18C30.5131 17.9991 30.2377 18.1151 30.0036 18.348L18.3593 29.9996C18.1262 30.2314 18.0089 30.5059 18.0075 30.8229C18.0061 31.14 18.1218 31.4151 18.3547 31.6482C18.5876 31.8813 18.862 31.9986 19.1779 32Z" fill="white"/>
                </svg>
            </button>
            <div class="modal-content">
                <button type="button" class="account-modal__close"
                        data-bs-dismiss="modal" aria-label="Закрити">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                        <path d="M3.77719 5.06804C3.61032 4.90129 3.52704 4.70506 3.52734 4.47936C3.52765 4.25367 3.61078 4.05738 3.77674 3.89049C3.9427 3.72361 4.13892 3.64032 4.36539 3.64063C4.59185 3.64093 4.78813 3.72407 4.95422 3.89004L13.2738 12.2106C13.4407 12.3773 13.5242 12.5737 13.5243 12.7998C13.5243 13.0259 13.441 13.222 13.2743 13.3881C13.1075 13.5542 12.9111 13.6377 12.685 13.6386C12.459 13.6394 12.2629 13.5561 12.0968 13.3886L3.77719 5.06804ZM4.95816 13.3926C4.79088 13.559 4.5944 13.6416 4.36872 13.6406C4.14304 13.6396 3.94703 13.5558 3.78068 13.3893C3.61434 13.2228 3.53168 13.0263 3.53271 12.7999C3.53373 12.5734 3.61749 12.3774 3.78398 12.2118L12.1013 3.88922C12.2686 3.72287 12.4653 3.64001 12.6913 3.64064C12.9174 3.64127 13.1132 3.72523 13.2788 3.89251C13.4443 4.0598 13.5272 4.25649 13.5273 4.48258C13.5275 4.70867 13.4435 4.9045 13.2755 5.07006L4.95816 13.3926Z" fill="#989898"/>
                        <path d="M4.36872 13.6406C4.5944 13.6416 4.79088 13.559 4.95816 13.3926L13.2755 5.07006C13.4435 4.9045 13.5275 4.70867 13.5273 4.48258C13.5272 4.25649 13.4443 4.0598 13.2788 3.89251C13.1132 3.72523 12.9174 3.64127 12.6913 3.64064C12.4653 3.64001 12.2686 3.72287 12.1013 3.88922L3.78398 12.2118C3.61749 12.3774 3.53373 12.5734 3.53271 12.7999C3.53168 13.0263 3.61434 13.2228 3.78068 13.3893C3.94703 13.5558 4.14304 13.6396 4.36872 13.6406Z" fill="#989898"/>
                    </svg>
                </button>

                <div class="modal-body">
                    <h2 id="accountModalTitle" class="account-modal__title">
                        <?php echo $register_open ? $register_str : $login_str ?>
                    </h2>

                    <?php if ( $notices ) : ?>
                        <div class="account-modal__notices">
                            <?php echo wp_kses_post( $notices ); ?>
                        </div>
                    <?php endif; ?>

                    <div class="section-login-wrap" data-account-panel="login" <?php echo $register_open ? 'hidden' : ''; ?>>
                        <form method="post" class="form-login-wrap" data-login-ajax-url="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>">
                            <div class="inputs-wrap">
                                <div class="input-holder" data-login-email-field>
                                    <label for="account-login-email">
                                        E-mail
                                        <span id="account-login-email-error" class="account-modal__email-error" aria-live="polite"></span>
                                    </label>
                                    <input id="account-login-email"
                                           name="username"
                                           type="email"
                                           autocomplete="username"
                                           placeholder="Введіть ваш e-mail"
                                           aria-describedby="account-login-email-error"
                                           required>
                                </div>

                                <div class="input-holder" data-login-password-field>
                                    <div class="account-modal__label-row">
                                        <label for="account-login-password">
                                            Пароль
                                            <span id="account-login-password-error"
                                                  class="account-modal__email-error"
                                                  aria-live="polite">
                                            </span>
                                        </label>
                                        <a href="<?php echo esc_url( wc_get_account_endpoint_url( 'lost-password' ) ); ?>"
                                           data-account-show="recovery">
                                            Забули пароль?
                                        </a>
                                    </div>

                                    <div class="account-modal__password">
                                        <input id="account-login-password"
                                               class="input-text"
                                               name="password" type="password"
                                               autocomplete="current-password" placeholder="Введіть ваш пароль" required>
                                        <button type="button"
                                                class="show-password-input"
                                                data-toggle-password
                                                aria-label="Показати пароль" aria-pressed="false"></button>
                                    </div>
                                </div>
                            </div>

                            <label class="account-modal__check">
                                <input name="rememberme" type="checkbox" value="forever" checked>
                                <span>
                                    Запам’ятати мене для наступного швидкого входу
                                </span>
                            </label>

                            <?php wp_nonce_field( 'anyweb_modal_login', 'anyweb_login_nonce', false ); ?>

                            <p class="account-modal__login-error" data-login-error role="alert"></p>

                            <input type="hidden" name="anyweb_account_form" value="login">
                            <input type="hidden" name="redirect" value="<?php echo esc_url( $account_url ); ?>">
                            <button class="account-modal__submit" type="submit" name="login" value="1">
                                Увійти
                            </button>
                        </form>

                        <?php if ( $registration_enabled ) : ?>
                            <div class="account-modal__switch">
                                Не маєте кабінету і хочете створити?

                                <button type="button"
                                        data-account-show="register"
                                        class="button-dash-line">
                                    Зареєструйтеся
                                    <span></span>
                                </button>
                            </div>
                        <?php endif; ?>
                    </div>

                    <?php if ( $registration_enabled ) : ?>
                        <div class="section-login-wrap" data-account-panel="register" <?php echo $register_open ? '' : 'hidden'; ?>>
                            <form method="post" class="form-register-wrap">
                                <div class="inputs-wrap">
                                    <div class="input-holder">
                                        <label for="account-register-name">Прізвище та ім’я</label>
                                        <input id="account-register-name" name="anyweb_full_name" type="text"
                                               autocomplete="name" placeholder="Як до вас звертатись?" required>
                                    </div>

                                    <?php if ( ! $generate_username ) : ?>
                                        <div class="input-holder">
                                            <label for="account-register-username">Ім’я користувача</label>
                                            <input id="account-register-username" name="username" type="text"
                                                   autocomplete="username" required>
                                        </div>
                                    <?php endif; ?>

                                    <div class="input-holder" data-register-email-field>
                                        <label for="account-register-email">
                                            E-mail
                                            <span id="account-register-email-error"
                                                  class="account-modal__email-error"
                                                  aria-live="polite">

                                            </span>
                                        </label>
                                        <input id="account-register-email"
                                               name="email"
                                               type="email"
                                               autocomplete="email"
                                               placeholder="Введіть ваш e-mail"
                                               aria-describedby="account-register-email-error"
                                               required>
                                    </div>

                                    <?php if ( $choose_password ) : ?>
                                        <div class="input-holder">
                                            <label for="account-register-password">Вигадайте пароль</label>
                                            <div class="account-modal__password">
                                                <input id="account-register-password" name="password" type="password"
                                                       autocomplete="new-password" placeholder="Введіть ваш пароль" required>
                                                <button type="button" data-toggle-password
                                                        aria-label="Показати пароль" aria-pressed="false"
                                                        class="show-password-input"></button>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="account-modal__check_wrap">

                                    <div class="account-modal__check">
                                        <label for="account-remember-reg">
                                            <input id="account-remember-reg" name="anyweb_remember_registration" type="checkbox" value="1" checked>
                                            <span>Запам’ятати мене для наступного швидкого входу</span>
                                        </label>
                                    </div>

                                    <div class="account-modal__check">
                                        <label for="account-register-privacy" class="account-register-privacy">
                                            <input id="account-register-privacy" name="anyweb_privacy"
                                                   type="checkbox" value="1" required checked>

                                            <span class="label-text-section">
                                                Реєструючись, я даю згоду на обробку персональних даних.

                                                <?php if ( get_privacy_policy_url() ) : ?>

                                                    <a href="<?php echo esc_url( get_privacy_policy_url() ); ?>">
                                                            Політика конфіденційності
                                                    </a>

                                                <?php endif; ?>
                                            </span>

                                        </label>
                                    </div>

                                </div>

                                <p class="account-modal__recovery-error"
                                   data-register-error
                                   role="alert"
                                   hidden></p>

                                <?php wp_nonce_field( 'woocommerce-register', 'woocommerce-register-nonce' ); ?>
                                <input type="hidden" name="anyweb_account_form" value="register">
                                <input type="hidden" name="redirect" value="<?php echo esc_url( $account_url ); ?>">
                                <button class="account-modal__submit" type="submit" name="register" value="1">
                                    Зареєструватися
                                </button>
                            </form>

                            <div class="account-modal__switch">
                                Вже маєте особистий кабінет?
                                <button type="button" data-account-show="login" class="button-dash-line">
                                    Увійдіть
                                    <span></span>
                                </button>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="account-modal__recovery" data-account-panel="recovery" hidden>
                        <p class="account-modal__recovery-description">
                            На цей e-mail буде надіслано лист з інформацією для відновлення паролю
                        </p>

                        <form method="post" class="form_recovery_wrap"
                              action="<?php echo esc_url( wc_get_account_endpoint_url( 'lost-password' ) ); ?>">
                            <div class="input-holder">
                                <label for="account-recovery-email">E-mail</label>
                                <input type="email"
                                       id="account-recovery-email"
                                       name="user_login"
                                       autocomplete="email"
                                       placeholder="Введіть ваш e-mail"
                                       required>
                            </div>

                            <input type="hidden" name="wc_reset_password" value="true">
                            <?php wp_nonce_field( 'lost_password', 'woocommerce-lost-password-nonce' ); ?>

                            <p class="account-modal__recovery-error" data-recovery-error role="alert" hidden></p>

                            <button type="submit" class="account-modal__recovery-submit">
                                Надіслати
                            </button>
                        </form>

                        <div class="account-modal__recovery-footer">
                            <button type="button" class="account-modal__recovery-back button-dash-line"
                                    data-account-show="login"
                                    data-account-recovery-back>
                                Повернутися до входу
                                <span></span>
                            </button>
                        </div>
                    </div>

                    <div class="account-modal__recovery-sent" data-account-panel="recovery-sent" hidden>
                        <p>
                            На електронну пошту <strong data-recovery-sent-email></strong>
                            було надіслано лист. Якщо ви не бачите листа, будь ласка, перевірте папку СПАМ —
                            лист міг ненароком потрапити туди.
                        </p>
                        <p>Спробуйте повторний вхід, ми вже чекаємо вас!</p>
                    </div>

                    <div class="account-modal__register-sent"
                         data-account-panel="register-sent" hidden>
                        <div class="register-sent_text_wrap">
                            <p class="accent_text">
                                Просимо вас підтвердити свій e-mail,
                                щоб стати учасником програми лояльності
                                та керувати своїми замовленнями
                            </p>

                            <p class="accent_text">
                                На електронну пошту <strong data-register-sent-email></strong>
                                було надіслано лист-підтвердження.
                            </p>

                            <p>Будь ласка, перевірте папку СПАМ, лист ненароком міг потрапити туди.</p>
                        </div>

                        <div class="modal-image">
                            <img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/image/preparing-dog.png' ) ?>"
                                 alt="">
                        </div>

                        <div class="account-modal__switch">
                            Випадково вказали хибний e-mail?

                            <a class="button-dash-line"
                               href="<?php echo esc_url( wc_get_account_endpoint_url( 'edit-account' ) ); ?>"
                            >
                                Змінити пошту
                                <span aria-hidden="true"></span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php wp_footer(); ?>

</body>
</html>
