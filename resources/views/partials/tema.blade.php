<style>
    [data-bs-theme='light'] body.lp,
    [data-bs-theme='light'] body.lp .lp-nav { background: var(--fit-bg); color: var(--bs-body-color); border-color: var(--fit-border); }
    [data-bs-theme='light'] .lp .lp-nav a:not(.btn), [data-bs-theme='light'] .lp .btn-garis { color: var(--bs-body-color); }
    [data-bs-theme='light'] .lp .btn-garis { border-color: var(--fit-border); }
    [data-bs-theme='light'] .lp .lime { color: var(--fit-primary); }
    [data-bs-theme='light'] .lp .redup { color: var(--bs-secondary-color); }
    [data-bs-theme='light'] .lp .lp-kotak { background: var(--fit-surface); border-color: var(--fit-border); }
    [data-bs-theme='light'] .lp .lp-preview { box-shadow: 0 1.5rem 3rem rgba(0, 0, 0, .12); }
    [data-bs-theme='light'] .lp .lp-cincin b { background: var(--fit-surface); }
    [data-bs-theme='light'] .lp .lp-cincin { background: conic-gradient(var(--fit-primary) 75%, var(--fit-border) 0); }
    [data-bs-theme='light'] .lp .btn-lime, [data-bs-theme='light'] .lp .lp-batang span { background: var(--fit-primary); color: var(--fit-on-primary); }
    [data-bs-theme='light'] .lp .lp-ikon { background: rgba(var(--fit-primary-rgb), .12); color: var(--fit-primary); }
</style>

@guest
<script>
    // Tamu: pilihan tema disimpan di browser, default gelap
    (function () {
        let tema = 'dark';
        try { tema = localStorage.getItem('tema') || 'dark'; } catch (e) {}
        document.documentElement.dataset.bsTheme = tema;
    })();

    document.addEventListener('DOMContentLoaded', function () {
        const wadah = document.querySelector('header .container, header.container, .fit-navbar .container');
        if (!wadah) return;

        const html = document.documentElement;
        const tombol = document.createElement('button');
        tombol.type = 'button';
        tombol.className = 'btn btn-sm btn-outline-secondary';
        tombol.setAttribute('aria-label', 'Ganti tema');
        if (wadah.closest('.fit-navbar')) tombol.classList.add('ms-auto');

        const ikon = () => tombol.innerHTML = '<i class="bi ' + (html.dataset.bsTheme === 'dark' ? 'bi-sun' : 'bi-moon-stars') + '"></i>';

        tombol.addEventListener('click', function () {
            html.dataset.bsTheme = html.dataset.bsTheme === 'dark' ? 'light' : 'dark';
            try { localStorage.setItem('tema', html.dataset.bsTheme); } catch (e) {}
            ikon();
        });

        ikon();
        wadah.append(tombol);
    });
</script>
@endguest