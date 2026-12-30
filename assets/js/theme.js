(function() {
    const saved = localStorage.getItem('dormtide-theme');
    if (saved === 'dark') {
        document.documentElement.classList.add('dark');
    }
})();

function toggleTheme() {
    document.documentElement.classList.toggle('dark');
    const isDark = document.documentElement.classList.contains('dark');
    localStorage.setItem('dormtide-theme', isDark ? 'dark' : 'light');
}