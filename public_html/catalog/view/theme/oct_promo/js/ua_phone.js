/*
 * Украина: в полях телефона (intl-tel-input + inputmask) показываем код "+38",
 * клиент вводит номер с нуля (0675783877), а наружу всегда уходит +380675783877.
 */
(function () {
    if (window.UaPhone) return;

    window.UaPhone = {
        // Выбрана ли Украина в экземпляре intl-tel-input
        isUa: function (iti) {
            try {
                return !!iti && iti.getSelectedCountryData().iso2 === 'ua';
            } catch (e) {
                return false;
            }
        },

        // Канонический номер из введённых цифр: 0675783877 / 675783877 / 380675783877 -> +380675783877
        full: function (raw) {
            var d = String(raw || '').replace(/\D/g, '');
            if (d.length >= 12 && d.indexOf('380') === 0) {
                d = d.substring(3);
            } else if (d.charAt(0) === '0') {
                d = d.substring(1);
            }
            d = d.substring(0, 9);
            return d ? '+380' + d : '';
        },

        // Маска: для Украины 10 цифр (с нулём)
        mask: function (iso2, mask) {
            return iso2 === 'ua' ? '999 999 99 99' : mask;
        },

        // Подсказка в пустом поле: для Украины без ведущего нуля
        placeholder: function (iso2, mask) {
            return iso2 === 'ua' ? '___ ___ __ __' : String(mask).replace(/[9#]/g, '_');
        },

        // Обработка вставки в поле с маской
        onBeforePaste: function (iso2) {
            return function (pastedValue) {
                if (iso2 !== 'ua') return pastedValue;
                var d = String(pastedValue).replace(/\D/g, '');
                if (d.length >= 12 && d.indexOf('380') === 0) {
                    d = '0' + d.substring(3);
                }
                return d;
            };
        },

        // Показать "+38" вместо "+380" и поправить левый отступ поля
        label: function (input, iti) {
            if (!input || !iti) return;
            var wrap = input.closest('.iti');
            if (!wrap) return;
            var label = wrap.querySelector('.iti__selected-dial-code');
            if (!label) return;

            var data = iti.getSelectedCountryData();
            label.textContent = '+' + (data.iso2 === 'ua' ? '38' : data.dialCode);

            var container = wrap.querySelector('.iti__country-container');
            if (container && container.offsetWidth) {
                input.style.paddingLeft = (container.offsetWidth + 6) + 'px';
            }
        },

        // Вернуть сохранённый +380... в поле как 0XXXXXXXXX. true, если обработано.
        restore: function (input, iti, value) {
            if (!input || !this.isUa(iti) || !value) return false;
            var digits = String(value).replace(/\D/g, '');
            if (digits.indexOf('380') !== 0) return false;
            input.value = '0' + digits.substring(3);
            return true;
        }
    };
})();
