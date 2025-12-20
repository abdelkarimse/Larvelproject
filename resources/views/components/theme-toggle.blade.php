<!-- Theme Toggle Button -->
<button title="Toggle theme" class="btn btn-ghost btn-circle" id="theme-toggle">
    <span id="sun-icon" class="hover:cursor-pointer">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M12 3v2m0 14v2m9-9h-2M5 12H3m15.364 6.364l-1.414-1.414M7.05 7.05 5.636 5.636m12.728 0-1.414 1.414M7.05 16.95l-1.414 1.414M12 6a6 6 0 100 12 6 6 0 000-12z" />
        </svg>
    </span>

    <span id="moon-icon" class="hidden hover:cursor-pointer">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M21 12.79A9 9 0 1111.21 3a7 7 0 009.79 9.79z" />
        </svg>
    </span>
</button>

<!-- Theme Script -->
<script>
function initThemeToggle() {
    const sunIcon = document.getElementById('sun-icon');
    const moonIcon = document.getElementById('moon-icon');
    const themeToggle = document.getElementById('theme-toggle');

    if (!sunIcon || !moonIcon || !themeToggle) return;

    const html = document.documentElement;

    let theme = localStorage.getItem('theme')
        || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'forest' : 'lemonade');

    updateUI(theme);

    themeToggle.onclick = function () {
        theme = theme === 'lemonade' ? 'forest' : 'lemonade';
        localStorage.setItem('theme', theme);
        updateUI(theme);
    };

    function updateUI(theme) {
        html.setAttribute('data-theme', theme);
        sunIcon.classList.toggle('hidden', theme === 'forest');
        moonIcon.classList.toggle('hidden', theme !== 'forest');
    }
}

document.addEventListener('DOMContentLoaded', initThemeToggle);
document.addEventListener('livewire:navigated', initThemeToggle);
</script>
