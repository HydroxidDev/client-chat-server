// RELAY - app.js
// Handles: dark/light theme toggle

(function() {
    var btn = document.getElementById('theme-toggle');
    if (!btn) return;

    function updateIcon() {
        var theme = document.documentElement.getAttribute('data-bs-theme');
        btn.innerHTML = theme === 'dark'
            ? '<i class="bi bi-sun-fill"></i>'
            : '<i class="bi bi-moon-fill"></i>';
    }
    updateIcon();

    btn.addEventListener('click', function() {
        var current = document.documentElement.getAttribute('data-bs-theme');
        var next    = current === 'dark' ? 'light' : 'dark';
        document.documentElement.setAttribute('data-bs-theme', next);
        localStorage.setItem('relay-theme', next);
        updateIcon();
    });
})();
