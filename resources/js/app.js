import Alpine from 'alpinejs';
import intersect from '@alpinejs/intersect';

Alpine.plugin(intersect);
window.Alpine = Alpine;

function initThemeController() {
    const root = document.documentElement;
    const systemBtn = document.getElementById('system-theme-btn');
    const checkbox = document.getElementById('theme-toggle-checkbox');
    const themeRadios = document.querySelectorAll('input[name="theme-details"]');
    const mediaQuery = window.matchMedia('(prefers-color-scheme: dark)');
    const activeStateColor = 'bg-info/20';

    const getOsTheme = () => (mediaQuery.matches ? 'dark' : 'light');

    const syncControls = (mode) => {
        if (systemBtn) {
            systemBtn.classList.toggle(activeStateColor, mode === 'system');
        }
        if (checkbox) {
            const effectiveTheme = mode === 'system' ? getOsTheme() : mode;
            checkbox.checked = effectiveTheme === 'dark';
        }
        themeRadios.forEach((radio) => {
            radio.checked = radio.value === mode;
        });
    };

    const applyTheme = (mode) => {
        const effectiveTheme = mode === 'system' ? getOsTheme() : mode;
        root.setAttribute('data-theme', effectiveTheme);
        localStorage.setItem('theme-mode', mode);
        syncControls(mode);
    };

    const savedMode = localStorage.getItem('theme-mode') || 'system';
    applyTheme(savedMode);

    if (checkbox) {
        checkbox.addEventListener('change', () => {
            applyTheme(checkbox.checked ? 'dark' : 'light');
        });
    }

    if (systemBtn) {
        systemBtn.addEventListener('click', () => {
            applyTheme('system');
        });
    }

    themeRadios.forEach((radio) => {
        radio.addEventListener('change', () => {
            if (radio.checked) {
                applyTheme(radio.value);
            }
        });
    });

    mediaQuery.addEventListener('change', () => {
        if ((localStorage.getItem('theme-mode') || 'system') === 'system') {
            applyTheme('system');
        }
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initThemeController);
} else {
    initThemeController();
}

Alpine.start();
