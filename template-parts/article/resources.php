<?php
defined( 'ABSPATH' ) || exit;

$sources = apply_filters( 'pezeshket_article_sources', array(), $args['post_id'] );
$questions = apply_filters( 'pezeshket_article_faq', array(), $args['post_id'] );
?>

<?php if ( $sources ) : ?>
    <nav class="pezeshket-article__sources" aria-label="منابع مقاله">
        <span>منابع</span>
        <?php foreach ( $sources as $source ) : ?>
            <a href="<?php echo esc_url( $source['url'] ); ?>"><?php echo esc_html( $source['label'] ); ?></a>
        <?php endforeach; ?>
    </nav>
<?php endif; ?>

<?php if ( $questions ) : ?>
    <section class="pezeshket-article__faq" aria-labelledby="pezeshket-article-faq">
        <h2 id="pezeshket-article-faq">سؤال‌های پرتکرار</h2>
        <?php foreach ( $questions as $question ) : ?>
            <details>
                <summary><?php echo esc_html( $question['question'] ); ?></summary>
                <div><?php echo wp_kses_post( $question['answer'] ); ?></div>
            </details>
        <?php endforeach; ?>
    </section>
<?php endif; ?>
