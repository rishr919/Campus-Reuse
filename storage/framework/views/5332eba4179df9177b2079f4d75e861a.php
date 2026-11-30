<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $__env->yieldContent('title', 'CampusReuse'); ?></title>
    <style>
        :root {
            color-scheme: light;
            --page: #e7e2df;
            --surface: #f7f2f1;
            --field: #f9fbfc;
            --text: #343332;
            --muted: #716d6b;
            --border: #d3cecb;
            --button: #343332;
            --button-text: #fff;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }
        [data-theme="dark"] {
            color-scheme: dark;
            --page: #20201f;
            --surface: #2b2a29;
            --field: #353433;
            --text: #f3efec;
            --muted: #b8b1ad;
            --border: #4a4745;
            --button: #f0ece9;
            --button-text: #292827;
        }
        * { box-sizing: border-box; }
        body { min-height: 100vh; margin: 0; display: flex; flex-direction: column; background: var(--page); color: var(--text); }
        a { color: inherit; text-decoration: none; }
        button, input, select, textarea { font: inherit; }
        button, a { -webkit-tap-highlight-color: transparent; }
        .topbar { width: 100%; }
        .nav { width: min(100% - 48px, 1280px); min-height: 82px; margin: auto; display: grid; grid-template-columns: 1fr auto 1fr; align-items: center; gap: 24px; }
        .brand { justify-self: start; font-size: 15px; font-weight: 850; letter-spacing: -.5px; }
        .nav-main { display: flex; align-items: center; justify-content: center; gap: clamp(20px, 4vw, 48px); }
        .nav-main a { font-size: 10px; font-weight: 700; letter-spacing: .34em; text-transform: uppercase; white-space: nowrap; }
        .nav-tools { justify-self: end; display: flex; align-items: center; gap: 15px; }
        .nav-tools form { margin: 0; }
        .icon-link { width: 26px; height: 30px; padding: 3px; display: inline-grid; place-items: center; border: 0; background: transparent; color: var(--text); cursor: pointer; }
        .icon-link svg { width: 19px; height: 19px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        .container { flex: 1; width: min(100% - 48px, 1200px); margin: 0 auto; padding: 38px 0 64px; }
        .button { min-height: 42px; display: inline-flex; align-items: center; justify-content: center; padding: 10px 18px; border: 1px solid var(--button); border-radius: 6px; background: var(--button); color: var(--button-text); font-size: 13px; font-weight: 700; cursor: pointer; }
        .button:hover { opacity: .88; }
        .button.secondary { background: transparent; color: var(--text); border-color: var(--border); }
        .muted { color: var(--muted); }
        .field { display: grid; gap: 7px; margin-bottom: 16px; }
        .field label { font-size: 13px; font-weight: 650; }
        input, select, textarea { width: 100%; min-height: 40px; padding: 10px 12px; border: 1px solid var(--border); border-radius: 9px; background: var(--field); color: var(--text); }
        input[type="checkbox"] { width: auto; min-height: auto; }
        input[type="file"] { padding: 8px; }
        textarea { resize: vertical; }
        .error { color: #b42318; font-size: 13px; }
        .auth-page { min-height: 570px; display: grid; place-items: center; padding: 16px 0; }
        .auth-card { width: min(100%, 400px); padding: 27px 30px; border-radius: 7px; background: var(--surface); }
        .auth-card h1 { margin: 0 0 7px; font-size: 23px; letter-spacing: -.5px; }
        .auth-card > p { margin: 0 0 22px; font-size: 12px; }
        .auth-card form .button { width: 100%; }
        .auth-foot { margin: 18px 0 0 !important; text-align: center; }
        .auth-foot a { color: var(--text); font-weight: 700; text-decoration: underline; }
        .catalog-panel { min-height: 468px; padding: 28px 30px 35px; border-radius: 7px; background: var(--surface); }
        .catalog-head { margin: 0 0 17px; }
        .catalog-head h1 { margin: 0 0 8px; font-size: clamp(24px, 3vw, 32px); letter-spacing: -.8px; }
        .catalog-head p { margin: 0; font-size: 12px; }
        .filters { display: grid; gap: 0; margin-bottom: 18px; }
        .filters .field { width: min(100%, 328px); margin: 0 0 15px; }
        .filters .button { width: 100%; }
        .filters select { font-size: 12px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(230px, 1fr)); gap: 18px; margin-top: 20px; }
        .card { overflow: hidden; border: 1px solid var(--border); border-radius: 8px; background: var(--field); }
        .product-image { width: 100%; height: 190px; display: grid; place-items: center; overflow: hidden; background: var(--page); color: var(--muted); }
        .product-gallery { display: flex; width: 100%; height: 100%; overflow-x: auto; scroll-snap-type: x mandatory; }
        .product-gallery img { flex: 0 0 100%; width: 100%; height: 100%; object-fit: cover; scroll-snap-align: start; }
        .card-body { padding: 15px; }
        .card-title { margin: 0 0 7px; font-size: 17px; }
        .price { color: var(--text); font-weight: 800; font-size: 16px; }
        .badges { display: flex; flex-wrap: wrap; gap: 6px; margin: 11px 0; }
        .badge { padding: 5px 8px; border: 1px solid var(--border); border-radius: 99px; color: var(--muted); font-size: 10px; font-weight: 650; }
        .badge.status { color: var(--text); }
        .owner { padding-top: 11px; margin-top: 11px; border-top: 1px solid var(--border); font-size: 12px; }
        .description { min-height: 38px; margin: 8px 0; color: var(--muted); font-size: 13px; }
        .empty { grid-column: 1 / -1; min-height: 175px; padding: 34px 20px; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; }
        .empty h2 { margin: 0 0 8px; font-size: 21px; }
        .empty p { margin: 0 0 18px; font-size: 13px; }
        .pagination { margin-top: 24px; }
        .page-heading { display: flex; align-items: center; justify-content: space-between; gap: 16px; margin-bottom: 20px; }
        .page-heading h1 { margin: 0 0 6px; font-size: clamp(26px, 4vw, 34px); }
        .page-heading p { margin: 0; font-size: 13px; }
        .form-card { width: min(100%, 650px); margin: 0 auto; padding: 24px; border-radius: 7px; background: var(--surface); }
        .form-card h1 { margin: 0 0 6px; font-size: 25px; }
        .form-card > p { margin: 0 0 20px; font-size: 12px; }
        .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0 14px; }
        .form-grid .wide { grid-column: 1 / -1; }
        .form-grid.offer-grid { grid-template-columns: 1fr; }
        .form-grid.offer-grid .wide { grid-column: auto; }
        .form-actions, .listing-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; }
        .listing-actions form { margin: 0; }
        .listing-actions select { width: auto; }
        .my-listing { display: grid; grid-template-columns: 180px minmax(0, 1fr); gap: 18px; padding: 16px; border-radius: 7px; background: var(--surface); }
        .my-listing .product-image { border-radius: 5px; }
        .my-listing-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; }
        .image-choices { display: flex; flex-wrap: wrap; gap: 12px; }
        .image-choice { display: grid; gap: 6px; width: 130px; font-size: 12px; }
        .image-choice img { width: 130px; height: 100px; border-radius: 6px; object-fit: cover; }
        .notice { margin-bottom: 18px; padding: 12px 14px; border-radius: 6px; background: var(--surface); font-size: 13px; }
        .request-action { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; margin-top: 12px; }
        .request-action form { margin: 0; }
        .request-action .button { min-height: 38px; padding: 8px 12px; }
        .transaction-section-title { margin: 24px 0 10px; font-size: 17px; }
        .transaction-list { display: grid; gap: 10px; }
        .transaction-card { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 14px; border: 1px solid var(--border); border-radius: 7px; background: var(--field); }
        .transaction-card h3 { margin: 0 0 5px; font-size: 15px; }
        .transaction-card p { margin: 0 0 7px; font-size: 12px; }
        .profile-header { display: grid; grid-template-columns: auto minmax(0, 1fr) auto; align-items: center; gap: 22px; padding: 26px; border-radius: 7px; background: var(--surface); }
        .profile-avatar { width: 112px; height: 112px; display: grid; place-items: center; overflow: hidden; border: 1px solid var(--border); border-radius: 50%; background: var(--page); font-size: 36px; font-weight: 800; }
        .profile-avatar img { width: 100%; height: 100%; object-fit: cover; }
        .profile-header h1 { margin: 0 0 8px; font-size: 28px; }
        .profile-meta { display: flex; flex-wrap: wrap; gap: 8px 18px; color: var(--muted); font-size: 13px; }
        .profile-rating { margin-top: 12px; font-size: 13px; }
        .profile-section { margin-top: 28px; }
        .profile-section h2 { margin: 0 0 14px; font-size: 20px; }
        .profile-products { grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); }
        .profile-activity { display: grid; gap: 10px; }
        .activity-card { padding: 16px; border-radius: 7px; background: var(--surface); }
        .activity-card h3 { margin: 0 0 6px; font-size: 15px; }
        .activity-card p { margin: 6px 0 0; color: var(--muted); font-size: 13px; }
        .review-rating { color: #b7791f; letter-spacing: .12em; }
        .profile-empty { padding: 24px; border-radius: 7px; background: var(--surface); color: var(--muted); text-align: center; font-size: 13px; }
        .profile-page-heading, .profile-section-heading { display: flex; align-items: center; justify-content: space-between; gap: 16px; }
        .profile-page-heading { margin: 0 0 18px; }
        .profile-page-heading h1 { margin: 0 0 5px; font-size: 23px; }
        .profile-page-heading p, .profile-section-heading p { margin: 0; font-size: 11px; }
        .profile-summary { display: grid; grid-template-columns: 76px minmax(0, 1fr) 150px; align-items: center; gap: 16px; padding: 18px; border-radius: 7px; background: var(--surface); }
        .profile-summary .profile-avatar { width: 76px; height: 76px; font-size: 28px; }
        .profile-identity { min-width: 0; }
        .profile-name-row { display: flex; flex-wrap: wrap; align-items: center; gap: 9px; }
        .profile-name-row h2 { margin: 0; font-size: 17px; }
        .profile-name-row .badge { background: #e4eee2; color: #40543b; }
        .profile-identity > p { margin: 6px 0; color: var(--muted); font-size: 10px; }
        .profile-identity > strong { display: block; margin-top: 6px; font-size: 11px; }
        .profile-summary-stats { display: grid; align-content: center; gap: 7px; min-height: 76px; padding-left: 16px; border-left: 1px solid var(--border); font-size: 10px; }
        .profile-average { font-size: 22px; line-height: 1.15; }
        .profile-summary-stats .review-rating { font-size: 12px; }
        .profile-section { margin-top: 22px; }
        .profile-section-heading { margin-bottom: 10px; }
        .profile-section-heading h2 { margin: 0 0 4px; font-size: 16px; }
        .profile-products { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; margin-top: 0; }
        .profile-product-card { border: 0; border-radius: 6px; background: var(--surface); }
        .profile-product-image { height: 112px; display: grid; place-items: center; overflow: hidden; background: var(--page); color: var(--muted); }
        .profile-product-image img { width: 100%; height: 100%; object-fit: cover; }
        .profile-product-body { padding: 10px; }
        .profile-product-meta { display: flex; align-items: center; justify-content: space-between; gap: 6px; color: var(--muted); font-size: 9px; }
        .profile-product-meta .badge { padding: 3px 7px; }
        .profile-product-body h3 { margin: 9px 0 5px; font-size: 12px; }
        .profile-product-body > p { min-height: 13px; margin: 0 0 8px; color: var(--muted); font-size: 9px; }
        .profile-product-price { display: flex; align-items: center; justify-content: space-between; gap: 6px; font-size: 12px; font-weight: 800; }
        .profile-table-wrap { overflow-x: auto; padding: 8px 14px; border-radius: 7px; background: var(--surface); }
        .profile-table { width: 100%; border-collapse: collapse; text-align: left; font-size: 9px; }
        .profile-table th { padding: 9px 7px; color: var(--muted); font-weight: 500; white-space: nowrap; }
        .profile-table td { padding: 10px 7px; border-bottom: 1px solid var(--border); white-space: nowrap; }
        .profile-table tbody tr:last-child td { border-bottom: 0; }
        .profile-table td:first-child { white-space: normal; }
        .profile-table td:first-child strong, .profile-table td:first-child span { display: block; }
        .profile-table td:first-child span { margin-top: 4px; color: var(--muted); font-size: 9px; }
        .profile-table .badge { padding: 3px 7px; background: #e4eee2; color: #40543b; }
        .profile-reviews { display: grid; grid-template-columns: 150px minmax(0, 1fr); gap: 12px; }
        .profile-rating-summary, .profile-review-card { padding: 14px; border-radius: 7px; background: var(--surface); }
        .profile-rating-summary { align-self: start; }
        .profile-rating-summary .review-rating { display: block; margin-top: 7px; font-size: 11px; }
        .profile-rating-summary > p { margin: 9px 0 0; color: var(--muted); font-size: 9px; }
        .rating-breakdown { display: grid; gap: 5px; margin-top: 10px; color: var(--muted); font-size: 9px; }
        .rating-breakdown div { display: flex; justify-content: space-between; gap: 8px; }
        .profile-review-list { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); align-content: start; gap: 12px; }
        .profile-review-heading { display: flex; align-items: center; justify-content: space-between; gap: 8px; font-size: 10px; }
        .profile-review-heading time { color: var(--muted); font-size: 9px; white-space: nowrap; }
        .profile-review-stars { margin-top: 9px; color: #b7791f; font-size: 10px; }
        .profile-review-stars span { margin-left: 5px; color: var(--text); font-size: 9px; }
        .profile-review-card > p { margin: 9px 0; font-size: 10px; line-height: 1.5; }
        .profile-review-card > .muted { font-size: 9px; }
        .search-page { width: min(100%, 900px); margin: 20px auto 0; }
        .search-page h1 { margin: 0 0 8px; font-size: clamp(28px, 4vw, 36px); }
        .search-page > p { margin: 0 0 25px; font-size: 13px; }
        .search-form { display: grid; grid-template-columns: 1fr auto; gap: 10px; }
        .search-input-wrap { position: relative; }
        .search-input-wrap svg { position: absolute; left: 16px; top: 13px; width: 18px; height: 18px; fill: none; stroke: var(--muted); stroke-width: 1.8; }
        .search-input-wrap input { min-height: 48px; padding-left: 44px; }
        .suggestions { margin-top: 11px; padding: 15px; border-radius: 7px; background: var(--surface); }
        .suggestions-title { margin: 0 0 8px; color: var(--muted); font-size: 11px; font-weight: 700; }
        .suggestion-link { display: flex; gap: 11px; align-items: center; padding: 9px 0; font-size: 13px; }
        .suggestion-link svg { width: 16px; height: 16px; fill: none; stroke: var(--muted); stroke-width: 1.8; }
        .popular { margin-top: 26px; }
        .popular h2 { margin: 0 0 12px; font-size: 14px; }
        .chip-list { display: flex; flex-wrap: wrap; gap: 8px; }
        .chip { display: inline-flex; padding: 9px 14px; border: 1px solid var(--border); border-radius: 6px; font-size: 12px; }
        .site-footer { width: min(100% - 48px, 1280px); margin: 0 auto; padding: 20px 0 24px; display: flex; align-items: center; justify-content: space-between; gap: 16px; font-size: 10px; }
        .footer-brand { font-size: 14px; font-weight: 850; }
        [hidden] { display: none !important; }
        @media (max-width: 760px) {
            .nav { width: min(100% - 32px, 1280px); min-height: 74px; grid-template-columns: 1fr auto; gap: 8px; }
            .nav-main { grid-column: 1 / -1; grid-row: 2; justify-content: flex-start; padding: 0 0 15px; gap: 20px; overflow-x: auto; }
            .nav-main a { font-size: 9px; }
            .nav-tools { grid-column: 2; grid-row: 1; }
            .container { width: min(100% - 32px, 1200px); padding-top: 25px; }
            .catalog-panel { padding: 22px 18px; }
        }
        @media (max-width: 560px) {
            .form-grid { grid-template-columns: 1fr; }
            .form-grid .wide { grid-column: auto; }
            .my-listing { grid-template-columns: 1fr; }
            .my-listing .product-image { height: 200px; }
            .page-heading, .my-listing-head { align-items: flex-start; flex-direction: column; }
            .search-form { grid-template-columns: 1fr; }
            .search-form .button { width: 100%; }
            .auth-page { min-height: 500px; }
            .site-footer { width: min(100% - 32px, 1280px); }
            .profile-header { grid-template-columns: auto minmax(0, 1fr); gap: 15px; padding: 18px; }
            .profile-avatar { width: 76px; height: 76px; font-size: 26px; }
            .profile-header h1 { font-size: 22px; }
            .profile-header > .button { grid-column: 1 / -1; }
            .profile-page-heading, .profile-section-heading { align-items: flex-start; flex-direction: column; }
            .profile-summary { grid-template-columns: 64px minmax(0, 1fr); gap: 12px; padding: 14px; }
            .profile-summary .profile-avatar { width: 64px; height: 64px; font-size: 24px; }
            .profile-summary-stats { grid-column: 1 / -1; grid-template-columns: repeat(2, minmax(0, 1fr)); min-height: auto; padding: 12px 0 0; border-top: 1px solid var(--border); border-left: 0; }
            .profile-products { grid-template-columns: 1fr; }
            .profile-product-image { height: 180px; }
            .profile-reviews { grid-template-columns: 1fr; }
            .profile-review-list { grid-template-columns: 1fr; }
        }
        @media (min-width: 561px) and (max-width: 760px) {
            .profile-products { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .profile-summary { grid-template-columns: 76px minmax(0, 1fr) 130px; }
            .profile-reviews { grid-template-columns: 130px minmax(0, 1fr); }
            .profile-review-list { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <header class="topbar">
        <nav class="nav" aria-label="Navigasi utama">
            <a class="brand" href="<?php echo e(route('products.index')); ?>">CampusReuse</a>
            <div class="nav-main">
                <a href="<?php echo e(route('products.index')); ?>">Katalog</a>
                <a href="<?php echo e(route('products.mine')); ?>">Barang Saya</a>
                <?php if(auth()->guard()->check()): ?>
                    <a href="<?php echo e(route('transactions.index')); ?>">Permintaan</a>
                <?php endif; ?>
                <a href="<?php echo e(route('products.create')); ?>">Tawarkan Barang</a>
            </div>
            <div class="nav-tools">
                <a class="icon-link" href="<?php echo e(route('products.search')); ?>" aria-label="Cari barang" title="Cari barang">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"></circle><path d="m16 16 4.5 4.5"></path></svg>
                </a>
                <button class="icon-link" type="button" id="theme-toggle" aria-label="Ubah tema" title="Ubah tema">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4"></circle><path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"></path></svg>
                </button>
                <a class="icon-link" href="<?php if(auth()->guard()->check()): ?><?php echo e(route('users.show', auth()->user())); ?><?php else: ?><?php echo e(route('login')); ?><?php endif; ?>" aria-label="Profil pengguna" title="Profil pengguna">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"></circle><circle cx="12" cy="9" r="3"></circle><path d="M6.8 18.5c1.1-2.2 3-3.3 5.2-3.3s4.1 1.1 5.2 3.3"></path></svg>
                </a>
                <?php if(auth()->guard()->check()): ?>
                    <form method="POST" action="<?php echo e(route('logout')); ?>">
                        <?php echo csrf_field(); ?>
                        <button class="icon-link" type="submit" aria-label="Keluar" title="Keluar">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 17l5-5-5-5m5 5H3"></path><path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"></path></svg>
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </nav>
    </header>
    <main class="container">
        <?php echo $__env->yieldContent('content'); ?>
    </main>
    <footer class="site-footer">
        <a class="footer-brand" href="<?php echo e(route('products.index')); ?>">CampusReuse</a>
        <span>CampusReuse. Belanja hemat, pilihan berkelanjutan.</span>
    </footer>
    <script>
        const themeToggle = document.getElementById('theme-toggle');
        const savedTheme = localStorage.getItem('campusreuse-theme');
        if (savedTheme === 'dark') document.documentElement.dataset.theme = 'dark';
        themeToggle.addEventListener('click', () => {
            const isDark = document.documentElement.dataset.theme !== 'dark';
            document.documentElement.dataset.theme = isDark ? 'dark' : 'light';
            localStorage.setItem('campusreuse-theme', isDark ? 'dark' : 'light');
        });
    </script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\laravel-app\resources\views/layouts/app.blade.php ENDPATH**/ ?>