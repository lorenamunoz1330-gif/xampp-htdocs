jQuery(document).ready(function ($) {
    const settings = window.RestrictedInputSettings || {};
    console.log('entro');
    const inputs = [];
    if (settings.input_id && settings.input_id.trim() !== '') {
        inputs.push(settings.input_id.trim());
    }
    inputs.push('user_login');

    const restrictedChars = settings.restricted_chars || ". ,-_\\/'";
    const escaped = restrictedChars.replace(/[-\/\\^$*+?.()|[\]{}]/g, '\\$&');
    const regex = new RegExp(`[${escaped}]`, 'g');

    inputs.forEach(id => {
        const $input = $('#' + id);

        if ($input.length) {
            console.log(`Restricción aplicada a #${id}`);

            function cleanValue() {
                const current = $input.val();
                const cleaned = current.replace(regex, '');
                if (cleaned !== current) {
                    $input.val(cleaned);
                }
            }

            $input.on('input keyup change paste', function () {
                setTimeout(cleanValue, 0);
            });
        }
    });
});
