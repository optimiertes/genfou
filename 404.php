<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @package Genfou
 * @since 1.0.0
 */

get_header();
?>

<div id="primary" class="content-area genfou-column genfou-small-12">
    <main id="main" class="site-main">

        <section class="error-404 not-found">
            <header class="page-header">
                <h1 class="page-title"><?php esc_html_e( 'Oops! That page can&rsquo;t be found.', 'genfou' ); ?></h1>
            </header><!-- .page-header -->

            <div class="page-content">
                <p><?php esc_html_e( 'It looks like nothing was found at this location. Maybe try one of the links below or a search?', 'genfou' ); ?></p>

                <?php get_search_form(); ?>

                <div class="genfou-row">
                    <div class="genfou-column genfou-small-12 genfou-medium-6">
                        <?php
                        the_widget(
                            'WP_Widget_Recent_Posts',
                            array(
                                'title'  => esc_html__( 'Recent Posts', 'genfou' ),
                                'number' => 5,
                            ),
                            array(
                                'before_widget' => '<section class="widget widget_recent_entries">',
                                'after_widget'  => '</section>',
                                'before_title'  => '<h2 class="widget-title">',
                                'after_title'   => '</h2>',
                            )
                        );
                        ?>
                    </div>

                    <div class="genfou-column genfou-small-12 genfou-medium-6">
                        <?php if ( genfou_categorized_blog() ) : ?>
                            <section class="widget widget_categories">
                                <h2 class="widget-title"><?php esc_html_e( 'Most Used Categories', 'genfou' ); ?></h2>
                                <ul>
                                    <?php
                                    wp_list_categories(
                                        array(
                                            'orderby'    => 'count',
                                            'order'      => 'DESC',
                                            'show_count' => 1,
                                            'title_li'   => '',
                                            'number'     => 10,
                                        )
                                    );
                                    ?>
                                </ul>
                            </section><!-- .widget -->
                        <?php endif; ?>

                        <?php
                        /* translators: %1$s: smiley */
                        $genfou_archive_content = '<p>' . sprintf( esc_html__( 'Try looking in the monthly archives. %1$s', 'genfou' ), convert_smilies( ':)' ) ) . '</p>';
                        the_widget(
                            'WP_Widget_Archives',
                            array(
                                'title'    => esc_html__( 'Archives', 'genfou' ),
                                'count'    => 1,
                                'dropdown' => 1,
                            ),
                            array(
                                'before_widget' => '<section class="widget widget_archive">' . $genfou_archive_content,
                                'after_widget'  => '</section>',
                                'before_title'  => '<h2 class="widget-title">',
                                'after_title'   => '</h2>',
                            )
                        );
                        ?>

                        <?php
                        the_widget(
                            'WP_Widget_Tag_Cloud',
                            array(
                                'title' => esc_html__( 'Tags', 'genfou' ),
                            ),
                            array(
                                'before_widget' => '<section class="widget widget_tag_cloud">',
                                'after_widget'  => '</section>',
                                'before_title'  => '<h2 class="widget-title">',
                                'after_title'   => '</h2>',
                            )
                        );
                        ?>
                    </div>
                </div>

            </div><!-- .page-content -->
        </section><!-- .error-404 -->

    </main><!-- #main -->
</div><!-- #primary -->

<?php
get_footer();
