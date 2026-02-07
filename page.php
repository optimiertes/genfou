<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @package Genfou
 * @since 1.0.0
 */

get_header();
?>

<div id="primary" class="content-area <?php echo esc_attr( genfou_get_content_class() ); ?>">
    <main id="main" class="site-main">

        <?php
        genfou_before_loop();

        while ( have_posts() ) :
            the_post();

            get_template_part( 'template-parts/content', 'page' );

            // If comments are open or we have at least one comment, load up the comment template.
            if ( comments_open() || get_comments_number() ) :
                comments_template();
            endif;

        endwhile; // End of the loop.

        genfou_after_loop();
        ?>

    </main><!-- #main -->
</div><!-- #primary -->

<?php
if ( genfou_has_sidebar() ) :
    get_sidebar();
endif;

get_footer();
