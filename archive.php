<?php
/**
 * The template for displaying archive pages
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

        if ( have_posts() ) :
            ?>

            <header class="page-header">
                <?php
                the_archive_title( '<h1 class="page-title">', '</h1>' );
                the_archive_description( '<div class="archive-description">', '</div>' );
                ?>
            </header><!-- .page-header -->

            <?php
            genfou_before_while();

            /* Start the Loop */
            while ( have_posts() ) :
                the_post();

                /*
                 * Include the Post-Type-specific template for the content.
                 * If you want to override this in a child theme, then include a file
                 * called content-___.php (where ___ is the Post Type name) and that will be used instead.
                 */
                get_template_part( 'template-parts/content', get_post_type() );

            endwhile;

            genfou_after_endwhile();

            genfou_the_posts_navigation();

        else :

            genfou_loop_else();

            get_template_part( 'template-parts/content', 'none' );

        endif;

        genfou_after_loop();
        ?>

    </main><!-- #main -->
</div><!-- #primary -->

<?php
if ( genfou_has_sidebar() ) :
    get_sidebar();
endif;

get_footer();
