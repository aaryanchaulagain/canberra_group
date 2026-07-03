document.addEventListener('alpine:init', () => {
    Alpine.data('formValidation', () => ({
        errors: {},
    }));
});
