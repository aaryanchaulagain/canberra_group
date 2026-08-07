import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';

Alpine.plugin(collapse);

window.Alpine = Alpine;

/**
 * Defer Alpine.start() until after the current ES module graph finishes.
 * Entry files import this setup first, then register alpine:init listeners
 * (navbar, forms, etc). Starting synchronously here meant those listeners
 * never ran, so x-data="siteNavbar" broke and the Services mega menu stayed hidden.
 */
export function startAlpine() {
    if (window.__alpineStarted) {
        return;
    }

    window.__alpineStarted = true;
    Alpine.start();
}

queueMicrotask(() => {
    startAlpine();
});
