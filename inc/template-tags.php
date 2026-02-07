<?php
/**
 * Custom template tags for this theme
 *
 * Eventually, some of the functionality here could be replaced by core features.
 *
 * @package Genfou
 * @since 1.0.0
 */

if ( ! function_exists( 'genfou_categorized_blog' ) ) :
    /**
     * Returns true if a blog has more than 1 category.
     *
     * @return bool
     */
    function genfou_categorized_blog() {
        $all_the_cool_cats = get_transient( 'genfou_categories' );
        if ( false === $all_the_cool_cats ) {
            // Create an array of all the categories that are attached to posts.
            $all_the_cool_cats = get_categories(
                array(
                    'fields'     => 'ids',
                    'hide_empty' => 1,
                    // We only need to know if there is more than one category.
                    'number'     => 2,
                )
            );

            // Count the number of categories that are attached to the posts.
            $all_the_cool_cats = count( $all_the_cool_cats );

            set_transient( 'genfou_categories', $all_the_cool_cats );
        }

        if ( $all_the_cool_cats > 1 ) {
            // This blog has more than 1 category so genfou_categorized_blog should return true.
            return true;
        } else {
            // This blog has only 1 category so genfou_categorized_blog should return false.
            return false;
        }
    }
endif;

/**
 * Flush out the transients used in genfou_categorized_blog.
 */
function genfou_category_transient_flusher() {
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }
    delete_transient( 'genfou_categories' );
}
add_action( 'edit_category', 'genfou_category_transient_flusher' );
add_action( 'save_post', 'genfou_category_transient_flusher' );

if ( ! function_exists( 'genfou_comment_form_defaults' ) ) :
    /**
     * Customize the comment form default arguments.
     *
     * @param array $defaults The default comment form arguments.
     * @return array Modified default arguments.
     */
    function genfou_comment_form_defaults( $defaults ) {
        $defaults['comment_field'] = sprintf(
            '<p class="comment-form-comment"><label for="comment">%s</label><textarea id="comment" name="comment" cols="45" rows="8" maxlength="65525" required="required"></textarea></p>',
            esc_html_x( 'Comment', 'noun', 'genfou' )
        );

        return $defaults;
    }
endif;
add_filter( 'comment_form_defaults', 'genfou_comment_form_defaults' );

if ( ! function_exists( 'genfou_get_the_archive_title' ) ) :
    /**
     * Filter the archive title.
     *
     * @param string $title Archive title to be displayed.
     * @return string Modified archive title.
     */
    function genfou_get_the_archive_title( $title ) {
        if ( is_category() ) {
            $title = single_cat_title( '', false );
        } elseif ( is_tag() ) {
            $title = single_tag_title( '', false );
        } elseif ( is_author() ) {
            $title = '<span class="vcard">' . get_the_author() . '</span>';
        } elseif ( is_year() ) {
            $title = get_the_date( 'Y' );
        } elseif ( is_month() ) {
            $title = get_the_date( 'F Y' );
        } elseif ( is_day() ) {
            $title = get_the_date( 'F j, Y' );
        } elseif ( is_post_type_archive() ) {
            $title = post_type_archive_title( '', false );
        } elseif ( is_tax() ) {
            $title = single_term_title( '', false );
        }

        return $title;
    }
endif;
add_filter( 'get_the_archive_title', 'genfou_get_the_archive_title' );

if ( ! function_exists( 'genfou_pingback_header' ) ) :
    /**
     * Add a pingback url auto-discovery header for single posts, pages, or attachments.
     */
    function genfou_pingback_header() {
        if ( is_singular() && pings_open() ) {
            printf( '<link rel="pingback" href="%s">', esc_url( get_bloginfo( 'pingback_url' ) ) );
        }
    }
endif;
add_action( 'wp_head', 'genfou_pingback_header' );

if ( ! function_exists( 'genfou_reading_time' ) ) :
    /**
     * Calculate and return the estimated reading time for a post.
     *
     * @param int $post_id Post ID. Defaults to current post.
     * @return string Reading time text.
     */
    function genfou_reading_time( $post_id = null ) {
        $post_id = $post_id ? $post_id : get_the_ID();
        $content = get_post_field( 'post_content', $post_id );
        $word_count = str_word_count( strip_tags( $content ) );
        $reading_time = ceil( $word_count / 200 ); // Assuming 200 words per minute

        if ( $reading_time < 1 ) {
            $reading_time = 1;
        }

        return sprintf(
            /* translators: %d: Reading time in minutes */
            _n( '%d min read', '%d min read', $reading_time, 'genfou' ),
            $reading_time
        );
    }
endif;

if ( ! function_exists( 'genfou_social_share_links' ) ) :
    /**
     * Output social sharing links for a post.
     */
    function genfou_social_share_links() {
        $post_url   = urlencode( get_permalink() );
        $post_title = urlencode( get_the_title() );

        $share_links = array(
            'twitter'  => array(
                'url'   => 'https://twitter.com/intent/tweet?url=' . $post_url . '&text=' . $post_title,
                'label' => __( 'Share on Twitter', 'genfou' ),
                'icon'  => 'twitter',
            ),
            'facebook' => array(
                'url'   => 'https://www.facebook.com/sharer/sharer.php?u=' . $post_url,
                'label' => __( 'Share on Facebook', 'genfou' ),
                'icon'  => 'facebook',
            ),
            'linkedin' => array(
                'url'   => 'https://www.linkedin.com/shareArticle?mini=true&url=' . $post_url . '&title=' . $post_title,
                'label' => __( 'Share on LinkedIn', 'genfou' ),
                'icon'  => 'linkedin',
            ),
        );

        $share_links = apply_filters( 'genfou_social_share_links', $share_links );

        echo '<div class="social-share-links">';
        foreach ( $share_links as $network => $data ) {
            printf(
                '<a href="%1$s" class="share-link share-%2$s" title="%3$s" target="_blank" rel="noopener noreferrer">%3$s</a>',
                esc_url( $data['url'] ),
                esc_attr( $network ),
                esc_html( $data['label'] )
            );
        }
        echo '</div>';
    }
endif;

if ( ! function_exists( 'genfou_author_bio' ) ) :
    /**
     * Output the author bio box.
     */
    function genfou_author_bio() {
        if ( ! is_single() || ! get_the_author_meta( 'description' ) ) {
            return;
        }
        ?>
        <div class="author-bio">
            <div class="author-avatar">
                <?php echo get_avatar( get_the_author_meta( 'ID' ), 100 ); ?>
            </div>
            <div class="author-info">
                <h3 class="author-name">
                    <?php
                    printf(
                        /* translators: %s: Author name */
                        esc_html__( 'About %s', 'genfou' ),
                        get_the_author()
                    );
                    ?>
                </h3>
                <p class="author-description"><?php echo wp_kses_post( get_the_author_meta( 'description' ) ); ?></p>
                <a href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>" class="author-link">
                    <?php esc_html_e( 'View all posts', 'genfou' ); ?>
                </a>
            </div>
        </div>
        <?php
    }
endif;

if ( ! function_exists( 'genfou_related_posts' ) ) :
    /**
     * Output related posts based on categories.
     *
     * @param int $count Number of related posts to show.
     */
    function genfou_related_posts( $count = 3 ) {
        $post_id    = get_the_ID();
        $categories = wp_get_post_categories( $post_id );

        if ( empty( $categories ) ) {
            return;
        }

        $args = array(
            'category__in'        => $categories,
            'post__not_in'        => array( $post_id ),
            'posts_per_page'      => $count,
            'ignore_sticky_posts' => 1,
            'orderby'             => 'rand',
        );

        $related_posts = new WP_Query( $args );

        if ( $related_posts->have_posts() ) :
            ?>
            <div class="related-posts">
                <h3 class="related-posts-title"><?php esc_html_e( 'Related Posts', 'genfou' ); ?></h3>
                <div class="related-posts-grid">
                    <?php
                    while ( $related_posts->have_posts() ) :
                        $related_posts->the_post();
                        ?>
                        <article class="related-post">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <a href="<?php the_permalink(); ?>" class="related-post-thumbnail">
                                    <?php the_post_thumbnail( 'genfou-thumbnail' ); ?>
                                </a>
                            <?php endif; ?>
                            <h4 class="related-post-title">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h4>
                        </article>
                        <?php
                    endwhile;
                    ?>
                </div>
            </div>
            <?php
            wp_reset_postdata();
        endif;
    }
endif;
