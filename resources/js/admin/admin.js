import '../alpine-setup';

document.addEventListener('alpine:init', () => {
    Alpine.data('adminLayout', () => ({
        sidebarOpen: false,
        toggleSidebar() {
            this.sidebarOpen = !this.sidebarOpen;
        },
    }));
});
