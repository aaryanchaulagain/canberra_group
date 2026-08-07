document.addEventListener('alpine:init', () => {
    Alpine.data('afServiceStickyCta', () => ({
        visible: true,
        _observer: null,

        init() {
            const hideNear = document.querySelector('[data-af-final-cta]');
            if (! hideNear || ! ('IntersectionObserver' in window)) {
                return;
            }

            this._observer = new IntersectionObserver(([entry]) => {
                this.visible = ! entry.isIntersecting;
            }, { rootMargin: '0px 0px -10% 0px', threshold: 0.08 });

            this._observer.observe(hideNear);
        },

        destroy() {
            this._observer?.disconnect();
        },
    }));

    Alpine.data('afQuoteWizard', (config = {}) => ({
        step: 1,
        totalSteps: 3,
        isDesktop: false,
        selectedAssetType: config.assetType || '',
        financeType: config.financeType || '',

        init() {
            this.updateViewport();
            this._onResize = () => this.updateViewport();
            window.addEventListener('resize', this._onResize, { passive: true });

            if (this.selectedAssetType) {
                const select = this.$refs.assetType;
                if (select) {
                    select.value = this.selectedAssetType;
                }
            }
        },

        destroy() {
            window.removeEventListener('resize', this._onResize);
        },

        updateViewport() {
            this.isDesktop = window.matchMedia('(min-width: 768px)').matches;
            if (this.isDesktop) {
                this.step = 1;
            }
        },

        showStep(n) {
            return this.isDesktop || this.step === n;
        },

        next() {
            if (this.step < this.totalSteps) {
                this.step += 1;
                this.$nextTick(() => this.focusStep());
            }
        },

        prev() {
            if (this.step > 1) {
                this.step -= 1;
                this.$nextTick(() => this.focusStep());
            }
        },

        focusStep() {
            const panel = this.$refs[`step${this.step}`];
            panel?.querySelector('input, select, textarea, button')?.focus();
        },

        progressLabel() {
            return `Step ${this.step} of ${this.totalSteps}`;
        },
    }));
});
