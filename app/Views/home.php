<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($content['seo']['pageTitle'] ?? 'IronPDF for C++') ?></title>
    <meta name="description"
        content="<?= esc($content['seo']['metaDescription'] ?? 'IronPDF for C++ beta program landing page') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>

<body>
    <main id="main-content">
        <div class="illustration-section">
            <header class="site-header ps-3">
                <div class="site-header__inner d-flex align-items-center position-relative">
                    <a class="site-header__brand" href="#main-content" aria-label="Iron Software home">
                        <img src="<?= base_url('assets/images/NAV_LOGO.svg') ?>"
                            alt="<?= esc($content['nav']['logoAlt'] ?? 'IRONPDF for C++') ?>">
                    </a>
                    <nav class="site-nav d-flex flex-wrap gap-3" aria-label="Primary navigation">
                        <a href="#products" data-bs-toggle="dropdown" class="dropdown-toggle">Products</a>
                        <a href="#about">About Us</a>
                        <a href="#career">Career</a>
                    </nav>
                    <details class="site-nav site-nav--mobile d-none w-auto position-relative">
                        <summary
                            class="list-unstyled d-inline-flex align-items-center justify-content-center flex-column"
                            aria-label="Toggle navigation">
                            <span class="site-nav__bar site-nav__bar--top" aria-hidden="true"></span>
                            <span class="site-nav__bar site-nav__bar--middle" aria-hidden="true"></span>
                            <span class="site-nav__bar site-nav__bar--bottom" aria-hidden="true"></span>
                        </summary>
                        <nav class="site-nav__panel position-absolute d-flex flex-column"
                            aria-label="Mobile primary navigation">
                            <a href="#products">Products</a>
                            <a href="#about">About Us</a>
                            <a href="#career">Career</a>
                        </nav>
                    </details>
                </div>
            </header>

            <section class="hero-section overflow-hidden" id="products">
                <div class="page-width hero-section__inner">
                    <div class="hero-copy">
                        <img class="hero-copy__brand" src="<?= base_url('assets/images/HERO_LOGO.svg') ?>"
                            alt="<?= esc($content['nav']['logoAlt'] ?? 'IRONPDF for C++') ?>">
                        <p class="hero-copy__eyebrow fw-bold"><?= esc($content['hero']['supporting'] ?? '') ?></p>
                        <h1 class="hero-copy__title">
                            <span><?= esc($content['hero']['titleLine'] ?? '') ?></span>
                        </h1>
                        <p class="hero-copy__status"><?= esc($content['hero']['status'] ?? '') ?></p>
                    </div>

                </div>
            </section>

            <section class="signup-strip" aria-labelledby="signup-title">
                <div class="page-width signup-strip__inner">
                    <div class="signup-strip__copy">
                        <h2 class="section-heading" id="signup-title">
                            <?= esc($content['signup']['heading'] ?? '') ?>
                        </h2>
                        <p class="fw-bold"><?= esc($content['signup']['subheading'] ?? '') ?></p>
                    </div>

                    <form class="signup-form signup-form--hero d-flex align-items-center overflow-hidden bg-white"
                        action="#" method="post" aria-label="Email signup form">
                        <label class="visually-hidden" for="emailTop">Email address</label>
                        <input id="emailTop" type="email"
                            placeholder="<?= esc($content['signup']['placeholder'] ?? 'Enter email address') ?>"
                            autocomplete="email" required class="border-0">
                        <button type="submit"
                            class="fs-6 border-0 text-nowrap"><?= esc($content['signup']['button'] ?? 'Sign up now') ?></button>
                    </form>

                    <p class="signup-strip__footnote fs-6 d-flex align-items-center">
                        <span class="signup-strip__pill d-inline-flex align-items-center text-nowrap fw-bold"># Coming
                            Soon</span>
                        <span
                            class="signup-strip__note fw-light"><?= esc($content['signup']['footnote'] ?? '') ?><strong>Python
                                | Node.JS | Java</strong></span>
                    </p>
                </div>
            </section>

            <div class="illustration-art">
                <img class="illustration-art-C" src="<?= base_url('assets/images/C.png') ?>" alt="">
                <img class="illustration-art-ribbon" src="<?= base_url('assets/images/PDF_Illustration.png') ?>" alt="">
                <img class="illustration-art-CPP" src="<?= base_url('assets/images/CPP.svg') ?>" alt="">
            </div>
        </div>

        <section class="intro-band" aria-labelledby="intro-title">
            <div class="page-width intro-band__inner">
                <div class="intro-band__heading position-relative d-flex">
                    <h2 class="section-heading section-heading--center text-center" id="intro-title">
                        <?= esc($content['intro']['heading'] ?? '') ?></h2>
                    <img class="intro-band__badge position-absolute"
                        src="<?= base_url('assets/images/coming_soon.svg') ?>" alt="">
                </div>

                <ul class="feature-list fs-6 list-unstyled p-0 m-0 d-flex justify-content-around custom-flex"
                    role="list">
                    <?php foreach (($content['intro']['featurePoints'] ?? []) as $feature): ?>
                    <li class="position-relative"><?= esc($feature) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </section>

        <section class="body-copy" id="about" aria-label="About the C++ PDF product">
            <div class="page-width body-copy__inner fs-6">
                <p class="fw-light">The new <span>IronPDF library for C++</span> will enhance the C++
                    developer’s
                    tool set
                    with
                    robust PDF generation
                    and conversion capabilities. Developers will be able to generate new PDFs from HTML content
                    (from
                    text or from URL), as well as to combine, split, extract, and modify content from existing PDFs.
                </p>
                <p class="fw-light"><span>IronPDF for C++</span> will help developers create C++ applications
                    that
                    can do
                    all of
                    these PDF processing
                    tasks and more, with speed, precision, control, and excellence.</p>
            </div>
        </section>

        <section class="why-band" aria-labelledby="why-title">
            <div class="page-width why-band__inner d-flex align-items-center custom-flex">
                <div class="why-band__art" aria-hidden="true">
                    <img src="<?= base_url('assets/images/Group_79.svg') ?>" alt="">
                </div>
                <div class="why-band__copy fs-6">
                    <h2 class="section-heading" id="why-title"><?= esc($content['why']['heading'] ?? '') ?>
                    </h2>
                    <?php foreach (($content['why']['paragraphs'] ?? []) as $paragraph): ?>
                    <p class=" fw-light"><?= esc($paragraph) ?></p>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section class="early-band" id="career" aria-labelledby="early-title">
            <div class="page-width early-band__inner fs-6">
                <h2 class="section-heading" id="early-title">
                    <?= esc($content['earlyAccess']['heading'] ?? '') ?></h2>
                <p class="early-band__description"><?= esc($content['earlyAccess']['description'] ?? '') ?></p>

                <div class="release-cards d-grid" role="list" aria-label="Product release status">
                    <?php foreach (($content['earlyAccess']['cards'] ?? []) as $card): ?>
                    <?php $logoKey = trim((string) ($card['label'] ?? '')); ?>
                    <?php $logoFile = $logoKey !== '' ? $logoKey . '.svg' : ''; ?>
                    <?php $statusText = trim((string) ($card['status'] ?? '')); ?>
                    <?php $statusClass = strtolower($statusText) === 'released' ? 'release-card__status--released' : (strtolower($statusText) === 'coming soon' ? 'release-card__status--coming-soon' : ''); ?>
                    <?php $activeClass = strtolower($statusText) === 'released' ? 'release-card__status--active' : (strtolower($statusText) === 'coming soon' ? 'release-card__status--unactive' : ''); ?>
                    <div class="release-card d-flex align-items-center <?= esc($activeClass) ?>" role="listitem">
                        <?php if ($statusText !== ''): ?>
                        <span
                            class="release-card__status <?= esc($statusClass) ?> d-inline-flex align-items-center justify-content-center text-nowrap">#
                            <?= esc($statusText) ?></span>
                        <?php endif; ?>
                        <?php if ($logoFile !== '' && is_file(FCPATH . 'assets/images/' . $logoFile)): ?>
                        <img class="release-card__logo" src="<?= base_url('assets/images/' . esc($logoFile, 'url')) ?>"
                            alt="<?= esc(str_replace('_', ' ', $logoKey)) ?>">
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section class="cta-band" aria-labelledby="final-signup-title">
            <div class="page-width cta-band__inner text-center">
                <h2 class="section-heading section-heading--center final-title text-center" id="final-signup-title">
                    <?= esc($content['finalCta']['heading'] ?? '') ?></h2>
                <form class="signup-form signup-form--cta d-flex align-items-center overflow-hidden bg-white" action="#"
                    method="post" aria-label="Bottom email signup form">
                    <label class="visually-hidden" for="emailBottom">Email address</label>
                    <input id="emailBottom" type="email"
                        placeholder="<?= esc($content['finalCta']['placeholder'] ?? 'Enter email address') ?>"
                        autocomplete="email" required class="border-0">
                    <button type="submit"
                        class="fs-6 border-0 text-nowrap"><?= esc($content['finalCta']['button'] ?? 'Sign up now') ?></button>
                </form>
            </div>
        </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrY0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"
        defer></script>
</body>

</html>