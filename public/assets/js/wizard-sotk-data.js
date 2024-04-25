/**
 *  Form Wizard
 */

'use strict';

// rateyo (jquery)
$(function() {
    var readOnlyRating = $('.read-only-ratings');

    // Star rating
    if (readOnlyRating) {
        // readOnlyRating.rateYo({
        //   rtl: isRtl,
        //   rating: 4,
        //   starWidth: '20px'
        // });
    }
});

(function() {
    // Init custom option check
    window.Helpers.initCustomOptionCheck();

    // libs
    const creditCardMask = document.querySelector('.credit-card-mask'),
        expiryDateMask = document.querySelector('.expiry-date-mask')

    // Credit Card
    if (creditCardMask) {
        new Cleave(creditCardMask, {
            creditCard: true,
            onCreditCardTypeChanged: function(type) {
                if (type != '' && type != 'unknown') {
                    document.querySelector('.card-type').innerHTML =
                        '<img src="' + assetsPath + 'img/icons/payments/' + type + '-cc.png" height="28"/>';
                } else {
                    document.querySelector('.card-type').innerHTML = '';
                }
            }
        });
    }
    // Expiry Date Mask
    if (expiryDateMask) {
        new Cleave(expiryDateMask, {
            date: true,
            delimiter: '/',
            datePattern: ['m', 'y']
        });
    }

    // Wizard Checkout
    // --------------------------------------------------------------------

    const wizardCheckout = document.querySelector('#wizard-checkout');
    let url = new URL(window.location.href);
    if (typeof wizardCheckout !== undefined && wizardCheckout !== null) {
        // Wizard form
        const wizardCheckoutForm = wizardCheckout.querySelector('#wizard-checkout-form');
        // Wizard next prev button
        const wizardCheckoutNext = [].slice.call(wizardCheckoutForm.querySelectorAll('.btn-next'));
        const wizardCheckoutPrev = [].slice.call(wizardCheckoutForm.querySelectorAll('.btn-prev'));

        let validationStepper = new Stepper(wizardCheckout, {
            linear: false
        });

        wizardCheckoutNext.forEach(item => {
            item.addEventListener('click', event => {
                validationStepper.next();
            });
        });

        wizardCheckoutPrev.forEach(item => {
            item.addEventListener('click', event => {
                validationStepper.previous();
            });
        });

        if (url.searchParams.get("form-id")) {
            validationStepper.to(url.searchParams.get("form-id"));
        }

        $(document).on('click', ".step-trigger", function() {
            url.searchParams.set('form-id', $(this).data('id'));
            window.history.replaceState({}, document.title, url.toString());
        });

        $(document).on('click', ".btn-prev", function() {
            url.searchParams.set('form-id', $(this).data('id'));
            window.history.replaceState({}, document.title, url.toString());
        });

        $(document).on('click', ".btn-next", function() {
            url.searchParams.set('form-id', $(this).data('id'));
            window.history.replaceState({}, document.title, url.toString());
        });
    }
})();
