<?php
defined( 'ABSPATH' ) || exit;
?>

<div class="pezeshket-header-search" data-pezeshket-header-search>
    <label class="screen-reader-text" for="pezeshket-header-search-query">جستجوی تخصص</label>
    <input id="pezeshket-header-search-query" type="search" placeholder="نام تخصص را بنویسید" autocomplete="off" aria-controls="pezeshket-header-search-results">
    <ul id="pezeshket-header-search-results">
        <?php foreach ( pezeshket_home_specialties() as list( $title, , $skill, $campaign ) ) : ?>
            <li><a href="<?php echo esc_url( pezeshket_home_specialty_url( $skill, $campaign ) ); ?>"><?php echo esc_html( $title ); ?></a></li>
        <?php endforeach; ?>
    </ul>
    <p data-pezeshket-header-search-empty role="status" hidden>تخصصی با این نام پیدا نشد.</p>
    <a class="pezeshket-header-search__all" href="https://pezeshket.com/doctors-online/">جستجو در فهرست پزشکان و تخصص‌ها</a>
</div>
