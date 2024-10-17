/**
 *  Form Wizard
 */

'use strict';

(function () {
  // Icons Wizard
  // --------------------------------------------------------------------
  const wizardIcons = document.querySelector('.wizard-icons-example');
  let url = new URL(window.location.href);
  if (typeof wizardIcons !== undefined && wizardIcons !== null) {
    const wizardIconsBtnNextList = [].slice.call(wizardIcons.querySelectorAll('.btn-next')),
      wizardIconsBtnPrevList = [].slice.call(wizardIcons.querySelectorAll('.btn-prev'))

    let iconsStepper = new Stepper(wizardIcons, {
      linear: false
    });
    if (wizardIconsBtnNextList) {
      wizardIconsBtnNextList.forEach(wizardIconsBtnNext => {
        wizardIconsBtnNext.addEventListener('click', event => {
          iconsStepper.next();
        });
      });
    }
    if (wizardIconsBtnPrevList) {
      wizardIconsBtnPrevList.forEach(wizardIconsBtnPrev => {
        wizardIconsBtnPrev.addEventListener('click', event => {
          iconsStepper.previous();
        });
      });
    }

    if (url.searchParams.get("form-id")) {
      iconsStepper.to(url.searchParams.get("form-id"));
    }

    $(document).on('click',".btn-prev",function (){
      url.searchParams.set('form-id', $(this).data('id'));
      window.history.replaceState({}, document.title, url.toString());
    });

    $(document).on('click',".btn-next",function (){
        url.searchParams.set('form-id', $(this).data('id'));
        window.history.replaceState({}, document.title, url.toString());
    });

  }
})();
