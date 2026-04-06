$(document).ready(function() {
    // Disable native HTML5 validation
    $('form').attr('novalidate', true);

    $('form').on('submit', function(e) {
        let valid = true;
        const form = $(this);
        
        // Find all [required] attributes inside the form
        form.find('[required]').each(function() {
            const input = $(this);
            const value = input.val();

            if (input.is(':checkbox') && !input.is(':checked')) {
                showError(input, "This field is required.");
                valid = false;
            } else if (!value || value.trim() === '') {
                showError(input, "This field is required.");
                valid = false;
            } else {
                hideError(input);
            }
        });

        if (!valid) {
            e.preventDefault();
        }
    });

    function showError(input, message) {
        input.addClass('is-invalid');
        
        // Find if input is wrapped in input-group to position error properly below it all
        let container = input.closest('.input-group');
        if (container.length === 0) {
            container = input;
        }

        let errorDiv = container.siblings('.invalid-feedback.dynamic-error');
        if (errorDiv.length === 0) {
            errorDiv = $('<div class="invalid-feedback dynamic-error d-block text-danger small mt-1"></div>');
            container.after(errorDiv);
        }
        errorDiv.text(message);
    }

    function hideError(input) {
        input.removeClass('is-invalid');
        
        let container = input.closest('.input-group');
        if (container.length === 0) {
            container = input;
        }
        container.siblings('.invalid-feedback.dynamic-error').remove();
    }

    $('input, select, textarea').on('input change blur', function() {
        if ($(this).val().trim() !== '') {
            hideError($(this));
        }
    });
});