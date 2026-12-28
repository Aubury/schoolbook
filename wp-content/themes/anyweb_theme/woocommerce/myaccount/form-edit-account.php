<?php
/**
 * Edit account form
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/myaccount/form-edit-account.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 11.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Hook - woocommerce_before_edit_account_form.
 *
 * @since 2.6.0
 */
do_action( 'woocommerce_before_edit_account_form' );


$email_verified = false;
$verification_service = \Automattic\WooCommerce\Internal\CustomerEmailVerification\EmailVerificationService::class;

if (function_exists('wc_get_container') && class_exists($verification_service)) {
    try {
        $email_verified = wc_get_container()
            ->get($verification_service)
            ->is_verified($user->ID);
    } catch (\Exception $exception) {
        // The verification status is unavailable.
    }
}

$customer = new WC_Customer( get_current_user_id() );
//
//$is_verified = get_user_meta( $user->ID, 'alg_wc_ev_is_activated', true );

//echo '<pre>';
//print_r($is_verified);
//echo '</pre>';
?>


<form class="woocommerce-EditAccountForm edit-account"
      id="anyweb-edit-account-form"
      action=""
      method="post"
    <?php do_action( 'woocommerce_edit_account_form_tag' ); ?> >

	<?php do_action( 'woocommerce_edit_account_form_start' ); ?>

    <div class="anyweb-edit-account-wrap-section">
        <div class="anyweb-account-edit-block">
            <div class="anyweb-account-heading">
                <h4><?php esc_html_e( 'Контактні дані', 'any-web' ); ?></h4>

                <button type="button"
                        class="anyweb-account-edit"
                        data-account-edit
                        aria-controls="anyweb-account-contacts"
                        hidden>

                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M16.475 5.40783L18.592 7.52483M17.836 3.54283L12.109 9.26983C11.8122 9.56467 11.6102 9.94144 11.529 10.3518L11 12.9998L13.648 12.4698C14.058 12.3878 14.434 12.1868 14.73 11.8908L20.457 6.16383C20.6291 5.99173 20.7656 5.78742 20.8588 5.56256C20.9519 5.33771 20.9998 5.09671 20.9998 4.85333C20.9998 4.60994 20.9519 4.36895 20.8588 4.14409C20.7656 3.91923 20.6291 3.71492 20.457 3.54283C20.2849 3.37073 20.0806 3.23421 19.8557 3.14108C19.6309 3.04794 19.3899 3 19.1465 3C18.9031 3 18.6621 3.04794 18.4373 3.14108C18.2124 3.23421 18.0081 3.37073 17.836 3.54283Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="#009E97"/>
                            <path d="M19 15V18C19 18.5304 18.7893 19.0391 18.4142 19.4142C18.0391 19.7893 17.5304 20 17 20H6C5.46957 20 4.96086 19.7893 4.58579 19.4142C4.21071 19.0391 4 18.5304 4 18V7C4 6.46957 4.21071 5.96086 4.58579 5.58579C4.96086 5.21071 5.46957 5 6 5H9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="#009E97"/>
                        </svg>

                    <span data-account-edit-label
                          data-cancel-label="<?php esc_attr_e( 'Скасувати', 'any-web' ); ?>">
                        <?php esc_html_e( 'Редагувати', 'any-web' ); ?>
                    </span>
                </button>
            </div>

            <div class="anyweb-account-grid" id="anyweb-account-contacts">

                <p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide input-holder">
                    <label for="account_email" class="anyweb-account-email-label">
                        <span>E-mail</span>

                        <?php if ( $email_verified ) : ?>
                            <span class="anyweb-account-email-status">
                            <?php esc_html_e( 'Підтверджено', 'any-web' ); ?>
                        </span>
                        <?php else : ?>
                            <a href="<?php echo esc_url( my_confirm_resend_url()); ?>" class="confirm-email-inline-link">
                                Підтвердьте цю пошту
                            </a>
                        <?php endif; ?>
                    </label>

                    <input type="email"
                           class="woocommerce-Input woocommerce-Input--email input-text"
                           name="account_email"
                           id="account_email"
                           autocomplete="email"
                           value="<?php echo esc_attr( $user->user_email ); ?>"
                           aria-required="true"/>
                </p>

                <p class="woocommerce-form-row form-row input-holder">
                    <label for="account_phone">
                        <?php esc_html_e( 'Номер телефона', 'any-web' ); ?>
                    </label>

                    <input type="tel"
                           class="woocommerce-Input woocommerce-Input--text input-text"
                           name="account_phone"
                           id="account_phone"
                           autocomplete="tel"
                           placeholder="+380 XX XXX XX XX"
                           value="<?php echo esc_attr( get_user_meta( $user->ID, 'billing_phone', true ) ); ?>"/>
                </p>

                <p class="woocommerce-form-row woocommerce-form-row--last form-row form-row-last input-holder">
                    <label for="account_last_name"><?php esc_html_e( 'Last name', 'woocommerce' ); ?></label>
                    <input type="text"
                           class="woocommerce-Input woocommerce-Input--text input-text"
                           name="account_last_name"
                           id="account_last_name"
                           autocomplete="family-name"
                           value="<?php echo esc_attr( $user->last_name ); ?>"
                           aria-required="true" />
                </p>

                <p class="woocommerce-form-row woocommerce-form-row--first form-row form-row-first input-holder">
                    <label for="account_first_name"><?php esc_html_e( 'First name', 'woocommerce' ); ?></label>
                    <input type="text"
                           class="woocommerce-Input woocommerce-Input--text input-text"
                           name="account_first_name"
                           id="account_first_name"
                           autocomplete="given-name"
                           value="<?php echo esc_attr( $user->first_name ); ?>"
                           aria-required="true" />
                </p>

                <input type="hidden"
                       name="account_display_name"
                       value="<?php echo esc_attr( $user->display_name ); ?>"/>
            </div>

            <p class="anyweb-account-save">
                <?php wp_nonce_field( 'save_account_details', 'save-account-details-nonce' ); ?>
                <button type="submit"
                        class="save_account_details button<?php echo esc_attr( wc_wp_theme_get_element_class_name( 'button' ) ? ' ' . wc_wp_theme_get_element_class_name( 'button' ) : '' ); ?>"
                        name="save_account_details"
                        value="<?php esc_attr_e( 'Save changes', 'woocommerce' ); ?>"><?php esc_html_e( 'Save changes', 'woocommerce' ); ?>
                </button>
                <input type="hidden" name="action" value="save_account_details" />
            </p>

        </div>

        <?php
        /**
         * Hook where additional fields should be rendered.
         *
         * @since 8.7.0
         */
        do_action( 'woocommerce_edit_account_form_fields' );
        ?>

        <div class="anyweb-account-edit-block">
            <div class="anyweb-account-heading">
                <h4><?php esc_html_e( 'Зміна паролю', 'any-web' ); ?></h4>

                <button type="button"
                        class="anyweb-account-edit"
                        data-account-cancel-password
                        hidden>
                    <?php esc_html_e( 'Скасувати', 'any-web' ); ?>
                </button>
            </div>

            <div class="anyweb-account-password-preview">

                <div class="anyweb-account-grid anyweb-account-password-preview" data-account-password-summary>
                    <div class="input-holder">
                        <span><?php esc_html_e( 'Пароль', 'any-web' ); ?></span>
                        <div class="anyweb-account-password-mask" aria-hidden="true">••••••••••</div>
                    </div>

                    <div class="anyweb-account-password-callout">
                        <span><?php esc_html_e( 'Бажаєте змінити пароль?', 'any-web' ); ?></span>
                        <button type="button"
                                class="anyweb-account-edit"
                                data-account-new-password
                                aria-controls="anyweb-account-password-fields"
                                aria-expanded="false"
                                hidden>
                            <?php esc_html_e( 'Новий пароль', 'any-web' ); ?>
                            <span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="119" height="4" viewBox="0 0 119 4" fill="none">
                              <path d="M24.1758 0.853003C24.8835 0.853003 25.495 1.19794 25.427 2.04051C25.3761 2.67386 25.042 2.97923 24.1475 3.04144C20.9543 3.09233 17.9027 3.14886 14.7096 3.12624C14.149 3.12624 13.5999 2.82654 13.5716 2.11403C13.5376 1.20925 14.2057 1.03393 14.8794 1C16.3797 0.920833 17.8801 0.926515 19.3804 0.886931C19.4993 0.886931 22.5849 0.836033 24.1815 0.847343L24.1758 0.853003Z" fill="#009E97"/>
                              <path d="M5.1241 1.2258C7.08869 1.19188 7.75676 1.04484 9.07027 1.04484C9.81194 1.04484 10.5763 1.47463 10.548 2.3681C10.5197 3.15413 9.84592 3.41989 9.12689 3.40858C6.49422 3.37465 4.05405 3.34638 1.42704 3.27287C0.708012 3.25025 -0.107265 2.90529 0.0116296 2.06271C0.0965544 1.44068 0.775956 1.01092 1.46668 1.04484C2.60467 1.10139 4.02008 1.27104 5.1241 1.22014V1.2258Z" fill="#009E97"/>
                              <path d="M97.4674 3.39153C95.7236 3.30105 94.5064 3.2445 93.2891 3.17664C92.5984 3.13706 91.902 2.97871 91.8907 2.14179C91.885 1.35576 92.5361 0.948614 93.2098 0.942959C96.7653 0.90903 100.321 0.926004 103.882 0.988207C104.46 0.999517 104.912 1.47452 104.839 2.15311C104.748 2.99569 104.103 3.14837 103.412 3.17664C101.261 3.26146 99.1036 3.33498 97.4674 3.39719V3.39153Z" fill="#009E97"/>
                              <path d="M64.1114 2.3413C63.2735 2.3922 61.7788 2.48268 60.2785 2.55619C59.5821 2.59012 58.8914 2.47137 58.7725 1.64576C58.6536 0.808842 59.2764 0.503489 59.9784 0.418666C63.1546 0.0510995 66.3421 -0.0676501 69.5353 0.0680668C70.2996 0.101996 71.1375 0.294248 71.1715 1.25558C71.2055 2.31869 70.3109 2.31871 69.5636 2.33002C67.967 2.35263 66.3704 2.33568 64.1114 2.33568V2.3413Z" fill="#009E97"/>
                              <path d="M112.091 3.0816C111.304 3.0816 108.451 3.16076 108.445 1.79228C108.44 0.423799 110.58 0.746117 111.735 0.757426C113.501 0.774391 115.149 0.768735 116.972 0.225867C117.815 -0.0286022 118.636 -0.271735 118.942 0.712212C119.231 1.63396 118.404 1.86014 117.725 2.18813C116.173 2.72534 114.226 3.03637 112.097 3.0816H112.091Z" fill="#009E97"/>
                              <path d="M37.6057 0.350479C38.455 0.31655 39.4571 0.26564 39.4741 1.46447C39.4911 2.41449 38.6475 2.63506 37.8662 2.65768C35.2448 2.73684 32.6178 2.78207 29.9965 2.82166C29.3907 2.83296 28.8359 2.64636 28.7849 1.94516C28.7283 1.1252 29.3397 0.751985 30.0191 0.678471C31.4119 0.52579 36.4791 0.395723 37.6057 0.356139V0.350479Z" fill="#009E97"/>
                              <path d="M47.9706 2.74215C46.7533 2.74215 45.536 2.76476 44.3188 2.73083C43.5092 2.70821 42.7562 2.43679 42.8071 1.46981C42.8468 0.672471 43.5318 0.434986 44.2282 0.429331C46.8496 0.412367 49.4765 0.401057 52.0979 0.429331C52.7886 0.440641 53.4284 0.762969 53.451 1.56031C53.4793 2.58384 52.7094 2.73084 51.9054 2.73649C50.5919 2.7478 49.2841 2.73649 47.9706 2.73649V2.74215Z" fill="#009E97"/>
                              <path d="M80.8957 2.4419C79.5822 2.40231 78.263 2.38532 76.9495 2.31181C76.474 2.28354 76.0154 2.06302 75.9248 1.52015C75.8115 0.841566 76.2305 0.406133 76.8193 0.31C79.6218 -0.159355 82.43 0.106415 85.2269 0.406123C85.8327 0.468326 86.195 0.999886 86.0931 1.64454C85.9855 2.32313 85.4194 2.5267 84.8362 2.5267C83.5227 2.5267 82.2036 2.45884 80.8901 2.41926C80.8901 2.42491 80.8901 2.43059 80.8901 2.4419H80.8957Z" fill="#009E97"/>
                            </svg>
                        </span>
                        </button>
                    </div>
                </div>

            </div>

            <fieldset id="anyweb-account-password-fields">

                <p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide" hidden="hidden">
                    <label for="password_current"><?php esc_html_e( 'Вигадайте новий пароль', 'any-web' ); ?></label>
                    <input type="password"
                           class="woocommerce-Input woocommerce-Input--password input-text"
                           name="password_current"
                           id="password_current"
                           autocomplete="current-password" />
                </p>

                <div class="anyweb-account-grid">
                    <p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide input-holder">
                        <label for="password_1"><?php esc_html_e( 'Вигадайте новий пароль', 'any-web'  ); ?></label>
                        <input type="password"
                               class="woocommerce-Input woocommerce-Input--password input-text"
                               name="password_1"
                               id="password_1"
                               autocomplete="new-password" />
                    </p>
                    <p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide input-holder">
                        <label for="password_2" class="label-password_2">
                            <?php esc_html_e( 'Повторіть новий пароль', 'any-web' ); ?>
                        </label>
                        <input type="password"
                               class="woocommerce-Input woocommerce-Input--password input-text"
                               name="password_2"
                               id="password_2"
                               autocomplete="new-password" />
                    </p>

                </div>

                <div data-account-password-actions hidden>
                    <button type="submit"
                            class="save_account_details button"
                            name="save_account_details"
                            value="1"
                            data-account-save-password
                            formnovalidate>
                        <?php esc_html_e( 'Зберегти зміни', 'any-web' ); ?>
                    </button>
                </div>

            </fieldset>
        </div>

        <?php
        /**
         * My Account edit account form.
         *
         * @since 2.6.0
         */
        do_action( 'woocommerce_edit_account_form' );
        ?>

        <?php do_action( 'woocommerce_edit_account_form_end' ); ?>
    </div>
</form>

<?php do_action( 'woocommerce_after_edit_account_form' ); ?>

<script>
    (() => {
        const form = document.getElementById('anyweb-edit-account-form');
        if (!form) return;

        const edit = form.querySelector('[data-account-edit]');
        const editLabel = edit.querySelector('[data-account-edit-label]');
        const contacts = [...form.querySelectorAll('#anyweb-account-contacts input')];
        const saveContacts = form.querySelector('.anyweb-account-save');

        const openPassword = form.querySelector('[data-account-new-password]');
        const passwordFields = form.querySelector('#anyweb-account-password-fields');
        const passwordActions = form.querySelector('[data-account-password-actions]');
        const cancelPassword = form.querySelector('[data-account-cancel-password]');
        const savePassword = form.querySelector('[data-account-save-password]');
        const passwords = ['password_current', 'password_1', 'password_2']
            .map((name) => form.elements.namedItem(name));

        const editText = editLabel.textContent.trim();
        let savingPassword = false;

        function setContactsEditing(active) {
            contacts.forEach((input) => {
                input.disabled = !active;
            });

            editLabel.textContent = active ? editLabel.dataset.cancelLabel : editText;
            edit.setAttribute('aria-expanded', String(active));
            saveContacts.hidden = !active;
        }

        const passwordSummary = form.querySelector('[data-account-password-summary]');

        function setPasswordEditing(active) {
            passwordSummary.hidden = active;
            passwordSummary.parentElement.hidden = active;
            passwordFields.hidden = !active;
            passwordFields.disabled = !active;
            cancelPassword.hidden = !active;
            openPassword.setAttribute('aria-expanded', String(active));
        }

        edit.hidden = false;
        openPassword.hidden = false;
        passwordActions.hidden = false;

        setContactsEditing(false);
        setPasswordEditing(false);

        edit.addEventListener('click', () => {
            const opening = edit.getAttribute('aria-expanded') === 'false';

            if (!opening) {
                contacts.forEach((input) => {
                    input.value = input.defaultValue;
                });
            }

            setContactsEditing(opening);

            if (opening) {
                contacts[0]?.focus();
            }
        });

        openPassword.addEventListener('click', () => {
            setPasswordEditing(true);
            passwords[0].focus();
        });

        cancelPassword.addEventListener('click', () => {
            passwords.forEach((input) => {
                input.value = '';
                input.type = 'password';
            });

            setPasswordEditing(false);
            openPassword.focus();
        });

        form.addEventListener('submit', (event) => {
            savingPassword = event.submitter === savePassword;

            if (!savingPassword) return;

            // Проверяем поля пароля. Черновик контактов для этой кнопки не учитываем.
            const emptyPassword = passwords.find((input) => input.value === '');
            if (!emptyPassword) return;

            event.preventDefault();
            emptyPassword.required = true;
            emptyPassword.reportValidity();
            emptyPassword.required = false;
        });

        form.addEventListener('formdata', ({ formData }) => {
            if (savingPassword) {
                // WooCommerce требует контактные данные и при смене пароля.
                contacts.forEach((input) => {
                    formData.set(input.name, input.defaultValue);
                });
            } else {
                passwords.forEach((input) => {
                    formData.delete(input.name);
                });
            }

            savingPassword = false;
        });
    })();

    jQuery(function ($) {
        const fields = [
            'form.edit-account #account_last_name',
            'form.edit-account #account_first_name',
            'form.edit-account #account_email',
            'form.edit-account #account_phone'
        ].join(', ');
        const phoneField = 'form.edit-account #account_phone';
        const touched = new WeakSet();

        function phoneDigits(value) {
            const digits = value.replace(/\D/g, '');

            if (value.trim().startsWith('+380') || /^380\d{9}$/.test(digits)) {
                return digits.slice(3);
            }

            return /^0\d{9}$/.test(digits) ? digits.slice(1) : digits;
        }

        function formatPhone(input) {
            const digits = phoneDigits(input.value).slice(0, 9);

            const groups = [
                digits.slice(0, 2),
                digits.slice(2, 5),
                digits.slice(5, 7),
                digits.slice(7, 9)
            ].filter(Boolean);

            const formatted = '+380' + (groups.length ? ' ' + groups.join(' ') : '');

            if (input.value !== formatted) {
                input.value = formatted;
            }
        }

        function validateField(input) {
            const $input = $(input);
            const $row = $input.closest('.form-row');
            const $label = $row.children('label').first();
            const value = input.value.trim();

            const isPhone = input.id === 'account_phone';
            const isEmail = input.id === 'account_email';
            const digits = isPhone ? phoneDigits(value) : '';
            let message = '';

            if (!value || (isPhone && !digits)) {
                message = 'обов’язкове поле';
            } else if (
                (isPhone && digits.length !== 9) ||
                (isEmail && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value))
            ) {
                message = 'в невірному форматі';
            }

            let $error = $label.children('.anyweb-contact-error');

            if (!$error.length && message) {
                $error = $('<span>', {
                    class: 'anyweb-contact-error',
                    id: input.id + '-anyweb-error',
                    'aria-live': 'polite'
                }).appendTo($label);
            }

            $error.text(message);
            $row.toggleClass('has-contact-error', Boolean(message));
            $input.attr('aria-invalid', String(Boolean(message)));

            const errorId = input.id + '-anyweb-error';
            const descriptions = ($input.attr('aria-describedby') || '')
                .split(/\s+/)
                .filter(id => id && id !== errorId);

            if (message) descriptions.push(errorId);

            if (descriptions.length) {
                $input.attr('aria-describedby', descriptions.join(' '));
            } else {
                $input.removeAttr('aria-describedby');
            }
        }

        $(document)
            .on('focusin.anywebContact', phoneField, function () {
                if (!this.value.trim()) this.value = '+380 ';
            })
            .on('input.anywebContact', fields, function () {
                if (this.id === 'account_phone') formatPhone(this);
                if (touched.has(this)) validateField(this);
            })
            .on('focusout.anywebContact', fields, function () {
                if (this.id === 'account_phone' && !phoneDigits(this.value)) {
                    this.value = '';
                }

                touched.add(this);
                validateField(this);
            });

        $(document.body).on('checkout_error.anywebContact', function () {
            $(fields).filter(':visible').each(function () {
                touched.add(this);
                validateField(this);
            });
        });
    });

    jQuery(function ($) {
        const $form = $('form.edit-account');
        if (!$form.length) return;

        const $pass1 = $form.find('#password_1');
        const $pass2 = $form.find('#password_2');
        const $submit = $form.find('button[type="submit"], [name="save_account_details"]');

        if (!$pass1.length || !$pass2.length) return;

        // Создаём контейнер для сообщения под вторым полем
        const $matchNotice = $('<span class="password-match-status" style="font-size: 16px;"></span>');
        const $parent = $pass2.closest('.woocommerce-form-row, .form-row, div');
        const $label = $parent.find('.label-password_2').append($matchNotice);

        function checkPasswordsMatch() {
            const val1 = $pass1.val();
            const val2 = $pass2.val();

            if (!val1 && !val2) {
                $matchNotice.text('');
                $submit.prop('disabled', false);
                return true;
            }

            if (val2.length > 0 && val1 !== val2) {
                $matchNotice.text('паролі не співпадають').css('color', '#FF4D4D');
                $submit.prop('disabled', true);
                return false;
            } else if (val1 === val2 && val1.length > 0) {
                $matchNotice.text('');
                $submit.prop('disabled', false);
                return true;
            }

            $matchNotice.text('');
            return false;
        }
        
        $pass2.on('input keyup change', checkPasswordsMatch);
    });

</script>
