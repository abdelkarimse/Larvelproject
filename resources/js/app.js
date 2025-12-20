import './bootstrap';

import Alpine from 'alpinejs';
import Focus from '@alpinejs/focus';
import { themeChange } from 'theme-change'

// Register Alpine plugins
Alpine.plugin(Focus);

// Don't start Alpine here - let Livewire handle it
// Alpine will be started by Livewire after components are initialized

// Initialize theme toggle on page load and after every dynamic update
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        themeChange(false)
    })
} else {
    themeChange(false)
}

