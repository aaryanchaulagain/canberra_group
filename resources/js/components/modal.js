document.addEventListener('alpine:init', () => {
    Alpine.data('siteModal', () => ({
        show: false,
        open() {
            this.show = true;
        },
        close() {
            this.show = false;
        },
    }));
});
