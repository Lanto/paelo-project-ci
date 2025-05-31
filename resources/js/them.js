document.addEventListener('DOMContentLoaded', function () {
    const themeToggle = document.getElementById('theme-toggle');

    themeToggle.addEventListener('click', function () {
        const htmlClasses = document.querySelector('html').classList;
        if (htmlClasses.contains('dark')) {
            htmlClasses.remove('dark');
            localStorage.setItem('theme', 'light');
        } else {
            htmlClasses.add('dark');
            localStorage.setItem('theme', 'dark');
        }
    });

    if (localStorage.getItem('theme') === 'dark') {
        document.querySelector('html').classList.add('dark');
    }
});
