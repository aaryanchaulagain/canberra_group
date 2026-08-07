document.addEventListener('alpine:init', () => {
    Alpine.data('siteNavbar', () => ({
        open: false,
        servicesOpen: false,
        isDesktop: false,

        init() {
            this.updateViewport();
            this._onResize = () => this.updateViewport();
            window.addEventListener('resize', this._onResize, { passive: true });

            this.$watch('open', (value) => {
                document.documentElement.classList.toggle('nav-drawer-open', value);
            });
        },

        destroy() {
            window.removeEventListener('resize', this._onResize);
            document.documentElement.classList.remove('nav-drawer-open');
        },

        updateViewport() {
            this.isDesktop = window.matchMedia('(min-width: 1024px)').matches;
            if (this.isDesktop) {
                this.open = false;
                document.documentElement.classList.remove('nav-drawer-open');
            } else {
                this.servicesOpen = false;
            }
        },

        toggle() {
            this.open = ! this.open;
            if (! this.open) {
                this.servicesOpen = false;
            }
        },

        toggleServices() {
            this.servicesOpen = ! this.servicesOpen;
        },

        openServices() {
            if (this.isDesktop) {
                this.servicesOpen = true;
            }
        },

        closeServices() {
            if (this.isDesktop) {
                this.servicesOpen = false;
            }
        },

        closeAll() {
            this.open = false;
            this.servicesOpen = false;
            document.documentElement.classList.remove('nav-drawer-open');
        },
    }));
});
