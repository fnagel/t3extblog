(function () {
    document.querySelectorAll('input[name="tx_t3extblog[token]"]').forEach(function (field) {
        let form = field.form,
            start = null;

        if (!form) {
            return;
        }

        function init() {
            if (start === null) {
                start = performance.now();
            }
        }

        form.addEventListener('focusin', init);
        form.addEventListener('input', init);
        form.addEventListener('submit', function () {
            if (start !== null) {
                field.value = String(Math.floor((performance.now() - start) / 1000));
            }
        });
    });
})();
