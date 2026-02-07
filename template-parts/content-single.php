<?php
/**
 * Template part for displaying single posts
 *
 * @package Genfou
 * @since 1.0.0
 */

?>

<?php genfou_before_entry(); ?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'hentry' ); ?>>

    <?php genfou_entry_header(); ?>

    <header class="entry-header">
        <?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>

        <div class="entry-meta">
            <?php
            genfou_posted_on();
            genfou_posted_by();
            ?>
        </div><!-- .entry-meta -->
    </header><!-- .entry-header -->

    <?php genfou_post_thumbnail( 'genfou-featured' ); ?>

    <?php genfou_before_entry_content(); ?>

    <div class="entry-content">
        <?php
        genfou_entry_content();

        the_content(
            sprintf(
                wp_kses(
                    /* translators: %s: Name of current post. Only visible to screen readers */
                    __( 'Continue reading<span class="screen-reader-text"> "%s"</span>', 'genfou' ),
                    array(
                        'span' => array(
                            'class' => array(),
                        ),
                    )
                ),
                wp_kses_post( get_the_title() )
            )
        );

        wp_link_pages(
            array(
                'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'genfou' ),
                'after'  => '</div>',
            )
        );
        ?>
    </div><!-- .entry-content -->

    <?php genfou_after_entry_content(); ?>

    <?php genfou_entry_footer(); ?>

    <footer class="entry-footer">
        <?php
        genfou_entry_categories();
        genfou_entry_tags();

        edit_post_link(
            sprintf(
                wp_kses(
                    /* translators: %s: Name of current post. Only visible to screen readers */
                    __( 'Edit <span class="screen-reader-text">%s</span>', 'genfou' ),
                    array(
                        'span' => array(
                            'class' => array(),
                        ),
                    )
                ),
                wp_kses_post( get_the_title() )
            ),
            '<span class="edit-link">',
            '</span>'
        );
        ?>
    </footer><!-- .entry-footer -->

</article><!-- #post-<?php the_ID(); ?> -->

<?php genfou_after_entry(); ?>
