document.addEventListener('alpine:init', () => {
    Alpine.data('siteNavbar', () => ({
        open: false,
        toggle() {
            this.open = !this.open;
        },
    }));
});
