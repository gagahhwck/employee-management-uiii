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

    const wizardCheckout = document.querySelector('#wizard-position');
    let url = new URL(window.location.href);
    if (typeof wizardCheckout !== undefined && wizardCheckout !== null) {
        // Wizard form
        const wizardCheckoutForm = wizardCheckout.querySelector('#wizard-position-form');
        // Wizard next prev button
        const wizardCheckoutNext = [].slice.call(wizardCheckoutForm.querySelectorAll('.btn-nextt'));
        const wizardCheckoutPrev = [].slice.call(wizardCheckoutForm.querySelectorAll('.btn-prevv'));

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

        if (url.searchParams.get("modal-id")) {
            validationStepper.to(url.searchParams.get("modal-id"));
        }

        $(document).on('click', ".step-trigger", function() {
            url.searchParams.set('modal-id', $(this).data('page'));
            window.history.replaceState({}, document.title, url.toString());
        });

        $(document).on('click', ".btn-prevv", function() {
            url.searchParams.set('modal-id', $(this).data('page'));
            window.history.replaceState({}, document.title, url.toString());
        });

        $(document).on('click', ".btn-nextt", function() {
            url.searchParams.set('modal-id', $(this).data('page'));
            window.history.replaceState({}, document.title, url.toString());
        });
    }
})();
