(function () {
    'use strict';

    var faqButtons = document.querySelectorAll('.ko-home-faq-trigger');

    faqButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            var expanded = button.getAttribute('aria-expanded') === 'true';
            var answer = document.getElementById(button.getAttribute('aria-controls'));

            button.setAttribute('aria-expanded', String(!expanded));
            if (answer) {
                answer.hidden = expanded;
            }
        });
    });
}());
