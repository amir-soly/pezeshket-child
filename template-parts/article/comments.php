<?php
defined( 'ABSPATH' ) || exit;

if ( post_password_required() ) {
    return;
}
?>
<details class="pezeshket-article__comment-list"<?php echo get_query_var( 'cpage' ) ? ' open' : ''; ?>>
    <summary class="pezeshket-article__button">نمایش دیدگاه‌ها</summary>
    <?php if ( have_comments() ) : ?>
        <ol class="comment-list">
            <?php wp_list_comments( array( 'style' => 'ol', 'short_ping' => true ) ); ?>
        </ol>
        <?php the_comments_pagination(); ?>
    <?php else : ?>
        <p>هنوز دیدگاهی ثبت نشده است.</p>
    <?php endif; ?>
</details>

<?php
comment_form( array(
    'comment_notes_before' => '<p class="comment-notes">درصورتی که پرسش یا دیدگاه شما به موضوع تخصصی‌ای اشاره دارد، از طریق <a href="https://web.pezeshket.com/app/advisers/?custom=Site-comment-bala">مشاوره با متخصصان</a> راهنمایی دریافت کنید.</p>',
    'comment_field' => '<p class="comment-form-comment"><label class="screen-reader-text" for="comment">دیدگاه</label><textarea id="comment" name="comment" rows="5" placeholder="دیدگاه" required></textarea></p>',
) );
