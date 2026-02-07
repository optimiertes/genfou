<?php
/**
 * Template Name: Full Width
 * Template Post Type: page, post
 *
 * A full-width template without sidebar.
 *
 * @package Genfou
 * @since 1.0.0
 */

get_header();
?>

<div id="primary" class="content-area genfou-column genfou-small-12">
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
get_footer();
