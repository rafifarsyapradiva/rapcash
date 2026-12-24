<script>
    (function () {
        try {
            var saved = localStorage.getItem('rapcash-theme');
            var dark = saved === 'dark' || (saved !== 'light' && window.matchMedia('(prefers-color-scheme: dark)').matches);
            document.documentElement.classList.toggle('dark', dark);
            var metaTheme = document.querySelector('meta[name="theme-color"]');
            if (metaTheme) {
                metaTheme.setAttribute('content', dark ? '#091410' : '#F6FAF7');
            }
        } catch (e) {}
    })();
</script>
