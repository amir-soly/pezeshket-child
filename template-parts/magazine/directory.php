<?php
defined( 'ABSPATH' ) || exit;
$topics = $args['topics'] ?? pezeshket_magazine_topics();
?>
        <?php if ( $topics ) : ?>
            <nav class="pezeshket-magazine__directory" aria-labelledby="magazine-directory">
                <h2 id="magazine-directory">سایر مقالات کاربردی پزشکت</h2>
                <?php foreach ( $topics as $topic ) : ?>
                    <?php
                    $term = $topic['term'];
                    $children = get_categories( array( 'parent' => $term->term_id, 'hide_empty' => false ) );
                    if ( 'physical' === $topic['icon'] ) {
                        // Show the same first links as the magazine directory on the live site.
                        $picks = array( 'bones-joints', 'bimari_poosti', 'ophthalmology', 'khoon_encology', 'internal', 'rheumatology' );
                        $by_slug = array_column( $children, null, 'slug' );
                        $ordered = array_replace( array_fill_keys( $picks, null ), $by_slug );
                        $children = array_slice( array_filter( $ordered ), 0, count( $picks ) );
                    }
                    ?>
                    <?php if ( $children ) : ?>
                        <details name="magazine-directory"<?php echo 'physical' ===  $topic['icon'] ? ' open' : ''; ?>>
                            <summary><?php echo esc_html( 'مقالات ' . $topic['label'] ); ?></summary>
                            <ul>
                                <?php foreach ( $children as $child ) : ?>
                                    <li><a href="<?php echo esc_url( get_category_link( $child ) ); ?>"><?php echo esc_html( $child->name ); ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        </details>
                    <?php else : ?>
                        <a class="pezeshket-magazine__directory-link" href="<?php echo esc_url( get_category_link( $term ) ); ?>"><?php echo esc_html( 'مقالات ' . $topic['label'] ); ?></a>
                    <?php endif; ?>
                <?php endforeach; ?>
            </nav>
        <?php endif; ?>