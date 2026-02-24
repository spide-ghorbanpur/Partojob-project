import '../plugins/livewire-toaster/index.js';

document.addEventListener('gesturestart', function (e) {
    e.preventDefault();
});

document.addEventListener('livewire:navigated', () => {
    const content = document.getElementById("sidebar-shadow");
    const sidebar = document.getElementById("navigation-sidebar");
    document.addEventListener('DOMContentLoaded', function () {
        sidebar.addEventListener("scroll", (e) => {
            const scrolled = sidebar.scrollTop;

            if (scrolled > 5) {
                content.classList.add(
                    'opacity-100');
            } else {
                content.classList.remove(
                    'opacity-100');
            }
        });
    });
})
