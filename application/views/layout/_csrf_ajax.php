<script>
(function (window, document, $) {
    'use strict';

    var csrfName = <?php echo json_encode($this->security->get_csrf_token_name()); ?>;
    var csrfHash = <?php echo json_encode($this->security->get_csrf_hash()); ?>;

    function protectForm(form) {
        if (!form || String(form.method).toLowerCase() !== 'post') {
            return;
        }

        var input = form.querySelector('input[name="' + csrfName + '"]');
        if (!input) {
            input = document.createElement('input');
            input.type = 'hidden';
            input.name = csrfName;
            form.appendChild(input);
        }
        input.value = csrfHash;
    }

    function isSameOrigin(url) {
        if (!url) {
            return true;
        }
        var anchor = document.createElement('a');
        anchor.href = url;
        return !anchor.host || anchor.host === window.location.host;
    }

    Array.prototype.forEach.call(document.forms, protectForm);
    document.addEventListener('submit', function (event) {
        protectForm(event.target);
    }, true);

    if ($ && $.ajaxPrefilter) {
        $.ajaxPrefilter(function (options) {
            var method = String(options.type || options.method || 'GET').toUpperCase();
            if (method !== 'POST' || !isSameOrigin(options.url)) {
                return;
            }

            if (window.FormData && options.data instanceof window.FormData) {
                if (!options.data.has(csrfName)) {
                    options.data.append(csrfName, csrfHash);
                }
            } else if (typeof options.data === 'string') {
                if (options.data.indexOf(encodeURIComponent(csrfName) + '=') === -1) {
                    options.data += (options.data ? '&' : '') + encodeURIComponent(csrfName) + '=' + encodeURIComponent(csrfHash);
                }
            } else {
                options.data = options.data || {};
                options.data[csrfName] = csrfHash;
            }
        });
    }
})(window, document, window.jQuery);
</script>
