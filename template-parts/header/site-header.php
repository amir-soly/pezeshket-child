<?php
defined( 'ABSPATH' ) || exit;

$links = require __DIR__ . '/menu-links.php';
$logo = get_theme_file_uri( 'assets/images/pezeshket-logo.svg' );
$online = 'https://web.pezeshket.com/app/advisers';
$native_search = ! empty( $args['native_search'] );
$has_search = $native_search || '' !== $args['search'];
?>

<header class="pezeshket-header" dir="rtl" data-pezeshket-header>
    <?php get_template_part( 'template-parts/header/site-banner' ); ?>
    <div class="pezeshket-header__row">
        <a class="pezeshket-header__brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
            <img src="<?php echo esc_url( $logo ); ?>" width="152" height="40" alt="پزشکت" loading="eager" fetchpriority="high" data-no-lazy="1">
        </a>
        <button type="button" class="pezeshket-header__icon pezeshket-header__toggle" aria-expanded="false" aria-haspopup="dialog" aria-controls="pezeshket-mobile-menu" aria-label="منوی اصلی">
            <span class="pezeshket-header__menu-glyph" aria-hidden="true"></span>
        </button>
        <nav class="pezeshket-header__nav" id="pezeshket-primary-nav" aria-label="منوی اصلی">
            <a class="pezeshket-header__desktop-link" href="<?php echo esc_url( $online . '?custom=site-Ponlineheader' ); ?>">پزشکان آنلاین</a>
            <a class="pezeshket-header__mobile-link" href="<?php echo esc_url( $online . '?custom=TsitePonlineheader' ); ?>">پزشکان آنلاین</a>
            <?php foreach ( array( 'specialties' => 'تخصص ها', 'services' => 'خدمات پزشکت', 'about' => 'درباره ما' ) as $group => $label ) : ?>
                <details class="pezeshket-header__dropdown">
                    <summary>
                        <?php echo esc_html( $label ); ?>
                        <svg viewBox="0 0 12 12" aria-hidden="true"><path d="m3 4.5 3 3 3-3"/></svg>
                    </summary>
                    <ul class="pezeshket-header__panel pezeshket-header__panel--<?php echo esc_attr( $group ); ?><?php echo 'services' === $group ? ' pezeshket-header__desktop-link' : ''; ?>">
                        <?php foreach ( $links[ $group ] as $index => list( $name, $url ) ) : ?>
                            <li>
                                <a class="<?php echo 'specialties' === $group && $index >= 24 ? esc_attr( 24 === $index ? 'pezeshket-header__outline' : 'pezeshket-header__cta' ) : ''; ?>" href="<?php echo esc_url( $url ); ?>">
                                    <?php echo esc_html( $name ); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <?php if ( 'services' === $group ) : ?>
                        <ul class="pezeshket-header__panel pezeshket-header__mobile-link">
                            <?php foreach ( $links['mobile-services'] as list( $name, $url ) ) : ?>
                                <li><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $name ); ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </details>
                <?php if ( 'services' === $group ) : ?>
                    <a class="pezeshket-header__mobile-link" href="https://social.pezeshket.com/app/social/social">پزشکگرام</a>
                <?php endif; ?>
            <?php endforeach; ?>
            <a href="<?php echo esc_url( pezeshket_magazine_url() ); ?>">مجله سلامتی</a>
            <a href="<?php echo esc_url( home_url( '/ثبت-نام-پزشکت/' ) ); ?>">ثبت‌نام پزشکان</a>
        </nav>
        <div class="pezeshket-header__actions">
            <?php do_action( 'pezeshket_header_actions' ); ?>
            <?php if ( $has_search ) : ?>
                <button type="button" class="pezeshket-header__icon" data-search-open aria-label="جستجو" aria-haspopup="dialog" aria-controls="pezeshket-header-search">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m15.5 15.5 4 4"/></svg>
                </button>
            <?php endif; ?>
            <a class="pezeshket-header__login" href="https://web.pezeshket.com/user/login/?custom=Site-header-login">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="6.5" r="4"/><ellipse cx="12" cy="17.5" rx="6" ry="4"/></svg>
                <span>ورود/ثبت‌نام</span>
            </a>
        </div>
    </div>

    <dialog id="pezeshket-mobile-menu" class="pezeshket-header__drawer" aria-label="منوی اصلی">
        <div class="pezeshket-header__drawer-content">
            <div class="pezeshket-header__drawer-top">
                <a class="pezeshket-header__brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
                    <img src="<?php echo esc_url( $logo ); ?>" width="120" height="32" alt="پزشکت">
                </a>
                <form method="dialog">
                    <button class="pezeshket-header__drawer-close" aria-label="بستن منو" autofocus>
                        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m9 9 6 6m0-6-6 6"/></svg>
                    </button>
                </form>
            </div>
            <?php if ( $has_search ) : ?>
                <div class="pezeshket-header__drawer-search" data-mobile-search></div>
            <?php endif; ?>
            <a class="pezeshket-header__install" href="https://web.pezeshket.com/user/login/?custom=Site--Theader-login">نصب اپلیکیشن</a>
            <?php do_action( 'pezeshket_mobile_drawer_actions' ); ?>
        </div>
    </dialog>

    <?php if ( $has_search ) : ?>
        <dialog id="pezeshket-header-search" class="pezeshket-header__search" aria-label="جستجو در پزشکت">
            <div class="pezeshket-header__search-content">
                <button type="button" class="pezeshket-header__icon pezeshket-header__close" data-search-close aria-label="بستن جستجو">×</button>
                <div data-search-content>
                    <?php if ( $native_search ) : ?>
                        <?php get_template_part( 'template-parts/header/search' ); ?>
                    <?php else : ?>
                        <?php echo $args['search']; // Rendered by the search plugin. ?>
                    <?php endif; ?>
                </div>
            </div>
        </dialog>
    <?php endif; ?>
</header>
