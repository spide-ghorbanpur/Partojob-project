import '../plugins/livewire-toaster/index.js';

function initSidebarScroll() {
    const content = document.getElementById("sidebar-shadow");
    const sidebar = document.getElementById("navigation-sidebar");

    if (!content || !sidebar) return;

    sidebar.addEventListener("scroll", () => {
        const scrolled = sidebar.scrollTop;

        if (scrolled > 5) {
            content.classList.add('opacity-100');
        } else {
            content.classList.remove('opacity-100');
        }
    });
}

// بار اول
document.addEventListener('DOMContentLoaded', initSidebarScroll);

// بعد از هر navigate در Livewire
document.addEventListener('livewire:navigated', initSidebarScroll);