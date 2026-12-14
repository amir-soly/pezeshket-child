<?php
defined( 'ABSPATH' ) || exit;

$category = $args['category'];
$restricted = $args['restricted'];
$details = pezeshket_article_editorial_details( get_post() );
$icons = get_theme_file_uri( 'assets/images/article/' );
?>
<header class="pezeshket-article__heading">
    <nav aria-label="مسیر مقاله">
        <ol class="pezeshket-article__breadcrumbs">
            <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">خانه</a></li>
            <?php if ( $category ) : ?>
                <li><a href="<?php echo esc_url( get_category_link( $category ) ); ?>"><?php echo esc_html( $category->name ); ?></a></li>
            <?php endif; ?>
            <li aria-current="page"><?php the_title(); ?></li>
        </ol>
    </nav>

    <?php the_title( '<h1 class="pezeshket-article__title">', '</h1>' ); ?>

    <?php if ( has_post_thumbnail() ) : ?>
        <div class="pezeshket-article__cover-frame">
            <?php the_post_thumbnail( 'full', array( 'class' => 'pezeshket-article__cover', 'loading' => 'eager', 'fetchpriority' => 'high', 'data-no-lazy' => '1', 'sizes' => '(max-width: 390px) calc(100vw - 42px), (max-width: 767px) 348px, (max-width: 1024px) 658px, (max-width: 1300px) 558px, 840px' ) ); ?>
        </div>
    <?php endif; ?>

    <ul class="pezeshket-article__meta">
        <?php if ( ! $restricted && ! empty( $details['reviewed'] ) ) : ?>
            <li class="pezeshket-article__reviewed">
                <img src="<?php echo esc_url( $icons . 'verified.svg' ); ?>" width="24" height="24" alt="">
                تأیید شده توسط متخصصان پزشکت
            </li>
        <?php endif; ?>
        <?php if ( ! empty( $details['team'] ) || (int) get_the_author_meta( 'ID' ) ) : ?>
            <li>
                <img src="<?php echo esc_url( $icons . 'author.svg' ); ?>" width="24" height="24" alt="">
                <?php if ( ! empty( $details['team'] ) ) : ?>
                    تیم محتوای پزشکت
                <?php else : ?>
                    <?php the_author_posts_link(); ?>
                <?php endif; ?>
            </li>
        <?php endif; ?>
        <?php if ( ! $restricted ) : ?>
            <li>
                <img src="<?php echo esc_url( $icons . 'time.svg' ); ?>" width="16" height="16" alt="">
                <span><?php echo esc_html( pezeshket_article_reading_time( get_post() ) ); ?> دقیقه</span>
            </li>
        <?php endif; ?>
        <?php if ( comments_open() || get_comments_number() ) : ?>
            <li class="pezeshket-article__meta-comments">
                <img src="<?php echo esc_url( $icons . 'comments.svg' ); ?>" width="24" height="24" alt="">
                <a href="#pezeshket-article-comments"><?php comments_number( 'بدون نظر', '۱ نظر', '% نظر' ); ?></a>
            </li>
        <?php endif; ?>
    </ul>
</header>
