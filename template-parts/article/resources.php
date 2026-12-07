<?php
defined( 'ABSPATH' ) || exit;

$sources = apply_filters( 'pezeshket_article_sources', array(), $args['post_id'] );
$questions = pezeshket_article_faq_items( $args['post_id'] );
?>

<?php if ( $sources || $questions ) : ?>
    <div class="pezeshket-article__sources" aria-label="منابع مقاله">
        <span><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/article/sources.svg' ) ); ?>" width="24" height="25" alt=""> منابع:</span>
        <?php foreach ( $sources as $source ) : ?>
            <a href="<?php echo esc_url( $source['url'] ); ?>"><?php echo esc_html( $source['label'] ); ?></a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php if ( $questions ) : ?>
    <section class="pezeshket-article__faq" aria-labelledby="pezeshket-article-faq">
        <h2 id="pezeshket-article-faq">سوالات پر تکرار</h2>
        <?php foreach ( $questions as $question ) : ?>
            <details name="pezeshket-article-questions">
                <summary><?php echo esc_html( $question['question'] ); ?></summary>
                <div><?php echo wp_kses_post( $question['answer'] ); ?></div>
            </details>
        <?php endforeach; ?>
    </section>
<?php endif; ?>
