<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($content['meta']['title']) ?></title>
    <meta name="description" content="<?= esc($content['meta']['description']) ?>">
    <link rel="icon" href="<?= base_url('favicon.ico') ?>" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>

<body>
    <header class="site-header">
        <div class="header-inner">
            <a href="/" class="site-logo">
                <img src="<?= base_url('assets/images/logo.svg') ?>" alt="" class="site-logo-icon">
            </a>
            <button class="mobile-menu-toggle" aria-label="Toggle navigation" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
            <nav class="main-nav">
                <ul>
                    <?php foreach ($content['header']['nav_items'] as $item): ?>
                        <li>
                            <a href="<?= esc($item['url']) ?>">
                                <?= esc($item['label']) ?>
                                <?php if (strtoupper($item['label']) === 'PRODUCTS'): ?>
                                    <img src="<?= base_url('assets/images/dropdown.svg') ?>" alt="" class="nav-dropdown-icon">
                                <?php endif; ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </nav>
        </div>

    </header>

    <main>
        <section class="hero">
            <div class="hero-visual">
                <img src="<?= base_url('assets/images/header-right.svg') ?>" alt="C++ Visual">
            </div>
            <div class="hero-content">
                <div class="hero-top">
                    <div class="hero-logo">
                        <img src="<?= base_url('assets/images/1.svg') ?>" alt="PDF Logo" class="hero-logo-icon">
                        <div class="hero-logo-text">
                            <span class="logo-iron">IRON</span><span class="logo-pdf">PDF</span>
                            <span class="logo-platform">for C++</span>
                        </div>
                    </div>
                    <span class="badge-subtitle"><?= esc($content['hero']['badge_subtitle']) ?></span>
                    <h1>
                        <?= esc($content['hero']['title_main']) ?><br>
                        <span><?= esc($content['hero']['title_accent']) ?></span>
                    </h1>
                    <p class="hero-subtitle"><?= esc($content['hero']['coming_soon']) ?></p>
                </div>

                <div class="hero-bottom">
                    <div class="hero-cta">
                        <h2><?= esc($content['hero']['cta']['title']) ?></h2>
                        <p><?= esc($content['hero']['cta']['subtitle']) ?></p>
                        <form class="email-form" action="#" method="post">
                            <input type="email" name="email"
                                placeholder="<?= esc($content['hero']['cta']['placeholder']) ?>" required>
                            <button type="submit"
                                class="btn-primary"><?= esc($content['hero']['cta']['button']) ?>▸</button>
                        </form>
                        <div class="coming-soon-info">
                            <span class="badge-coming"><?= esc($content['hero']['platforms']['badge']) ?></span>
                            <p>
                                <?= esc($content['hero']['platforms']['text_pre']) ?>
                                <?php foreach ($content['hero']['platforms']['items'] as $index => $platform): ?>
                                    <strong><?= esc($platform) ?></strong><?= ($index < count($content['hero']['platforms']['items']) - 1) ? ' <span class="divider">|</span> ' : '' ?>
                                <?php endforeach; ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="features">
            <div class="features-top">
                <div class="container">
                    <h2 class="section-title">
                        <?= esc($content['features']['title']) ?>
                        <span class="coming-soon-badge">COMING SOON</span>
                    </h2>
                    <div class="features-list">
                        <?php foreach ($content['features']['list'] as $feature): ?>
                            <div class="feature-item">
                                <span class="feature-hash">#</span>
                                <p><?= esc($feature['text']) ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <div class="features-bottom">
                <div class="container">
                    <div class="features-description">
                        <p><?= $content['features']['description_p1'] ?></p>
                        <p><?= $content['features']['description_p2'] ?></p>
                    </div>
                </div>
            </div>
        </section>

        <section class="why-cpp">
            <div class="container">
                <div class="why-cpp-layout">
                    <div class="conversion-visual">
                        <img src="<?= base_url('assets/images/HTML%20to%20PDF%20icon.svg') ?>"
                            alt="HTML to PDF Conversion Process" class="process-icon">
                    </div>
                    <div class="why-cpp-text">
                        <h2>
                            <?= esc($content['main_info']['title_main']) ?> <span
                                class="highlight"><?= esc($content['main_info']['title_accent']) ?></span>
                        </h2>
                        <p><?= esc($content['main_info']['description_p1']) ?></p>
                        <p><?= esc($content['main_info']['description_p2']) ?></p>
                    </div>
                </div>
            </div>
        </section>

        <section class="early-access">
            <div class="container">
                <h2><?= esc($content['early_access']['title_main']) ?>
                    <span><?= esc($content['early_access']['title_accent']) ?></span>
                </h2>
                <p class="early-access-description"><?= esc($content['early_access']['description']) ?></p>
                <div class="platform-badges">
                    <?php foreach ($content['early_access']['badges'] as $badge): ?>
                        <div class="platform-badge">
                            <span class="status-badge <?= strtolower(str_replace(' ', '-', $badge['status'])) ?>">#
                                <?= esc($badge['status']) ?></span>
                            <div class="platform-info">
                                <span class="platform-brand">IRON<span class="platform-brand-end">PDF</span></span>

                                <span class="platform-name"><?= esc($badge['subtext']) ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container">
            <h2><?= esc($content['footer']['title_main']) ?> <span><?= esc($content['footer']['title_accent']) ?></span>
            </h2>
            <form class="email-form" action="#" method="post">
                <input type="email" name="email" placeholder="<?= esc($content['footer']['placeholder']) ?>" required>
                <button type="submit" class="btn-primary"><?= esc($content['footer']['button']) ?>▸</button>
            </form>
        </div>
    </footer>

    <script>
        document.querySelector('.mobile-menu-toggle')?.addEventListener('click', function () {
            this.setAttribute('aria-expanded', this.getAttribute('aria-expanded') === 'true' ? 'false' : 'true');
            document.querySelector('.main-nav').classList.toggle('active');
        });
    </script>
</body>

</html>