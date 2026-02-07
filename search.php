<?php
/**
 * The template for displaying search results pages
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
                <h1 class="page-title">
                    <?php
                    /* translators: %s: search query. */
                    printf( esc_html__( 'Search Results for: %s', 'genfou' ), '<span>' . get_search_query() . '</span>' );
                    ?>
                </h1>
            </header><!-- .page-header -->

            <?php
            genfou_before_while();

            /* Start the Loop */
            while ( have_posts() ) :
                the_post();

                /**
                 * Run the loop for the search to output the results.
                 * If you want to overload this in a child theme then include a file
                 * called content-search.php and that will be used instead.
                 */
                get_template_part( 'template-parts/content', 'search' );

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
