/* ==========================================================================
   Product add-to-cart
   ========================================================================== */

jQuery(function ($) {

    function makeNotif(type, text) {
        var notifBar = $('.notifBar');
        var seperator = '<span class="notifBar__seperator"></span>';
        var icon = '';
        switch (type) {
            case 'success':
                icon = `<svg xmlns="http://www.w3.org/2000/svg" width="32" height="33" viewBox="0 0 32 33" fill="none"><path d="M10.332 16.4179L14.1054 20.1912L21.6654 12.6445" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>`;
                break;
            case 'success-message':
                icon = `<svg xmlns="http://www.w3.org/2000/svg" width="32" height="33" viewBox="0 0 32 33" fill="none"><path d="M10.332 16.6561L14.1054 20.4295L21.6654 12.8828" stroke="#3EB580" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>`;
                break;
            case 'error':
                icon = `<svg xmlns="http://www.w3.org/2000/svg" width="46" height="46" viewBox="0 0 46 46" fill="none"><path d="M19.2266 26.7891L26.769 19.2466" stroke="#F04055" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M26.769 26.7886L19.2266 19.2461" stroke="#F04055" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>`;
                break;
            case 'warning':
                icon = `<svg xmlns="http://www.w3.org/2000/svg" width="32" height="33" viewBox="0 0 32 33" fill="none"><path d="M16 10.8027V17.4694" stroke="#DB921A" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M15.9922 22.4707H16.0042" stroke="#DB921A" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>`;
                break;
            case 'info':
                icon = `<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M23.0376 11.0742C23.559 6.63639 20.3441 2.63184 15.8985 2.1815L10.9026 1.67539C6.67817 1.24745 2.85531 4.19435 2.19395 8.38858L1.40943 13.3638C0.691602 17.9161 3.95853 22.132 8.54591 22.5732L13.7426 23.073C18.0753 23.4897 21.946 20.366 22.4539 16.0431L23.0376 11.0742Z" fill="url(#paint0_linear_924_11596)"/><path d="M23.0376 11.0742C23.559 6.63639 20.3441 2.63184 15.8985 2.1815L10.9026 1.67539C6.67817 1.24745 2.85531 4.19435 2.19395 8.38858L1.40943 13.3638C0.691602 17.9161 3.95853 22.132 8.54591 22.5732L13.7426 23.073C18.0753 23.4897 21.946 20.366 22.4539 16.0431L23.0376 11.0742Z" fill="black" fill-opacity="0.14"/><path d="M19.8152 10.543C20.2446 6.39146 17.2022 2.68801 13.0463 2.30333L10.4641 2.06432C6.47094 1.69471 2.89352 4.53173 2.34369 8.50409L1.64366 13.5615C1.05895 17.7859 4.10965 21.647 8.35468 22.0554L11.1111 22.3205C15.2133 22.7151 18.8654 19.7259 19.2894 15.6266L19.8152 10.543Z" fill="url(#paint1_linear_924_11596)" stroke="url(#paint2_linear_924_11596)"/><path d="M6.238 12.6596C6.24193 12.6325 6.24193 12.6325 6.238 12.6596C6.3169 12.6332 6.39187 12.6339 6.46685 12.6346L6.46292 12.6618C6.79708 12.7736 6.98665 13.0201 6.95272 13.4276C6.81057 15.2751 8.28857 16.6483 10.014 16.311C11.4068 16.0249 12.4886 14.9475 12.8545 13.4556C12.9556 13.1031 13.1948 12.8334 13.5525 12.7824C13.8603 12.7309 14.1327 12.9237 14.2355 13.251C14.2526 13.3055 14.2198 13.3596 14.2908 13.3874C14.283 13.4417 14.2712 13.5232 14.2633 13.5775C14.2555 13.6318 14.2476 13.6861 14.2398 13.7404C14.2398 13.7404 14.2398 13.7404 14.2148 13.7402C14.1623 13.93 14.1387 14.0929 14.0862 14.2827C13.7567 15.1769 13.2429 15.9605 12.5238 16.6063C11.6891 17.3598 10.7766 17.7863 9.76122 17.8855C9.76122 17.8855 9.76122 17.8855 9.75729 17.9127C9.70731 17.9122 9.65733 17.9118 9.60735 17.9113C9.55737 17.9108 9.53238 17.9106 9.48239 17.9101C9.35744 17.909 9.23248 17.9078 9.10753 17.9066C9.03255 17.9059 8.95758 17.9052 8.88261 17.9045C8.71552 17.8486 8.51167 17.8739 8.3196 17.8177C7.86048 17.7047 7.43814 17.5104 7.07756 17.2351C6.35248 16.7118 5.87981 16.0005 5.6385 15.0738C5.52248 14.6649 5.46037 14.2293 5.50216 13.7675C5.50608 13.7403 5.51001 13.7132 5.51001 13.7132C5.51787 13.6589 5.52965 13.5774 5.53751 13.5231C5.54536 13.4688 5.55715 13.3874 5.565 13.3331C5.67783 12.8991 5.90919 12.6838 6.238 12.6596Z" fill="white"/><path d="M8.99787 9.15096C9.16427 8.17373 8.53631 7.32503 7.6195 7.26208C6.6527 7.19867 5.73122 8.03289 5.55696 9.06442C5.4077 10.0962 5.99353 10.8901 6.91035 10.9531C7.90213 11.0167 8.81969 10.2096 8.99787 9.15096Z" fill="white"/><path d="M13.8579 11.018C14.7943 10.9452 15.6198 10.0829 15.7112 9.10495C15.8065 8.09987 15.0036 7.24953 14.0882 7.34973C13.1479 7.44969 12.3474 8.31223 12.256 9.29016C12.1567 10.3224 12.8714 11.0903 13.8579 11.018Z" fill="white"/><defs><linearGradient id="paint0_linear_924_11596" x1="21.9964" y1="2.28966" x2="8.49723" y2="25.5526" gradientUnits="userSpaceOnUse"><stop stop-color="#F4243C"/><stop offset="0.831735" stop-color="#E21931"/><stop offset="1" stop-color="#D11127"/></linearGradient><linearGradient id="paint1_linear_924_11596" x1="19.1204" y1="1.77665" x2="4.44966" y2="23.6292" gradientUnits="userSpaceOnUse"><stop stop-color="#F4243C"/><stop offset="0.831735" stop-color="#EF2139"/><stop offset="1" stop-color="#D11127"/></linearGradient><linearGradient id="paint2_linear_924_11596" x1="19.2202" y1="-1.69344" x2="11.4532" y2="7.93377" gradientUnits="userSpaceOnUse"><stop stop-color="white" stop-opacity="0.4"/><stop offset="1" stop-color="white" stop-opacity="0"/></linearGradient></defs></svg>`;
                break;
            default:
                icon = `<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M23.0376 11.0742C23.559 6.63639 20.3441 2.63184 15.8985 2.1815L10.9026 1.67539C6.67817 1.24745 2.85531 4.19435 2.19395 8.38858L1.40943 13.3638C0.691602 17.9161 3.95853 22.132 8.54591 22.5732L13.7426 23.073C18.0753 23.4897 21.946 20.366 22.4539 16.0431L23.0376 11.0742Z" fill="url(#paint0_linear_924_11596)"/><path d="M23.0376 11.0742C23.559 6.63639 20.3441 2.63184 15.8985 2.1815L10.9026 1.67539C6.67817 1.24745 2.85531 4.19435 2.19395 8.38858L1.40943 13.3638C0.691602 17.9161 3.95853 22.132 8.54591 22.5732L13.7426 23.073C18.0753 23.4897 21.946 20.366 22.4539 16.0431L23.0376 11.0742Z" fill="black" fill-opacity="0.14"/><path d="M19.8152 10.543C20.2446 6.39146 17.2022 2.68801 13.0463 2.30333L10.4641 2.06432C6.47094 1.69471 2.89352 4.53173 2.34369 8.50409L1.64366 13.5615C1.05895 17.7859 4.10965 21.647 8.35468 22.0554L11.1111 22.3205C15.2133 22.7151 18.8654 19.7259 19.2894 15.6266L19.8152 10.543Z" fill="url(#paint1_linear_924_11596)" stroke="url(#paint2_linear_924_11596)"/><path d="M6.238 12.6596C6.24193 12.6325 6.24193 12.6325 6.238 12.6596C6.3169 12.6332 6.39187 12.6339 6.46685 12.6346L6.46292 12.6618C6.79708 12.7736 6.98665 13.0201 6.95272 13.4276C6.81057 15.2751 8.28857 16.6483 10.014 16.311C11.4068 16.0249 12.4886 14.9475 12.8545 13.4556C12.9556 13.1031 13.1948 12.8334 13.5525 12.7824C13.8603 12.7309 14.1327 12.9237 14.2355 13.251C14.2526 13.3055 14.2198 13.3596 14.2908 13.3874C14.283 13.4417 14.2712 13.5232 14.2633 13.5775C14.2555 13.6318 14.2476 13.6861 14.2398 13.7404C14.2398 13.7404 14.2398 13.7404 14.2148 13.7402C14.1623 13.93 14.1387 14.0929 14.0862 14.2827C13.7567 15.1769 13.2429 15.9605 12.5238 16.6063C11.6891 17.3598 10.7766 17.7863 9.76122 17.8855C9.76122 17.8855 9.76122 17.8855 9.75729 17.9127C9.70731 17.9122 9.65733 17.9118 9.60735 17.9113C9.55737 17.9108 9.53238 17.9106 9.48239 17.9101C9.35744 17.909 9.23248 17.9078 9.10753 17.9066C9.03255 17.9059 8.95758 17.9052 8.88261 17.9045C8.71552 17.8486 8.51167 17.8739 8.3196 17.8177C7.86048 17.7047 7.43814 17.5104 7.07756 17.2351C6.35248 16.7118 5.87981 16.0005 5.6385 15.0738C5.52248 14.6649 5.46037 14.2293 5.50216 13.7675C5.50608 13.7403 5.51001 13.7132 5.51001 13.7132C5.51787 13.6589 5.52965 13.5774 5.53751 13.5231C5.54536 13.4688 5.55715 13.3874 5.565 13.3331C5.67783 12.8991 5.90919 12.6838 6.238 12.6596Z" fill="white"/><path d="M8.99787 9.15096C9.16427 8.17373 8.53631 7.32503 7.6195 7.26208C6.6527 7.19867 5.73122 8.03289 5.55696 9.06442C5.4077 10.0962 5.99353 10.8901 6.91035 10.9531C7.90213 11.0167 8.81969 10.2096 8.99787 9.15096Z" fill="white"/><path d="M13.8579 11.018C14.7943 10.9452 15.6198 10.0829 15.7112 9.10495C15.8065 8.09987 15.0036 7.24953 14.0882 7.34973C13.1479 7.44969 12.3474 8.31223 12.256 9.29016C12.1567 10.3224 12.8714 11.0903 13.8579 11.018Z" fill="white"/><defs><linearGradient id="paint0_linear_924_11596" x1="21.9964" y1="2.28966" x2="8.49723" y2="25.5526" gradientUnits="userSpaceOnUse"><stop stop-color="#F4243C"/><stop offset="0.831735" stop-color="#E21931"/><stop offset="1" stop-color="#D11127"/></linearGradient><linearGradient id="paint1_linear_924_11596" x1="19.1204" y1="1.77665" x2="4.44966" y2="23.6292" gradientUnits="userSpaceOnUse"><stop stop-color="#F4243C"/><stop offset="0.831735" stop-color="#EF2139"/><stop offset="1" stop-color="#D11127"/></linearGradient><linearGradient id="paint2_linear_924_11596" x1="19.2202" y1="-1.69344" x2="11.4532" y2="7.93377" gradientUnits="userSpaceOnUse"><stop stop-color="white" stop-opacity="0.4"/><stop offset="1" stop-color="white" stop-opacity="0"/></linearGradient></defs></svg>`;
                break;
        }
        notifBar.html(icon + seperator + text);
        notifBar.addClass(type);
        notifBar.addClass('active');
        setTimeout(function () {
            notifBar.removeClass('active');
            notifBar.removeClass(type);
        }, 6000);
    }
    $('.notifBar').click(function () {
        $(this).removeClass('active');
        setTimeout(function () {
            $(this).removeClass('error');
            $(this).removeClass('success');
            $(this).removeClass('success-message');
            $(this).removeClass('warning');
            $(this).removeClass('info');
        }, 600);
    });


    var inst_product_added_to_cart_notif = $('[data-remodal-id=product-added-to-cart-notif]').remodal();


    var single_add_to_cart_lock = false;
    $('body').on('click', '.single_add_to_cart_button', function (e) {
        e.preventDefault();

        if (single_add_to_cart_lock === false) {
            if ($(this).hasClass('product-main-content__buy-content-sold-out-add-to-cart--external')) {
                makeNotif('success', 'در حال انتقال به صفحه محصول ...');

                setTimeout(function () {
                    const url = $('.single_add_to_cart_button').data('purl');
                    window.open(url, '_blank');
                }, 1000);

                return;
            }

            single_add_to_cart_lock = true;
            var $button = $(this);
            var $form = $button.closest('form.cart');

            // If no form found, try other common form selectors
            if ($form.length === 0) {
                $form = $('form.cart, form.variations_form').first();
            }

            var productID = $('input[name="product_id"]').val() || $button.val();
            var productQty = $('input[name="quantity"]').val() || 1;

            // Collect variation data for variable products
            var variationID = $('input[name="variation_id"]').val() || '';
            var variation = {};

            $('form.variations_form .variations select').each(function () {
                var attribute = $(this).attr('name');
                var value = $(this).val();
                if (value) {
                    variation[attribute] = value;
                }
            });

            var groupedProducts = {};

            if ($('.product-single--grouped-list').length > 0) {
                $('.product-single--grouped-list .product-single--grouped-list--item').each(function () {
                    if ($(this).find('.quantity input.qty').length > 0 && $(this).find('.quantity input.qty').val() > 0) {
                        var groupedProductID = $(this).find('.product-single--grouped-list--item--label').data('id');
                        var groupedProductQty = $(this).find('.quantity input.qty').val();
                        groupedProducts[groupedProductID] = groupedProductQty;
                    }
                });
            }

            // Serialize all form data to capture extra fields from plugins
            var formData = {};
            if ($form.length > 0) {
                var serializedData = $form.serializeArray();
                $.each(serializedData, function (i, field) {
                    // Skip fields we're already handling explicitly
                    if (field.name !== 'product_id' &&
                        field.name !== 'quantity' &&
                        field.name !== 'variation_id' &&
                        field.name !== 'add-to-cart' &&
                        !field.name.startsWith('attribute_')) {

                        // Handle multiple values for same field name (checkboxes, multi-selects)
                        if (formData[field.name]) {
                            if (!Array.isArray(formData[field.name])) {
                                formData[field.name] = [formData[field.name]];
                            }
                            formData[field.name].push(field.value);
                        } else {
                            formData[field.name] = field.value;
                        }
                    }
                });
            }

            var data = {
                action: 'ishop_woocommerce_add_to_cart',
                product_id: productID,
                quantity: productQty,
                variation_id: variationID,
                variation: variation,
                groupedProducts: groupedProducts,
                cart_item_data: formData,
                nonce: wc_add_to_cart_params.nonce
            };

            var addtocart_loading_animation = `
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="xMidYMid" width="53" height="16" style="shape-rendering: auto; display: block; background: transparent;" xmlns:xlink="http://www.w3.org/1999/xlink">
    			<g style="transform: scale(2.5) translate(-28%, -28%);">
    				<circle fill="#ffffff" r="10" cy="50" cx="84">
    					<animate begin="0s" keySplines="0 0.5 0.5 1" values="9;0" keyTimes="0;1" calcMode="spline" dur="0.3731343283582089s" repeatCount="indefinite" attributeName="r"></animate>
    					<animate begin="0s" values="#ffffff;#ffffff;#ffffff;#ffffff;#ffffff" keyTimes="0;0.25;0.5;0.75;1" calcMode="discrete" dur="1.4925373134328357s" repeatCount="indefinite" attributeName="fill"></animate>
    				</circle>
    				<circle fill="#ffffff" r="10" cy="50" cx="16">
    					<animate begin="0s" keySplines="0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1" values="0;0;9;9;9" keyTimes="0;0.25;0.5;0.75;1" calcMode="spline" dur="1.4925373134328357s" repeatCount="indefinite" attributeName="r"></animate>
    					<animate begin="0s" keySplines="0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1" values="16;16;16;50;84" keyTimes="0;0.25;0.5;0.75;1" calcMode="spline" dur="1.4925373134328357s" repeatCount="indefinite" attributeName="cx"></animate>
    				</circle>
    				<circle fill="#ffffff" r="10" cy="50" cx="50">
    					<animate begin="-0.3731343283582089s" keySplines="0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1" values="0;0;9;9;9" keyTimes="0;0.25;0.5;0.75;1" calcMode="spline" dur="1.4925373134328357s" repeatCount="indefinite" attributeName="r"></animate>
    					<animate begin="-0.3731343283582089s" keySplines="0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1" values="16;16;16;50;84" keyTimes="0;0.25;0.5;0.75;1" calcMode="spline" dur="1.4925373134328357s" repeatCount="indefinite" attributeName="cx"></animate>
    				</circle>
    				<circle fill="#ffffff" r="10" cy="50" cx="84">
    					<animate begin="-0.7462686567164178s" keySplines="0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1" values="0;0;9;9;9" keyTimes="0;0.25;0.5;0.75;1" calcMode="spline" dur="1.4925373134328357s" repeatCount="indefinite" attributeName="r"></animate>
    					<animate begin="-0.7462686567164178s" keySplines="0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1" values="16;16;16;50;84" keyTimes="0;0.25;0.5;0.75;1" calcMode="spline" dur="1.4925373134328357s" repeatCount="indefinite" attributeName="cx"></animate>
    				</circle>
    				<circle fill="#ffffff" r="10" cy="50" cx="16">
    					<animate begin="-1.1194029850746268s" keySplines="0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1" values="0;0;9;9;9" keyTimes="0;0.25;0.5;0.75;1" calcMode="spline" dur="1.4925373134328357s" repeatCount="indefinite" attributeName="r"></animate>
    					<animate begin="-1.1194029850746268s" keySplines="0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1" values="16;16;16;50;84" keyTimes="0;0.25;0.5;0.75;1" calcMode="spline" dur="1.4925373134328357s" repeatCount="indefinite" attributeName="cx"></animate>
    				</circle>
    				<g></g>
    			</g>
    		</svg>
            `;

            $('.single_add_to_cart_button').append(addtocart_loading_animation);

            // Trigger the AJAX request
            $.post(wc_add_to_cart_params.ajax_url, data, function (response) {
                if (!response.success) {
                    makeNotif('error', 'خطا در افزودن به سبد خرید');
                    single_add_to_cart_lock = false;

                    $button.html(function (index, currentContent) {
                        return currentContent.replace(addtocart_loading_animation, "");
                    });
                } else {
                    inst_product_added_to_cart_notif.open();
                    setTimeout(function () {
                        inst_product_added_to_cart_notif.close();
                    }, 3500);
                    single_add_to_cart_lock = false;
                    $button.html(function (index, currentContent) {
                        return currentContent.replace(addtocart_loading_animation, "");
                    });
                    window.ishopApplyCartResponse(response.data, $button, 'added_to_cart');
                }
            });
        }
    });

});

jQuery(document).ready(function ($) {
    $(document).on('change', '.variations_form .color-swatch-input, .variations_form .size-swatch-input, .variations_form .image-swatch-input', function () {
        var $this = $(this);
        var value = $this.val();
        var $container = $this.closest('[class^="variation-"]');
        var $hiddenSelect = $container.find('select');

        $hiddenSelect.val(value).trigger('change');
    });

    $(document).on('woocommerce_update_variation_values', '.variations_form', function () {
        var $form = $(this);

        $form.find('.color-swatch-input, .size-swatch-input, .image-swatch-input').each(function () {
            var $radio = $(this);
            var value = $radio.val();
            var $container = $radio.closest('[class^="variation-"]');
            var $hiddenSelect = $container.find('select');
            var $label = $radio.next('label');

            var $matchingOption = $hiddenSelect.find('option').filter(function () {
                return $(this).val() === value;
            });

            var isAvailable = $matchingOption.length > 0 &&
                !$matchingOption.is(':disabled') &&
                !$matchingOption.hasClass('disabled') &&
                $matchingOption.css('display') !== 'none';

            if (!isAvailable) {
                $radio.prop('disabled', true);
                $label.addClass('swatch-disabled');

                if ($radio.is(':checked')) {
                    $radio.prop('checked', false);
                }
            } else {
                $radio.prop('disabled', false);
                $label.removeClass('swatch-disabled');
            }
        });
    });

    setTimeout(function () {
        $('.variations_form').trigger('woocommerce_update_variation_values');
    }, 100);
});


/* ==========================================================================
   Single-product and Elementor lifecycle
   ========================================================================== */

(function ($, window, document) {
    'use strict';

    function elementsIncludingRoot(scope, selector) {
        var elements = [];
        var root = scope && scope.nodeType ? scope : document;

        if (root !== document && root.matches && root.matches(selector)) {
            elements.push(root);
        }

        if (root.querySelectorAll) {
            elements = elements.concat(Array.prototype.slice.call(root.querySelectorAll(selector)));
        }

        return elements;
    }

    function initGallery(scope) {
        if (
            !$.fn ||
            typeof $.fn.wc_product_gallery !== 'function' ||
            typeof window.wc_single_product_params === 'undefined'
        ) {
            return;
        }

        elementsIncludingRoot(scope, '.woocommerce-product-gallery').forEach(function (gallery) {
            var $gallery = $(gallery);
            if (
                $gallery.data('product_gallery') ||
                gallery.dataset.ishopGalleryInitializing === '1' ||
                gallery.dataset.ishopGalleryInitialized === '1'
            ) {
                return;
            }

            gallery.dataset.ishopGalleryInitializing = '1';
            try {
                $gallery.wc_product_gallery(window.wc_single_product_params);
                gallery.dataset.ishopGalleryInitialized = '1';
            } finally {
                delete gallery.dataset.ishopGalleryInitializing;
            }
        });
    }

    function getActiveThumbnailIndex(thumbnailList) {
        var activeThumbnail = thumbnailList.querySelector('img.flex-active');
        var activeSlide = activeThumbnail ? activeThumbnail.closest('li') : null;

        if (!activeSlide) {
            return 0;
        }

        return Array.prototype.indexOf.call(thumbnailList.children, activeSlide);
    }

    function createThumbnailNavigationIcon(direction) {
        var namespace = 'http://www.w3.org/2000/svg';
        var svg = document.createElementNS(namespace, 'svg');
        var path = document.createElementNS(namespace, 'path');

        svg.setAttribute('viewBox', '0 0 20 20');
        svg.setAttribute('width', '20');
        svg.setAttribute('height', '20');
        svg.setAttribute('fill', 'none');
        svg.setAttribute('aria-hidden', 'true');
        svg.setAttribute('focusable', 'false');

        path.setAttribute('d', direction === 'previous' ? 'M12.5 4.5L7 10l5.5 5.5' : 'M7.5 4.5L13 10l-5.5 5.5');
        path.setAttribute('stroke', 'currentColor');
        path.setAttribute('stroke-width', '1.8');
        path.setAttribute('stroke-linecap', 'round');
        path.setAttribute('stroke-linejoin', 'round');
        svg.appendChild(path);

        return svg;
    }

    function syncThumbnailCarousel(gallery, immediate) {
        var swiper = gallery.ishopThumbnailSwiper;
        var thumbnailList = gallery.querySelector('.ishop-product-gallery-thumbs__list');

        if (!swiper || !thumbnailList) {
            return;
        }

        var activeIndex = getActiveThumbnailIndex(thumbnailList);
        var slidesPerView = Math.max(1, Math.floor(Number(swiper.params.slidesPerView) || 5));
        var maximumStartIndex = Math.max(0, thumbnailList.children.length - slidesPerView);
        var centeredStartIndex = Math.max(0, activeIndex - Math.floor(slidesPerView / 2));
        var targetStartIndex = Math.min(maximumStartIndex, centeredStartIndex);

        if (swiper.activeIndex !== targetStartIndex) {
            swiper.slideTo(targetStartIndex, immediate ? 0 : undefined);
        }
    }

    function refreshThumbnailCarousel(gallery) {
        var swiper = gallery.ishopThumbnailSwiper;
        var thumbnailList = gallery.querySelector('.ishop-product-gallery-thumbs__list');

        if (!swiper || !thumbnailList) {
            return;
        }

        Array.prototype.forEach.call(thumbnailList.children, function (thumbnail) {
            thumbnail.classList.add('swiper-slide');
        });

        swiper.update();
        syncThumbnailCarousel(gallery, true);
    }

    function initThumbnailCarousel(gallery) {
        if (gallery.ishopThumbnailSwiper) {
            refreshThumbnailCarousel(gallery);
            return;
        }

        var thumbnailList = gallery.querySelector('ol.flex-control-thumbs');
        if (!thumbnailList || thumbnailList.children.length < 2) {
            return;
        }

        var carousel = document.createElement('div');
        var viewport = document.createElement('div');
        var previousButton = document.createElement('button');
        var nextButton = document.createElement('button');
        var isRtl = document.documentElement.getAttribute('dir') === 'rtl';
        var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        carousel.className = 'ishop-product-gallery-thumbs';
        carousel.setAttribute('dir', isRtl ? 'rtl' : 'ltr');

        viewport.className = 'ishop-product-gallery-thumbs__viewport swiper-container';
        thumbnailList.classList.add('ishop-product-gallery-thumbs__list', 'swiper-wrapper');
        Array.prototype.forEach.call(thumbnailList.children, function (thumbnail) {
            thumbnail.classList.add('swiper-slide');
        });

        previousButton.type = 'button';
        previousButton.className = 'ishop-product-gallery-thumbs__button ishop-product-gallery-thumbs__button--previous';
        previousButton.setAttribute('aria-label', 'تصویر قبلی');
        previousButton.appendChild(createThumbnailNavigationIcon('previous'));

        nextButton.type = 'button';
        nextButton.className = 'ishop-product-gallery-thumbs__button ishop-product-gallery-thumbs__button--next';
        nextButton.setAttribute('aria-label', 'تصویر بعدی');
        nextButton.appendChild(createThumbnailNavigationIcon('next'));

        gallery.insertBefore(carousel, thumbnailList);
        carousel.appendChild(previousButton);
        carousel.appendChild(viewport);
        carousel.appendChild(nextButton);
        viewport.appendChild(thumbnailList);

        try {
            gallery.ishopThumbnailSwiper = new window.Swiper(viewport, {
                slidesPerView: 5,
                spaceBetween: 10,
                speed: reduceMotion ? 0 : 250,
                loop: false,
                watchOverflow: true,
                watchSlidesProgress: true,
                keyboard: {
                    enabled: true,
                    onlyInViewport: true
                },
                navigation: {
                    nextEl: nextButton,
                    prevEl: previousButton
                },
                on: {
                    init: function () {
                        carousel.classList.toggle('is-locked', Boolean(this.isLocked));
                    },
                    lock: function () {
                        carousel.classList.add('is-locked');
                    },
                    unlock: function () {
                        carousel.classList.remove('is-locked');
                    }
                }
            });
        } catch (error) {
            gallery.insertBefore(thumbnailList, carousel);
            carousel.remove();
            thumbnailList.classList.remove('ishop-product-gallery-thumbs__list', 'swiper-wrapper');
            Array.prototype.forEach.call(thumbnailList.children, function (thumbnail) {
                thumbnail.classList.remove('swiper-slide');
            });
            return;
        }

        gallery.dataset.ishopThumbnailCarouselInitialized = '1';

        if (typeof window.MutationObserver === 'function') {
            gallery.ishopThumbnailObserver = new window.MutationObserver(function (mutations) {
                var slidesChanged = false;
                var activeThumbnailChanged = false;

                mutations.forEach(function (mutation) {
                    if (mutation.type === 'childList') {
                        slidesChanged = true;
                    } else if (mutation.target && mutation.target.tagName === 'IMG') {
                        activeThumbnailChanged = true;
                    }
                });

                if (slidesChanged) {
                    refreshThumbnailCarousel(gallery);
                } else if (activeThumbnailChanged) {
                    syncThumbnailCarousel(gallery, false);
                }
            });

            gallery.ishopThumbnailObserver.observe(thumbnailList, {
                attributes: true,
                attributeFilter: ['class'],
                childList: true,
                subtree: true
            });
        }

        syncThumbnailCarousel(gallery, true);
    }

    function initThumbnailCarousels(scope) {
        if (typeof window.Swiper !== 'function') {
            return;
        }

        elementsIncludingRoot(scope, '.ishop-product-gallery--thumbs-carousel').forEach(function (gallery) {
            initThumbnailCarousel(gallery);
        });
    }

    function initVariationForms(scope) {
        if (!$.fn || typeof $.fn.wc_variation_form !== 'function') {
            return;
        }

        elementsIncludingRoot(scope, 'form.variations_form').forEach(function (form) {
            var $form = $(form);
            if (
                $form.data('wc_variation_form') ||
                form.dataset.ishopVariationInitializing === '1' ||
                form.dataset.ishopVariationInitialized === '1'
            ) {
                return;
            }

            form.dataset.ishopVariationInitializing = '1';
            try {
                $form.wc_variation_form();
                form.dataset.ishopVariationInitialized = '1';
                $form.find('.variations select').first().trigger('change');
            } finally {
                delete form.dataset.ishopVariationInitializing;
            }
        });
    }

    function initFancybox(scope) {
        if (!window.Fancybox || typeof window.Fancybox.bind !== 'function') {
            return;
        }

        if (window.__ishopSingleProductFancyboxBound) {
            return;
        }

        try {
            window.Fancybox.bind('.lightbox-image', { groupAll: true });
            window.__ishopSingleProductFancyboxBound = true;
        } catch (error) {
            // The global theme binding still covers the initial frontend render.
        }
    }

    function initProductSliders(scope) {
        if (typeof window.Swiper !== 'function') {
            return;
        }

        elementsIncludingRoot(scope, '[data-ishop-product-slider]').forEach(function (sliderRoot) {
            if (sliderRoot.ishopProductSwiper) {
                return;
            }

            var container = sliderRoot.querySelector('.swiper-container');
            if (!container) {
                return;
            }

            var configuredSlides = parseFloat(sliderRoot.getAttribute('data-ishop-slides-per-view'));
            var slidesPerView = Number.isFinite(configuredSlides) ? configuredSlides : 4;
            var slideCount = container.querySelectorAll('.swiper-slide').length;
            var nextButton = sliderRoot.querySelector('.swiper-next-latest-products');
            var previousButton = sliderRoot.querySelector('.swiper-prev-latest-products');
            var config = {
                slidesPerView: slidesPerView,
                spaceBetween: 1,
                loop: slideCount > 1,
                autoplay: {
                    delay: 4000,
                    disableOnInteraction: true
                },
                speed: 500,
                breakpoints: {
                    1500: { slidesPerView: slidesPerView, spaceBetween: 1 },
                    1200: { slidesPerView: 3.5, spaceBetween: 1 },
                    992: { slidesPerView: 2.8, spaceBetween: 1 },
                    768: { slidesPerView: 2.2, spaceBetween: 1 },
                    576: { slidesPerView: 2, spaceBetween: 1 },
                    500: { slidesPerView: 2, spaceBetween: 1 },
                    300: { slidesPerView: 2, spaceBetween: 1 }
                }
            };

            if (nextButton && previousButton) {
                config.navigation = {
                    nextEl: nextButton,
                    prevEl: previousButton
                };
            }

            sliderRoot.ishopProductSwiper = new window.Swiper(container, config);
        });
    }

    function initSaleTimers(scope) {
        if (typeof window.iShopInitSaleTimers === 'function') {
            window.iShopInitSaleTimers(scope);
        }
    }

    function initProductTabs(scope) {
        elementsIncludingRoot(scope, '.single-product-content-sections_title-fixed').forEach(function (navigation) {
            if (navigation.dataset.ishopTabsInitialized === '1') {
                return;
            }

            var root = navigation.closest('[data-ishop-product-section], [data-ishop-product-root], .elementor-widget-container');
            root = root || document;

            var sliderContent = navigation.querySelector('.slider-content');
            var sliderItems = sliderContent
                ? Array.prototype.slice.call(sliderContent.children)
                : [];
            var sections = Array.prototype.slice.call(root.querySelectorAll('.woocommerce-product-section'));
            var nextButton = navigation.querySelector('.next-btn');
            var previousButton = navigation.querySelector('.prev-btn');

            if (!sliderContent || !sliderItems.length || !sections.length) {
                return;
            }

            navigation.dataset.ishopTabsInitialized = '1';
            var currentIndex = 0;
            var scrolling = false;
            var scrollTimer = null;

            function adjustment() {
                var frame = sliderContent.parentElement;
                if (!frame || !sliderItems[0]) {
                    return 0;
                }
                return Math.floor(Math.abs(frame.clientHeight - (sliderItems.length * sliderItems[0].offsetHeight)) / 2);
            }

            function update(index) {
                if (!sliderItems[index]) {
                    return;
                }

                var itemHeight = sliderItems[0].offsetHeight || 50;
                sliderItems.forEach(function (item, itemIndex) {
                    item.classList.toggle('active', itemIndex === index);
                });
                sliderContent.style.transition = 'transform 0.5s ease';
                sliderContent.style.transform = 'translateY(' + ((-index * itemHeight) + adjustment()) + 'px)';
            }

            function scrollToSection(index) {
                if (scrolling || !sections[index]) {
                    return;
                }

                scrolling = true;
                sections[index].scrollIntoView({ behavior: 'smooth', block: 'start' });
                window.setTimeout(function () {
                    scrolling = false;
                }, 600);
            }

            function findVisibleSection() {
                if (scrolling) {
                    return;
                }

                var bestIndex = currentIndex;
                var bestVisibility = 0;
                sections.forEach(function (section, index) {
                    var rect = section.getBoundingClientRect();
                    var visibleHeight = Math.min(rect.bottom, window.innerHeight) - Math.max(rect.top, 0);
                    var visibility = rect.height > 0 ? visibleHeight / rect.height : 0;
                    if (visibility > bestVisibility) {
                        bestVisibility = visibility;
                        bestIndex = index;
                    }
                });

                if (bestIndex !== currentIndex) {
                    currentIndex = bestIndex;
                    update(currentIndex);
                }
            }

            if (nextButton) {
                nextButton.addEventListener('click', function () {
                    if (currentIndex < sections.length - 1) {
                        currentIndex += 1;
                        update(currentIndex);
                        scrollToSection(currentIndex);
                    }
                });
            }

            if (previousButton) {
                previousButton.addEventListener('click', function () {
                    if (currentIndex > 0) {
                        currentIndex -= 1;
                        update(currentIndex);
                        scrollToSection(currentIndex);
                    }
                });
            }

            window.addEventListener('scroll', function () {
                window.clearTimeout(scrollTimer);
                scrollTimer = window.setTimeout(findVisibleSection, 100);
            }, { passive: true });

            update(currentIndex);
        });
    }

    function init(scope) {
        var root = scope && scope.nodeType ? scope : document;
        initGallery(root);
        initThumbnailCarousels(root);
        initVariationForms(root);
        initProductTabs(root);
        initProductSliders(root);
        initSaleTimers(root);
        initFancybox(root);
    }

    $(function () {
        init(document);
    });

    $(window).on('elementor/frontend/init', function () {
        if (!window.elementorFrontend || !window.elementorFrontend.hooks) {
            return;
        }

        window.elementorFrontend.hooks.addAction('frontend/element_ready/global', function ($scope) {
            init($scope && $scope[0] ? $scope[0] : document);
        });
    });

    $(document.body).on(
        'wc_fragments_loaded found_variation reset_data woocommerce_variation_has_changed',
        function (event) {
            var eventRoot = event && event.target ? event.target : document;
            var productRoot = eventRoot.closest ? eventRoot.closest('.product') : null;

            init(eventRoot);

            if (productRoot) {
                initThumbnailCarousels(productRoot);
                window.setTimeout(function () {
                    elementsIncludingRoot(productRoot, '.ishop-product-gallery--thumbs-carousel').forEach(function (gallery) {
                        syncThumbnailCarousel(gallery, false);
                    });
                }, 30);
            }
        }
    );

    $(document.body).on(
        'woocommerce_gallery_reset_slide_position',
        '.ishop-product-gallery--thumbs-carousel',
        function () {
            var gallery = this;
            window.setTimeout(function () {
                syncThumbnailCarousel(gallery, false);
            }, 30);
        }
    );

    document.addEventListener('ishop:single-product:init', function (event) {
        init(event.detail && event.detail.scope ? event.detail.scope : document);
    });

    window.addEventListener('load', function () {
        init(document);
    });

    window.iShopSingleProduct = {
        init: init
    };
})(jQuery, window, document);


/* ==========================================================================
   Global interface and sliders
   ========================================================================== */

(function ($) {

  $(function () {
    $('a').click(function (event) {
      let scrollOffset = 0;

      if ($(this).is('a[href^="#"]') && $(this).attr('href').length >= 2) {
        $('html, body').animate({
          scrollTop: $($.attr(this, 'href')).offset().top() + scrollOffset
        }, 1000);
        return false;
      }
    });
    tabInit();
    // socials-footer
    $('.site-footer__socials ul li').hover(function () {
      $(this).find('a').addClass('active');
      $(this).siblings().find('a').removeClass('active');
    });
    if (screen.width <= 992) {
      $('.site-footer__socials ul li').find('a').removeClass('active');
      $('.site-footer__socials ul li').hover(function () {
        $(this).find('a').removeClass('active');
      });

    }

    // menu-responsive
    // $('body').on('click', function () {
    //   $('.mega-menu-site-responsive').removeClass('active');
    //   $(this).removeClass('overflow-none');
    // });

    $('header i.icon-list-s , .ishop-elementor-resposivemenu, .mobile-header-top-menu').on('click', function (e) {
      e.stopPropagation();
      $('.mega-menu-site-responsive').toggleClass('active');
      $('.mask-shadow').toggleClass('active');
      $('body').toggleClass('overflow-none');
    });

    // $('.mega-menu-site-responsive').on('click', function (e) {
    //   e.preventDefault();
    //   e.stopPropagation();
    //   $(this).parent().toggleClass('active');
    //   $(this).siblings('ul').slideToggle(500);
    // });

    // $('.mega-menu-site-responsive__header').on('click', function (e) {
    //   e.stopPropagation();
    // });

    // $('#res-menu-body').on('click', function (e) {
    //   e.stopPropagation();
    // });

    $('.mega-menu-site-responsive__header .close, .mobile-side-menu-head-close').on('click', function () {
      $('.mega-menu-site-responsive').toggleClass('active');
      $('.mask-shadow').toggleClass('active');
      $('body').toggleClass('overflow-none');
    });

    // $('.mask-shadow').on('click', function () {
    //   $('.mega-menu-site-responsive').toggleClass('active');
    //   $(this).toggleClass('active');
    // });
    // $('.mega-menu-site-responsive__body .has-children').on('click', function (e) {
    //   e.preventDefault();
    //   $(this).toggleClass('active').find('ul').slideToggle();

    // });

    //end-menu-responsive

    new Swiper('.site-footer__latests-inset .swiper-container', {
      slidesPerView: 1,
      spaceBetween: 0,
      effect: 'fade',
      fadeEffect: {
        crossFade: true
      },
      navigation: {
        nextEl: '.site-footer__top-lates-nav .swiper-next',
        prevEl: '.site-footer__top-lates-nav .swiper-prev',
      },

    });

    var footerTitleSwiperElement = document.querySelector('.footerTitleSwiper');

    if (footerTitleSwiperElement) {
      var aaaa = new Swiper(footerTitleSwiperElement, {
        slidesPerView: 1,
        slidesPerGroup: 1,
        spaceBetween: 0,
        effect: 'fade',
        fadeEffect: {
          crossFade: true
        },
        navigation: {
          nextEl: '.site-footer__top-lates-nav .swiper-next',
          prevEl: '.site-footer__top-lates-nav .swiper-prev',
        },
      });

      aaaa.update();
    }

    // go-top
    $('.site-footer__go-top').click(function (event) {
      let scrollOffset = 0;
      if ($(this).attr('href').length >= 1) {

        $('html, body').animate({
          scrollTop: $($.attr(this, 'href')).offset().top + scrollOffset,
        }, 1000);
        return false;
      }

    });
    $(window).on('scroll', function (e) {
      if ($(window).scrollTop() > 400) {
        $('.site-footer__go-top').addClass('active');
      } else {

        $('.site-footer__go-top').removeClass('active');
      }

    });

    // products-buy
    $('body').on('click', '.agent__map svg', function (e) {
      if (screen.width >= 992) {
        $('.agent__agent-info').addClass('active');
        var target = e.target;
        $(target).addClass('white-back');
        $(target).parents('g').siblings().find('path').removeClass('white-back');
        var offsettop = $(target).offset().top;
        var offsetleft = $(target).offset().left;
        $('.agent__agent-info').css({
          "top": parseInt(offsettop - 50) + "px",
          "left": parseInt(offsetleft + 70) + "px",

        });
        $('.agent__map-city span').html($(target).attr('data-name'));
      } else {
        $('.agent__agent-info').addClass('active');
        var target = e.target;
        $(target).addClass('white-back');
        $(target).parents('g').siblings().find('path').removeClass('white-back');
        $('.agent__map-city span').html($(target).attr('data-name'));
      }


    });

    // scroll-single-blog
    if ($('.scroll-pain').length) {
      window.onscroll = function () {
        myFunction()
      };

      function myFunction() {
        var winScroll = document.body.scrollTop || document.documentElement.scrollTop;
        var height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
        var scrolled = (winScroll / height) * 100;
        document.getElementById("myBar").style.width = scrolled + "%";
      }
    }

    // faq-single-blog
    $('.single-blog__faq ul li > span').on('click', function () {
      $(this).parents('li').find('.single-blog__faq-slide-items').slideToggle();
      $(this).parents('li').toggleClass('active');
      $(this).parents('li').siblings().find('.single-blog__faq-slide-items').slideUp();
      $(this).parents('li').siblings().removeClass('active');

    });
    if ($('.single-blog__faq ul li')) {
      $('.single-blog__faq ul li').first().addClass('active').slideDown();
      $('.single-blog__faq ul li').first().find('.single-blog__faq-slide-items').slideDown();
    }

    // -----faq-service
    $('.single-blog__faq--service ul li').on('click', function () {
      $(this).find('.single-blog__faq-slide-items--service').slideDown();
      $(this).addClass('active');
      $(this).siblings().find('.single-blog__faq-slide-items--service').slideUp();
      $(this).siblings().removeClass('active');

    });
    if ($('.single-blog__faq--service ul li')) {
      $('.single-blog__faq--service ul li').first().removeClass('active').slideDown();
      $('.single-blog__faq--service ul li').last().addClass('active').slideDown();
      $('.single-blog__faq--service ul li').first().find('.single-blog__faq-slide-items--service').slideUp();
      $('.single-blog__faq--service ul li').last().find('.single-blog__faq-slide-items--service').slideDown();
    }
    // side-titles
    $('.single-blog__article-content a').on('click', function () {
      $('.single-blog__article-content a').removeClass('active');
      $(this).addClass('active');
    });
    // copy-to-clipboard
    $('.single-blog__copy-text').on('click', function () {
      copyToClipboard('.single-blog__page-link')
    });

    function copyToClipboard(element) {
      var $temp = $("<input>");
      $("body").append($temp);
      $temp.val($(element).text()).select();
      document.execCommand("copy");
      $temp.remove();
    }

    // our-team
    new Swiper('.about-us__our-teams .swiper-container', {
      slidesPerView: 5,
      spaceBetween: 28,
      breakpoints: {
        1500: {
          slidesPerView: 5,
          spaceBetween: 28,
        },
        1400: {
          slidesPerView: 4.9,
          spaceBetween: 15,
        },
        1300: {
          slidesPerView: 4.5,
          spaceBetween: 15,
        },
        1200: {
          slidesPerView: 4.2,
          spaceBetween: 15,
        },

        992: {
          slidesPerView: 3.6,
          spaceBetween: 15,
        },

        768: {
          slidesPerView: 3.2,
          spaceBetween: 5,
        },
        576: {
          slidesPerView: 2.5,
          spaceBetween: 5,
        },
        500: {
          slidesPerView: 2.2,
          spaceBetween: 5,

        },
        400: {
          slidesPerView: 2.1,
          spaceBetween: 5,

        },
        300: {
          slidesPerView: 1.2,
        }
      }

    });
    // about-awards
    new Swiper('.about-us__awards .swiper-container', {
      slidesPerView: 6,
      spaceBetween: 22,
      breakpoints: {
        1500: {
          slidesPerView: 5,
          spaceBetween: 28,
        },
        1400: {
          slidesPerView: 4.9,
          spaceBetween: 15,
        },
        1300: {
          slidesPerView: 4.5,
          spaceBetween: 15,
        },
        1200: {
          slidesPerView: 4.2,
          spaceBetween: 15,
        },

        992: {
          slidesPerView: 3.6,
          spaceBetween: 15,
        },

        768: {
          slidesPerView: 3.2,
          spaceBetween: 10,
        },
        576: {
          slidesPerView: 2.1,
          spaceBetween: 10,
        },
        500: {
          slidesPerView: 1.7,
          spaceBetween: 10,

        },
        400: {
          slidesPerView: 1.7,
          spaceBetween: 10,

        },
        300: {
          slidesPerView: 1.2,
        }
      }

    });

    // comments-blog
    new Swiper('.blog__latest-comments-content .swiper-container', {
      slidesPerView: 3,
      direction: 'vertical',
      spaceBetween: 25,
      autoplay: true,

    });

    // single-product__pro-color-render
    var MODELS = [
      { faname: "آبی فیروزه ای", id: "1", color: "blue" },
      { faname: "قرمز", id: "2", color: "red" },
      { faname: "نارنجی", id: "3", color: "orange" },
    ];


    // end-single-product__pro-color-render
    // single-product-titles
    $('.single-product__content-titles ul li a').on('click', function () {
      $(this).parent().siblings('li').removeClass('active');
      $(this).parent().addClass('active');
    });
    if ($('.single-product__content-titles').length) {
      var offsettop = $('.single-product__content-titles').offset().top;

    }

    $(window).on('scroll', function () {
      var scrolltop = $(window).scrollTop();
      if (scrolltop >= offsettop) {
        $('.single-product__content-titles').addClass('fix-title-content');
      } else {
        $('.single-product__content-titles').removeClass('fix-title-content');
      }
    })
    //end- single-product-titles

    // search-archive
    $('.archive-content__content-title form .icon-search').on('click', function () {
      $(this).parents('.archive-content__content-title').addClass('active');

    });
    $('.archive-content__content-title form .icon-close').on('click', function () {
      $(this).parents('.archive-content__content-title').removeClass('active');
    });

    // password-panel
    $('.input-panel__input--pass input').on('keyup', function () {
      let $this = $(this);
      let length = $this.val();
      if (length != '') {
        $(this).parent('.input-panel__input--pass').addClass('eye');
      } else {
        $(this).parent('.input-panel__input--pass').removeClass('eye');
      }
    });

    if ($('.input-panel__input--pass').length) {
      $('.input-panel__input--pass i').on('click', function () {
        $(this).parent('.input-panel__input--pass').find('input').toggleClass('hide');
        $(this).toggleClass('line');
      });
    }
    // end-password-panel

    // accordion-legal-information

    $('.panel__legal-information-content .input-panel ').on('click', function (e) {
      e.stopPropagation();
    });

    $('.panel__legal-information').on('click', function () {

      $(this).toggleClass('active');

    });

    // end-accordion-legal-information

    // end-accordion-faq

    $('.notfound__content form button').on('click', function (e) {
      e.preventDefault();
      $(this).parents('.notfound__content form').addClass('active');
    })

    if ($('.notfound__left svg').length) {
      $('.notfound__left svg').addClass('load');
    }

    // 404-notfound
    // var i = 8;
    // if ($('.notfound').length) {
    //     setInterval(gohome, 1000);
    // }
    //
    // function gohome() {
    //     i--;
    //     if (i < 0) {
    //         window.location.href = '/';
    //         i = 0;
    //     }
    //
    //     $('.notfound__left-svg em').text(i);
    //
    // }

    // add-count-cart

    $('.plus').on('click', function () {
      var val = parseInt($(this).parent().find('input').val()) + 1;
      $(this).parent().find('input').val(val);
    });

    $('.min').on('click', function () {
      var val = parseInt($(this).parent().find('input').val()) - 1;
      if (val > 0)
        $(this).parent().find('input').val(val);
    });

    // login-inputs
    $(".inputs").keyup(function () {
      if (this.value.length == this.maxLength) {
        $(this).next('.inputs').focus();
      }
    });

    // tabs-in-single-product
    $('.single-product__tab-ttl').on('click', function () {
      $('.single-product__tab-title-responsive').slideToggle();
    });

    $('.single-product__tab-title-responsive li a').on('click', function (e) {
      e.preventDefault();
      let title = $(this).html();
      $('.single-product__tab-ttl').html(title);
      $('.single-product__tab-title-responsive').slideUp();
    });
    // circle-single-product
    if (document.getElementById('shape')) {
      var shape = document.getElementById('shape');
      setTimeout(function () {
        shape.setAttribute('stroke-dashoffset', -200 + 'px');
      }, 0);
    }


    /**
     * ticker typing
     * @param {int} [typeSpeed] - Speed of typing.
     * @param {int} [delay] - delay in typing.
     */
    $.fn.tickerTyping = function () {
      var typeSpeed = 30,
        delay = 2000,
        $this = $(this),
        $children = $this.children(),
        texts = $children.map(function () {
          return $(this).text();
        }).get();
      var i = 0,
        s = 0;
      var step = function () {
        var $current = $children.eq(i),
          $a = $current.find('a:first');
        $children.hide();
        $current.show();
        $a.text(texts[i].substr(0, s));
        if (s == texts[i].length) {
          s = 0;
          if (i == $children.length - 1) {
            i = 0;
          } else {
            i++;
          }
          setTimeout(step, delay);
        } else {
          setTimeout(step, typeSpeed);
        }
        s++;
      };
      step();
    };

    /**
     * generate tab
     * @param {string} [tabIndex] - The tabIndex is value of data-tabindex in parent tab.
     */
    function tabInit(tabIndex) {
      if (typeof tabIndex === "undefined" || tabIndex === null) {
        $('[data-tabindex]').each(function () {
          let ele = $(this),
            dataTabindex = ele.attr('data-tabindex'),
            hasTrueTab = false;
          ele.find(' .tab-content [data-tabc][data-parent="' + dataTabindex + '"]').hide();
          ele.find(' .tab-title  [data-tab][data-parent="' + dataTabindex + '"]').each(function () {
            let i;
            if ($(this).hasClass('active')) {
              i = $(this).attr('data-tab');
              ele.find('.tab-content [data-tabc="' + i + '"][data-parent="' + dataTabindex + '"]').addClass('active').show();
              hasTrueTab = true;
            }
            if (hasTrueTab !== true) {
              ele.find('.tab-content [data-tabc="' + i + '"][data-parent="' + dataTabindex + '"]:first-of-type').show();
              ele.find('.tab-title [data-tab="' + i + '"][data-parent="' + dataTabindex + '"]:first-of-type').addClass('active');
            }
          });
          ele.find(' .tab-title [data-tab][data-parent="' + dataTabindex + '"]').click(function () {
            if (!$(this).hasClass('active')) {
              let t = $(this).attr('data-tab'),
                oldActiveTab = ele.find(' .tab-title  [data-tab][data-parent="' + dataTabindex + '"].active').attr('data-tab');
              ele.find(' .tab-title  [data-tab=' + oldActiveTab + '][data-parent="' + dataTabindex + '"]').removeClass('active');
              ele.find(' .tab-content  [data-tabc=' + oldActiveTab + '][data-parent="' + dataTabindex + '"]').removeClass('active').hide();
              $(this).addClass('active');
              ele.find(' .tab-content  [data-tabc="' + t + '"][data-parent="' + dataTabindex + '"]').show();
            }
          });
        });
      } else {
        let dataTabindex = tabIndex;
        tabIndex = '[data-tabindex=' + tabIndex + ']';
        $(tabIndex).find(' .tab-content [data-tabc][data-parent="' + dataTabindex + '"]').hide();
        $(tabIndex).find(' .tab-title [data-tab][data-parent="' + dataTabindex + '"]').each(function () {
          var i;
          if ($(this).hasClass('active')) {
            i = $(this).attr('data-tab');
            $(tabIndex).find(' .tab-content  [data-tabc="' + i + '"][data-parent="' + dataTabindex + '"]').addClass('active').show();
          }
        });
        $(tabIndex).find(' .tab-title  [data-tab][data-parent="' + dataTabindex + '"]').click(function () {
          if (!$(this).hasClass('active')) {
            let t = $(this).attr('data-tab'),
              oldActiveTab = $(tabIndex).find(' .tab-title  [data-tab][data-parent="' + dataTabindex + '"].active').attr('data-tab');
            $(tabIndex).find(' .tab-title  [data-tab=' + oldActiveTab + '][data-parent="' + dataTabindex + '"]').removeClass('active');
            $(tabIndex).find(' .tab-content  [data-tabc=' + oldActiveTab + '][data-parent="' + dataTabindex + '"]').removeClass('active').hide();
            $(this).addClass('active');
            $(tabIndex).find(' .tab-content  [data-tabc="' + t + '"][data-parent="' + dataTabindex + '"]').show();
          }
        });
      }
      $('body').on('click', '[data-tabindex-current]', function () {
        let dataTabindex = $(this).attr('data-tabindex-current'),
          ele = $('[data-tabindex="' + dataTabindex + '"]'),
          tabCurrent = $(this).attr('data-tab-current');
        ele.find('.tab-title  [data-tab][data-parent="' + dataTabindex + '"]').removeClass('active');
        ele.find('.tab-content  [data-tabc][data-parent="' + dataTabindex + '"]').hide();
        ele.find('.tab-title  [data-tab="' + tabCurrent + '"][data-parent="' + dataTabindex + '"]').addClass('active');
        ele.find('.tab-content  [data-tabc="' + tabCurrent + '"][data-parent="' + dataTabindex + '"]').fadeIn();
      });
    }

    function numberWithCommas(x) {
      return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    }

    /**
     *  block loader
     */
    function blockLoader(status, element, title) {
      let loaderDom;
      if (typeof status === "undefined" || status === null) {
        status = 'show';
      }
      if (typeof element === "undefined" || element === null) {
        element = 'body';
      }
      if (typeof title === "undefined" || title === null) {
        title = 'در حال بارگذاری ...';
      }
      loaderDom = '<div class="loader-overly"><div class="loader"><div class="spinner"><div></div><div></div><div></div><div></div></div>' + title + '</div>';
      let elementName = element;
      if (typeof element == 'string') {
        element = $(element);
      }
      if (status == 'show') {
        element.append(loaderDom);
        element.find('.loader-overly').show();
        if (elementName == 'body') {
          element.addClass('loader-locked');
          element.find('.loader-overly').addClass('loader-overly_fixed');
        }
      } else {
        element.find('.loader-overly').hide();
        element.find('.loader-overly').remove();
        if (elementName == 'body') {
          element.removeClass('loader-locked');
        }
      }
    }

    $.fn.extend({
      donetyping: function (callback, timeout) {
        timeout = timeout || 1e3; // 1 second default timeout
        var timeoutReference,
          doneTyping = function (el) {
            if (!timeoutReference) return;
            timeoutReference = null;
            callback.call(el);
          };
        return this.each(function (i, el) {
          var $el = $(el);
          // Chrome Fix (Use keyup over keypress to detect backspace)
          // thank you @palerdot
          $el.is(':input') && $el.on('keyup keypress paste', function (e) {
            // This catches the backspace button in chrome, but also prevents
            // the event from triggering too preemptively. Without this line,
            // using tab/shift+tab will make the focused element fire the callback.
            if (e.type == 'keyup' && e.keyCode != 8) return;

            // Check if timeout has been set. If it has, "reset" the clock and
            // start over again.
            if (timeoutReference) clearTimeout(timeoutReference);
            timeoutReference = setTimeout(function () {
              // if we made it here, our timeout has elapsed. Fire the
              // callback
              doneTyping(el);
            }, timeout);
          }).on('blur', function () {
            // If we can, fire the event since we're leaving the field
            doneTyping(el);
          });
        });
      }
    });

    /* serialize object */
    $.fn.serializeObject = function () {
      "use strict";
      var a = {}, b = function (b, c) {
        var d = a[c.name];
        "undefined" != typeof d && d !== null ? $.isArray(d) ? d.push(c.value) : a[c.name] = [d, c.value] : a[c.name] = c.value
      };
      return $.each(this.serializeArray(), b), a
    };
    /*
    Replace all SVG images with inline SVG */
    jQuery('img.svg').each(function () {
      var $img = jQuery(this);
      var imgID = $img.attr('id');
      var imgClass = $img.attr('class');
      var imgURL = $img.attr('src');

      jQuery.get(imgURL, function (data) {
        // Get the SVG tag, ignore the rest
        var $svg = jQuery(data).find('svg');

        // Add replaced image's ID to the new SVG
        if (typeof imgID !== 'undefined') {
          $svg = $svg.attr('id', imgID);
        }
        // Add replaced image's classes to the new SVG
        if (typeof imgClass !== 'undefined') {
          $svg = $svg.attr('class', imgClass + ' replaced-svg');
        }

        // Remove any invalid XML tags as per http://validator.w3.org
        $svg = $svg.removeAttr('xmlns:a');

        // Replace image with new SVG
        $img.replaceWith($svg);

      }, 'xml');

    });

    // map
    function google_maps() {
      let divs = document.querySelectorAll(".google-map");
      let i = 0;
      if (divs.length) {
        Object.entries(divs).map((object) => {
          i++;
          let lat = parseFloat(object[1].getAttribute('data-lat'));
          let long = parseFloat(object[1].getAttribute('data-long'));
          let myLatLng = { lat: lat, lng: long };
          let data_id = 'googlemap' + i;
          object[1].setAttribute("id", data_id);
          let mapProp = {
            center: new google.maps.LatLng(lat, long),
            zoom: 18,
          };

          let map = new google.maps.Map(document.getElementById(data_id), mapProp);
          let marker = new google.maps.Marker({
            position: myLatLng,
            map: map,
            draggable: true,
            animation: google.maps.Animation.DROP,
          });

          function toggleBounce() {
            if (marker.getAnimation() !== null) {
              marker.setAnimation(null);
            } else {
              marker.setAnimation(google.maps.Animation.BOUNCE);
            }
          }

        });
      }
    }

    const ROOT_CLASS_NAME = "digit-flipper";

    class DigitFlipper {
      constructor(element, options = {
        number: 9,
        iterationCount: 9
      }) {

        // First, some parameter sanitizing:
        if (options.number > 9 || options.number < 0) return;

        this.options = Object.assign({}, options);

        if (!this.options.number) this.options.number = 9;
        if (!this.options.iterationCount) this.options.iterationCount = 9;

        // Adjusting the number of iterations,
        // in case our numbers end up in the negatives:
        if (this.options.number - this.options.iterationCount < 0) {
          this.options.iterationCount = this.options.number;
        }

        this.element = element;
        this.digitClassName = `${ROOT_CLASS_NAME}__digit`;
        this.topClassName = `${this.digitClassName}-top`;
        this.bottomClassName = `${this.digitClassName}-bottom`;
        this.flipTopClass = `${this.digitClassName}--flip-top`;
        this.flipBottomClass = `${this.digitClassName}--flip-bottom`;
        this.flipDoneClass = `${this.digitClassName}--flip-done`;
        this.DOMNodes = [];
        this.flipDuration = parseFloat(
          (window.getComputedStyle(document.documentElement).getPropertyValue("--flip-duration") || "1s").replace("s", ""));

        this._init();

        return this;
      }

      _init() {
        this._populateDOM();
      }

      // creates DOM elements for each digit and all of its "iterations"
      _populateDOM() {
        let i = this.options.number - this.options.iterationCount;
        for (i; i <= this.options.number; i++) {
          const digit = document.createElement("span"),
            digitTop = document.createElement("span"),
            digitBottom = document.createElement("span"),
            digitText = document.createTextNode(i);

          digit.className = this.digitClassName;
          digitTop.className = this.topClassName;
          digitBottom.className = this.bottomClassName;

          digitTop.appendChild(digitText);
          digitBottom.appendChild(digitText.cloneNode());
          digit.appendChild(digitTop);
          digit.appendChild(digitBottom);

          this.DOMNodes.push(digit);
          this.element.insertAdjacentElement("afterbegin", digit);
        }
      }

      // runs the animtion sequence for the digit
      flip() {
        this.DOMNodes.forEach((node, index) => {
          const nextNode = this.DOMNodes[index + 1];
          let delay = this.flipDuration * index * 1000;

          // The flipBottomClass turns the bottom half
          // down from it's inital state of 90deg

          // The flipTopClass turns the top half
          // down from it's inital state of 0deg

          const t1 = setTimeout(() => {
            node.classList.add(this.flipBottomClass);
            clearTimeout(t1);
            const t2 = setTimeout(() => {
              if (nextNode) node.classList.add(this.flipTopClass);
              clearTimeout(t2);
              const t3 = setTimeout(() => {
                node.style.zIndex = index + 1;
                clearTimeout(t3);
              }, this.flipDuration);
            }, this.flipDuration);
          }, delay);
        });
      }
    }

    class FlipCounter {
      constructor(element, value) {
        if (typeof value !== "number") return;

        this.element = element;
        this.targetNumber = value;
        this.targetDigits = [];
        this.numDigits = this.targetNumber.toString().length;
        this.DOMNodes = [];
        this.flipperInstances = [];

        // separate the digits of the value arg
        for (let i = 0; i < this.numDigits; i++) {
          this.targetDigits.push(this.targetNumber.toString()[i]);
        }

        this.populateDOM();
        this.populateInstanceArray();
      }

      // creates wrapper elements for each digit
      populateDOM() {
        this.element.innerHTML = "";

        let i = 0;
        for (i; i < this.numDigits; i++) {
          const container = document.createElement("span");
          container.className = ROOT_CLASS_NAME;

          this.element.appendChild(container);
          this.DOMNodes.push(container);
        }
      }

      // instantiate a DigitFlipper object for each digit
      populateInstanceArray() {
        this.DOMNodes.forEach((digit, index) => {
          this.flipperInstances.push(
            new DigitFlipper(digit, {
              number: this.targetDigits[index],
              iterationCount: 4
            }));


        });
      }

      // runs the animation, with a 200ms stagger
      play() {
        this.flipperInstances.forEach((instance, index) => {
          let delay = index * 200;
          setTimeout(() => instance.flip(), delay);
        });
      }
    }

    // awards-swiper
    var awards_swiper = new Swiper('.contact-us__awards .swiper-container', {
      slidesPerView: 5.2,
      spaceBetween: 30,
      breakpoints: {
        1500: {
          slidesPerView: 5.2,
          spaceBetween: 30,
        },
        1400: {
          slidesPerView: 3.7,
          spaceBetween: 15,
        },
        1300: {
          slidesPerView: 3.5,
          spaceBetween: 15,
        },
        1200: {
          slidesPerView: 3.2,
          spaceBetween: 15,
        },

        768: {
          slidesPerView: 3.2,
          spaceBetween: 5,
        },
        576: {
          slidesPerView: 2,
          spaceBetween: 5,
        },
        500: {
          slidesPerView: 1.5,
          spaceBetween: 5,

        },
        300: {
          slidesPerView: 1.1,
        }
      }
    });


    var swiper = new Swiper(".collection-Swiper", {
      autoplay: {
        delay: 3000,
        disableOnInteraction: false,
      },
      grabCursor: true,
      centeredSlides: true,
      slidesPerView: "auto",
    });

    /**
    * AJAX search suggestion sliders and recent-search history
    **/
    const searchHistoryStorageKey = 'storedSearchQueries';
    const searchHistoryLimit = 10;

    function normalizeSearchQuery(query) {
      return $.trim(String(query || '')).replace(/\s+/g, ' ');
    }

    function getStoredQueries() {
      try {
        var storedQueries = JSON.parse(localStorage.getItem(searchHistoryStorageKey) || '[]');

        if (!Array.isArray(storedQueries)) {
          return [];
        }

        var normalizedQueries = [];
        var normalizedKeys = [];

        storedQueries.forEach(function (query) {
          var normalizedQuery = normalizeSearchQuery(query);
          var normalizedKey = normalizedQuery.toLocaleLowerCase();

          if (normalizedQuery && normalizedKeys.indexOf(normalizedKey) === -1) {
            normalizedQueries.push(normalizedQuery);
            normalizedKeys.push(normalizedKey);
          }
        });

        return normalizedQueries.slice(-searchHistoryLimit);
      } catch (error) {
        return [];
      }
    }

    function getSearchResultUrl($container, query) {
      var formAction = $container.closest('form').attr('action');
      var siteUrl = formAction || $('#site_url').first().val() || window.location.origin;

      try {
        var searchUrl = new URL(siteUrl, window.location.origin);
        searchUrl.searchParams.set('post_type', 'product');
        searchUrl.searchParams.set('s', query);
        return searchUrl.toString();
      } catch (error) {
        return siteUrl + '?post_type=product&s=' + encodeURIComponent(query);
      }
    }

    function initSearchSuggestionSliders(scope) {
      var sliderSelector = '.ajaxSearchSuggestion, .mobileAjaxSearchSuggestion, .ishopSearchHistorySuggestion';
      var root = scope && scope.nodeType ? scope : document;
      var $root = $(root);
      var $sliders = $root.find(sliderSelector);

      if ($root.is(sliderSelector)) {
        $sliders = $sliders.add($root);
      }

      $sliders.each(function () {
        if (this.swiper) {
          this.swiper.update();
          return;
        }

        new Swiper(this, {
          slidesPerView: 'auto',
          spaceBetween: 12,
          allowTouchMove: true,
          observeParents: true,
          observer: true
        });
      });
    }

    function renderSearchHistory() {
      var searchedQueries = getStoredQueries().slice().reverse();

      $('.ajax-search__suggestion-recent, .mobile-ajax-search__suggestion-recent').each(function () {
        var $container = $(this);
        var isMobileHistory = $container.hasClass('mobile-ajax-search__suggestion-recent');
        var titleClass = isMobileHistory ? 'mobile-ajax-search__suggestion-title' : 'ajax-search__suggestion-title';

        $container.empty().append(
          $('<div>', {
            class: titleClass,
            text: 'آخرین جستجوهای شما'
          })
        );

        if (!searchedQueries.length) {
          $container.append($('<div>', {
            class: 'ishop-search-history-empty',
            text: 'موردی وجود ندارد'
          }));
          return;
        }

        var $slider = $('<div>', {
          class: 'ishopSearchHistorySuggestion swiper-container'
        });
        var $wrapper = $('<div>', {
          class: 'swiper-wrapper'
        });

        searchedQueries.forEach(function (query) {
          var $link = $('<a>', {
            href: getSearchResultUrl($container, query),
            text: query
          });

          $wrapper.append($('<div>', {
            class: 'swiper-slide'
          }).append($link));
        });

        $slider.append($wrapper);
        $container.append($slider);
        initSearchSuggestionSliders($slider.get(0));
      });
    }

    function saveSearchQuery(query) {
      var normalizedQuery = normalizeSearchQuery(query);

      if (!normalizedQuery) {
        return;
      }

      var storedQueries = getStoredQueries();
      var normalizedKey = normalizedQuery.toLocaleLowerCase();

      storedQueries = storedQueries.filter(function (storedQuery) {
        return storedQuery.toLocaleLowerCase() !== normalizedKey;
      });
      storedQueries.push(normalizedQuery);
      storedQueries = storedQueries.slice(-searchHistoryLimit);

      try {
        localStorage.setItem(searchHistoryStorageKey, JSON.stringify(storedQueries));
      } catch (error) {
        return;
      }

      renderSearchHistory();
    }

    function getSearchQueryForAction(actionElement) {
      return normalizeSearchQuery(
        $(actionElement).closest('form').find('input[name="s"]').first().val()
      );
    }

    initSearchSuggestionSliders(document);

    var currentSearchQuery = $('input[name="searched-query"]').first().val();
    if (normalizeSearchQuery(currentSearchQuery)) {
      saveSearchQuery(currentSearchQuery);
    } else {
      renderSearchHistory();
    }

    $(document).on('submit.ishopSearchHistory', '.header-search, .ishop-elementor-search, .ishop-elementor-search form, .mobile-header-bottom-search-form', function () {
      saveSearchQuery($(this).find('input[name="s"]').first().val());
    });

    $(document).on('click.ishopSearchHistory', '.ajax-search__result-all a, .mobile-ajax-search__result-all a, .ajax-search__result-items > a, .mobile-ajax-search__result-items > a', function () {
      saveSearchQuery(getSearchQueryForAction(this));
    });

    $(document).on('click.ishopSearchHistory', '.ishopSearchHistorySuggestion a', function () {
      saveSearchQuery($(this).text());
    });

    /**
    * ajax search
    */
    const desktopSearchInputSelector = '.header-search input[name=s], .ishop-elementor-search input[name=s]';

    $(document).on('focus.ishopAjaxSearch', desktopSearchInputSelector, function () {
      var $form = $(this).closest('form');
      var $overlay = $form.prev('.ajax-search-overlay');
      var $wrapper = $form.find('.search-form__ajax-search-wrapper');

      setTimeout(() => {
        $form.css("background-color", "#fff");
        $overlay.fadeIn();
        $wrapper.fadeIn();
      }, 150);
    });

    $(document).on('click.ishopAjaxSearch', '.ajax-search-overlay', function () {
      var $overlay = $(this);
      var $form = $overlay.next('form.header-search, form.ishop-elementor-search');
      var $wrapper = $form.find('.search-form__ajax-search-wrapper');

      setTimeout(() => {
        $form.css("background-color", "#f3f5f8");
        $overlay.fadeOut();
        $wrapper.fadeOut();
      }, 150);
    });

    $(document).on('input.ishopAjaxSearch', desktopSearchInputSelector, function () {
      var $input = $(this);
      var $form = $input.closest('form');
      var $suggestion = $form.find('.ajax-search__suggestion');
      var $result = $form.find('.ajax-search__result');
      var $resultItems = $form.find('.ajax-search__result-items');
      var query = $input.val();

      $form.find('.ajax-search__result-all a').attr('href', getSearchResultUrl($form, query));

      if (query.length > 2) {
        $.ajax({
          url: $('#ajax_url').val(),
          type: 'post',
          data: {
            action: 'ajax_search',
            query: query,
          },
          success: function (data) {
            $resultItems.html(data);
            $suggestion.hide();
            $result.show();
          },
          error: function () {
            $suggestion.hide();
            $result.show();
          }
        });
      } else {
        $suggestion.show();
        $result.hide();
      }
    });

  });


  /**
   * home offer carousel
   */
  const offersSlider = new Swiper('.offerSlider', {
    slidesPerView: 1,
    autoplay: true,
    loop: true,
    direction: "vertical",
  });

  const offersSlider_mobile = new Swiper('.offerSlider-mobile', {
    slidesPerView: 2,
    autoplay: true,
    loop: true,
    breakpoints: {
      1500: {
        slidesPerView: 2,
        spaceBetween: 30,
      },
      1200: {
        slidesPerView: 2,
        spaceBetween: 15,
      },
      768: {
        slidesPerView: 2,
        spaceBetween: 10,
      },
      300: {
        slidesPerView: 1,
      }
    }
  });


  /**
   * archive offer slider
   **/
  const archiveOffersSlider = new Swiper('.archiveOfferSlider', {
    slidesPerView: 1,
    autoplay: true,
    loop: true,
  });

})(jQuery);


/* ==========================================================================
   Storefront interactions
   ========================================================================== */

jQuery(document).ready(function ($) {

    function englishNumbersConvert(num) {
        var persian = ["۰", "۱", "۲", "۳", "۴", "۵", "۶", "۷", "۸", "۹"]
        var english = ["0", "1", "2", "3", "4", "5", "6", "7", "8", "9"]
        for (var i = 0; i < 10; i++) {
            var regex = new RegExp(persian[i], 'g');
            num = num.toString().replace(regex, english[i]);
        }
        return num;
    }

    (function ($) {
        $(document).ready(function () {
            if (document.querySelector('[data-ishop-product-root], [data-ishop-product-section]')) {
                return;
            }
            // Select elements with more robust checking
            const sliderContent = document.querySelector('.slider-content');
            const sliderItems = document.querySelectorAll('.slider-content > div');
            const sections = document.querySelectorAll('.woocommerce-product-section');
            const nextBtn = document.querySelector('.next-btn');
            const prevBtn = document.querySelector('.prev-btn');

            // Check if essential elements exist
            if (!sliderContent || !sections.length) {
                ;
                return;
            }

            let currentIndex = 0;
            let isScrolling = false;

            function calculateAdjustment(itemCount) {
                // Get container height
                const containerHeight = sliderContent.parentElement.clientHeight;

                // Get total height of all items including margins
                const itemHeight = sliderItems[0].offsetHeight;
                const totalItemsHeight = itemCount * itemHeight;

                // Calculate the difference
                const heightDifference = containerHeight - totalItemsHeight;

                // Distribute the difference to center the content
                return Math.floor(heightDifference / 2);
            }

            // Enhanced update function with more precise positioning
            function updateSliderPosition(index) {
                try {
                    if (!sliderItems[index]) {
                        return;
                    }

                    const offset = -index * (sliderItems[0].offsetHeight || 50);

                    // Add active class to current slider item
                    sliderItems.forEach((item, idx) => {
                        item.classList.toggle('active', idx === index);
                    });

                    const adjustment = Math.abs(calculateAdjustment(sliderItems.length));

                    sliderContent.style.transition = 'transform 0.5s ease';
                    sliderContent.style.transform = `translateY(${offset + adjustment}px)`;
                } catch (error) {
                }
            }

            // More precise section tracking
            function trackCurrentSection() {
                if (isScrolling) return;

                let mostVisibleSection = null;
                let maxVisibility = 0;

                sections.forEach((section, index) => {
                    const rect = section.getBoundingClientRect();
                    const windowHeight = window.innerHeight;

                    // Calculate visibility percentage
                    const visibleHeight = Math.min(rect.bottom, windowHeight) - Math.max(rect.top, 0);
                    const sectionHeight = rect.height;
                    const visibilityPercentage = (visibleHeight / sectionHeight) * 100;

                    // Find section with most visibility
                    if (visibilityPercentage > maxVisibility) {
                        maxVisibility = visibilityPercentage;
                        mostVisibleSection = index;
                    }
                });

                // Update if a new most visible section is found
                if (mostVisibleSection !== null && mostVisibleSection !== currentIndex) {
                    currentIndex = mostVisibleSection;
                    updateSliderPosition(currentIndex);
                }
            }

            // Scroll to section with prevention of multiple scrolls
            function scrollToSection(index) {
                if (isScrolling) return;

                isScrolling = true;
                try {
                    if (sections[index]) {
                        sections[index].scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });

                        // Prevent multiple scroll events
                        setTimeout(() => {
                            isScrolling = false;
                        }, 600);
                    } else {
                        isScrolling = false;
                    }
                } catch (error) {
                    isScrolling = false;
                }
            }

            // Navigation button handlers
            if (nextBtn) {
                nextBtn.addEventListener('click', () => {
                    if (currentIndex < sections.length - 1) {
                        currentIndex++;
                        updateSliderPosition(currentIndex);
                        scrollToSection(currentIndex);
                    }
                });
            }

            if (prevBtn) {
                prevBtn.addEventListener('click', () => {
                    if (currentIndex > 0) {
                        currentIndex--;
                        updateSliderPosition(currentIndex);
                        scrollToSection(currentIndex);
                    }
                });
            }

            // Scroll event handler with debounce
            let scrollTimeout;
            window.addEventListener('scroll', () => {
                clearTimeout(scrollTimeout);
                scrollTimeout = setTimeout(trackCurrentSection, 100);
            });

            // Initial setup
            updateSliderPosition(currentIndex);

            // Recommended CSS to add
            const style = document.createElement('style');
            style.textContent = `
                .slider-content > div {
                    opacity: 0.5;
                    transition: opacity 0.3s ease;
                }
                .slider-content > div.active {
                    opacity: 1;
                    font-weight: bold;
                }
            `;
            document.head.appendChild(style);
        });
    })(jQuery || window.jQuery || function (fn) { fn(document); });





    function makeNotif(type, text) {
        var notifBar = $('.notifBar');
        var seperator = '<span class="notifBar__seperator"></span>';
        var icon = '';
        switch (type) {
            case 'success':
                icon = `<svg xmlns="http://www.w3.org/2000/svg" width="32" height="33" viewBox="0 0 32 33" fill="none"><path d="M10.332 16.4179L14.1054 20.1912L21.6654 12.6445" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>`;
                break;
            case 'success-message':
                icon = `<svg xmlns="http://www.w3.org/2000/svg" width="32" height="33" viewBox="0 0 32 33" fill="none"><path d="M10.332 16.6561L14.1054 20.4295L21.6654 12.8828" stroke="#3EB580" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>`;
                break;
            case 'error':
                icon = `<svg xmlns="http://www.w3.org/2000/svg" width="46" height="46" viewBox="0 0 46 46" fill="none"><path d="M19.2266 26.7891L26.769 19.2466" stroke="#F04055" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M26.769 26.7886L19.2266 19.2461" stroke="#F04055" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>`;
                break;
            case 'warning':
                icon = `<svg xmlns="http://www.w3.org/2000/svg" width="32" height="33" viewBox="0 0 32 33" fill="none"><path d="M16 10.8027V17.4694" stroke="#DB921A" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M15.9922 22.4707H16.0042" stroke="#DB921A" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>`;
                break;
            case 'info':
                icon = `<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M23.0376 11.0742C23.559 6.63639 20.3441 2.63184 15.8985 2.1815L10.9026 1.67539C6.67817 1.24745 2.85531 4.19435 2.19395 8.38858L1.40943 13.3638C0.691602 17.9161 3.95853 22.132 8.54591 22.5732L13.7426 23.073C18.0753 23.4897 21.946 20.366 22.4539 16.0431L23.0376 11.0742Z" fill="url(#paint0_linear_924_11596)"/><path d="M23.0376 11.0742C23.559 6.63639 20.3441 2.63184 15.8985 2.1815L10.9026 1.67539C6.67817 1.24745 2.85531 4.19435 2.19395 8.38858L1.40943 13.3638C0.691602 17.9161 3.95853 22.132 8.54591 22.5732L13.7426 23.073C18.0753 23.4897 21.946 20.366 22.4539 16.0431L23.0376 11.0742Z" fill="black" fill-opacity="0.14"/><path d="M19.8152 10.543C20.2446 6.39146 17.2022 2.68801 13.0463 2.30333L10.4641 2.06432C6.47094 1.69471 2.89352 4.53173 2.34369 8.50409L1.64366 13.5615C1.05895 17.7859 4.10965 21.647 8.35468 22.0554L11.1111 22.3205C15.2133 22.7151 18.8654 19.7259 19.2894 15.6266L19.8152 10.543Z" fill="url(#paint1_linear_924_11596)" stroke="url(#paint2_linear_924_11596)"/><path d="M6.238 12.6596C6.24193 12.6325 6.24193 12.6325 6.238 12.6596C6.3169 12.6332 6.39187 12.6339 6.46685 12.6346L6.46292 12.6618C6.79708 12.7736 6.98665 13.0201 6.95272 13.4276C6.81057 15.2751 8.28857 16.6483 10.014 16.311C11.4068 16.0249 12.4886 14.9475 12.8545 13.4556C12.9556 13.1031 13.1948 12.8334 13.5525 12.7824C13.8603 12.7309 14.1327 12.9237 14.2355 13.251C14.2526 13.3055 14.2198 13.3596 14.2908 13.3874C14.283 13.4417 14.2712 13.5232 14.2633 13.5775C14.2555 13.6318 14.2476 13.6861 14.2398 13.7404C14.2398 13.7404 14.2398 13.7404 14.2148 13.7402C14.1623 13.93 14.1387 14.0929 14.0862 14.2827C13.7567 15.1769 13.2429 15.9605 12.5238 16.6063C11.6891 17.3598 10.7766 17.7863 9.76122 17.8855C9.76122 17.8855 9.76122 17.8855 9.75729 17.9127C9.70731 17.9122 9.65733 17.9118 9.60735 17.9113C9.55737 17.9108 9.53238 17.9106 9.48239 17.9101C9.35744 17.909 9.23248 17.9078 9.10753 17.9066C9.03255 17.9059 8.95758 17.9052 8.88261 17.9045C8.71552 17.8486 8.51167 17.8739 8.3196 17.8177C7.86048 17.7047 7.43814 17.5104 7.07756 17.2351C6.35248 16.7118 5.87981 16.0005 5.6385 15.0738C5.52248 14.6649 5.46037 14.2293 5.50216 13.7675C5.50608 13.7403 5.51001 13.7132 5.51001 13.7132C5.51787 13.6589 5.52965 13.5774 5.53751 13.5231C5.54536 13.4688 5.55715 13.3874 5.565 13.3331C5.67783 12.8991 5.90919 12.6838 6.238 12.6596Z" fill="white"/><path d="M8.99787 9.15096C9.16427 8.17373 8.53631 7.32503 7.6195 7.26208C6.6527 7.19867 5.73122 8.03289 5.55696 9.06442C5.4077 10.0962 5.99353 10.8901 6.91035 10.9531C7.90213 11.0167 8.81969 10.2096 8.99787 9.15096Z" fill="white"/><path d="M13.8579 11.018C14.7943 10.9452 15.6198 10.0829 15.7112 9.10495C15.8065 8.09987 15.0036 7.24953 14.0882 7.34973C13.1479 7.44969 12.3474 8.31223 12.256 9.29016C12.1567 10.3224 12.8714 11.0903 13.8579 11.018Z" fill="white"/><defs><linearGradient id="paint0_linear_924_11596" x1="21.9964" y1="2.28966" x2="8.49723" y2="25.5526" gradientUnits="userSpaceOnUse"><stop stop-color="#F4243C"/><stop offset="0.831735" stop-color="#E21931"/><stop offset="1" stop-color="#D11127"/></linearGradient><linearGradient id="paint1_linear_924_11596" x1="19.1204" y1="1.77665" x2="4.44966" y2="23.6292" gradientUnits="userSpaceOnUse"><stop stop-color="#F4243C"/><stop offset="0.831735" stop-color="#EF2139"/><stop offset="1" stop-color="#D11127"/></linearGradient><linearGradient id="paint2_linear_924_11596" x1="19.2202" y1="-1.69344" x2="11.4532" y2="7.93377" gradientUnits="userSpaceOnUse"><stop stop-color="white" stop-opacity="0.4"/><stop offset="1" stop-color="white" stop-opacity="0"/></linearGradient></defs></svg>`;
                break;
            default:
                icon = `<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M23.0376 11.0742C23.559 6.63639 20.3441 2.63184 15.8985 2.1815L10.9026 1.67539C6.67817 1.24745 2.85531 4.19435 2.19395 8.38858L1.40943 13.3638C0.691602 17.9161 3.95853 22.132 8.54591 22.5732L13.7426 23.073C18.0753 23.4897 21.946 20.366 22.4539 16.0431L23.0376 11.0742Z" fill="url(#paint0_linear_924_11596)"/><path d="M23.0376 11.0742C23.559 6.63639 20.3441 2.63184 15.8985 2.1815L10.9026 1.67539C6.67817 1.24745 2.85531 4.19435 2.19395 8.38858L1.40943 13.3638C0.691602 17.9161 3.95853 22.132 8.54591 22.5732L13.7426 23.073C18.0753 23.4897 21.946 20.366 22.4539 16.0431L23.0376 11.0742Z" fill="black" fill-opacity="0.14"/><path d="M19.8152 10.543C20.2446 6.39146 17.2022 2.68801 13.0463 2.30333L10.4641 2.06432C6.47094 1.69471 2.89352 4.53173 2.34369 8.50409L1.64366 13.5615C1.05895 17.7859 4.10965 21.647 8.35468 22.0554L11.1111 22.3205C15.2133 22.7151 18.8654 19.7259 19.2894 15.6266L19.8152 10.543Z" fill="url(#paint1_linear_924_11596)" stroke="url(#paint2_linear_924_11596)"/><path d="M6.238 12.6596C6.24193 12.6325 6.24193 12.6325 6.238 12.6596C6.3169 12.6332 6.39187 12.6339 6.46685 12.6346L6.46292 12.6618C6.79708 12.7736 6.98665 13.0201 6.95272 13.4276C6.81057 15.2751 8.28857 16.6483 10.014 16.311C11.4068 16.0249 12.4886 14.9475 12.8545 13.4556C12.9556 13.1031 13.1948 12.8334 13.5525 12.7824C13.8603 12.7309 14.1327 12.9237 14.2355 13.251C14.2526 13.3055 14.2198 13.3596 14.2908 13.3874C14.283 13.4417 14.2712 13.5232 14.2633 13.5775C14.2555 13.6318 14.2476 13.6861 14.2398 13.7404C14.2398 13.7404 14.2398 13.7404 14.2148 13.7402C14.1623 13.93 14.1387 14.0929 14.0862 14.2827C13.7567 15.1769 13.2429 15.9605 12.5238 16.6063C11.6891 17.3598 10.7766 17.7863 9.76122 17.8855C9.76122 17.8855 9.76122 17.8855 9.75729 17.9127C9.70731 17.9122 9.65733 17.9118 9.60735 17.9113C9.55737 17.9108 9.53238 17.9106 9.48239 17.9101C9.35744 17.909 9.23248 17.9078 9.10753 17.9066C9.03255 17.9059 8.95758 17.9052 8.88261 17.9045C8.71552 17.8486 8.51167 17.8739 8.3196 17.8177C7.86048 17.7047 7.43814 17.5104 7.07756 17.2351C6.35248 16.7118 5.87981 16.0005 5.6385 15.0738C5.52248 14.6649 5.46037 14.2293 5.50216 13.7675C5.50608 13.7403 5.51001 13.7132 5.51001 13.7132C5.51787 13.6589 5.52965 13.5774 5.53751 13.5231C5.54536 13.4688 5.55715 13.3874 5.565 13.3331C5.67783 12.8991 5.90919 12.6838 6.238 12.6596Z" fill="white"/><path d="M8.99787 9.15096C9.16427 8.17373 8.53631 7.32503 7.6195 7.26208C6.6527 7.19867 5.73122 8.03289 5.55696 9.06442C5.4077 10.0962 5.99353 10.8901 6.91035 10.9531C7.90213 11.0167 8.81969 10.2096 8.99787 9.15096Z" fill="white"/><path d="M13.8579 11.018C14.7943 10.9452 15.6198 10.0829 15.7112 9.10495C15.8065 8.09987 15.0036 7.24953 14.0882 7.34973C13.1479 7.44969 12.3474 8.31223 12.256 9.29016C12.1567 10.3224 12.8714 11.0903 13.8579 11.018Z" fill="white"/><defs><linearGradient id="paint0_linear_924_11596" x1="21.9964" y1="2.28966" x2="8.49723" y2="25.5526" gradientUnits="userSpaceOnUse"><stop stop-color="#F4243C"/><stop offset="0.831735" stop-color="#E21931"/><stop offset="1" stop-color="#D11127"/></linearGradient><linearGradient id="paint1_linear_924_11596" x1="19.1204" y1="1.77665" x2="4.44966" y2="23.6292" gradientUnits="userSpaceOnUse"><stop stop-color="#F4243C"/><stop offset="0.831735" stop-color="#EF2139"/><stop offset="1" stop-color="#D11127"/></linearGradient><linearGradient id="paint2_linear_924_11596" x1="19.2202" y1="-1.69344" x2="11.4532" y2="7.93377" gradientUnits="userSpaceOnUse"><stop stop-color="white" stop-opacity="0.4"/><stop offset="1" stop-color="white" stop-opacity="0"/></linearGradient></defs></svg>`;
                break;
        }
        notifBar.html(icon + seperator + text);
        notifBar.addClass(type);
        notifBar.addClass('active');
        setTimeout(function () {
            notifBar.removeClass('active');
            notifBar.removeClass(type);
        }, 6000);
    }
    $('.notifBar').click(function () {
        $(this).removeClass('active');
        setTimeout(function () {
            $(this).removeClass('error');
            $(this).removeClass('success');
            $(this).removeClass('success-message');
            $(this).removeClass('warning');
            $(this).removeClass('info');
        }, 600);
    });

    function ishopRunOfferTimer(timerElement, saleEndTime) {
        if (!timerElement) return;

        if (timerElement.ishopOfferTimerInterval) {
            clearInterval(timerElement.ishopOfferTimerInterval);
            timerElement.ishopOfferTimerInterval = null;
        }

        saleEndTime = parseInt(saleEndTime);
        timerElement.dataset.saleEndTime = saleEndTime > 0 ? saleEndTime : '';

        if (!saleEndTime || saleEndTime <= new Date().getTime()) {
            $(timerElement).hide();
            return;
        }

        const timerDisplay = timerElement.querySelector(".product-main-content__buy-offer-timer-number");

        function updateTimer() {
            const now = new Date().getTime();
            const timeLeft = saleEndTime - now;

            if (timeLeft <= 0) {
                timerDisplay.textContent = "00:00:00:00";
                clearInterval(timerElement.ishopOfferTimerInterval);
                timerElement.ishopOfferTimerInterval = null;
                return;
            }

            const days = Math.floor(timeLeft / (1000 * 60 * 60 * 24));
            const hours = Math.floor((timeLeft % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((timeLeft % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((timeLeft % (1000 * 60)) / 1000);

            timerDisplay.textContent = `${days}:${String(hours).padStart(2, "0")}:${String(minutes).padStart(2, "0")}:${String(seconds).padStart(2, "0")}`;
        }

        $(timerElement).show();
        timerElement.ishopOfferTimerInterval = setInterval(updateTimer, 1000);
        updateTimer();
    }

    function getVariationOfferTimer(form) {
        return $(form).closest('.product-main-content__buy').find('.product-main-content__buy-offer-timer')[0];
    }

    $('.product-main-content__buy-offer-timer').each(function () {
        if (this.dataset.saleEndTime) {
            ishopRunOfferTimer(this, this.dataset.saleEndTime);
        }
    });

    // Variable products: follow the selected variation's sale end time
    $(document).on('found_variation', 'form.variations_form', function (event, variation) {
        ishopRunOfferTimer(getVariationOfferTimer(this), variation ? variation.ishop_sale_end_time : '');
    });

    $(document).on('reset_data hide_variation', 'form.variations_form', function () {
        ishopRunOfferTimer(getVariationOfferTimer(this), '');
    });

    // Default variation may be resolved before the handlers above were bound
    $('form.variations_form').each(function () {
        var variationId = parseInt($(this).find('input[name="variation_id"]').val());
        var variations = $(this).data('product_variations');

        if (!variationId || !Array.isArray(variations)) return;

        var variation = variations.find(function (item) {
            return parseInt(item.variation_id) === variationId;
        });

        if (variation) {
            ishopRunOfferTimer(getVariationOfferTimer(this), variation.ishop_sale_end_time);
        }
    });

    /**
     * product description limit toggle
     */
    $('.product-introduction__toggle-button').click(function () {
        var $content = $(this).closest('.product-introduction').find('.product-introduction__content');
        if ($(this).hasClass('product-introduction__toggle-button--opened')) {
            $(this).removeClass('product-introduction__toggle-button--opened');
            $(this).children('span').html('مشاهده‌بیشتر');
            $content.removeClass('product-introduction__content--opened');
        } else {
            $(this).addClass('product-introduction__toggle-button--opened');
            $(this).children('span').html('مشاهده‌کمتر');
            $content.addClass('product-introduction__content--opened');
        }
    });

    function checkProductDescriptionLimit() {
        $('.product-introduction__content').each(function () {
            var limit = parseInt($(this).attr('data-limit-height')) || 0;
            if (!limit || !$(this).is(':visible') || $(this).hasClass('product-introduction__content--opened')) return;

            var $toggle = $(this).closest('.product-introduction').find('.product-introduction__toggle');
            if (this.scrollHeight <= limit) {
                $(this).css('max-height', 'none');
                $toggle.hide();
            } else {
                $(this).css('max-height', limit + 'px');
                $toggle.show();
            }
        });
    }

    checkProductDescriptionLimit();
    $(window).on('load', checkProductDescriptionLimit);

    var swiper = new Swiper(".tagSwiper", {
        slidesPerView: 'auto',
        spaceBetween: 14,
        pagination: false,
    });

    $('.modern-selectbox-variable').each(function () {
        $(this).select2({
            minimumResultsForSearch: Infinity,
            width: '100%',
            dropdownParent: $(this).closest('.product-single-variable-select')
        });
    });

    const $variationForm = $('form.variations_form.cart');

    if ($variationForm.length) {
        $variationForm.on('check_variations', () => {
            $('.modern-selectbox-variable', $variationForm).each(function () {
                if ($(this).hasClass('select2-hidden-accessible')) {
                    $(this).select2('destroy');
                }
                $(this).select2({
                    minimumResultsForSearch: Infinity,
                    width: '100%',
                    dropdownParent: $(this).closest('.product-single-variable-select')
                });
            });
        });

        $variationForm.trigger('check_variations');
    }

    var chart_select_width = $(window).width() <= 768 ? '100%' : '40%';

    $('.modern-selectbox-chart').select2({
        minimumResultsForSearch: Infinity,
        width: chart_select_width,
        dropdownParent: $('.single__modal_price-chart--chart-variable--select')
    });

    $('.single__modal_share--copy button').click(function (e) {
        e.preventDefault();

        navigator.clipboard.writeText($(this).val());

        makeNotif('success-message', 'لینک محصول کپی شد');
    });

    var product_single_chart_loaded = false;
    $(document).on('opening', '.product-price-chart-wrapper', function () {

        var product_single_price_chart_animation = `
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="xMidYMid" style="shape-rendering: auto; display: block; background: transparent;" width="151" height="151" xmlns:xlink="http://www.w3.org/1999/xlink"><g><circle fill="#516292" r="10" cy="50" cx="84">
            <animate begin="0s" keySplines="0 0.5 0.5 1" values="10;0" keyTimes="0;1" calcMode="spline" dur="0.33783783783783783s" repeatCount="indefinite" attributeName="r"></animate>
            <animate begin="0s" values="#516292;#516292;#516292;#516292;#516292" keyTimes="0;0.25;0.5;0.75;1" calcMode="discrete" dur="1.3513513513513513s" repeatCount="indefinite" attributeName="fill"></animate>
        </circle><circle fill="#516292" r="10" cy="50" cx="16">
          <animate begin="0s" keySplines="0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1" values="0;0;10;10;10" keyTimes="0;0.25;0.5;0.75;1" calcMode="spline" dur="1.3513513513513513s" repeatCount="indefinite" attributeName="r"></animate>
          <animate begin="0s" keySplines="0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1" values="16;16;16;50;84" keyTimes="0;0.25;0.5;0.75;1" calcMode="spline" dur="1.3513513513513513s" repeatCount="indefinite" attributeName="cx"></animate>
        </circle><circle fill="#516292" r="10" cy="50" cx="50">
          <animate begin="-0.33783783783783783s" keySplines="0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1" values="0;0;10;10;10" keyTimes="0;0.25;0.5;0.75;1" calcMode="spline" dur="1.3513513513513513s" repeatCount="indefinite" attributeName="r"></animate>
          <animate begin="-0.33783783783783783s" keySplines="0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1" values="16;16;16;50;84" keyTimes="0;0.25;0.5;0.75;1" calcMode="spline" dur="1.3513513513513513s" repeatCount="indefinite" attributeName="cx"></animate>
        </circle><circle fill="#516292" r="10" cy="50" cx="84">
          <animate begin="-0.6756756756756757s" keySplines="0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1" values="0;0;10;10;10" keyTimes="0;0.25;0.5;0.75;1" calcMode="spline" dur="1.3513513513513513s" repeatCount="indefinite" attributeName="r"></animate>
          <animate begin="-0.6756756756756757s" keySplines="0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1" values="16;16;16;50;84" keyTimes="0;0.25;0.5;0.75;1" calcMode="spline" dur="1.3513513513513513s" repeatCount="indefinite" attributeName="cx"></animate>
        </circle><circle fill="#516292" r="10" cy="50" cx="16">
          <animate begin="-1.0135135135135136s" keySplines="0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1" values="0;0;10;10;10" keyTimes="0;0.25;0.5;0.75;1" calcMode="spline" dur="1.3513513513513513s" repeatCount="indefinite" attributeName="r"></animate>
          <animate begin="-1.0135135135135136s" keySplines="0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1" values="16;16;16;50;84" keyTimes="0;0.25;0.5;0.75;1" calcMode="spline" dur="1.3513513513513513s" repeatCount="indefinite" attributeName="cx"></animate>
        </circle><g></g></g></svg>
        `;

        if (!product_single_chart_loaded) {
            var product_id = $(this).attr('data-product-id');
            var variation_field = $('#chart-variation-select');

            if (variation_field.length) {
                $('#chart-variation-select').change(function (e) {
                    e.preventDefault();

                    var variation_id = $('#chart-variation-select').val();

                    $.ajax({
                        url: $('#ajax_url').val(),
                        type: 'post',
                        data: {
                            action: 'product_price_chart',
                            product_id: product_id,
                            product_variation: variation_id,
                        },
                        beforeSend: function () {
                            $('#price-history-chart').remove();
                            $('.single__modal_price-chart--chart-loading').html(product_single_price_chart_animation);
                            $('.single__modal_price-chart--chart-loading').show();
                            $('.single__modal_price-chart--chart-legends').hide();
                        },
                        success: function (response) {
                            if (response.success) {
                                const { labels, regular_prices, sale_prices } = response.data;
                                $('.single__modal_price-chart--chart').append('<canvas id="price-history-chart"></canvas>');

                                const ctx = document.getElementById("price-history-chart").getContext("2d");
                                new Chart(ctx, {
                                    type: "line",
                                    data: {
                                        labels: labels, // تاریخ‌های شمسی
                                        datasets: [
                                            {
                                                label: "قیمت اصلی",
                                                data: regular_prices,
                                                backgroundColor: "#16A8B3",
                                                borderColor: "#16A8B3",
                                                tension: 0,
                                                borderWidth: 4, // Line stroke width
                                                pointRadius: 0,
                                                pointHoverRadius: 6, // Removes point highlight on hover
                                                pointStyle: "rect",
                                                segment: {
                                                    borderDash: ctx => {
                                                        const data = ctx.p1.parsed.y; // Check the y-value of the next segment
                                                        return data === 0 ? [10, 5] : undefined; // Dashed if the value is zero
                                                    },
                                                },
                                            },
                                            {
                                                label: "قیمت فروش ویژه",
                                                data: sale_prices,
                                                backgroundColor: "#f04055",
                                                borderColor: "#f04055",
                                                tension: 0,
                                                borderWidth: 4, // Line stroke width
                                                pointRadius: 0,
                                                pointHoverRadius: 6, // Removes point highlight on hover
                                                pointStyle: "rect",
                                                segment: {
                                                    borderDash: ctx => {
                                                        const data = ctx.p1.parsed.y; // Check the y-value of the next segment
                                                        return data === 0 ? [10, 5] : undefined; // Dashed if the value is zero
                                                    },
                                                },
                                            },
                                        ],
                                    },
                                    // options: { responsive: !0, maintainAspectRatio: !1, plugins: { legend: { display: !1, }, tooltip: { intersect: !1, mode: 'nearest', enabled: !1, position: 'nearest', callbacks: { label: function (tooltipItem, data) { if (list) { return [list[tooltipItem.label]] } } } }, }, scales: { y: { beginAtZero: !1, grid: { display: !0, tickColor: '#ffffff' }, ticks: { display: !1, color: function (item) { if (item.index % 2 == 0) { return "#1f4983" } else { return "#9babc1" } }, font: { size: 12, weight: '700', }, }, border: { display: !1 } }, x: { grid: { display: !0, }, border: { display: !1 }, ticks: { display: !1, color: '#1f4983', font: { size: 14, weight: '700' }, }, } }, },
                                    options: {
                                        responsive: true,
                                        interaction: {
                                            mode: "index", // Ensures closest horizontal point is selected
                                            axis: "x", // Restricts interaction to the x-axis
                                            intersect: false, // Allows hovering anywhere along the vertical line
                                        },
                                        plugins: {
                                            legend: {
                                                display: false, // Disable the legend
                                            },
                                            tooltip: {
                                                enabled: false,
                                                external: function (context) {
                                                    const tooltip = context.tooltip;
                                                    if (!tooltip) return;

                                                    // Get the tooltip element
                                                    let tooltipEl = document.getElementById("chartjs-tooltip");

                                                    // Create tooltip element if it doesn't exist
                                                    if (!tooltipEl) {
                                                        tooltipEl = document.createElement("div");
                                                        tooltipEl.id = "chartjs-tooltip";
                                                        tooltipEl.style.position = "absolute";
                                                        tooltipEl.style.background = "#ffffff";
                                                        tooltipEl.style.color = "#647092";
                                                        tooltipEl.style.boxShadow = "1px 6px 24px 0px rgba(154, 168, 188, 0.20)";
                                                        tooltipEl.style.borderRadius = "14px";
                                                        tooltipEl.style.padding = "10px";
                                                        tooltipEl.style.pointerEvents = "none";
                                                        tooltipEl.style.transition = "0.2s ease";
                                                        tooltipEl.style.zIndex = "10000"; // Ensure it appears above modal
                                                        document.querySelector('.product-price-chart-wrapper').appendChild(tooltipEl); // Append to the modal
                                                    }

                                                    // Hide if no tooltip
                                                    if (tooltip.opacity === 0) {
                                                        tooltipEl.style.opacity = 0;
                                                        return;
                                                    }

                                                    // Set tooltip text
                                                    if (tooltip.body) {
                                                        const title = tooltip.title || [];
                                                        const body = tooltip.body.map(b => b.lines);

                                                        tooltipEl.innerHTML = `
                                                            <div style="font-size: 14px; font-weight: bold;">${title}</div>
                                                            <div style="font-size: 12px;">${body.join("")}</div>
                                                        `;
                                                    }

                                                    // Get modal position
                                                    const modal = document.querySelector('.product-price-chart-wrapper'); // Adjust for your modal's class name
                                                    const modalRect = modal.getBoundingClientRect();

                                                    // Get chart position inside the modal
                                                    const canvasRect = context.chart.canvas.getBoundingClientRect();

                                                    // Position the tooltip relative to the modal
                                                    tooltipEl.style.opacity = 1;
                                                    tooltipEl.style.left =
                                                        canvasRect.left - modalRect.left + tooltip.caretX + "px";
                                                    tooltipEl.style.top =
                                                        canvasRect.top - modalRect.top + tooltip.caretY + "px";
                                                },
                                            },
                                        },
                                        scales: {
                                            x: {
                                                title: {
                                                    display: false,
                                                    text: "تاریخ (شمسی)",
                                                    font: {
                                                        family: "YekanBakh",
                                                    },
                                                },
                                                ticks: {
                                                    font: {
                                                        family: "YekanBakh",// Set font to YekanBakh
                                                        size: 12,
                                                        weight: "600",
                                                    },
                                                },
                                                grid: {
                                                    display: false, // Removes horizontal grid lines
                                                },
                                            },
                                            y: {
                                                title: {
                                                    display: false,
                                                    text: "قیمت",
                                                    font: {
                                                        family: "YekanBakh", // Set font to YekanBakh
                                                    },
                                                },
                                                ticks: {
                                                    font: {
                                                        family: "YekanBakh", // Set font to YekanBakh
                                                        size: 12,
                                                        weight: "600",
                                                    },
                                                },
                                                beginAtZero: true,
                                            },
                                        },
                                    },
                                });

                                product_single_chart_loaded = true;
                                $('.single__modal_price-chart--chart-loading').hide();
                                $('.single__modal_price-chart--chart-legends').show();
                            } else {
                                $('.single__modal_price-chart--chart-loading').html(response.data.message);
                            }
                        },
                        error: function () {
                            $('.single__modal_price-chart--chart-loading').html('مشکلی در ارتباط با سرور وجود دارد');
                        },
                    });
                });
            } else {
                $.ajax({
                    url: $('#ajax_url').val(),
                    type: 'post',
                    data: {
                        action: 'product_price_chart',
                        product_id: product_id, // Use variation ID if selected
                    },
                    beforeSend: function () {
                        $('.single__modal_price-chart--chart-loading').html(product_single_price_chart_animation);
                        $('.single__modal_price-chart--chart-legends').hide();
                    },
                    success: function (response) {
                        if (response.success) {
                            const { labels, regular_prices, sale_prices } = response.data;
                            $('.single__modal_price-chart--chart').html('<canvas id="price-history-chart"></canvas>');

                            const ctx = document.getElementById("price-history-chart").getContext("2d");
                            new Chart(ctx, {
                                type: "line",
                                data: {
                                    labels: labels, // تاریخ‌های شمسی
                                    datasets: [
                                        {
                                            label: "قیمت اصلی",
                                            data: regular_prices,
                                            backgroundColor: "#16A8B3",
                                            borderColor: "#16A8B3",
                                            tension: 0,
                                            borderWidth: 4, // Line stroke width
                                            pointRadius: 0,
                                            pointHoverRadius: 6, // Removes point highlight on hover
                                            pointStyle: "rect",
                                            segment: {
                                                borderDash: ctx => {
                                                    const data = ctx.p1.parsed.y; // Check the y-value of the next segment
                                                    return data === 0 ? [10, 5] : undefined; // Dashed if the value is zero
                                                },
                                            },
                                        },
                                        {
                                            label: "قیمت فروش ویژه",
                                            data: sale_prices,
                                            backgroundColor: "#f04055",
                                            borderColor: "#f04055",
                                            tension: 0,
                                            borderWidth: 4, // Line stroke width
                                            pointRadius: 0,
                                            pointHoverRadius: 6, // Removes point highlight on hover
                                            pointStyle: "rect",
                                            segment: {
                                                borderDash: ctx => {
                                                    const data = ctx.p1.parsed.y; // Check the y-value of the next segment
                                                    return data === 0 ? [10, 5] : undefined; // Dashed if the value is zero
                                                },
                                            },
                                        },
                                    ],
                                },
                                // options: { responsive: !0, maintainAspectRatio: !1, plugins: { legend: { display: !1, }, tooltip: { intersect: !1, mode: 'nearest', enabled: !1, position: 'nearest', callbacks: { label: function (tooltipItem, data) { if (list) { return [list[tooltipItem.label]] } } } }, }, scales: { y: { beginAtZero: !1, grid: { display: !0, tickColor: '#ffffff' }, ticks: { display: !1, color: function (item) { if (item.index % 2 == 0) { return "#1f4983" } else { return "#9babc1" } }, font: { size: 12, weight: '700', }, }, border: { display: !1 } }, x: { grid: { display: !0, }, border: { display: !1 }, ticks: { display: !1, color: '#1f4983', font: { size: 14, weight: '700' }, }, } }, },
                                options: {
                                    responsive: true,
                                    interaction: {
                                        mode: "index", // Ensures closest horizontal point is selected
                                        axis: "x", // Restricts interaction to the x-axis
                                        intersect: false, // Allows hovering anywhere along the vertical line
                                    },
                                    plugins: {
                                        legend: {
                                            display: false, // Disable the legend
                                        },
                                        tooltip: {
                                            enabled: false,
                                            external: function (context) {
                                                const tooltip = context.tooltip;
                                                if (!tooltip) return;

                                                // Get the tooltip element
                                                let tooltipEl = document.getElementById("chartjs-tooltip");

                                                // Create tooltip element if it doesn't exist
                                                if (!tooltipEl) {
                                                    tooltipEl = document.createElement("div");
                                                    tooltipEl.id = "chartjs-tooltip";
                                                    tooltipEl.style.position = "absolute";
                                                    tooltipEl.style.background = "#ffffff";
                                                    tooltipEl.style.color = "#647092";
                                                    tooltipEl.style.boxShadow = "1px 6px 24px 0px rgba(154, 168, 188, 0.20)";
                                                    tooltipEl.style.borderRadius = "14px";
                                                    tooltipEl.style.padding = "10px";
                                                    tooltipEl.style.pointerEvents = "none";
                                                    tooltipEl.style.transition = "0.2s ease";
                                                    tooltipEl.style.zIndex = "10000"; // Ensure it appears above modal
                                                    document.querySelector('.product-price-chart-wrapper').appendChild(tooltipEl); // Append to the modal
                                                }

                                                // Hide if no tooltip
                                                if (tooltip.opacity === 0) {
                                                    tooltipEl.style.opacity = 0;
                                                    return;
                                                }

                                                // Set tooltip text
                                                if (tooltip.body) {
                                                    const title = tooltip.title || [];
                                                    const body = tooltip.body.map(b => b.lines);

                                                    tooltipEl.innerHTML = `
                                                        <div style="font-size: 14px; font-weight: bold;">${title}</div>
                                                        <div style="font-size: 12px;">${body.join("")}</div>
                                                    `;
                                                }

                                                // Get modal position
                                                const modal = document.querySelector('.product-price-chart-wrapper'); // Adjust for your modal's class name
                                                const modalRect = modal.getBoundingClientRect();

                                                // Get chart position inside the modal
                                                const canvasRect = context.chart.canvas.getBoundingClientRect();

                                                // Position the tooltip relative to the modal
                                                tooltipEl.style.opacity = 1;
                                                tooltipEl.style.left =
                                                    canvasRect.left - modalRect.left + tooltip.caretX + "px";
                                                tooltipEl.style.top =
                                                    canvasRect.top - modalRect.top + tooltip.caretY + "px";
                                            },
                                        },
                                    },
                                    scales: {
                                        x: {
                                            title: {
                                                display: false,
                                                text: "تاریخ (شمسی)",
                                                font: {
                                                    family: "YekanBakh",
                                                },
                                            },
                                            ticks: {
                                                font: {
                                                    family: "YekanBakh",// Set font to YekanBakh
                                                    size: 12,
                                                    weight: "600",
                                                },
                                            },
                                            grid: {
                                                display: false, // Removes horizontal grid lines
                                            },
                                        },
                                        y: {
                                            title: {
                                                display: false,
                                                text: "قیمت",
                                                font: {
                                                    family: "YekanBakh", // Set font to YekanBakh
                                                },
                                            },
                                            ticks: {
                                                font: {
                                                    family: "YekanBakh", // Set font to YekanBakh
                                                    size: 12,
                                                    weight: "600",
                                                },
                                            },
                                            beginAtZero: true,
                                        },
                                    },
                                },
                            });

                            product_single_chart_loaded = true;
                            $('.single__modal_price-chart--chart-loading').hide();
                            $('.single__modal_price-chart--chart-legends').show();
                        } else {
                            $('.single__modal_price-chart--chart-loading').html(response.data.message);
                        }
                    },
                    error: function () {
                        $('.single__modal_price-chart--chart-loading').html('مشکلی در ارتباط با سرور وجود دارد');
                    },
                });
            }
        }
    });


    var compare_search_animation = `
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="xMidYMid" style="shape-rendering: auto; display: block; background: transparent;" width="151" height="151" xmlns:xlink="http://www.w3.org/1999/xlink"><g><circle fill="#516292" r="10" cy="50" cx="84">
            <animate begin="0s" keySplines="0 0.5 0.5 1" values="10;0" keyTimes="0;1" calcMode="spline" dur="0.33783783783783783s" repeatCount="indefinite" attributeName="r"></animate>
            <animate begin="0s" values="#516292;#516292;#516292;#516292;#516292" keyTimes="0;0.25;0.5;0.75;1" calcMode="discrete" dur="1.3513513513513513s" repeatCount="indefinite" attributeName="fill"></animate>
        </circle><circle fill="#516292" r="10" cy="50" cx="16">
          <animate begin="0s" keySplines="0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1" values="0;0;10;10;10" keyTimes="0;0.25;0.5;0.75;1" calcMode="spline" dur="1.3513513513513513s" repeatCount="indefinite" attributeName="r"></animate>
          <animate begin="0s" keySplines="0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1" values="16;16;16;50;84" keyTimes="0;0.25;0.5;0.75;1" calcMode="spline" dur="1.3513513513513513s" repeatCount="indefinite" attributeName="cx"></animate>
        </circle><circle fill="#516292" r="10" cy="50" cx="50">
          <animate begin="-0.33783783783783783s" keySplines="0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1" values="0;0;10;10;10" keyTimes="0;0.25;0.5;0.75;1" calcMode="spline" dur="1.3513513513513513s" repeatCount="indefinite" attributeName="r"></animate>
          <animate begin="-0.33783783783783783s" keySplines="0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1" values="16;16;16;50;84" keyTimes="0;0.25;0.5;0.75;1" calcMode="spline" dur="1.3513513513513513s" repeatCount="indefinite" attributeName="cx"></animate>
        </circle><circle fill="#516292" r="10" cy="50" cx="84">
          <animate begin="-0.6756756756756757s" keySplines="0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1" values="0;0;10;10;10" keyTimes="0;0.25;0.5;0.75;1" calcMode="spline" dur="1.3513513513513513s" repeatCount="indefinite" attributeName="r"></animate>
          <animate begin="-0.6756756756756757s" keySplines="0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1" values="16;16;16;50;84" keyTimes="0;0.25;0.5;0.75;1" calcMode="spline" dur="1.3513513513513513s" repeatCount="indefinite" attributeName="cx"></animate>
        </circle><circle fill="#516292" r="10" cy="50" cx="16">
          <animate begin="-1.0135135135135136s" keySplines="0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1" values="0;0;10;10;10" keyTimes="0;0.25;0.5;0.75;1" calcMode="spline" dur="1.3513513513513513s" repeatCount="indefinite" attributeName="r"></animate>
          <animate begin="-1.0135135135135136s" keySplines="0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1" values="16;16;16;50;84" keyTimes="0;0.25;0.5;0.75;1" calcMode="spline" dur="1.3513513513513513s" repeatCount="indefinite" attributeName="cx"></animate>
        </circle><g></g></g></svg>
        `;


    function compare_add_remove_handle() {
        var inst_compare_add_new = $('[data-remodal-id=compare-add-new]').remodal();
        var compare_page_url = $('#compare_page_url').val();

        $('.compare-products_content--head-item-actions--remove').click(function (e) {
            e.preventDefault();

            var product_id = $(this).attr('data-compare-id');
            var current_product_ids = '';

            $('.compare-products_content--head-item-actions--remove').each(function () {
                current_product_ids = current_product_ids + $(this).attr('data-compare-id') + ',';
            });

            var newUrl = compare_page_url + '?compare=' + current_product_ids.replace(product_id + ',', '');

            $.ajax({
                url: $('#ajax_url').val(),
                type: 'post',
                data: {
                    action: 'compare_products_update',
                    product_id: product_id,
                    current_product_ids: current_product_ids,
                    status: 'remove',
                },
                beforeSend: function () {
                    $('.compare-products_content').css('opacity', '0.5');
                    inst_compare_add_new.close();
                },
                success: function (response) {
                    $('.compare-products_content').html(response);
                    compare_add_remove_handle();
                    window.history.replaceState({}, '', newUrl);
                    $('.compare-products_content').css('opacity', '1');
                },
                error: function () {
                    $('.compare-products_content').css('opacity', '1');
                },
            });
        });

        $('.compare__modal_add-new--result-item-actions--add').click(function (e) {
            e.preventDefault();

            var product_id = $(this).attr('data-compare-id');
            var current_product_ids = '';

            $('.compare-products_content--head-item-actions--remove').each(function () {
                current_product_ids = current_product_ids + $(this).attr('data-compare-id') + ',';
            });

            var newUrl = compare_page_url + '?compare=' + current_product_ids + product_id;

            $.ajax({
                url: $('#ajax_url').val(),
                type: 'post',
                data: {
                    action: 'compare_products_update',
                    product_id: product_id,
                    current_product_ids: current_product_ids,
                    status: 'add',
                },
                beforeSend: function () {
                    $('.compare-products_content').css('opacity', '0.5');
                    inst_compare_add_new.close();
                },
                success: function (response) {
                    $('.compare-products_content').html(response);
                    compare_add_remove_handle();
                    window.history.replaceState({}, '', newUrl);
                    $('.compare-products_content').css('opacity', '1');
                },
                error: function () {
                    $('.compare-products_content').css('opacity', '1');
                },
            });
        });
    };


    compare_add_remove_handle();


    $('input#compare-add-new-s').on('input', function () {
        var value = $(this).val();
        if (value.length > 2) {
            $.ajax({
                url: $('#ajax_url').val(),
                type: 'post',
                data: {
                    action: 'compare_search_handler',
                    query: value,
                    category: ($('#compare-add-new-c').length > 0) ? $('#compare-add-new-c').val() : '',
                },
                beforeSend: function () {
                    $('.compare__modal_add-new--result').html('');
                    $('.compare__modal_add-new--result').hide();
                    $('.compare__modal_add-new--loading').html(compare_search_animation);
                    $('.compare__modal_add-new--loading').show();
                },
                success: function (response) {
                    $('.compare__modal_add-new--loading').hide();
                    if (response != '') {
                        $('.compare__modal_add-new--result').html(response);
                        $('.compare__modal_add-new--result').show();
                        compare_add_remove_handle();
                    } else {
                        $('.compare__modal_add-new--loading').html('موردی یافت نشد');
                    }
                },
                error: function () {
                    $('.compare__modal_add-new--result').html('');
                    $('.compare__modal_add-new--result').hide();
                    $('.compare__modal_add-new--loading').html('مشکلی در ارتباط با سرور وجود دارد');
                    $('.compare__modal_add-new--loading').show();
                },
            });
        }
    });


    $(".product-reviews__content-item-head-actions--options").click(function () {
        $(this).children(".product-reviews__content-item-head-actions--options-report").fadeToggle(100);
    });

    $(".product-reviews__content-item-head-actions--options-report").click(function (event) {
        event.stopPropagation();
    });

    $(".product-faq__content-item-head-actions--options").click(function () {
        $(this).children(".product-faq__content-item-head-actions--options-report").fadeToggle(100);
    });

    $(".product-faq__content-item-head-actions--options-report").click(function (event) {
        event.stopPropagation();
    });

    // const wavesurfer = WaveSurfer.create({
    //     container: '.product-reviews__content-item-body--footer-media-audio--bars',
    //     waveColor: "#C3C9DA",
    //     progressColor: "#516292",
    //     barRadius: 30,
    //     barWidth: 2,
    //     height: 21,
    //     barGap: 2,
    //     normalize: true,
    //     url: 'http://localhost/ishop/wp-content/uploads/2025/01/videoplayback.mp3',
    // });

    // wavesurfer.once('decode', () => {
    //     $(".product-reviews__content-item-body--footer-media-audio--button").click(function () {
    //         wavesurfer.playPause();
    //     })
    // });

    // wavesurfer.on('interaction', () => {
    //     wavesurfer.play()
    // })


    if ($('.authentication-wrapper').length != 0) {
        var authenticationTransitioning = false;
        function authentication__show_step(selector, immediate) {
            if (authenticationTransitioning || authenticationBusy) return;
            var $next = $(selector).first();
            var $current = $('.authentication-main-card:visible').first();
            if (!$next.length || $current.is($next)) return;
            var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (immediate || reduceMotion || !$current.length) {
                $('.authentication-main-card').hide();
                $next.show();
                return;
            }
            authenticationTransitioning = true;
            var previousInert = $current[0].inert;
            $current[0].inert = true;
            $current.fadeOut(120, function () {
                $current[0].inert = previousInert;
                var nextInert = $next[0].inert;
                $next[0].inert = true;
                $next.fadeIn(160, function () {
                    $next[0].inert = nextInert;
                    authenticationTransitioning = false;
                    $next.find('input:visible:enabled').first().trigger('focus');
                });
            });
        }
        var authenticationBusy = false;
        function authentication__request(options) {
            if (authenticationBusy || authenticationTransitioning) return;
            var $card = $('.authentication-main-card:visible').first();
            var card = $card[0];
            var previousFocus = document.activeElement;
            var previousInert = card ? card.inert : false;
            authenticationBusy = true;
            if (card) card.inert = true;
            $card.attr('aria-busy', 'true').addClass('authentication-is-loading');
            var $overlay = $('<div class="authentication-loading" role="status" aria-label="در حال پردازش"><div class="authentication-loading-track"><span></span></div></div>');
            $card.append($overlay);
            var released = false;
            function release() {
                if (released) return;
                released = true;
                authenticationBusy = false;
                if (card) card.inert = previousInert;
                $card.removeAttr('aria-busy').removeClass('authentication-is-loading');
                $overlay.remove();
                if (previousFocus && $(previousFocus).is(':visible') && document.activeElement === document.body) previousFocus.focus();
            }
            var success = options.success;
            var error = options.error;
            options.success = function (raw) {
                var data;
                try {
                    data = typeof raw === 'string' ? JSON.parse(raw) : raw;
                    var redirecting = data.status && (data.message === 'loggedin' || options.data.action === 'new_login_by_pass' || options.data.action === 'register_verify_information');
                    // Release before step changes so their focus handlers can run.
                    if (!redirecting) release();
                    if (success) success.apply(this, arguments);
                } catch (e) {
                    release();
                    makeNotif('error', 'خطا در دریافت پاسخ سرور');
                }
            };
            options.error = function () {
                release();
                if (error) error.apply(this, arguments);
                else makeNotif('error', 'خطا در ارتباط با سرور');
            };
            try { return $.ajax(options); } catch (e) { release(); throw e; }
        }


        function authentication__sync_completion_skip_redirect(redirect) {
            var $skip_links = $('.authentication-main-details-form-submit--moveon');
            var safe_redirect = '';

            if (typeof redirect === 'string' && redirect.trim() !== '') {
                try {
                    var redirect_url = new URL(redirect, window.location.origin);
                    if (redirect_url.origin === window.location.origin) {
                        safe_redirect = redirect_url.href;
                    }
                } catch (error) {
                    safe_redirect = '';
                }
            }

            $skip_links.each(function () {
                var $skip_link = $(this);
                $skip_link.attr('href', safe_redirect || $skip_link.data('ishop-fallback-url'));
            });
        }

        function authentication__show_completion(redirect) {
            if (typeof redirect === 'string') {
                $('#login-redirect').val(redirect);
            }

            authentication__sync_completion_skip_redirect($('#login-redirect').val());

            authentication__show_step('.authentication-main-details');
        }

        // const $phone = $('#authentication-phone');
        // let prefixApplied = false;

        // $phone
        //     .on('focus', function () {
        //         if (!prefixApplied && this.value === '') {
        //             this.value = '09';
        //             prefixApplied = true;
        //         }
        //     })
        //     .on('input', function () {
        //         let val = this.value.replace(/\D/g, '');

        //         if (!val.startsWith('09')) {
        //             val = '09' + val.replace(/^0+/, '');
        //         }

        //         val = val.substring(0, 11);

        //         this.value = val;
        //         this.setSelectionRange(val.length, val.length);
        //     });
        // finish handle phone number field



        const passwordInput = $('#authentication-register-password');
        const generatePasswordButton = $('.authentication-password-system_actions-generate');

        const passwordRules = {
            lowercase: /[a-z]/,
            uppercase: /[A-Z]/,
            number: /\d/,
            special: /[!@#$%^&*(),.?":{}|<>]/,
            minLength: 10
        };

        function checkPasswordStrength(password) {
            let strength = {
                lowercase: passwordRules.lowercase.test(password),
                uppercase: passwordRules.uppercase.test(password),
                number: passwordRules.number.test(password),
                special: passwordRules.special.test(password),
                minLength: password.length >= passwordRules.minLength
            };

            updatePasswordStrengthUI(strength);

            return Object.values(strength).every(Boolean);
        }

        function updatePasswordStrengthUI(strength) {
            var rule_check = `
            <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M6.99805 10.9176L9.4743 13.248L13.4147 8.65723" stroke="#18AC6A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
            `;

            var rule_uncheck = `
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none">
                <path d="M8.52344 13.2455L13.4759 8.29297" stroke="#C5CAD8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M13.4759 13.2455L8.52344 8.29297" stroke="#C5CAD8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
            `;

            strength_colors = ['#EE4353', '#EE4353', '#C4AF38', '#5BC269', '#18CF89', '#18CF89'];
            strength_titles = ['آسان', 'آسان', 'متوسط', 'متوسط', 'قوی', 'قوی'];

            var strength_level = 0;

            const rules = $('.authentication-password-system_actions-rules--item');

            if (strength.lowercase) {
                rules.eq(0).addClass('authentication-password-system_actions-rules--item--active');
                rules.eq(0).children('div').html(rule_check);
                strength_level++;
            } else {
                rules.eq(0).removeClass('authentication-password-system_actions-rules--item--active');
                rules.eq(0).children('div').html(rule_uncheck);
            }

            if (strength.uppercase) {
                rules.eq(1).addClass('authentication-password-system_actions-rules--item--active');
                rules.eq(1).children('div').html(rule_check);
                strength_level++;
            } else {
                rules.eq(1).removeClass('authentication-password-system_actions-rules--item--active');
                rules.eq(1).children('div').html(rule_uncheck);
            }

            if (strength.minLength) {
                rules.eq(2).addClass('authentication-password-system_actions-rules--item--active');
                rules.eq(2).children('div').html(rule_check);
                strength_level++;
            } else {
                rules.eq(2).removeClass('authentication-password-system_actions-rules--item--active');
                rules.eq(2).children('div').html(rule_uncheck);
            }

            if (strength.number) {
                rules.eq(3).addClass('authentication-password-system_actions-rules--item--active');
                rules.eq(3).children('div').html(rule_check);
                strength_level++;
            } else {
                rules.eq(3).removeClass('authentication-password-system_actions-rules--item--active');
                rules.eq(3).children('div').html(rule_uncheck);
            }

            if (strength.special) {
                rules.eq(4).addClass('authentication-password-system_actions-rules--item--active');
                rules.eq(4).children('div').html(rule_check);
                strength_level++;
            } else {
                rules.eq(4).removeClass('authentication-password-system_actions-rules--item--active');
                rules.eq(4).children('div').html(rule_uncheck);
            }

            if (strength_level <= 1) {
                $('.authentication-password-system_actions-thumb').css("right", 4 + 'px');
            } else {
                var thumb_right = (($('.authentication-password-system_actions-bar').width() - 10) / 5) * strength_level;
                $('.authentication-password-system_actions-thumb').css("right", thumb_right + 'px');
            }

            $('.authentication-password-system_actions-thumb').css("background-color", strength_colors[strength_level]);
            $('.authentication-password-system_actions-top-label span').html(strength_titles[strength_level]);
        }

        passwordInput.on('input', function () {
            checkPasswordStrength(passwordInput.val());
        });

        generatePasswordButton.on('click', function () {
            const generatedPassword = generatePassword();
            passwordInput.val(generatedPassword);
            navigator.clipboard.writeText(generatedPassword);
            makeNotif('success', 'پسورد کپی شد');
            checkPasswordStrength(generatedPassword);

        });

        function shuffleString(str) {
            let arr = str.split('');

            for (let i = arr.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [arr[i], arr[j]] = [arr[j], arr[i]];
            }

            return arr.join('');
        }

        function generatePassword() {
            const length = 12;
            const chars = shuffleString("abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()_+[]{}|;:,.<>?/");

            let password = '';

            for (let i = 0; i < length; i++) {
                password += chars.charAt(Math.floor(Math.random() * chars.length));
            }

            return password;
        }

        // resend code timer
        let timerDuration = 120;
        let timerInterval = null;
        let remainingTime = timerDuration;
        let otpDeadline = 0;
        let otpPending = false;

        function otp_resend_updateTimerDisplay(seconds) {
            const minutes = Math.floor(seconds / 60);
            const secs = seconds % 60;
            $('.authentication-main-form-group--otp-head--timer span').html(`${minutes}:${secs < 10 ? '0' : ''}${secs}`);
        }

        function otp_resend_startTimer() {
            if (timerInterval) return;
            timerInterval = setInterval(() => {
                if (remainingTime > 0) {
                    remainingTime = Math.max(0, Math.ceil((otpDeadline - Date.now()) / 1000));
                    otp_resend_updateTimerDisplay(remainingTime);
                } else {
                    clearInterval(timerInterval);
                    timerInterval = null;
                    $('.authentication-main-form-group--otp-head--timer').hide();
                    $('.authentication-main-form-group--otp-head--resend').show();
                }
            }, 1000);
        }

        function otp_resend_stopTimer() {
            clearInterval(timerInterval);
            timerInterval = null;
        }

        function otp_resend_resetTimer() {
            otp_resend_stopTimer();
            remainingTime = timerDuration;
            otpDeadline = Date.now() + remainingTime * 1000;
            otp_resend_updateTimerDisplay(remainingTime);
        }

        otp_resend_updateTimerDisplay(timerDuration);
        // finish resend code timer

        function authentication__send_otp() {
            if (otpPending || authenticationBusy || authenticationTransitioning) return;
            var mobile = englishNumbersConvert($('#authentication-phone').val());
            if (mobile && mobile !== '') {
                if (mobile.startsWith('09') && mobile.length == 11) {
                    otpPending = true;
                    authentication__request({
                        complete: function () { otpPending = false; },
                        type: 'POST',
                        url: $('#ajax_url').val(),
                        data: {
                            action: 'send_verify_code',
                            phone: mobile,
                        },
                        beforeSend: function () {
                        },
                        success: function (data) {
                            data = typeof data === 'string' ? JSON.parse(data) : data;
                            if (data.status) {
                                $('.authentication-main-form-group--otp-head p span').html(data.phone);
                                $('#authentication-phone').val(data.phone);
                                authentication__show_step('.authentication-main-otp');
                                timerDuration = data.retry_after || 120;
                                otp_resend_resetTimer();
                                otp_resend_startTimer();
                                $('.authentication-main-form-group--otp-head--timer').show();
                                $('.authentication-main-form-group--otp-head--resend').hide();
                                const $inputs = $(".authentication__otp");
                                $inputs.each(function () {
                                    $(this).val('');
                                });
                                $inputs.first().focus();
                            } else {
                                makeNotif('error', data.message || 'مشکلی در ارسال کد پیش آمد');
                            }
                        },
                    });
                } else {
                    makeNotif('error', 'شماره وارد شده صحیح نیست');
                }
            } else {
                makeNotif('error', 'لطفا شماره موبایل را وارد کنید');
            }
        }

        $('#authentication__send-otp,.authentication-main-form-group--otp-head--resend').click(function () {
            authentication__send_otp();
        });

        function authentication__verify_otp() {
            var code = englishNumbersConvert($('#authentication__otp-1').val() + $('#authentication__otp-2').val() + $('#authentication__otp-3').val() + $('#authentication__otp-4').val() + $('#authentication__otp-5').val());
            var mobile = $('#authentication-phone').val();
            var redirect = $('#login-redirect').val();
            if (mobile && mobile !== '') {
                authentication__request({
                    type: 'POST',
                    url: $('#ajax_url').val(),
                    data: {
                        action: 'new_login_by_otp',
                        phone: mobile,
                        code: code,
                        loginredirect: redirect,
                    },
                    beforeSend: function () {
                    },
                    success: function (data) {
                        data = typeof data === 'string' ? JSON.parse(data) : data;
                        if (data.status) {
                            if (data.message == 'loggedin') {
                                makeNotif('success', 'با موفقیت وارد شدید');
                                window.location.replace(data.data.url);
                            } else if (data.message == 'registered') {
                                authentication__show_completion(data.data.url);
                            }
                        } else {
                            makeNotif('error', data.message);
                        }
                    },
                });
            } else {
                makeNotif('error', 'شماره موبایل بصورت صحیح وارد نشده است');
            }
        }

        $('#authentication__verify-otp').click(function () {
            authentication__verify_otp();
        });


        // handle otp fields
        function areAllOtpFieldsFilled() {
            let allFilled = true;
            $(".authentication__otp").each(function () {
                if ($(this).val().trim() === "") {
                    allFilled = false;
                    return false;
                }
            });
            return allFilled;
        }

        $(".authentication__otp").on("input", function (e) {
            const $input = $(this);
            const value = $input.val();

            if (!/^\d$/.test(value)) {
                $input.val("");
                return;
            }

            const $next = $input.next(".authentication__otp");
            if ($next.length) {
                $next.focus();
            }

            if (areAllOtpFieldsFilled()) {
                authentication__verify_otp();
            }
        });

        $(".authentication__otp").on("keydown", function (e) {
            const $input = $(this);
            const key = e.key;

            if (key === "Backspace" && !$input.val()) {
                const $prev = $input.prev(".authentication__otp");
                if ($prev.length) {
                    $prev.focus();
                }
            }
        });

        $(".authentication__otp").on("paste", function (e) {
            e.preventDefault();
            const data = e.originalEvent.clipboardData.getData("text");
            const digits = data.replace(/\D/g, "").split("");

            $(".authentication__otp").each(function (index) {
                $(this).val(digits[index] || "").focus();
            });

            authentication__verify_otp();
        });
        // finish handle otp fields


        function authentication__verify_information() {
            // Collect default fields
            var fullname = $('#authentication-register-fullname').val();
            var email = $('#authentication-register-email').val();
            var password = $('#authentication-register-password').val();
            var loginredirect = $('#login-redirect').val();

            // Collect custom fields dynamically
            var customFields = {};
            $('[name^="custom_field_"]').each(function () {
                var fieldName = $(this).attr('name');
                var fieldValue = $(this).val();
                if (fieldValue) {
                    customFields[fieldName] = fieldValue;
                }
            });

            // Basic client-side validation
            var errors = [];

            if ($('#authentication-register-fullname').length && (!fullname || fullname === '')) {
                errors.push('نام و نام خانوادگی را وارد کنید');
            }

            if ($('#authentication-register-email').length) {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!email || email === '') {
                    errors.push('لطفا ایمیل را وارد نمایید');
                } else if (!emailRegex.test(email)) {
                    errors.push('لطفا یک ایمیل صحیح وارد نمایید');
                }
            }

            if ($('#authentication-register-password').length && (!password || password === '')) {
                errors.push('یک پسورد قوی وارد نمایید');
            }

            // Check required custom fields
            $('[name^="custom_field_"]').each(function () {
                if ($(this).prop('required') && !$(this).val()) {
                    var label = $(this).closest('.authentication-main-form-group').find('label span').text();
                    errors.push(label + ' الزامی است');
                }
            });

            if (errors.length > 0) {
                makeNotif('error', errors.join('<br>'));
                return;
            }

            // Prepare AJAX data
            var ajaxData = {
                action: 'register_verify_information',
                fullname: fullname,
                email: email,
                password: password,
                loginredirect: loginredirect
            };

            // Add custom fields to AJAX data
            $.extend(ajaxData, customFields);

            authentication__request({
                type: 'POST',
                url: $('#ajax_url').val(),
                data: ajaxData,
                beforeSend: function () {
                },
                success: function (data) {
                    // Remove verification popup


                    data = typeof data === 'string' ? JSON.parse(data) : data;
                    if (data.status) {
                        makeNotif('success', 'ثبت نام شما تکمیل شد');
                        setTimeout(function () {
                            window.location.replace(data.data.url);
                        }, 1000);
                    } else {
                        makeNotif('error', data.message);

                    }
                },
                error: function () {
                    // Remove verification popup


                    makeNotif('error', 'خطایی رخ داده است');

                }
            });
        }

        $('#authentication__verify-information').click(function (e) {
            e.preventDefault();
            authentication__verify_information();
        });

        // Auto-show form if URL parameter is present
        if (window.location.search.indexOf('show_complete_form=1') > -1) {
            authentication__show_step('.authentication-main-details', true);
            authentication__sync_completion_skip_redirect($('#login-redirect').val());

            // Scroll to form
            if ($('.authentication-main-details').length) {
                $('html, body').animate({
                    scrollTop: $('.authentication-main-details').offset().top - 100
                }, 500);
            }
        }

        authentication__sync_completion_skip_redirect($('#login-redirect').val());


        function authentication__login() {
            var mobile = $('#authentication-phone').val();
            var password = $('#authentication-password').val();
            var redirect = $('#login-redirect').val();
            if (mobile && mobile !== '') {
                if (password && password !== '') {
                    authentication__request({
                        type: 'POST',
                        url: $('#ajax_url').val(),
                        data: {
                            action: 'new_login_by_pass',
                            phone: mobile,
                            password: password,
                            loginredirect: redirect,
                        },
                        beforeSend: function () {
                        },
                        success: function (data) {
                            data = typeof data === 'string' ? JSON.parse(data) : data;
                            if (data.status) {
                                makeNotif('success', 'با موفقیت وارد شدید');
                                window.location.replace(data.data.url);
                            } else {
                                makeNotif('error', data.message);
                            }
                        },
                    });
                } else {
                    makeNotif('error', 'پسورد خود را وارد نمایید');
                }
            } else {
                makeNotif('error', 'شماره موبایل بصورت صحیح وارد نشده است');
            }
        }

        $('#authentication__login').click(function () {
            authentication__login();
        });


        function authentication__forget() {
            var email_phone = $('#authentication-email-phone').val();
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (email_phone && email_phone !== '') {
                if ((email_phone.startsWith('09') && email_phone.length == 11) || (emailRegex.test(email_phone))) {
                    authentication__request({
                        type: 'POST',
                        url: $('#ajax_url').val(),
                        data: {
                            action: 'send_forget_password_link',
                            emailphone: email_phone,
                        },
                        beforeSend: function () {
                        },
                        success: function (data) {
                            data = typeof data === 'string' ? JSON.parse(data) : data;
                            if (data.status) {
                                makeNotif('success', 'لینک تنظیم رمز عبور با موفقیت ارسال شد');
                            } else {
                                makeNotif('error', data.message);
                            }
                        },
                    });
                } else {
                    makeNotif('error', 'شماره موبایل یا ایمیل بصورت صحیح وارد نشده است');
                }
            } else {
                makeNotif('error', 'شماره موبایل یا ایمیل بصورت صحیح وارد نشده است');
            }

        }

        $('#authentication__forget').click(function () {
            authentication__forget();
        });


        $('.authentication-main-form-group--reset-password--button').click(function () {
            authentication__show_step('.authentication-main-forget-password');
        });


        $('.authentication-main-otp-form-submit--change-method,.authentication-main-login-form-submit--change-method').click(function () {
            if ($('.authentication-main-login').is(':visible')) {
                authentication__send_otp();
            } else {
                authentication__show_step('.authentication-main-login');
            }
        });

        $('#authentication-navigation-otp,#authentication-navigation-login').click(function () {
            authentication__show_step('.authentication-main-phone');
        });

        $('#authentication-navigation-forget-password').click(function () {
            authentication__show_step('.authentication-main-login');
        });

        $('.authentication-password-toggle svg').click(function () {
            var input = $(this).siblings('input');
            if (input.attr("type") === "text") {
                input.attr("type", "password");
            } else {
                input.attr("type", "text");
            }
        })

        // Google OAuth Login Handler
        $('#authentication__google-login').click(function () {
            var redirect = $('#login-redirect').val();
            authentication__request({
                type: 'POST',
                url: $('#ajax_url').val(),
                data: {
                    action: 'google_oauth_init',
                    loginredirect: redirect
                },
                beforeSend: function () {
                },
                success: function (data) {
                    data = typeof data === 'string' ? JSON.parse(data) : data;

                    if (data.status) {
                        // Open Google OAuth in popup window
                        var popup_width = 600;
                        var popup_height = 700;
                        var left = (screen.width - popup_width) / 2;
                        var top = (screen.height - popup_height) / 2;

                        var popup = window.open(
                            data.auth_url,
                            'google_oauth',
                            'width=' + popup_width + ',height=' + popup_height + ',top=' + top + ',left=' + left + ',toolbar=no,menubar=no,location=no,status=no'
                        );

                        // Listen for messages from the popup
                        window.addEventListener('message', function (event) {
                            if (event.source !== popup) {
                                return;
                            }

                            // Check if the message is from our OAuth popup
                            if (event.data && event.data.type === 'google_login_success') {
                                if (event.data.status === 'registered') {
                                    // NEW USER - show completion form
                                    makeNotif('success', 'ورود با موفقیت انجام شد');
                                    authentication__show_completion(event.data.redirect);
                                } else {
                                    // EXISTING USER - normal redirect
                                    makeNotif('success', 'با موفقیت وارد شدید');
                                    window.location.href = event.data.redirect;
                                }
                            }
                        }, false);

                        // Check if popup was blocked
                        if (!popup || popup.closed || typeof popup.closed == 'undefined') {
                            makeNotif('error', 'لطفا مسدودسازی پاپ‌آپ را غیرفعال کنید');
                        }
                    } else {
                        makeNotif('error', data.message);
                    }
                },
                error: function () {
                    makeNotif('error', 'خطا در برقراری ارتباط');
                }
            });
        });
    }


    $("#header-top-content__mini-profile--handle , .header-top-content__mini-profile-overlay").click(function (e) {
        e.preventDefault();
        $(".header-top-content__mini-profile-wrapper").fadeToggle(200);
        $(".header-top-content__mini-profile-overlay").fadeToggle(200);
    });

    function isOverflowed($el) {
        return $el[0].scrollHeight > $el[0].clientHeight;
    }

    function isNearBottom($el, offset = 20) {
        return ($el[0].scrollHeight - $el.scrollTop() - $el.outerHeight()) <= offset;
    }

    let $myElement = $(".header-top-content__mini-cart-wrapper .product_list_widget");

    if ($myElement && $myElement.length > 0) {
        if (isOverflowed($myElement)) {
            $myElement.on("scroll", function () {
                if (isNearBottom($myElement, 20)) {
                    $myElement.addClass('product_list_widget--wrapper-fade-before');
                } else {
                    $myElement.removeClass('product_list_widget--wrapper-fade-before');
                }
            });
        }
    }

    $("#header-top-content__mini-cart--handle , .header-top-content__mini-cart-overlay").click(function (e) {
        e.preventDefault();
        $(".header-top-content__mini-cart-wrapper").fadeToggle(200);
        $(".header-top-content__mini-cart-overlay").fadeToggle(200);
    });


    function startCountdown(endDate) {
        function updateTimer() {
            const now = new Date().getTime();
            const distance = endDate - now;

            if (distance <= 0) {
                clearInterval(timerInterval);
                return;
            }

            let days = Math.floor(distance / (1000 * 60 * 60 * 24));
            let hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            let minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            let seconds = Math.floor((distance % (1000 * 60)) / 1000);

            document.querySelector("#days").innerHTML = `
                                                          <span class="header-category-off-content__off-timer-title-timer-numebr">${String(days).padStart(2, '0')[1]}</span>
                                                          <span class="header-category-off-content__off-timer-title-timer-numebr">${String(days).padStart(2, '0')[0]}</span>
                                                          `;

            document.querySelector("#hours").innerHTML = `
                                                           <span class="header-category-off-content__off-timer-title-timer-numebr">${String(hours).padStart(2, '0')[1]}</span>
                                                           <span class="header-category-off-content__off-timer-title-timer-numebr">${String(hours).padStart(2, '0')[0]}</span>
                                                           `;

            document.querySelector("#minutes").innerHTML = `
                                                             <span class="header-category-off-content__off-timer-title-timer-numebr">${String(minutes).padStart(2, '0')[1]}</span>
                                                             <span class="header-category-off-content__off-timer-title-timer-numebr">${String(minutes).padStart(2, '0')[0]}</span>
                                                             `;

            document.querySelector("#seconds").innerHTML = `
                                                             <span class="header-category-off-content__off-timer-title-timer-numebr">${String(seconds).padStart(2, '0')[1]}</span>
                                                             <span class="header-category-off-content__off-timer-title-timer-numebr">${String(seconds).padStart(2, '0')[0]}</span>
                                                             `;
        }

        updateTimer();
        const timerInterval = setInterval(updateTimer, 1000);
    }

    // Offer end date: unix timestamp (end of that day), date + time, or date only (end of day)
    function ishopParseOfferEndDate(date) {
        date = String(date || '').split('+')[0].trim();
        if (!date) return NaN;
        if (!isNaN(date)) return (parseInt(date) + 86400) * 1000;
        if (/\d{1,2}:\d{2}/.test(date)) return new Date(date.replace(/^(\d{4}-\d{2}-\d{2}) /, '$1T')).getTime();
        return new Date(date + " 23:59:59").getTime();
    }

    var timerElement = document.querySelector("#header-offers-timer");

    if (timerElement) {
        var date = timerElement.getAttribute("data-date");

        if (date) {
            const endDate = ishopParseOfferEndDate(date);
            if (!isNaN(endDate)) {
                startCountdown(endDate);
            }
        }
    }

    $('#single__modal_review--submit-rating').click(function () {
        $('.product-review-form-wrapper .single__modal_review--rating-section').hide();
        $('.product-review-form-wrapper .single__modal_review--main-section').show();
    });


    $('.single__modal_review--rating-options input[name="product-rating"]').change(function () {
        if ($(this).is(':checked')) {
            $('.single__modal_review--submit-rating button').prop('disabled', false);
        }

        let ratingValue = parseInt($(this).val()) || 0;
        let ratingItems = $('.single__modal_review--submitted-rating-item');
        ratingItems.removeClass('single__modal_review--submitted-rating-item--active');
        ratingItems.slice(0, ratingValue).addClass('single__modal_review--submitted-rating-item--active');
    });

    $('input[name="review-type"]').change(function () {
        var review_type = $(this).val();
        $('.single__modal_review--field-review-content-type-anonymous').hide();
        $('.single__modal_review--field-review-content-type-knower').hide();

        if (review_type == 'knower') {
            $('.single__modal_review--field-review-content-type-knower').show();
        } else {
            $('.single__modal_review--field-review-content-type-anonymous').show();
        }
    });

    let $uploadElement = $(".single__modal_review--uploads-wrapper");

    if ($uploadElement && $uploadElement.length > 0) {
        // File upload functionality
        const uploadFileBtn = $('#upload-file');
        const moreFileBtn = $('#more-file');
        const previewContainer = $('.single__modal_review--uploads-preview');
        const mainUploadButton = $('.single__modal_review--uploads-main-button');
        const moreUploadButton = $('.single__modal_review--uploads-more-button');

        // Set maximum files
        const maxFiles = ishop_upload.max_files || 5;
        let currentFiles = $('.single__modal_review--uploads-preview-image').length;

        // Toggle display of upload buttons based on file count
        function updateUploadButtons() {
            currentFiles = $('.single__modal_review--uploads-preview-image').length;

            if (currentFiles >= maxFiles) {
                moreUploadButton.hide();
            } else {
                moreUploadButton.show();
            }

            if (currentFiles > 0) {
                mainUploadButton.hide();
                previewContainer.show();
            } else {
                mainUploadButton.show();
                previewContainer.hide();
            }
        }

        // Initialize button states
        updateUploadButtons();

        // Handle file upload process
        function handleFileUpload(file, callback) {
            // Validate file type
            const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            if (!validTypes.includes(file.type)) {
                makeNotif('error', 'فقط فایل های jpg، png و gif مجاز هستند.');
                return;
            }

            // Validate file size (10MB max)
            const maxSize = ishop_upload.max_file_size || 10 * 1024 * 1024;
            if (file.size > maxSize) {
                makeNotif('error', 'حجم فایل نباید بیشتر از ' + maxSize + ' مگابایت باشد.');
                return;
            }

            // Create temporary preview
            const tempId = 'upload-' + Date.now();
            const previewHtml = `
        <div class="single__modal_review--uploads-preview-image" id="${tempId}">
            <img src="${URL.createObjectURL(file)}" alt="">
            <input type="hidden" name="review-uploads[]" value="">
            <div class="single__modal_review--uploads-preview-image--uploading">
                <svg width="27" height="23" viewBox="0 0 27 23" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M7.80937 11.5014C3.50104 11.8131 3.50104 18.0464 7.80937 18.3581H18.0027C19.231 18.3581 20.441 17.8997 21.3394 17.0747C24.3644 14.4347 22.751 9.15474 18.7727 8.65974C17.3427 0.0614052 4.91271 3.32473 7.84604 11.5197" fill="white" />
                    <path d="M7.80937 11.5014C3.50104 11.8131 3.50104 18.0464 7.80937 18.3581H18.0027C19.231 18.3581 20.441 17.8997 21.3394 17.0747C24.3644 14.4347 22.751 9.15474 18.7727 8.65974C17.3427 0.0614052 4.91271 3.32473 7.84604 11.5197" stroke="white" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                <div class="single__modal_review--uploads-preview-image--bar">
                    <div class="single__modal_review--uploads-preview-image--bar-thumb" style="width: 0%;"></div>
                </div>
            </div>
            <div class="single__modal_review--uploads-preview-image--remove" style="display: none;">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="21" viewBox="0 0 20 21" fill="none">
                    <path d="M13.493 2.55469H6.50964C3.4763 2.55469 1.66797 4.36302 1.66797 7.39635V14.3714C1.66797 17.413 3.4763 19.2214 6.50964 19.2214H13.4846C16.518 19.2214 18.3263 17.413 18.3263 14.3797V7.39635C18.3346 4.36302 16.5263 2.55469 13.493 2.55469ZM12.8013 12.8047C13.043 13.0464 13.043 13.4464 12.8013 13.688C12.6763 13.813 12.518 13.8714 12.3596 13.8714C12.2013 13.8714 12.043 13.813 11.918 13.688L10.0013 11.7714L8.08464 13.688C7.95964 13.813 7.8013 13.8714 7.64297 13.8714C7.48464 13.8714 7.3263 13.813 7.2013 13.688C6.95964 13.4464 6.95964 13.0464 7.2013 12.8047L9.11797 10.888L7.2013 8.97135C6.95964 8.72969 6.95964 8.32969 7.2013 8.08802C7.44297 7.84635 7.84297 7.84635 8.08464 8.08802L10.0013 10.0047L11.918 8.08802C12.1596 7.84635 12.5596 7.84635 12.8013 8.08802C13.043 8.32969 13.043 8.72969 12.8013 8.97135L10.8846 10.888L12.8013 12.8047Z" fill="white" />
                </svg>
            </div>
        </div>
    `;

            previewContainer.prepend(previewHtml);
            updateUploadButtons();

            // Prepare form data for upload
            const formData = new FormData();
            formData.append('action', 'ishop_upload_file');
            formData.append('security', ishop_upload.nonce);
            formData.append('file', file);

            // Send AJAX request
            $.ajax({
                url: ishop_upload.ajax_url,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                xhr: function () {
                    const xhr = new window.XMLHttpRequest();

                    // Upload progress
                    xhr.upload.addEventListener('progress', function (evt) {
                        if (evt.lengthComputable) {
                            const percentComplete = Math.round((evt.loaded / evt.total) * 100);
                            $(`#${tempId} .single__modal_review--uploads-preview-image--bar-thumb`).css('width', percentComplete + '%');
                        }
                    }, false);

                    return xhr;
                },
                beforeSend: function () {
                    $('#single__modal_review--submit-main').prop('disabled', true);
                },
                success: function (response) {
                    if (response.success) {
                        // Update the hidden input with the file URL
                        $(`#${tempId} input[name="review-uploads[]"]`).val(response.data.url);

                        // Hide uploading indicator and show remove button
                        $(`#${tempId} .single__modal_review--uploads-preview-image--uploading`).hide();
                        $(`#${tempId} .single__modal_review--uploads-preview-image--remove`).show();

                        if (callback) callback(true);
                    } else {
                        makeNotif('error', 'خطا در آپلود فایل: ' + (response.data || 'خطای نامشخص'));
                        $(`#${tempId}`).remove();
                        updateUploadButtons();
                        if (callback) callback(false);
                    }
                    $('#single__modal_review--submit-main').prop('disabled', false);
                },
                error: function () {
                    makeNotif('error', 'خطا در ارتباط با سرور');
                    $(`#${tempId}`).remove();
                    updateUploadButtons();
                    if (callback) callback(false);
                    $('#single__modal_review--submit-main').prop('disabled', false);
                }
            });
        }

        // Handle main upload button
        uploadFileBtn.on('change', function (e) {
            if (e.target.files.length > 0) {
                handleFileUpload(e.target.files[0]);
                e.target.value = ''; // Reset the file input
            }
        });

        // Handle more upload button
        moreFileBtn.on('change', function (e) {
            if (e.target.files.length > 0) {
                handleFileUpload(e.target.files[0]);
                e.target.value = ''; // Reset the file input
            }
        });

        // Handle remove button click (using event delegation)
        $(document).on('click', '.single__modal_review--uploads-preview-image--remove', function () {
            $(this).closest('.single__modal_review--uploads-preview-image').remove();
            updateUploadButtons();
        });
    }

    $('textarea[name="review-content"]').on('input', function () {
        if ($(this).val().length > 300) {
            $('.single__modal_review--field-review-content-notice').html('تو یک نویسنده عالی هستی');
        } else if ($(this).val().length > 150) {
            $('.single__modal_review--field-review-content-notice').html('دیدگاهت تقریبا کامله');
        } else {
            $('.single__modal_review--field-review-content-notice').html('پیشنهاد می‌کنیم دیدگاهت رو کامل‌تر کنی');
        }
    })


    let $microphoneElement = $(".single__modal_review--voice-button");

    if ($microphoneElement && $microphoneElement.length > 0) {
        // Main variables
        let mediaRecorder;
        let audioChunks = [];
        let audioStream;
        let audioBlob;
        let audioUrl;
        let wavesurfer;
        let micInstance;
        let isVoiceUploaded = false;

        // DOM elements
        const recordButton = document.getElementById('single__modal_review--voice-button');
        const hiddenInput = document.getElementById('single__modal_review--voice-file');

        // Get the waveform container
        const waveformContainer = document.getElementById('single__modal_review--voice-wave--wavesurfer');

        // First, check if WaveSurfer and microphone plugin are available
        if (typeof WaveSurfer === 'undefined') {
            return;
        }

        if (typeof WaveSurfer.microphone === 'undefined') {
            return;
        }

        // Initialize WaveSurfer
        function initWaveSurfer() {
            // Create a new WaveSurfer instance for playback
            const wsInstance = WaveSurfer.create({
                container: '#single__modal_review--voice-wave--wavesurfer',
                waveColor: '#C3C9DA',
                progressColor: '#0073aa',
                cursorColor: '#d63638',
                barRadius: 30,
                barWidth: 2,
                height: 21,
                barGap: 2,
                responsive: true,
                normalize: true,
                fillParent: true
            });

            return wsInstance;
        }

        // Initialize microphone visualization
        function initMicrophone() {
            // First destroy any existing wavesurfer instance
            if (wavesurfer) {
                wavesurfer.destroy();
                wavesurfer = null;
            }

            // Create a new WaveSurfer instance for microphone
            wavesurfer = WaveSurfer.create({
                container: '#single__modal_review--voice-wave--wavesurfer',
                waveColor: '#C3C9DA',
                progressColor: '#0073aa',
                cursorColor: 'transparent',
                barRadius: 30,
                barWidth: 2,
                height: 21,
                barGap: 2,
                responsive: true,
                normalize: true,
                fillParent: true,
                interact: false
            });

            // Initialize microphone plugin
            micInstance = wavesurfer.registerPlugin(WaveSurfer.microphone.create({
                bufferSize: 4096,
                numberOfInputChannels: 1,
                numberOfOutputChannels: 1,
                constraints: { video: false, audio: true }
            }));

            // Start microphone
            micInstance.on('deviceReady', function () {
            });

            micInstance.on('deviceError', function (error) {
            });

            micInstance.start();

            return wavesurfer;
        }

        // Function to upload voice file
        function uploadVoiceFile(base64data) {
            $.ajax({
                url: ishop_upload.ajax_url,
                type: 'POST',
                data: {
                    action: 'ishop_upload_voice',
                    security: ishop_upload.nonce,
                    voice_data: base64data
                },
                beforeSend: function () {
                    // Show uploading state
                    $('.single__modal_review--voice-wave').addClass('voice-uploading');
                    // Add uploading indicator
                    if ($('.voice-upload-status').length === 0) {
                        makeNotif('active', 'در حال آپلود صدا ...');
                    } else {
                        makeNotif('success', 'صدا با موفقیت آپلود شد');
                    }
                },
                success: function (response) {
                    if (response.success) {
                        // Store the URL in the hidden input
                        hiddenInput.value = response.data.url;
                        isVoiceUploaded = true;

                        makeNotif('success', 'صدا با موفقیت آپلود شد');
                    } else {
                        makeNotif('error', 'خطا در آپلود فایل صوتی: ' + (response.data || 'خطای نامشخص'));
                    }
                },
                error: function () {
                    makeNotif('error', 'خطا در ارتباط با سرور');
                }
            });
        }

        // Start recording function
        function startRecording() {
            // Request microphone access
            navigator.mediaDevices.getUserMedia({ audio: true })
                .then(stream => {
                    audioStream = stream;

                    // Set up the media recorder
                    mediaRecorder = new MediaRecorder(stream);

                    // Reset the audio chunks
                    audioChunks = [];

                    // Start the recording
                    mediaRecorder.start();

                    // Start microphone visualization
                    initMicrophone();

                    // Update UI
                    $(recordButton).children('.single__modal_review--voice-button--stop').hide();
                    $(recordButton).children('.single__modal_review--voice-button--recording').show();

                    // Remove previous status messages
                    $('.voice-upload-status').remove();

                    // Handle data available event
                    mediaRecorder.addEventListener('dataavailable', event => {
                        audioChunks.push(event.data);
                    });
                })
                .catch(error => {
                    makeNotif('error', 'متاسفانه دسترسی به میکروفن امکان پذیر نیست.');
                });
        }

        // Stop recording function
        function stopRecording() {
            if (mediaRecorder && mediaRecorder.state !== 'inactive') {
                mediaRecorder.stop();

                // Update UI
                $(recordButton).children('.single__modal_review--voice-button--stop').show();
                $(recordButton).children('.single__modal_review--voice-button--recording').hide();

                // Stop microphone visualization
                if (micInstance) {
                    micInstance.stop();
                }

                if (wavesurfer) {
                    wavesurfer.destroy();
                    wavesurfer = null;
                }

                // Stop all tracks in the stream
                if (audioStream) {
                    audioStream.getTracks().forEach(track => track.stop());
                }

                // Handle the completed recording
                mediaRecorder.addEventListener('stop', () => {
                    // Create a blob from the audio chunks
                    audioBlob = new Blob(audioChunks, { type: 'audio/wav' });

                    // Create a URL for the blob
                    audioUrl = URL.createObjectURL(audioBlob);

                    // Update the hidden input with the Blob URL (temporarily)
                    hiddenInput.value = audioUrl;

                    // Also store as base64 data for form submission
                    const reader = new FileReader();
                    reader.readAsDataURL(audioBlob);
                    reader.onloadend = function () {
                        const base64data = reader.result;

                        // Store in sessionStorage as backup
                        sessionStorage.setItem('wordpressVoiceMessage', base64data);

                        // Upload the voice file to server
                        uploadVoiceFile(base64data);
                    };

                    // Initialize WaveSurfer for playback
                    wavesurfer = initWaveSurfer();

                    // Load the recorded audio
                    wavesurfer.load(audioUrl);

                    // Add play/pause functionality
                    wavesurfer.on('ready', function () {
                        waveformContainer.addEventListener('click', function () {
                            wavesurfer.playPause();
                        });
                    });
                });
            }
        }

        // Event listeners
        if (recordButton) {
            recordButton.addEventListener('mousedown', startRecording);
            recordButton.addEventListener('touchstart', function (event) {
                event.preventDefault();
                startRecording();
            });

            recordButton.addEventListener('mouseup', stopRecording);
            recordButton.addEventListener('mouseleave', stopRecording);
            recordButton.addEventListener('touchend', function (event) {
                event.preventDefault();
                stopRecording();
            });
        }

    }


    $('#single__modal_review--submit-main').click(function () {
        var review_title = $('input[name="review-title"]').val();
        var review_type = $('input[name="review-type"]').val();
        var review_content = $('textarea[name="review-content"]').val();

        if (review_title == '') {
            makeNotif('error', 'عنوان دیدگاه خود را بنویسید');
            return;
        }

        if (review_type == '') {
            makeNotif('error', 'نوع ارسال دیدگاه را انتخاب کنید');
            return;
        }

        if (review_content == '') {
            makeNotif('error', 'متن دیدگاه خود را بنویسید');
            return;
        }

        $('.product-review-form-wrapper .single__modal_review--main-section').hide();
        $('.product-review-form-wrapper .single__modal_review--proscons-section').show();
    });

    $("#add-pros").click(function () {
        addNewField($("#pros-container"), 'pros');
    });

    // Cons section
    $("#add-cons").click(function () {
        addNewField($("#cons-container"), 'cons');
    });

    // Function to add new input fields
    function addNewField($container, type) {
        var $inputGroup = $('<div>', {
            'class': type + '-input-group'
        });

        var $input = $('<input>', {
            'type': 'text',
            'name': 'review-' + type + '[]',
            'placeholder': 'اینجا وارد نمایید'
        });

        var $removeBtn = $('<span>', {
            'class': 'remove-field',
            'html': '×',
            'click': function () {
                $(this).parent().remove();
            }
        });

        $inputGroup.append($input).append($removeBtn);
        $container.append($inputGroup);

        // Focus on the newly added input
        $input.focus();
    }

    // Handle remove buttons for dynamically added elements
    $(document).on('click', '.remove-field', function () {
        $(this).parent().remove();
    });

    $('#single__modal_review--submit-proscons').click(function () {
        // Collect all form data
        var formData = {
            'rating': $('input[name="product-rating"]:checked').val(),
            'title': $('input[name="review-title"]').val(),
            'review_type': $('input[name="review-type"]:checked').val(),
            'content': $('textarea[name="review-content"]').val(),
            'pros': [],
            'cons': [],
            'uploads': [],
            'order_data': $('input[name="review-order-data"]').length ? $('input[name="review-order-data"]').val() : '',
            'voice_file': $('#single__modal_review--voice-file').val() // Add voice file URL
        };

        // Get all pros
        $('input[name="review-pros[]"]').each(function () {
            if ($(this).val().trim() !== '') {
                if ($(this).val() != '') {
                    formData.pros.push($(this).val());
                }
            }
        });

        // Get all cons
        $('input[name="review-cons[]"]').each(function () {
            if ($(this).val().trim() !== '') {
                if ($(this).val() != '') {
                    formData.cons.push($(this).val());
                }
            }
        });

        // Get all uploads
        $('input[name="review-uploads[]"]').each(function () {
            if ($(this).val() !== '') {
                formData.uploads.push($(this).val());
            }
        });

        // Add product ID
        formData.product_id = $('input[name="product-review-id"]').val();

        // Disable submit button and show loading state
        $(this).prop('disabled', true);
        $(this).html('<span>در حال ثبت...</span>');

        // Send AJAX request
        $.ajax({
            type: 'POST',
            url: ishop_upload.ajax_url,
            data: {
                action: 'submit_product_review',
                security: ishop_upload.nonce,
                form_data: formData
            },
            success: function (response) {
                if (response.success) {
                    // Show success message
                    $('.single__modal_review--proscons-section').hide();
                    $('.single__modal_review--head').hide();
                    $('.single__modal_review--submitted-section').show();
                } else {
                    // Show error message
                    makeNotif('error', response.data?.message || 'خطا در ثبت دیدگاه. لطفا مجددا تلاش کنید.');

                    // Re-enable the button
                    $('#single__modal_review--submit-proscons').prop('disabled', false);
                    $('#single__modal_review--submit-proscons').html('ثبت نهایی');
                }
            },
            error: function () {
                // Show error message
                makeNotif('error', 'خطا در ارتباط با سرور. لطفا مجددا تلاش کنید.');

                // Re-enable the button
                $('#single__modal_review--submit-proscons').prop('disabled', false);
                $('#single__modal_review--submit-proscons').html('ثبت نهایی');
            }
        });
    });

    $('.single__modal_review--submitted-exit button').click(function () {
        var review_ins = $('[data-remodal-id=product-review-form]').remodal();
        review_ins.close();
    });

    $('.product-review-form-wrapper .single__modal_review--head-back').click(function () {
        var $reviewForm = $('.product-review-form-wrapper');
        if ($reviewForm.find('.single__modal_review--rating-section').is(":visible")) {
            var review_ins = $('[data-remodal-id=product-review-form]').remodal();
            review_ins.close();
        } else if ($reviewForm.find('.single__modal_review--main-section').is(":visible")) {
            $reviewForm.find('.single__modal_review--main-section').hide();
            $reviewForm.find('.single__modal_review--rating-section').show();
        } else if ($reviewForm.find('.single__modal_review--proscons-section').is(":visible")) {
            $reviewForm.find('.single__modal_review--proscons-section').hide();
            $reviewForm.find('.single__modal_review--main-section').show();
        } else {
            var review_ins = $('[data-remodal-id=product-review-form]').remodal();
            review_ins.close();
        }
    });


    function bindProductReviewItemActions($scope) {
        $scope.find(".product-reviews__content-item-head-actions--options").click(function () {
            $(this).children(".product-reviews__content-item-head-actions--options-report").fadeToggle(100);
        });

        $scope.find(".product-reviews__content-item-head-actions--options-report").click(function (event) {
            event.stopPropagation();
        });

        $scope.find('.product-reviews__content-item-head-actions--options-report').on('click', function () {
            const $commentButton = $(this);
            const commentId = $(this).data('comment-id');

            $.ajax({
                url: $('#ajax_url').val(),
                type: 'POST',
                data: {
                    action: 'handle_comment_report',
                    comment_id: commentId
                },
                beforeSend: function () {
                    $commentButton.css("opacity", "0.4");
                },
                success: function (response) {
                    if (response.success) {
                        makeNotif('success', 'دیدگاه با موفقیت گزارش شد');
                    } else {
                        makeNotif('error', response.data);
                    }
                    $commentButton.css("opacity", "1");
                },
                error: function () {
                    makeNotif('error', 'خطا در ارسال گزارش');
                    $commentButton.css("opacity", "1");
                }
            });
        });
    }

    $('input[name="comments-order"]').on('change', function () {
        var productId = $('input[name="comments-product-id"]').val();
        var orderType = $(this).val();

        $('input[name="comments-page-number"]').val(1);

        $.ajax({
            url: $('#ajax_url').val(), // WordPress ajax endpoint
            type: 'POST',
            data: {
                action: 'load_product_comments',
                product_id: productId,
                order_type: orderType,
                page_number: 1
            },
            beforeSend: function () {
                $('.product-reviews__content-comments').css("filter", "blur(1px)");
                $('.product-reviews__content-comments').css("opacity", "0.6");
            },
            success: function (response) {
                if (response.success) {
                    $('.product-reviews__content-comments').html(response.data.html);
                    $('.product-reviews__content-comments').css("filter", "none");
                    $('.product-reviews__content-comments').css("opacity", "1");
                    bindProductReviewItemActions($('.product-reviews__content-comments'));
                    $('.product-reviews__load-more').toggle(!!response.data.has_more);
                }
            },
            complete: function () {
                $('.product-reviews__content-comments').removeClass('loading');
                $('.product-reviews__content-comments').css("filter", "none");
                $('.product-reviews__content-comments').css("opacity", "1");
            }
        });
    });

    $('#product-reviews-load-more').on('click', function () {
        var $button = $(this);
        if ($button.prop('disabled')) {
            return;
        }

        var productId = $('input[name="comments-product-id"]').val();
        var orderType = $('input[name="comments-order"]:checked').val();
        var nextPage = (parseInt($('input[name="comments-page-number"]').val(), 10) || 1) + 1;

        $.ajax({
            url: $('#ajax_url').val(),
            type: 'POST',
            data: {
                action: 'load_product_comments',
                product_id: productId,
                order_type: orderType,
                page_number: nextPage
            },
            beforeSend: function () {
                $button.prop('disabled', true);
            },
            success: function (response) {
                if (response.success) {
                    var $newItems = $('<div>').html(response.data.html).children();
                    $('.product-reviews__content-comments').append($newItems);
                    bindProductReviewItemActions($newItems);
                    $('input[name="comments-page-number"]').val(nextPage);
                    $('.product-reviews__load-more').toggle(!!response.data.has_more);
                }
            },
            complete: function () {
                $button.prop('disabled', false);
            }
        });
    });


    var helpfulLikeSelector = '.product-reviews__content-item-head-actions--like, .product-faq__content-item-head-actions--like';
    var helpfulDislikeSelector = '.product-reviews__content-item-head-actions--dislike, .product-faq__content-item-head-actions--dislike';

    function setHelpfulVoteState($like, $dislike, vote) {
        $like.toggleClass('is-active', vote === 1).attr('aria-pressed', vote === 1 ? 'true' : 'false');
        $dislike.toggleClass('is-active', vote === -1).attr('aria-pressed', vote === -1 ? 'true' : 'false');
    }

    // Cached guest pages are rendered without the visitor's votes; restore them here.
    function hydrateHelpfulVotes() {
        if (typeof ishop_vote_ajax === 'undefined' || !ishop_vote_ajax.hydrate_votes) {
            return;
        }

        var targets = { review: [], faq: [] };
        $('.product-reviews__content-item-head-actions--like[data-comment-id]').each(function () {
            targets.review.push($(this).data('comment-id'));
        });
        $('.product-faq__content-item[data-faq-id]').each(function () {
            targets.faq.push($(this).data('faq-id'));
        });
        if (!targets.review.length && !targets.faq.length) {
            return;
        }

        $.post(ishop_vote_ajax.ajax_url, { action: 'ishop_get_content_votes', targets: targets }, function (response) {
            if (!response || !response.success) {
                return;
            }
            $.each(response.data.review || {}, function (id, vote) {
                var $like = $('.product-reviews__content-item-head-actions--like[data-comment-id="' + id + '"]');
                var $group = $like.closest('.product-reviews__content-item-head-actions--helpfull');
                setHelpfulVoteState($like, $group.find(helpfulDislikeSelector), parseInt(vote, 10));
            });
            $.each(response.data.faq || {}, function (id, vote) {
                var $group = $('.product-faq__content-item[data-faq-id="' + id + '"] .product-faq__content-item-head-actions--helpfull').first();
                setHelpfulVoteState($group.find(helpfulLikeSelector), $group.find(helpfulDislikeSelector), parseInt(vote, 10));
            });
        }, 'json');
    }
    hydrateHelpfulVotes();

    function submitHelpfulVote($button, targetType, targetId, requestedVote, productId) {
        if (typeof ishop_vote_ajax === 'undefined' || $button.data('vote-pending')) {
            return;
        }

        var helpfulGroupSelector = '.product-reviews__content-item-head-actions--helpfull, .product-faq__content-item-head-actions--helpfull, .comment__survey';
        var $group = $button.closest(helpfulGroupSelector);
        var action;
        if (targetType === 'faq') {
            action = requestedVote === 1 ? 'like_faq_item' : 'dislike_faq_item';
        } else if (targetType === 'post_comment') {
            action = requestedVote === 1 ? 'msk_comment_like' : 'msk_comment_dislike';
        } else {
            action = requestedVote === 1 ? 'ishop_review_like' : 'ishop_review_dislike';
        }
        var data = {
            action: action,
            nonce: ishop_vote_ajax.nonce
        };

        if (targetType === 'faq') {
            data.faq_id = targetId;
            data.product_id = productId || ishop_vote_ajax.product_id || 0;
        } else if (targetType === 'post_comment') {
            data.comment_id = targetId;
            data.post_id = productId || ishop_vote_ajax.product_id || 0;
        } else {
            data.comment_id = targetId;
            data.product_id = productId || ishop_vote_ajax.product_id || 0;
        }

        $button.data('vote-pending', true);
        $group.addClass('is-vote-pending').attr('aria-busy', 'true');

        $.ajax({
            url: ishop_vote_ajax.ajax_url,
            type: 'POST',
            dataType: 'json',
            data: data,
            success: function (response) {
                if (!response.success) {
                    var responseMessage = response.data && response.data.message ? response.data.message : response.data;
                    makeNotif('error', responseMessage || 'ثبت رأی انجام نشد');
                    return;
                }

                var result = response.data;
                if (targetType === 'post_comment') {
                    $group.find('.comment__agree .value').text(result.likes);
                    $group.find('.comment__against .value').text(result.dislikes);
                    $group.find('.comment__agree')
                        .toggleClass('is-active', result.vote === 1)
                        .attr('aria-pressed', result.vote === 1 ? 'true' : 'false');
                    $group.find('.comment__against')
                        .toggleClass('is-active', result.vote === -1)
                        .attr('aria-pressed', result.vote === -1 ? 'true' : 'false');
                } else {
                    var $like = $group.find(helpfulLikeSelector);
                    var $dislike = $group.find(helpfulDislikeSelector);
                    $like.find('span').first().text(result.likes);
                    $dislike.find('span').first().text(result.dislikes);
                    setHelpfulVoteState($like, $dislike, result.vote);
                }
            },
            error: function (xhr) {
                var errorData = xhr.responseJSON && xhr.responseJSON.data;
                var errorMessage = errorData && errorData.message ? errorData.message : 'خطا در ثبت رأی';
                makeNotif('error', errorMessage);
            },
            complete: function () {
                $button.removeData('vote-pending');
                $group.removeClass('is-vote-pending').removeAttr('aria-busy');
            }
        });
    }

    var helpfulVoteSelector = [
        '.product-reviews__content-item-head-actions--like',
        '.product-reviews__content-item-head-actions--dislike',
        '.product-faq__content-item-head-actions--like',
        '.product-faq__content-item-head-actions--dislike',
        '.comment__agree',
        '.comment__against'
    ].join(', ');

    $(document).off('click.ishopHelpfulVotes', helpfulVoteSelector).on(
        'click.ishopHelpfulVotes',
        helpfulVoteSelector,
        function (event) {
            event.preventDefault();
            var $button = $(this);
            var isPostComment = $button.hasClass('comment__agree') || $button.hasClass('comment__against');
            var isFaq = $button.hasClass('product-faq__content-item-head-actions--like') ||
                $button.hasClass('product-faq__content-item-head-actions--dislike');
            var isLike = $button.hasClass('comment__agree') ||
                $button.hasClass('product-reviews__content-item-head-actions--like') ||
                $button.hasClass('product-faq__content-item-head-actions--like');
            var targetId = isPostComment
                ? $button.data('id')
                : (isFaq
                    ? $button.closest('.product-faq__content-item').data('faq-id')
                    : $button.data('comment-id'));
            var productId = isPostComment
                ? $button.data('post-id')
                : (isFaq && typeof ishop_faq_ajax !== 'undefined'
                    ? ishop_faq_ajax.product_id
                    : (typeof ishop_vote_ajax !== 'undefined' ? ishop_vote_ajax.product_id : 0));

            submitHelpfulVote(
                $button,
                isPostComment ? 'post_comment' : (isFaq ? 'faq' : 'review'),
                targetId,
                isLike ? 1 : -1,
                productId
            );
        }
    );

    function getVariationSwatchGroup($element) {
        return $element.closest('[data-ishop-variation-attribute]');
    }

    function updateSelectedColorName($group, $input) {
        var colorName = '';

        if ($input && $input.length) {
            colorName = $input.next('.color-swatch-label, .image-swatch-label').data('color-name') || '';
        }

        $group.find('.product-single--add-to-cart--selected-color').text(colorName);
    }

    // Handle every attribute configured as a color swatch, regardless of its slug.
    $(document).on('change', '.color-swatch-input', function () {
        var $input = $(this);
        var $group = getVariationSwatchGroup($input);
        var $select = $group.find('.color-select-hidden select');

        updateSelectedColorName($group, $input);
        $select.val($input.val()).trigger('change');
    });

    // Keep each color label tied to its own WooCommerce attribute value.
    $(document).on('change', '.color-select-hidden select', function () {
        var $select = $(this);
        var $group = getVariationSwatchGroup($select);
        var value = $select.val();
        var $input = value ? $group.find('.color-swatch-input[value="' + value + '"]') : $();

        updateSelectedColorName($group, $input);
    });

    // Handle every attribute configured as an image swatch, regardless of its slug.
    $(document).on('change', '.image-swatch-input', function () {
        var $input = $(this);
        var $group = getVariationSwatchGroup($input);
        var $select = $group.find('.image-select-hidden select');

        updateSelectedColorName($group, $input);
        $select.val($input.val()).trigger('change');
    });

    // Keep each image swatch label tied to its own WooCommerce attribute value.
    $(document).on('change', '.image-select-hidden select', function () {
        var $select = $(this);
        var $group = getVariationSwatchGroup($select);
        var value = $select.val();
        var $input = value ? $group.find('.image-swatch-input[value="' + value + '"]') : $();

        updateSelectedColorName($group, $input);
    });

    // Handle every attribute configured as a label swatch, regardless of its slug.
    $(document).on('change', '.size-swatch-input', function () {
        var $input = $(this);
        var $group = getVariationSwatchGroup($input);
        $group.find('.size-select-hidden select').val($input.val()).trigger('change');
    });

    $(document).on('found_variation', function (event, variation) {
        var $form = $(event.target).closest('.variations_form');

        if (variation.attributes) {
            Object.entries(variation.attributes).forEach(([name, value]) => {
                var attributeName = name.indexOf('attribute_') === 0 ? name : 'attribute_' + name;

                // Handle color swatches
                var $colorInput = $form.find('.color-swatch-input[name="' + attributeName + '"][value="' + value + '"]');
                if ($colorInput.length) {
                    $colorInput.prop('checked', true);
                    updateSelectedColorName(getVariationSwatchGroup($colorInput), $colorInput);
                }

                // Handle image swatches
                var $imageInput = $form.find('.image-swatch-input[name="' + attributeName + '"][value="' + value + '"]');
                if ($imageInput.length) {
                    $imageInput.prop('checked', true);
                    updateSelectedColorName(getVariationSwatchGroup($imageInput), $imageInput);
                }

                // Handle size swatches
                var $sizeInput = $form.find('.size-swatch-input[name="' + attributeName + '"][value="' + value + '"]');
                if ($sizeInput.length) {
                    $sizeInput.prop('checked', true);
                }
            });
        }
    });

    // Sync variation price into the sticky bar + main price, fall back to base "از X" price
    $(document).on('show_variation', function (event, variation) {
        var $buy = $(event.target).closest('.product-main-content__buy');
        var priceHtml = variation && variation.price_html ? variation.price_html : '';
        $buy.find('.ishop-sticky-bar-price').html(priceHtml);
        $buy.find('.ishop-variable-base-price').hide();
    });

    $(document).on('hide_variation reset_data', function (event) {
        var $buy = $(event.target).closest('.product-main-content__buy');
        var baseHtml = $buy.find('.ishop-variable-base-price').html() || '';
        $buy.find('.ishop-sticky-bar-price').html(baseHtml);
        $buy.find('.ishop-variable-base-price').show();
    });

    // Initialize color swatches
    $('.color-select-hidden').each(function () {
        var $select = $(this).find('select');
        var value = $select.val();
        if (value) {
            var $group = getVariationSwatchGroup($select);
            var $input = $group.find('.color-swatch-input[value="' + value + '"]');
            $input.prop('checked', true);
            updateSelectedColorName($group, $input);
        }
    });

    // Initialize image swatches
    $('.image-select-hidden').each(function () {
        var $select = $(this).find('select');
        var value = $select.val();
        if (value) {
            var $group = getVariationSwatchGroup($select);
            var $input = $group.find('.image-swatch-input[value="' + value + '"]');
            $input.prop('checked', true);
            updateSelectedColorName($group, $input);
        }
    });

    // Initialize size swatches
    $('.size-select-hidden').each(function () {
        var $select = $(this).find('select');
        var value = $select.val();
        if (value) {
            getVariationSwatchGroup($select)
                .find('.size-swatch-input[value="' + value + '"]')
                .prop('checked', true);
        }
    });

    $(document).on('click', '.reset_variations', function () {
        var $form = $(this).closest('.variations_form');
        $form
            .find('.color-swatch-input, .size-swatch-input, .image-swatch-input')
            .prop('checked', false)
            .end()
            .find('.color-select-hidden select, .size-select-hidden select, .image-select-hidden select')
            .val('')
            .trigger('change');
        $form.find('.product-single--add-to-cart--selected-color').text('');
    });

    // $('.variations_form').wc_variation_form();
    // $('.variations_form .variations select').change();

    $('.product-card--actions-addtocart-quantity-btn-plus').on('click', function () {
        var $input = $(this).siblings('input.qty');
        var val = parseInt($input.val());
        var max = parseInt($input.attr('max'));
        var step = parseInt($input.attr('step'));

        if (max && max == -1) {
            $input.val(val + step);
        } else if (max && (max <= val)) {
            $input.val(max);
        } else {
            $input.val(val + step);
        }
        $input.trigger('change');
    });

    $('.product-card--actions-addtocart-quantity-btn-minus').on('click', function () {
        var $input = $(this).siblings('input.qty');
        var val = parseInt($input.val());
        var min = parseInt($input.attr('min'));
        var step = parseInt($input.attr('step'));

        if (min && (min >= val)) {
            $input.val(min);
        } else {
            $input.val(val - step);
        }
        $input.trigger('change');
    });

    // Timer functionality
    function startCartOfferCountdown(endDate) {
        let timerInterval;

        function updateTimer() {
            const now = new Date().getTime();
            const distance = endDate - now;

            if (distance <= 0) {
                clearInterval(timerInterval);
                $('.cart-side-offer-timer--day0, .cart-side-offer-timer--day1, .cart-side-offer-timer--hour0, .cart-side-offer-timer--hour1, .cart-side-offer-timer--minute0, .cart-side-offer-timer--minute1, .cart-side-offer-timer--second0, .cart-side-offer-timer--second1').text('0');

                setEmptyCartOfferVisibility(false);
                return;
            }

            let days = Math.floor(distance / (1000 * 60 * 60 * 24));
            let hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            let minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            let seconds = Math.floor((distance % (1000 * 60)) / 1000);

            days = String(days).padStart(2, '0');
            hours = String(hours).padStart(2, '0');
            minutes = String(minutes).padStart(2, '0');
            seconds = String(seconds).padStart(2, '0');

            $('.cart-side-offer-timer--day0').text(days[0]);
            $('.cart-side-offer-timer--day1').text(days[1]);
            $('.cart-side-offer-timer--hour0').text(hours[0]);
            $('.cart-side-offer-timer--hour1').text(hours[1]);
            $('.cart-side-offer-timer--minute0').text(minutes[0]);
            $('.cart-side-offer-timer--minute1').text(minutes[1]);
            $('.cart-side-offer-timer--second0').text(seconds[0]);
            $('.cart-side-offer-timer--second1').text(seconds[1]);
        }

        updateTimer();
        timerInterval = setInterval(updateTimer, 1000);
    }

    // Empty cart: show/hide the offer box and give the full width back when the sidebar is left empty
    function setEmptyCartOfferVisibility(visible) {
        if (!$('.empty-cart-wrapper').length) return;

        var $offer = $('.cart-side-offer');
        var $sidebar = $('.purchase-sidebar');
        $offer.toggle(visible);

        var sidebarHasContent = $sidebar.children().filter(function () {
            return $(this).css('display') !== 'none';
        }).length > 0;

        $sidebar.toggle(sidebarHasContent);
        $('.purchase-wrapper').toggleClass('purchase-wrapper--full', !sidebarHasContent);
    }

    // Initialize timer (same end date as the header offer timer when it is on the page)
    function initializeTimer() {
        const $timer = $('.cart-side-offer-timer');

        if ($timer.length) {
            const $headerTimer = $('#header-offers-timer');
            const date = ($headerTimer.length && $headerTimer.attr('data-date')) ? $headerTimer.attr('data-date') : $timer.attr('data-date');
            const endDate = ishopParseOfferEndDate(date);

            if (!isNaN(endDate) && endDate > new Date().getTime()) {
                setEmptyCartOfferVisibility(true);
                startCartOfferCountdown(endDate);
            } else {
                setEmptyCartOfferVisibility(false);
            }
        }
    }

    initializeTimer();

    $('#coupon_code').on('keyup', function () {
        if ($(this).val().trim() !== '') {
            $('.cart-main-actions .coupon button').prop('disabled', false);
        } else {
            $('.cart-main-actions .coupon button').prop('disabled', true);
        }
    });

    $('.woocommerce-shipping-fields-checker-note-button').click(function () {
        $('.woocommerce-additional-fields__field-wrapper').slideToggle('fast');
    })

    // Handle comment report functionality
    $('.product-reviews__content-item-head-actions--options-report').on('click', function () {
        const $commentButton = $(this);
        const commentId = $(this).data('comment-id');

        $.ajax({
            url: $('#ajax_url').val(),
            type: 'POST',
            data: {
                action: 'handle_comment_report',
                comment_id: commentId
            },
            beforeSend: function () {
                $commentButton.css("opacity", "0.4");
            },
            success: function (response) {
                if (response.success) {
                    makeNotif('success', 'دیدگاه با موفقیت گزارش شد');
                } else {
                    makeNotif('error', response.data);
                }
                $commentButton.css("opacity", "1");
            },
            error: function () {
                makeNotif('error', 'خطا در ارسال گزارش');
                $commentButton.css("opacity", "1");
            }
        });
    });


    // Configure form based on type (question or answer)
    $(document).on('click', '[data-remodal-target="faq-form-modal"]', function () {
        var formType = $(this).data('form-type');
        var faqId = $(this).data('faq-id') || '';

        $('#faq-form-type').val(formType);
        $('#faq-id').val(faqId);
        $('.product-faq-form-wrapper .single__modal_review--main-section .product-faq__content-item-head-info').remove();

        if (formType === 'question') {
            $('#faq-form-title').text('ثبت‌ پرسش جدید');
            $('#faq-content').attr('placeholder', 'پرسش خود را در مورد محصول بنویسید');
            $('#submit-faq-form').text('ثبت پرسش');
        } else {
            var question_text = $(this).closest('.product-faq__content-item').find('.product-faq__content-item-head-info').clone();
            $('.product-faq-form-wrapper .single__modal_review--main-section').prepend(question_text);
            $('#faq-form-title').text('ثبت‌ پاسخ جدید');
            $('#faq-content').attr('placeholder', 'پاسخ خود را بنویسید');
            $('#submit-faq-form').text('ثبت پاسخ');
        }
    });

    $('#single__modal_review--cta--buy').on('click', function () {
        var inst_product_review_form = $('[data-remodal-id=product-review-form]').remodal();
        inst_product_review_form.close();
    });

    // Submit form (question or answer)
    $('#submit-faq-form').on('click', function () {
        var content = $('#faq-content').val();
        var formType = $('#faq-form-type').val();
        var faqId = $('#faq-id').val();

        if (!content) {
            makeNotif("error", formType === 'question' ? 'لطفاً پرسش خود را وارد کنید' : 'لطفاً پاسخ خود را وارد کنید');
            return;
        }

        var action = formType === 'question' ? 'submit_product_question' : 'submit_product_answer';
        var data = {
            action: action,
            nonce: ishop_faq_ajax.nonce,
            product_id: ishop_faq_ajax.product_id
        };

        if (formType === 'question') {
            data.question = content;
        } else {
            data.answer = content;
            data.faq_id = faqId;
        }

        $.ajax({
            url: ishop_faq_ajax.ajax_url,
            type: 'POST',
            data: data,
            beforeSend: function () {
                $('#submit-faq-form').prop('disabled', true).text('در حال ارسال...');
            },
            success: function (response) {
                if (response.success) {
                    makeNotif("success", response.data.message);

                    // Close the modal
                    var inst = $('[data-remodal-id=faq-form-modal]').remodal();
                    inst.close();

                    // Clear form
                    $('#faq-content').val('');

                    if (formType === 'question') {
                        // Prepend new question to the container
                        if ($('#product-faqs-container .product-faq__content-empty-faq').length) {
                            // If there were no FAQs before, replace the empty message
                            $('#product-faqs-container').html(response.data.faq_html);
                        } else {
                            // Otherwise prepend the new FAQ
                            $('#product-faqs-container').prepend(response.data.faq_html);
                        }

                        // Update counts
                        $('.product-faq__sidebar-info-average--number').text(response.data.faq_count);
                        $('.product-faq__sidebar-info-counter--item-number').first().text(response.data.faq_count);
                    } else {
                        // Append new answer to the specific FAQ
                        var $faqItem = $('.product-faq__content-item[data-faq-id="' + faqId + '"]');
                        $faqItem.find('.product-faq__content-item-answer').before(response.data.answer_html);
                    }
                } else {
                    makeNotif("error", response.data);
                }
            },
            error: function () {
                makeNotif("error", 'خطا در ارسال. لطفاً دوباره تلاش کنید');
            },
            complete: function () {
                $('#submit-faq-form').prop('disabled', false).text(
                    formType === 'question' ? 'ثبت پرسش' : 'ثبت پاسخ'
                );
            }
        });
    });

    // Filter and sort FAQs with AJAX
    $('input[name="faq-order"]').on('change', function () {
        var sortBy = $(this).val();
        var filter = '';

        // Determine if this is a filter or sort
        if (sortBy === 'buyers_only' || sortBy === 'with_images' || sortBy === 'with_voice') {
            filter = sortBy;
            sortBy = 'newest'; // Default sort when filtering
        }

        $.ajax({
            url: ishop_faq_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'load_product_faqs',
                nonce: ishop_faq_ajax.nonce,
                product_id: ishop_faq_ajax.product_id,
                sort_by: sortBy,
                filter: filter
            },
            beforeSend: function () {
                $('#product-faqs-container').css("filter", "blur(1px)");
                $('#product-faqs-container').css("opacity", "0.6");
            },
            success: function (response) {
                if (response.success) {
                    // Update the FAQ container with the new HTML
                    $('#product-faqs-container').html(response.data.faqs_html);

                    // Update counts
                    $('.product-faq__sidebar-info-average--number').text(response.data.counts.total);
                    $('.product-faq__sidebar-info-counter--item-number').eq(0).text(response.data.counts.total);
                    $('.product-faq__sidebar-info-counter--item-number').eq(1).text(response.data.counts.buyers);
                    $('.product-faq__sidebar-info-counter--item-number').eq(2).text(response.data.counts.users);

                    $('#product-faqs-container').css("filter", "none");
                    $('#product-faqs-container').css("opacity", "1");
                } else {
                    makeNotif("error", response.data);
                    $('#product-faqs-container').css("filter", "none");
                    $('#product-faqs-container').css("opacity", "1");
                }
            },
            error: function () {
                $('#product-faqs-container').css("filter", "none");
                $('#product-faqs-container').css("opacity", "1");
            }
        });
    });

    // Update selected delivery text when date or time changes
    function updateSelectedDelivery() {
        var selectedDate = $('input[name="delivery_date"]:checked').val() || '';
        var selectedTime = $('input[name="delivery_time"]:checked').val() || '';

        if (selectedDate && selectedTime) {
            $('#selected-delivery-text').text(selectedDate + ' ساعت ' + selectedTime);
        } else {
            $('#selected-delivery-text').text('انتخاب‌نشده‌');
        }
    }

    // Disable today's time slots whose start hour has already passed
    function syncDeliveryTimeSlots() {
        var currentHour = parseInt($('.checkout-main-delivery-time').attr('data-current-hour'));

        // Today has no slot left -> disable today's date too
        var $today = $('input[name="delivery_date"][data-today="1"]');
        if ($today.length && !isNaN(currentHour)) {
            var todayHasSlot = $('input[name="delivery_time"]').filter(function () {
                return parseInt($(this).attr('data-start-hour')) > currentHour;
            }).length > 0;
            if (!todayHasSlot && $today.is(':checked')) {
                $today.prop('checked', false);
            }
            $today.prop('disabled', !todayHasSlot);
            $today.closest('.checkout-main-delivery-time--body-date-item').toggleClass('checkout-main-delivery-time--body-date-item--disabled', !todayHasSlot);
        }

        var isToday = $('input[name="delivery_date"]:checked').attr('data-today') === '1';

        $('input[name="delivery_time"]').each(function () {
            var passed = isToday && !isNaN(currentHour) && parseInt($(this).attr('data-start-hour')) <= currentHour;
            if (passed && $(this).is(':checked')) {
                $(this).prop('checked', false);
            }
            $(this).prop('disabled', passed);
            $(this).closest('.checkout-main-delivery-time--body-time-item').toggleClass('checkout-main-delivery-time--body-time-item--disabled', passed);
        });

        updateSelectedDelivery();
    }

    // Listen for changes
    $(document.body).on('change', 'input[name="delivery_date"], input[name="delivery_time"]', updateSelectedDelivery);
    $(document.body).on('change', 'input[name="delivery_date"]', syncDeliveryTimeSlots);
    $(document.body).on('updated_checkout', syncDeliveryTimeSlots);
    syncDeliveryTimeSlots();

    // Show/hide delivery-time block based on the chosen shipping method
    function toggleDeliveryBlock() {
        var $b = $('.checkout-main-delivery-time');
        if (!$b.length) return;

        var allow = $b.attr('data-shipping-methods');
        if (allow === 'all') {
            $b.show();
            return;
        }

        var list = [];
        try { list = JSON.parse(allow) || []; } catch (e) { list = []; }

        // No methods configured -> behave like "all"
        if (!list.length) {
            $b.show();
            return;
        }

        var chosen = $('input[name^="shipping_method"]:checked').val();
        if (!chosen) {
            // Single-method packages render a hidden input instead of a radio
            chosen = $('input[name^="shipping_method"][type="hidden"]').val();
        }

        if (chosen && list.indexOf(chosen) !== -1) {
            $b.show();
        } else {
            $b.hide();
        }
    }

    $(document.body).on('change', 'input[name^="shipping_method"]', toggleDeliveryBlock)
        .on('updated_checkout', toggleDeliveryBlock);
    toggleDeliveryBlock();

    // Validate before checkout submission
    $('form.checkout').on('checkout_place_order', function () {
        if (!$('.checkout-main-delivery-time:visible').length) {
            // Block hidden for the chosen shipping method -> skip delivery validation
        } else {
        if ($('input[name="delivery_date"]').length && !$('input[name="delivery_date"]:checked').length) {
            makeNotif("error", 'لطفا تاریخ تحویل را انتخاب کنید');
            return false;
        }
        if ($('input[name="delivery_time"]').length && !$('input[name="delivery_time"]:checked').length) {
            makeNotif("error", 'لطفا زمان تحویل را انتخاب کنید');
            return false;
        }
        }
        if ($('input[name="shipping-geo-location"]').length > 0 && $('input[name="shipping-geo-location"]').val() == '') {
            makeNotif("error", 'لطفا محل تحویل را در نقشه انتخاب کنید');
            return false;
        }

        return true;
    });


    $('.add-to-future-cart').on('click', function (e) {
        e.preventDefault();

        const $button = $(this);
        const productId = $button.data('product-id');
        const quantity = 1;
        const variationId = $button.data('variation-id') || 0;

        $.ajax({
            url: $('#ajax_url').val(),
            method: 'POST',
            data: {
                action: 'add_to_future_cart',
                nonce: ishop_future_cart.nonce,
                product_id: productId,
                quantity: quantity,
                variation_id: variationId,
            },
            beforeSend: function () {
                $button.closest('.woocommerce-cart-form__cart-item').css("opacity", "0.5");
            },
            success: function (response) {
                if (response.data.success) {
                    makeNotif("success", response.data.message);
                } else {
                    makeNotif("error", response.data.message);
                }
                $button.closest('.woocommerce-cart-form__cart-item').css("opacity", "1");
                $('[name="update_cart"]').prop('disabled', false).trigger('click');
            },
            error: function () {
                makeNotif("error", 'خطا در افزودن به سبد خرید آینده. لطفا دوباره تلاش کنید');
                $button.closest('.woocommerce-cart-form__cart-item').css("opacity", "1");
                $('[name="update_cart"]').prop('disabled', false).trigger('click');
            }
        });
    });

    // Remove from future cart
    $('.future-cart-remove').on('click', function (e) {
        e.preventDefault();

        const $button = $(this);
        const futureCartId = $button.data('future-cart-id');
        const productId = $button.data('product-id');
        const variationId = $button.data('variation-id') || 0;

        let data = {
            action: 'remove_from_future_cart',
            nonce: ishop_future_cart.nonce
        };

        // Use future cart ID if available, otherwise use product/variation IDs
        if (futureCartId) {
            data.future_cart_id = futureCartId;
        } else {
            data.product_id = productId;
            data.variation_id = variationId;
        }

        $.ajax({
            url: $('#ajax_url').val(),
            method: 'POST',
            data: data,
            beforeSend: function () {
                $button.closest('.woocommerce-cart-form__cart-item').css("opacity", "0.5");
            },
            success: function (response) {
                if (response.data.success) {
                    makeNotif("success", response.data.message);
                    $button.closest('.woocommerce-cart-form__cart-item').fadeOut(300, function () {
                        $(this).remove();
                        updateFutureCartCount();
                    });
                } else {
                    makeNotif("error", response.data.message);
                    $button.closest('.woocommerce-cart-form__cart-item').css("opacity", "1");
                }
            },
            error: function () {
                makeNotif("error", 'خطا در حذف از سبد خرید آینده. لطفا دوباره تلاش کنید');
                $button.closest('.woocommerce-cart-form__cart-item').css("opacity", "1");
            }
        });
    });

    // Empty future cart
    $('.empty-future-cart').on('click', function (e) {
        e.preventDefault();

        $.ajax({
            url: $('#ajax_url').val(),
            method: 'POST',
            data: {
                action: 'empty_future_cart',
                nonce: ishop_future_cart.nonce
            },
            beforeSend: function () {
                $('.purchase-main').css("opacity", "0.5");
            },
            success: function (response) {
                if (response.data.success) {
                    makeNotif("success", response.data.message);
                    // Reload the page to show empty cart
                    window.location.reload();
                } else {
                    makeNotif("error", response.data.message);
                    $('.purchase-main').css("opacity", "1");
                }
            },
            error: function () {
                makeNotif("error", 'خطا در خالی کردن سبد خرید آینده. لطفا دوباره تلاش کنید');
                $('.purchase-main').css("opacity", "1");
            }
        });
    });

    // Add to cart from future cart
    $('.add-to-current-cart').on('click', function (e) {
        e.preventDefault();

        const $button = $(this);
        const futureCartId = $button.data('future-cart-id');
        const productId = $button.data('product-id');
        const productVariationId = $button.data('product-variation-id');

        $.ajax({
            url: $('#ajax_url').val(),
            method: 'POST',
            data: {
                action: 'move_to_cart',
                nonce: ishop_future_cart.nonce,
                future_cart_id: futureCartId
            },
            beforeSend: function () {
                $button.closest('.woocommerce-cart-form__cart-item').css("opacity", "0.5");
            },
            success: function (response) {
                if (response.data.success) {
                    makeNotif("success", response.data.message);
                    $button.closest('.woocommerce-cart-form__cart-item').fadeOut(300, function () {
                        $(this).remove();
                        updateFutureCartCount();
                        updateCartCount();
                    });
                } else {
                    makeNotif("error", response.data.message);
                    $button.closest('.woocommerce-cart-form__cart-item').css("opacity", "1");
                }
            },
            error: function () {
                makeNotif("error", 'خطا در انتقال به سبد خرید. لطفا دوباره تلاش کنید');
                $button.closest('.woocommerce-cart-form__cart-item').css("opacity", "1");
            }
        });
    });

    // Add all products from future cart to cart
    $('.add-all-to-cart').on('click', function (e) {
        e.preventDefault();

        $.ajax({
            url: $('#ajax_url').val(),
            method: 'POST',
            data: {
                action: 'add_all_from_future_cart_to_cart',
                nonce: ishop_future_cart.nonce
            },
            beforeSend: function () {
                $('.purchase-main').css("opacity", "0.5");
            },
            success: function (response) {
                if (response.data.success) {
                    makeNotif("success", response.data.message);
                    // Reload the page to show updated carts
                    window.location.reload();
                } else {
                    makeNotif("error", response.data.message);
                    $('.purchase-main').css("opacity", "1");
                }
            },
            error: function () {
                makeNotif("error", 'خطا در انتقال محصولات به سبد خرید. لطفا دوباره تلاش کنید');
                $('.purchase-main').css("opacity", "1");
            }
        });
    });

    // Add all products from cart to future cart
    $('.add-all-to-future-cart').on('click', function (e) {
        e.preventDefault();

        $.ajax({
            url: $('#ajax_url').val(),
            method: 'POST',
            data: {
                action: 'add_all_to_future_cart',
                nonce: ishop_future_cart.nonce
            },
            beforeSend: function () {
                $('.woocommerce-cart-form').css("opacity", "0.5");
            },
            success: function (response) {
                if (response.data.success) {
                    makeNotif("success", response.data.message);
                    // Reload the page to show updated carts
                    window.location.reload();
                } else {
                    makeNotif("error", response.data.message);
                    $('.woocommerce-cart-form').css("opacity", "1");
                }
            },
            error: function () {
                makeNotif("error", 'خطا در انتقال محصولات به سبد خرید آینده. لطفا دوباره تلاش کنید');
                $('.woocommerce-cart-form').css("opacity", "1");
            }
        });
    });


    // Helper function to update the future cart count
    function updateFutureCartCount() {
        const $count = $('.cart-title-count');
        let count = parseInt($count.text()) - 1;
        if (count < 0) count = 0;
        $count.text(count);

        // If cart is empty, show empty cart message
        if (count === 0 && $('.woocommerce-cart-form__cart-item').length === 0) {
            $('.purchase-main').html(`
                <div class="empty-cart-wrapper">
                    <div class="empty-cart-image">
                            <svg width="164" height="132" viewBox="0 0 164 132" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M49.6732 74.1447C40.5595 75.1589 32.3257 68.5742 31.3114 59.4605C30.2972 50.3468 36.8819 42.1129 45.9957 41.0987C55.1094 40.0845 63.3432 46.6692 64.3574 55.7829C65.3717 64.8967 58.787 73.1305 49.6732 74.1447ZM46.5763 46.3165C40.3498 47.0094 35.8363 52.6533 36.5292 58.8798C37.2222 65.1064 42.866 69.6199 49.0926 68.9269C55.3191 68.234 59.8326 62.5902 59.1397 56.3636C58.4467 50.137 52.8029 45.6236 46.5763 46.3165Z" fill="#EBEEF3" />
                            <path d="M45.0349 64.0979C44.1653 64.1946 43.2453 63.8392 42.6693 63.0933C41.7994 61.9224 42.004 60.2797 43.175 59.4098L45.6406 57.5155C45.8995 57.3106 46.0077 57.0168 45.9767 56.7385L45.6167 53.5035C45.458 52.0773 46.509 50.763 47.9352 50.6043C49.3614 50.4456 50.6719 51.4619 50.8306 52.8881L51.1906 56.1231C51.4268 58.245 50.5034 60.3903 48.8145 61.6699L46.3141 63.5681C45.9625 63.889 45.4871 64.0475 45.0349 64.0979Z" fill="#EBEEF3" />
                            <path d="M61.2682 83.4205L40.3971 85.7432C24.3263 87.5317 20.5024 80.3858 18.9281 73.2008L14.0004 52.6548C13.1997 48.9406 12.4605 43.5643 15.6639 39.1228C18.4075 35.2958 23.4047 33.0494 30.9183 32.2132L58.7465 29.1163C66.2949 28.2762 71.6676 29.4039 75.1467 32.5031C79.2134 36.1356 79.7091 41.539 79.7368 45.2688L79.4545 66.4651C79.4983 73.8203 77.339 81.6321 61.2682 83.4205ZM31.499 37.431C25.6202 38.0852 21.7129 39.6822 19.9161 42.2064C18.4206 44.2745 18.1854 47.2236 19.1176 51.4866L24.0453 72.0327C25.256 77.5325 27.2976 81.9538 39.8203 80.5602L60.6914 78.2375C73.2141 76.8439 74.2375 72.1167 74.2134 66.5201L74.4957 45.3238C74.4757 41.0297 73.5978 38.2044 71.6804 36.4809C69.3687 34.3787 65.2059 33.6799 59.3272 34.3341L31.499 37.431Z" fill="#EBEEF3" />
                            <path d="M61.0202 33.7223C59.594 33.8811 58.2797 32.83 58.121 31.4038L57.5868 26.6034C57.1803 22.951 55.2201 19.5771 52.232 17.4093C49.2053 15.2105 45.4947 14.4614 41.8113 15.2234C35.6158 16.5116 30.832 23.5237 31.5753 30.2025L31.9508 33.5766C32.1095 35.0028 31.0584 36.3172 29.6322 36.4759C28.206 36.6346 26.8917 35.5835 26.733 34.1573L26.3536 30.7484C25.3123 21.3911 31.9006 11.9243 40.7437 10.0598C45.9073 8.99217 51.0983 10.0696 55.3157 13.1571C59.4905 16.1789 62.2317 20.8745 62.8046 26.0228L63.3388 30.8231C63.4975 32.2493 62.4464 33.5636 61.0202 33.7223Z" fill="#EBEEF3" />
                            <path d="M158.97 57.7979C161.25 38.3833 147.185 20.8646 127.737 18.8942L108.985 16.9943C90.5008 15.1216 73.7744 28.0171 70.8832 46.3692L67.9163 65.2016C64.7788 85.1165 79.0713 103.558 99.1392 105.488L118.65 107.364C137.605 109.187 154.54 95.5202 156.761 76.6068L158.97 57.7979Z" fill="url(#paint0_linear_1299_2723)" />
                            <path d="M158.97 57.7979C161.25 38.3833 147.185 20.8646 127.737 18.8942L108.985 16.9943C90.5008 15.1216 73.7744 28.0171 70.8832 46.3692L67.9163 65.2016C64.7788 85.1165 79.0713 103.558 99.1392 105.488L118.65 107.364C137.605 109.187 154.54 95.5202 156.761 76.6068L158.97 57.7979Z" fill="black" fill-opacity="0.14" />
                            <path d="M146.839 56.0323C148.815 36.9351 134.82 19.8992 115.702 18.1297L107.255 17.3478C88.8862 15.6475 72.43 28.6978 69.9008 46.9707L67.2898 65.8344C64.6001 85.2664 78.6333 103.028 98.1605 104.906L107.258 105.781C126.128 107.596 142.928 93.846 144.879 74.9892L146.839 56.0323Z" fill="url(#paint1_linear_1299_2723)" stroke="url(#paint2_linear_1299_2723)" />
                            <path d="M99.7273 48.7337C100.429 44.6109 97.78 41.0303 93.9122 40.7648C89.8334 40.4973 85.9458 44.0167 85.2106 48.3686C84.5809 52.7214 87.0525 56.0709 90.9204 56.3365C95.1046 56.605 98.9756 53.2001 99.7273 48.7337Z" fill="white" />
                            <path d="M118.231 57.6104C122.182 57.3032 125.664 53.6653 126.05 49.5395C126.452 45.2993 123.065 41.7118 119.203 42.1345C115.235 42.5563 111.858 46.1952 111.473 50.3209C111.054 54.6757 114.069 57.9156 118.231 57.6104Z" fill="white" />
                            <path d="M84.6565 73.0522C84.7425 72.3708 85.0667 71.7418 85.5718 71.2764L86.5837 70.3442C95.7062 61.9399 110.198 63.7681 116.947 74.1748L117.696 75.3291C118.069 75.9053 118.227 76.5952 118.141 77.2766C117.816 79.8536 114.534 80.7456 112.949 78.6876L110.748 75.83C106.281 70.0293 97.9445 68.9775 92.1769 73.4871L89.3356 75.7086C87.2893 77.3085 84.3314 75.6292 84.6565 73.0522Z" fill="white" />
                            <ellipse cx="112.473" cy="128.713" rx="34.5003" ry="2.78692" fill="#EBEEF3" />
                            <defs>
                                <linearGradient id="paint0_linear_1299_2723" x1="154.713" y1="19.4696" x2="97.4909" y2="117.881" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="#F4243C" />
                                    <stop offset="0.831735" stop-color="#E21931" />
                                    <stop offset="1" stop-color="#D11127" />
                                </linearGradient>
                                <linearGradient id="paint1_linear_1299_2723" x1="142.437" y1="17.6266" x2="80.5435" y2="109.819" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="#F4243C" />
                                    <stop offset="0.831735" stop-color="#EF2139" />
                                    <stop offset="1" stop-color="#D11127" />
                                </linearGradient>
                                <linearGradient id="paint2_linear_1299_2723" x1="142.858" y1="2.98688" x2="110.09" y2="43.6026" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="white" stop-opacity="0.4" />
                                    <stop offset="1" stop-color="white" stop-opacity="0" />
                                </linearGradient>
                            </defs>
                        </svg>
                    </div>
                    <div class="empty-cart-title">سبد خرید‌ آینده شما‌ خالـیست</div>
                    <p class="empty-cart-description">می‌توانید برای مشاهده محصولات بیشتر به صـفحات زیر بروید</p>
                    <div class="empty-cart-links">
                        <a href="${$('#shop_url').val()}">
                            <span>مشاهده همه محصولات</span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="11" viewBox="0 0 10 11" fill="none">
                                <path d="M6.25026 8.79922L3.53359 6.08255C3.21276 5.76172 3.21276 5.23672 3.53359 4.91589L6.25026 2.19922" stroke="#F03A50" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </a>
                        <a href="${$('#offers_url').val()}">
                            <span>محصولات شگفت‌انگیز</span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="11" viewBox="0 0 10 11" fill="none">
                                <path d="M6.25026 8.79922L3.53359 6.08255C3.21276 5.76172 3.21276 5.23672 3.53359 4.91589L6.25026 2.19922" stroke="#F03A50" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </a>
                    </div>
                </div>
            `);
        }
    }


    function updateCartCount() {
        const $cartCount = $('.cart-count');
        if ($cartCount.length) {
            let count = parseInt($cartCount.text()) + 1;
            $cartCount.text(count);
        }
    }



    $('.product-reviews__content-item-body--description').each(function () {
        var $this = $(this);
        var maxHeight = 85;

        if ($this.outerHeight() > maxHeight) {
            $this.css({
                'max-height': maxHeight + 'px',
                'overflow': 'hidden',
                'position': 'relative'
            });

            var btn = $('<button class="show-more-btn-comment"><svg width="26" height="19" viewBox="0 0 26 19" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="0.113281" y="0.59375" width="25.1514" height="17.75" rx="5" fill="#E3F3EC"/><path d="M16.2444 7.34961L13.256 10.3379C12.9031 10.6909 12.3256 10.6909 11.9727 10.3379L8.98438 7.34961" stroke="#3EB580" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>نمایش بیشتر</button>').css({
                'background': '#ffffff',
                'border': 'none',
                'padding': '2px 0px',
                'cursor': 'pointer',
                'margin-top': '5px',
                'display': 'flex',
                'align-items': 'center',
                'gap': '10px',
                'color': '#021959',
                'font-size': '11px',
                'font-weight': '600'
            });

            $this.after(btn);

            btn.on('click', function () {
                if ($this.hasClass('expanded')) {
                    $this.removeClass('expanded').css('max-height', maxHeight + 'px');
                    $(this).html('<svg width="26" height="19" viewBox="0 0 26 19" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="0.113281" y="0.59375" width="25.1514" height="17.75" rx="5" fill="#E3F3EC"/><path d="M16.2444 7.34961L13.256 10.3379C12.9031 10.6909 12.3256 10.6909 11.9727 10.3379L8.98438 7.34961" stroke="#3EB580" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>نمایش بیشتر');
                } else {
                    $this.addClass('expanded').css('max-height', 'none');
                    $(this).html('<svg width="26" height="19" viewBox="0 0 26 19" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="0.113281" y="0.59375" width="25.1514" height="17.75" rx="5" fill="#E3F3EC"/><path d="M8.98219 10.1465L11.9705 7.15815C12.3234 6.80523 12.9009 6.80523 13.2539 7.15815L16.2422 10.1465" stroke="#3EB580" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>نمایش کمتر');
                }
            });
        }
    });


    // Find all countdown timer elements
    $('.product-special-vertical--detail-timer-wrapper').each(function () {
        const timerWrapper = $(this);
        const saleEndTimestamp = parseInt(timerWrapper.data('sale-end')) * 1000; // Convert to milliseconds

        // Only proceed if we have a valid sale end date
        if (saleEndTimestamp) {
            // Set up interval for this specific timer
            const timerId = setInterval(function () {
                updateTimer(timerWrapper, saleEndTimestamp);
            }, 1000);

            // Store timer ID for potential cleanup
            timerWrapper.data('timer-id', timerId);

            // Initial update
            updateTimer(timerWrapper, saleEndTimestamp);
        } else {
            // Hide timer if no sale end date
            timerWrapper.closest('.product-special-vertical--detail-timer').hide();
        }
    });

    // Function to update a specific timer
    function updateTimer(timerWrapper, endTime) {
        const now = new Date().getTime();
        const timeLeft = endTime - now;

        if (timeLeft <= 0) {
            // Sale has ended
            clearInterval(timerWrapper.data('timer-id'));
            timerWrapper.closest('.product-special-vertical--detail-timer').hide();
            return;
        }

        // Calculate time components
        const days = Math.floor(timeLeft / (1000 * 60 * 60 * 24));
        const hours = Math.floor((timeLeft % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((timeLeft % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((timeLeft % (1000 * 60)) / 1000);

        // Format as two digits
        const formattedDays = days.toString().padStart(2, '0');
        const formattedHours = hours.toString().padStart(2, '0');
        const formattedMinutes = minutes.toString().padStart(2, '0');
        const formattedSeconds = seconds.toString().padStart(2, '0');

        // Update DOM elements
        timerWrapper.find('.product-special-vertical--detail-timer--day1').text(formattedDays.charAt(0));
        timerWrapper.find('.product-special-vertical--detail-timer--day2').text(formattedDays.charAt(1));

        timerWrapper.find('.product-special-vertical--detail-timer--hour1').text(formattedHours.charAt(0));
        timerWrapper.find('.product-special-vertical--detail-timer--hour2').text(formattedHours.charAt(1));

        timerWrapper.find('.product-special-vertical--detail-timer--minute1').text(formattedMinutes.charAt(0));
        timerWrapper.find('.product-special-vertical--detail-timer--minute2').text(formattedMinutes.charAt(1));

        timerWrapper.find('.product-special-vertical--detail-timer--second1').text(formattedSeconds.charAt(0));
        timerWrapper.find('.product-special-vertical--detail-timer--second2').text(formattedSeconds.charAt(1));
    }

    // Handle product notification form submission (stock availability / sale)
    function ishopSubmitProductNotification($trigger, options) {
        const container = $trigger.closest('.product-main-content__non-existent');
        const productId = container.data('product-id');
        const prefix = options.prefix;
        let notificationMethods = [];

        // Selectors are scoped to the container: the out-of-stock form and the
        // discount modal can both be present on the same product page.
        if (container.find('#' + prefix + '_email').is(':checked')) {
            notificationMethods.push({
                type: 'email',
                value: container.find('input[name="' + prefix + '_email_value"]').val()
            });
        }

        if (container.find('#' + prefix + '_sms').is(':checked')) {
            notificationMethods.push({
                type: 'sms',
                value: container.find('input[name="' + prefix + '_sms_value"]').val()
            });
        }

        if (notificationMethods.length === 0) {
            makeNotif('warning', 'لطفا حداقل یک روش اطلاع‌رسانی را انتخاب کنید.');
            return;
        }

        $.ajax({
            type: 'POST',
            url: options.ajaxUrl,
            data: {
                action: options.action,
                product_id: productId,
                notification_methods: JSON.stringify(notificationMethods),
                security: options.nonce
            },
            beforeSend: function () {
                $trigger.addClass('loading');
            },
            success: function (response) {
                $trigger.removeClass('loading');

                if (response.success) {
                    container.find('.product-main-content__non-existent-notification').html(
                        '<div class="stock-notification-success">' + response.data.message + '</div>'
                    );
                } else {
                    makeNotif('error', response.data.message);
                }
            },
            error: function () {
                $trigger.removeClass('loading');
                makeNotif('error', 'خطا در ارتباط با سرور. لطفا مجددا تلاش کنید.');
            }
        });
    }

    $(document).on('click', '.submit-stock-notif', function (e) {
        e.preventDefault();

        if (typeof stock_notification_register === 'undefined') {
            return;
        }

        ishopSubmitProductNotification($(this), {
            prefix: 'stock_notif',
            action: 'register_stock_notification',
            ajaxUrl: stock_notification_register.ajax_url,
            nonce: stock_notification_register.register_stock_notification_nonce
        });
    });

    $(document).on('click', '.submit-sale-notif', function (e) {
        e.preventDefault();

        if (typeof sale_notification_register === 'undefined') {
            return;
        }

        ishopSubmitProductNotification($(this), {
            prefix: 'sale_notif',
            action: 'register_sale_notification',
            ajaxUrl: sale_notification_register.ajax_url,
            nonce: sale_notification_register.register_sale_notification_nonce
        });
    });


    $('.thankyou-cupon-inner--action-button').on('click', function () {
        var copyText = $(this).attr('data-copy-context');

        var tempInput = $('<input>');
        $('body').append(tempInput);
        tempInput.val(copyText).select();
        document.execCommand('copy');
        tempInput.remove();

        makeNotif('success', 'کد تخفیف با موفقیت کپی شد!');
    });
    // Mobile filter functionality (only active under 992px)
    function openMobileFilter() {
        if ($(window).width() < 992) {
            $('.archive-content__side').addClass('active');
            $('.mobile-filter-backdrop').addClass('active');
            $('body').css('overflow', 'hidden');
        }
    }

    function closeMobileFilter() {
        if ($(window).width() < 992) {
            $('.archive-content__side').removeClass('active');
            $('.mobile-filter-backdrop').removeClass('active');
            $('body').css('overflow', '');
        }
    }

    // Open filter button
    $('#mobile-filter-toggle-btn').click(function () {
        openMobileFilter();
    });

    // Backdrop click to close
    $('.mobile-filter-backdrop').click(function () {
        closeMobileFilter();
    });

    // Drag to close functionality
    let startY = 0;
    let currentY = 0;
    let isDragging = false;
    let canDrag = false;
    const dragThreshold = 100;
    const $filterPanel = $('.archive-content__side');
    const $dragHandle = $('.mobile-filter-drag-handle');

    // Function to check if panel is scrolled to top
    function isPanelAtTop() {
        return $filterPanel.scrollTop() === 0;
    }

    // Start drag on handle
    $dragHandle.on('touchstart mousedown', function (e) {
        if ($(window).width() >= 992) return;

        // Only allow drag if panel is scrolled to top
        if (!isPanelAtTop()) return;

        isDragging = true;
        canDrag = true;
        startY = e.type === 'touchstart' ? e.touches[0].clientY : e.clientY;
        currentY = startY;

        // Remove transition for smooth dragging
        $filterPanel.addClass('dragging');

        // Prevent default to avoid scroll issues
        e.preventDefault();
        e.stopPropagation();
    });

    // Handle drag movement - move entire filter section with finger
    $(document).on('touchmove mousemove', function (e) {
        if (!isDragging || !canDrag || $(window).width() >= 992) return;

        e.preventDefault();
        e.stopPropagation();

        currentY = e.type === 'touchmove' ? e.touches[0].clientY : e.clientY;
        const deltaY = currentY - startY;

        // Only drag down, not up - physically move the entire filter section
        if (deltaY >= 0) {
            // Move panel down with finger - entire section follows
            $filterPanel[0].style.transform = `translateY(${deltaY}px)`;

            // Fade backdrop as you drag down
            const opacity = Math.max(0, 1 - (deltaY / 300));
            $('.mobile-filter-backdrop')[0].style.opacity = opacity;
        }
    });

    $(document).on('touchend mouseup', function (e) {
        if (!isDragging || $(window).width() >= 992) return;

        isDragging = false;
        canDrag = false;
        const deltaY = currentY - startY;

        // Re-enable transition for snap back animation
        $filterPanel.removeClass('dragging');

        if (deltaY > dragThreshold) {
            // Close with smooth animation
            closeMobileFilter();
            setTimeout(() => {
                $filterPanel[0].style.transform = '';
                $('.mobile-filter-backdrop')[0].style.opacity = '';
            }, 400);
        } else {
            // Snap back to open position
            $filterPanel[0].style.transform = 'translateY(0)';
            $('.mobile-filter-backdrop')[0].style.opacity = '1';
        }
    });

    var swiper = new Swiper(".side-menu-popularcat-slider", {
        slidesPerView: 4.25,
        spaceBetween: 9,
    });

    var swiper = new Swiper(".side-menu-brand-slider", {
        slidesPerView: 7.25,
        spaceBetween: 0,
    });

    $('.mobile-side-menu-body-categories-inner-parent-item').click(function () {
        var mobile_menu_cat_id = $(this).data('mobile-menu-cat');
        $('.mobile-side-menu-body-categories-inner-parent-item').removeClass('mobile-side-menu-body-categories-inner-parent-item--active');
        $('.mobile-side-menu-body-categories-inner-children').removeClass('mobile-side-menu-body-categories-inner-children--active');
        $(this).addClass('mobile-side-menu-body-categories-inner-parent-item--active');
        $('.mobile-side-menu-body-categories-inner-children[data-mobile-menu-cat="' + mobile_menu_cat_id + '"]').addClass('mobile-side-menu-body-categories-inner-children--active');
    });


    // Initialize mobile dropdowns
    function initMobileDropdowns() {
        // Remove any existing event listeners to prevent duplicates
        $('.mobile-dropdown-item.has-children .dropdown-arrow').off('click.dropdown');

        // Attach click event only to arrow buttons
        $('.mobile-dropdown-item.has-children .dropdown-arrow').on('click.dropdown', function (e) {
            e.preventDefault();
            e.stopPropagation();

            const $arrow = $(this);
            const $item = $arrow.closest('.mobile-dropdown-item');

            toggleDropdown($item);
        });

        // Prevent link clicks from bubbling up
        $('.mobile-dropdown-trigger a').on('click.dropdown', function (e) {
            e.stopPropagation();
            // Allow the default action (navigation) to proceed
        });
    }

    // Toggle dropdown function
    function toggleDropdown($item) {
        const $content = $item.children('.mobile-dropdown-content');
        if ($content.length === 0) return;

        const isActive = $item.hasClass('active');
        const $arrow = $item.children('.mobile-dropdown-trigger').find('.dropdown-arrow');

        if (isActive) {
            // Collapse this item and all nested items
            collapseSection($content);
            $item.removeClass('active');
            $arrow.attr('aria-expanded', 'false');

            // Collapse all nested active items
            $item.find('.mobile-dropdown-item.active').each(function () {
                const $nestedItem = $(this);
                const $nestedContent = $nestedItem.children('.mobile-dropdown-content');
                if ($nestedContent.length) {
                    collapseSection($nestedContent);
                }
                $nestedItem.removeClass('active');
                $nestedItem.find('.dropdown-arrow').attr('aria-expanded', 'false');
            });
        } else {
            // Expand this item
            $item.addClass('active');
            $arrow.attr('aria-expanded', 'true');
            expandSection($content);
        }
    }

    // Expand section with animation
    function expandSection($element) {
        // Get the height of the content
        $element.css({
            'height': 'auto',
            'opacity': '1'
        });
        const sectionHeight = $element[0].scrollHeight;

        // Reset to collapsed state
        $element.css({
            'height': '0px',
            'opacity': '0'
        });

        // Force reflow
        $element[0].offsetHeight;

        // Add animation class and set target height
        $element.addClass('animating');

        // Use setTimeout to ensure the transition happens
        setTimeout(function () {
            $element.css({
                'height': sectionHeight + 'px',
                'opacity': '1'
            });
        }, 10);

        // Clean up after animation
        $element.one('transitionend', function (e) {
            if (e.originalEvent.propertyName === 'height') {
                $element.css('height', 'auto');
                $element.removeClass('animating');
            }
        });
    }

    // Collapse section with animation
    function collapseSection($element) {
        const sectionHeight = $element[0].scrollHeight;

        // Set explicit height before collapsing
        $element.css('height', sectionHeight + 'px');

        // Force reflow
        $element[0].offsetHeight;

        // Add animation class and collapse
        $element.addClass('animating');

        // Use setTimeout to ensure the transition happens
        setTimeout(function () {
            $element.css({
                'height': '0px',
                'opacity': '0'
            });
        }, 10);

        // Clean up after animation
        $element.one('transitionend', function (e) {
            if (e.originalEvent.propertyName === 'height') {
                $element.removeClass('animating');
            }
        });
    }

    // Optional: Close dropdown when clicking outside
    $(document).on('click.dropdown-outside', function (e) {
        if (!$(e.target).closest('.mobile-dropdown-menu').length) {
            // Close all open dropdowns (optional behavior)
            // Comment out if you want dropdowns to stay open
            /*
            $('.mobile-dropdown-item.active').each(function() {
                const $item = $(this);
                const $content = $item.children('.mobile-dropdown-content');
                if ($content.length) {
                    collapseSection($content);
                }
                $item.removeClass('active');
                $item.find('.dropdown-arrow').attr('aria-expanded', 'false');
            });
            */
        }
    });

    // Initialize on document ready
    initMobileDropdowns();

    // Reinitialize if content is dynamically loaded (useful for AJAX)
    $(document).on('contentUpdated', function () {
        initMobileDropdowns();
    });

});


/* ==========================================================================
   Archive price filter
   ========================================================================== */

(function ($) {
    'use strict';

    $(function () {
        var slider = document.getElementById('range_slider_price');
        var minInput = document.getElementById('ishop-archive-filter-price-min');
        var maxInput = document.getElementById('ishop-archive-filter-price-max');

        if (!slider || !minInput || !maxInput || typeof window.noUiSlider === 'undefined' || slider.noUiSlider) {
            return;
        }

        var floor = parseInt(minInput.getAttribute('data-floor'), 10);
        var ceil = parseInt(maxInput.getAttribute('data-ceil'), 10);
        var selectedMin = parseInt(minInput.value, 10);
        var selectedMax = parseInt(maxInput.value, 10);

        if (!Number.isFinite(floor) || !Number.isFinite(ceil) || floor >= ceil) {
            return;
        }

        selectedMin = Number.isFinite(selectedMin) ? Math.max(floor, Math.min(selectedMin, ceil)) : floor;
        selectedMax = Number.isFinite(selectedMax) ? Math.max(selectedMin, Math.min(selectedMax, ceil)) : ceil;

        var formatter = new Intl.NumberFormat('en-US', {
            maximumFractionDigits: 0
        });

        window.noUiSlider.create(slider, {
            start: [selectedMin, selectedMax],
            connect: true,
            step: 1000,
            range: {
                min: floor,
                max: ceil
            }
        });

        slider.noUiSlider.on('update', function (values) {
            var minValue = parseInt(values[0], 10).toFixed(0);
            var maxValue = parseInt(values[1], 10).toFixed(0);

            $(minInput).val(minValue);
            $('.ishop-archive-filter-body--price-labels--min-prie span').html(formatter.format(minValue));
            $(maxInput).val(maxValue);
            $('.ishop-archive-filter-body--price-labels--max-prie span').html(formatter.format(maxValue));
        });

        slider.noUiSlider.on('set', function (values) {
            $(minInput).val(parseInt(values[0], 10).toFixed(0));
            $(maxInput).val(parseInt(values[1], 10).toFixed(0)).trigger('change');
        });
    });
}(jQuery));


/* ==========================================================================
   Customer account panel
   ========================================================================== */

/**
 * User panel (my-account) interactions.
 *
 * Account-page data is localized by ishop_enqueue_files() through the
 * `ishopPanel` object; every feature below also guards its own DOM and data:
 *   ajaxUrl, viewTicketUrl, nonces.{clubRedeem,ticketCreate,ticketReply,fileUpload,fileDelete,loadTickets}
 */
jQuery(function ($) {
    'use strict';

    var panel = window.ishopPanel || { ajaxUrl: '', viewTicketUrl: '', nonces: {} };
    var ajaxUrl = panel.ajaxUrl || $('#ajax_url').val() || '';

    /* ============================================================
       Account shell: compact, accessible navigation on tablet/mobile
       ============================================================ */
    (function initPanelNavigation() {
        var $sidebar = $('.panel-sidebar');
        var $toggle = $('.panel-sidebar__nav-toggle');
        var $nav = $('#ishop-account-navigation');

        if (!$sidebar.length || !$toggle.length || !$nav.length) {
            return;
        }

        var mobileQuery = window.matchMedia('(max-width: 992px)');

        function setNavigationState(open, returnFocus) {
            var isMobile = mobileQuery.matches;
            var shouldOpen = isMobile ? open : true;

            $sidebar.toggleClass('is-nav-open', shouldOpen && isMobile);
            $toggle.attr('aria-expanded', String(shouldOpen && isMobile));
            $toggle.find('.panel-sidebar__nav-toggle-action > span').text(shouldOpen && isMobile ? 'بستن منو' : 'نمایش منو');
            $nav.prop('hidden', !shouldOpen);

            if (returnFocus) {
                $toggle.trigger('focus');
            }
        }

        $toggle.on('click', function () {
            setNavigationState(!$sidebar.hasClass('is-nav-open'), false);
        });

        $(document).on('keydown.ishopPanelNavigation', function (event) {
            if ('Escape' === event.key && mobileQuery.matches && $sidebar.hasClass('is-nav-open')) {
                setNavigationState(false, true);
            }
        });

        function handleBreakpointChange() {
            setNavigationState(false, false);
        }

        if (typeof mobileQuery.addEventListener === 'function') {
            mobileQuery.addEventListener('change', handleBreakpointChange);
        } else if (typeof mobileQuery.addListener === 'function') {
            mobileQuery.addListener(handleBreakpointChange);
        }

        $sidebar.addClass('is-panel-ready');
        setNavigationState(false, false);
    }());

    /**
     * lightweight notification (same .notifBar element the theme uses globally)
     */
    function panelNotif(type, text) {
        var notifBar = $('.notifBar');
        if (notifBar.length === 0) {
            alert(text);
            return;
        }
        notifBar.html('<span class="notifBar__seperator"></span>' + text);
        notifBar.addClass(type).addClass('active');
        setTimeout(function () {
            notifBar.removeClass('active').removeClass(type);
        }, 6000);
    }

    /* ============================================================
       Orders: expand/collapse product list of an order card
       ============================================================ */
    $(document).on('click', '.panel-order-card__toggle', function () {
        var $button = $(this);
        var $card = $button.closest('.panel-order-card');
        var isOpen = !$card.hasClass('is-open');

        $card.toggleClass('is-open', isOpen);
        $button.attr('aria-expanded', String(isOpen));
        $card.find('.panel-order-card__products').attr('aria-hidden', String(!isOpen));
    });

    /* ============================================================
       Favorites: live title filter
       ============================================================ */
    $('.panel-favorites__search input').on('input', function () {
        var term = $(this).val().trim();
        $('.panel-favorite-card').each(function () {
            var title = $(this).find('.panel-favorite-card__title').text();
            $(this).toggle(term === '' || title.indexOf(term) !== -1);
        });
    });

    /* ============================================================
       Edit account: password change
       ============================================================ */
    if ($('.panel-account__password').length !== 0) {
        function changePass() {
            var pass1 = $('#new_password').val();
            var pass2 = $('#confirm_password').val();
            if (pass1 && pass1 !== '' && pass1.length >= 6) {
                if (pass1 == pass2) {
                    $.ajax({
                        url: ajaxUrl,
                        type: 'post',
                        data: {
                            action: 'pswd_change',
                            password: pass1,
                        },
                        beforeSend: function () {
                            $('#pass_change_submit').css('opacity', '0.5');
                        },
                        success: function (data) {
                            $('#pass_change_submit').css('opacity', '1');
                            data = typeof data === 'string' ? JSON.parse(data) : data;
                            if (data.status) {
                                panelNotif('success', 'رمز عبور با موفقیت تغییر یافت');
                                location.reload();
                            } else {
                                panelNotif('error', data.message);
                            }
                        }
                    });
                } else {
                    panelNotif('error', 'رمز وارد شده را بصورت صحیح تکرار کنید');
                }
            } else {
                panelNotif('error', 'لطفا رمز عبور را با حداقل 6 کارکتر وارد کنید');
            }
        }
        $('#pass_change_submit').click(function () {
            changePass();
        });
        // if enter key presses
        $(document).on('keypress', function (e) {
            if (e.which == 13) {
                if ($('#new_password').is(':focus') || $('#confirm_password').is(':focus')) {
                    changePass();
                }
            }
        });
    }

    /* ============================================================
       Edit account: password visibility toggle + legal accordion
       ============================================================ */
    $(document).on('click', '.panel-form__password-toggle', function () {
        var $button = $(this);
        var $input = $button.siblings('input');
        var reveal = $input.attr('type') === 'password';

        $input.attr('type', reveal ? 'text' : 'password');
        $button.attr('aria-pressed', String(reveal));
        $button.attr('aria-label', reveal ? 'پنهان کردن رمز عبور' : 'نمایش رمز عبور');
        $button.find('i').toggleClass('is-visible', reveal);
    });

    $(document).on('click', '.panel-account__legal-head', function () {
        var $button = $(this);
        var $section = $button.closest('.panel-account__legal');
        var isOpen = !$section.hasClass('is-open');

        $section.toggleClass('is-open', isOpen);
        $button.attr('aria-expanded', String(isOpen));
        $section.find('.panel-account__legal-content').attr('aria-hidden', String(!isOpen));
    });

    /* ============================================================
       Club: coupon copy + reward redeem
       ============================================================ */
    function clubAddCoupon(code, title) {
        $('#ishop-club-coupons-empty').remove();
        var now = new Date().toLocaleDateString('fa-IR');
        var safeCode = $('<div>').text(code || '').html();
        var safeTitle = $('<div>').text(title || '').html();
        var html = '<div class="panel-club__coupon">' +
            '<button type="button" class="panel-club__coupon-code" title="برای کپی کلیک کنید" aria-label="کپی کد تخفیف ' + safeCode + '">' + safeCode + '</button>' +
            '<div class="panel-club__coupon-meta">' +
            '<span class="panel-club__coupon-title">' + safeTitle + '</span>' +
            '<span class="panel-club__coupon-date">' + now + '</span>' +
            '</div>' +
            '<span class="panel-badge is-valid">معتبر</span>' +
            '</div>';
        $('#ishop-club-coupons').prepend(html);
    }

    // Click a coupon code to copy it.
    $(document).on('click', '.panel-club__coupon-code', function () {
        var text = $(this).text();
        if (navigator.clipboard) {
            navigator.clipboard.writeText(text);
        }
        var $el = $(this), original = $el.attr('title'), originalLabel = $el.attr('aria-label');
        $el.attr('title', 'کپی شد');
        $el.attr('aria-label', 'کد تخفیف کپی شد');
        setTimeout(function () {
            $el.attr('title', original);
            $el.attr('aria-label', originalLabel);
        }, 1500);
    });

    $('.panel-club__reward-btn').on('click', function () {
        var $btn = $(this);
        if ($btn.is(':disabled') || $btn.data('loading')) {
            return;
        }
        var rewardId = $btn.data('reward');
        var title = $btn.closest('.panel-reward-card').find('.panel-reward-card__title').text();
        var $result = $btn.siblings('.panel-reward-card__result');

        $btn.data('loading', true).text('در حال پردازش ...');

        $.ajax({
            type: 'POST',
            url: ajaxUrl,
            data: { action: 'ishop_club_redeem', reward_id: rewardId, nonce: panel.nonces.clubRedeem },
            success: function (res) {
                if (res && res.success) {
                    $result.removeClass('is-error').addClass('is-success').html('کد تخفیف شما: <code>' + res.data.coupon_code + '</code>');
                    $('#ishop-club-balance').text(Number(res.data.balance).toLocaleString('fa-IR'));
                    $btn.text('دریافت شد').prop('disabled', true);
                    clubAddCoupon(res.data.coupon_code, title);
                } else {
                    var msg = (res && res.data && res.data.message) ? res.data.message : 'خطا';
                    $result.removeClass('is-success').addClass('is-error').text(msg);
                    $btn.data('loading', false).text('دریافت جایزه');
                }
            },
            error: function () {
                $result.removeClass('is-success').addClass('is-error').text('خطا در ارتباط با سرور');
                $btn.data('loading', false).text('دریافت جایزه');
            }
        });
    });

    /* ============================================================
       Support tickets
       ============================================================ */
    var TICKET_MAX_FILES = 5;

    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        var k = 1024;
        var sizes = ['Bytes', 'KB', 'MB', 'GB'];
        var i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }

    function escapeTicketText(text) {
        return $('<div>').text(text).html();
    }

    // Every [data-ticket-upload] block (new ticket form, reply form) is an independent uploader.
    function initFileUpload($scope) {
        var uploadArea = $scope.find('.panel-upload');
        var fileInput = $scope.find('.panel-upload__input');
        var uploadedFiles = $scope.find('.panel-upload__files');
        var idsInput = $scope.find('.panel-upload__ids');

        function syncIds() {
            var ids = uploadedFiles.find('.panel-upload__file[data-file-id]').map(function () {
                return $(this).attr('data-file-id');
            }).get();
            idsInput.val(ids.join(','));
        }

        $scope.data('ticketUploadReset', function () {
            uploadedFiles.empty();
            idsInput.val('');
        });
        $scope.data('ticketUploadBusy', function () {
            return uploadedFiles.find('[data-uploading]').length > 0;
        });

        uploadArea.on('click', function () {
            fileInput.click();
        });

        uploadArea.on('dragover', function (e) {
            e.preventDefault();
            $(this).addClass('is-dragover');
        });

        uploadArea.on('dragleave', function (e) {
            e.preventDefault();
            $(this).removeClass('is-dragover');
        });

        uploadArea.on('drop', function (e) {
            e.preventDefault();
            $(this).removeClass('is-dragover');
            handleFiles(e.originalEvent.dataTransfer.files);
        });

        fileInput.on('change', function () {
            handleFiles(this.files);
            this.value = '';
        });

        uploadedFiles.on('click', '.panel-upload__file-remove', function (e) {
            e.preventDefault();
            e.stopPropagation();
            var fileItem = $(this).closest('.panel-upload__file');
            $.post(ajaxUrl, {
                action: 'ishop_delete_ticket_file',
                file_id: fileItem.attr('data-file-id'),
                nonce: panel.nonces.fileDelete
            });
            fileItem.remove();
            syncIds();
        });

        function handleFiles(files) {
            for (var i = 0; i < files.length; i++) {
                if (uploadedFiles.children('.panel-upload__file').length >= TICKET_MAX_FILES) {
                    alert('حداکثر ' + TICKET_MAX_FILES + ' فایل می‌توانید پیوست کنید');
                    break;
                }
                uploadFile(files[i]);
            }
        }

        function uploadFile(file) {
            var formData = new FormData();
            formData.append('file', file);
            formData.append('action', 'ishop_upload_ticket_file');
            formData.append('nonce', panel.nonces.fileUpload);

            var fileItem = $(
                '<div class="panel-upload__file" data-uploading="true">' +
                '<i class="icon-download"></i>' +
                '<span class="panel-upload__file-name">' + escapeTicketText(file.name) + ' <em>(' + formatFileSize(file.size) + ')</em></span>' +
                '<div class="panel-upload__progress"><div class="panel-upload__progress-bar"></div></div>' +
                '</div>'
            );

            uploadedFiles.append(fileItem);

            $.ajax({
                url: ajaxUrl,
                type: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                xhr: function () {
                    var xhr = new window.XMLHttpRequest();
                    xhr.upload.addEventListener('progress', function (evt) {
                        if (evt.lengthComputable) {
                            var percentComplete = (evt.loaded / evt.total) * 100;
                            fileItem.find('.panel-upload__progress-bar').css('width', percentComplete + '%');
                        }
                    }, false);
                    return xhr;
                },
                success: function (response) {
                    if (response.success) {
                        fileItem.attr('data-file-id', response.data.file_id);
                        fileItem.removeAttr('data-uploading');
                        fileItem.find('.panel-upload__progress').remove();
                        fileItem.append('<button type="button" class="panel-upload__file-remove">حذف</button>');
                        syncIds();
                    } else {
                        fileItem.remove();
                        alert('خطا در آپلود فایل: ' + response.data);
                    }
                },
                error: function () {
                    fileItem.remove();
                    alert('خطا در آپلود فایل');
                }
            });
        }
    }

    $('[data-ticket-upload]').each(function () {
        initFileUpload($(this));
    });

    function ticketUploadBusy($form) {
        var $scope = $form.find('[data-ticket-upload]');
        return $scope.length && $scope.data('ticketUploadBusy') && $scope.data('ticketUploadBusy')();
    }

    // Load tickets dynamically
    function loadTickets() {
        $.post(ajaxUrl, {
            action: 'ishop_load_tickets',
            nonce: panel.nonces.loadTickets
        }, function (response) {
            if (response.success) {
                $('.panel-tickets__list').html(response.data.html);
            }
        });
    }

    // Ticket form submission
    $('#create-ticket-form').on('submit', function (e) {
        e.preventDefault();

        var $form = $(this);
        var submitBtn = $form.find('button[type=submit]');
        if (ticketUploadBusy($form)) {
            alert('صبر کنید تا آپلود فایل‌ها تمام شود');
            return;
        }
        submitBtn.prop('disabled', true).text('در حال ارسال...');

        $.post(ajaxUrl, {
            action: 'ishop_create_support_ticket',
            title: $('#ticket_title').val(),
            priority: $('#ticket_priority').val(),
            content: $('#ticket_content').val(),
            files: $('#uploaded_files').val(),
            nonce: panel.nonces.ticketCreate
        }, function (response) {
            if (response.success) {
                $('.panel-tickets').prepend(
                    '<div class="panel-alert panel-alert--success">تیکت شما با موفقیت ایجاد شد. شماره تیکت: #' + response.data.ticket_id + '</div>'
                );
                $('#create-ticket-form')[0].reset();
                var $upload = $('#create-ticket-form [data-ticket-upload]');
                if ($upload.data('ticketUploadReset')) { $upload.data('ticketUploadReset')(); }
                loadTickets();
            } else {
                $('.panel-tickets').prepend(
                    '<div class="panel-alert panel-alert--error">خطا در ایجاد تیکت: ' + response.data + '</div>'
                );
            }
            submitBtn.prop('disabled', false).text('ارسال تیکت');
        });
    });

    // Reply form submission
    $('#reply-form').on('submit', function (e) {
        e.preventDefault();

        var $form = $(this);
        var submitBtn = $form.find('button[type=submit]');
        var ticketId = $('#ticket_id').val();

        if (ticketUploadBusy($form)) {
            alert('صبر کنید تا آپلود فایل‌ها تمام شود');
            return;
        }

        submitBtn.prop('disabled', true).text('در حال ارسال...');

        $.post(ajaxUrl, {
            action: 'ishop_update_ticket_reply',
            ticket_id: ticketId,
            content: $('#reply_content').val(),
            files: $form.find('.panel-upload__ids').val() || '',
            nonce: panel.nonces.ticketReply
        }, function (response) {
            if (response.success) {
                location.reload();
            } else {
                alert('خطا در ارسال پاسخ: ' + response.data);
                submitBtn.prop('disabled', false).text('ارسال پاسخ');
            }
        });
    });

    // Auto-hide alerts
    setTimeout(function () {
        $('.panel-tickets > .panel-alert').fadeOut();
    }, 5000);

    // Collapse/expand the create-ticket form
    $('.panel-tickets__form-head').click(function () {
        var $button = $(this);
        var isOpen = !$button.hasClass('is-open');

        $('#create-ticket-form').slideToggle();
        $button.toggleClass('is-open', isOpen).attr('aria-expanded', String(isOpen));
    });
});


/* ==========================================================================
   Checkout map search
   ========================================================================== */

(function($) {
    'use strict';

    if (!window.ishopCheckoutSearch || !window.ishopCheckoutSearch.ajaxUrl || !window.ishopCheckoutSearch.nonce) {
        return;
    }

    // This flag prevents the legacy inline fallback from binding a second time.
    window.ishopCheckoutMapSearchReady = true;

    var searchTimer = null;
    var searchRequest = null;

    function getSearchElements(input) {
        var $input = $(input);
        var $container = $input.closest('.checkout-map-search');

        return {
            $input: $input,
            $container: $container,
            $results: $container.find('.checkout-map-search-results').first()
        };
    }

    function closeResults(elements) {
        if (!elements.$results.length) {
            return;
        }

        elements.$results.empty().prop('hidden', true);
        elements.$input.attr('aria-expanded', 'false');
    }

    function showMessage(elements, message, modifier) {
        if (!elements.$results.length) {
            return;
        }

        var $status = $('<div/>', {
            'class': 'checkout-map-search-results__status' + (modifier ? ' ' + modifier : ''),
            text: message
        });

        elements.$results.empty().append($status).prop('hidden', false);
        elements.$input.attr('aria-expanded', 'true');
    }

    function renderResults(elements, items) {
        if (!elements.$results.length) {
            return;
        }

        if (!items.length) {
            showMessage(elements, 'آدرسی پیدا نشد.', 'checkout-map-search-results__status--empty');
            return;
        }

        var fragment = document.createDocumentFragment();

        items.forEach(function(item) {
            var title = item.title || item.address || '';
            var address = item.address || [item.region, item.neighbourhood].filter(Boolean).join('، ');
            var $button = $('<button/>', {
                type: 'button',
                'class': 'checkout-map-search-result',
                role: 'option'
            });

            $button.attr({
                'data-longitude': item.longitude,
                'data-latitude': item.latitude
            });
            $button.append($('<strong/>', {
                'class': 'checkout-map-search-result__title',
                text: title
            }));

            if (address && address !== title) {
                $button.append($('<span/>', {
                    'class': 'checkout-map-search-result__address',
                    text: address
                }));
            }

            fragment.appendChild($button[0]);
        });

        elements.$results.empty().append(fragment).prop('hidden', false);
        elements.$input.attr('aria-expanded', 'true');
    }

    function getMapCenter() {
        var defaultCenter = {
            latitude: 35.6892,
            longitude: 51.389
        };

        if (!window.ishopCheckoutMap || typeof window.ishopCheckoutMap.getCenter !== 'function') {
            return defaultCenter;
        }

        var center = window.ishopCheckoutMap.getCenter();
        if (!center || !isFinite(center.lat) || !isFinite(center.lng)) {
            return defaultCenter;
        }

        return {
            latitude: center.lat,
            longitude: center.lng
        };
    }

    $(document)
        .off('input.ishopCheckoutMapSearch', '.checkout-map-search-input')
        .on('input.ishopCheckoutMapSearch', '.checkout-map-search-input', function() {
            var input = this;
            var elements = getSearchElements(input);
            var term = elements.$input.val().trim();

            window.clearTimeout(searchTimer);

            if (searchRequest) {
                searchRequest.abort();
                searchRequest = null;
            }

            if (term.length < 3) {
                if (term.length) {
                    showMessage(elements, 'برای جستجو حداقل سه حرف وارد کنید.', 'checkout-map-search-results__status--hint');
                } else {
                    closeResults(elements);
                }
                return;
            }

            searchTimer = window.setTimeout(function() {
                if (typeof ishopCheckoutSearch === 'undefined') {
                    showMessage(elements, 'تنظیمات جستجوی نقشه بارگذاری نشده است.', 'checkout-map-search-results__status--error');
                    return;
                }

                var center = getMapCenter();
                showMessage(elements, 'در حال جستجو...', 'checkout-map-search-results__status--loading');

                var request = $.ajax({
                    url: ishopCheckoutSearch.ajaxUrl,
                    method: 'POST',
                    dataType: 'json',
                    data: {
                        action: 'ishop_checkout_neshan_search',
                        nonce: ishopCheckoutSearch.nonce,
                        term: term,
                        latitude: center.latitude,
                        longitude: center.longitude
                    }
                });

                searchRequest = request;

                request.done(function(response) {
                    if (elements.$input.val().trim() !== term) {
                        return;
                    }

                    if (response && response.success && response.data && Array.isArray(response.data.items)) {
                        renderResults(elements, response.data.items);
                        return;
                    }

                    showMessage(elements, 'جستجوی آدرس انجام نشد.', 'checkout-map-search-results__status--error');
                });

                request.fail(function(xhr, status) {
                    if (status === 'abort') {
                        return;
                    }

                    var responseMessage = xhr.responseJSON && xhr.responseJSON.data
                        ? xhr.responseJSON.data.message
                        : '';
                    showMessage(elements, responseMessage || 'ارتباط با سرویس جستجو برقرار نشد.', 'checkout-map-search-results__status--error');
                });

                request.always(function() {
                    if (searchRequest === request) {
                        searchRequest = null;
                    }
                });
            }, 400);
        })
        .off('keydown.ishopCheckoutMapSearch', '.checkout-map-search-input')
        .on('keydown.ishopCheckoutMapSearch', '.checkout-map-search-input', function(event) {
            if (event.key === 'Escape') {
                closeResults(getSearchElements(this));
            }
        })
        .off('click.ishopCheckoutMapSearchResult', '.checkout-map-search-result')
        .on('click.ishopCheckoutMapSearchResult', '.checkout-map-search-result', function() {
            var $result = $(this);
            var elements = getSearchElements($result.closest('.checkout-map-search').find('.checkout-map-search-input')[0]);
            var latitude = Number($result.attr('data-latitude'));
            var longitude = Number($result.attr('data-longitude'));

            if (!isFinite(latitude) || !isFinite(longitude)) {
                return;
            }

            elements.$input.val($result.find('.checkout-map-search-result__title').text());
            $('#shipping-geo-location').val(latitude + ',' + longitude).trigger('change');
            closeResults(elements);

            document.dispatchEvent(new CustomEvent('ishop:checkout-map-location-selected', {
                detail: {
                    latitude: latitude,
                    longitude: longitude
                }
            }));
        })
        .off('click.ishopCheckoutMapSearchClose')
        .on('click.ishopCheckoutMapSearchClose', function(event) {
            if (!$(event.target).closest('.checkout-map-search').length) {
                $('.checkout-map-search-input').each(function() {
                    closeResults(getSearchElements(this));
                });
            }
        });
})(jQuery);
