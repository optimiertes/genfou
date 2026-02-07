<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @package Genfou
 * @since 1.0.0
 */

?>

            </div><!-- .genfou-row -->
        </div><!-- .genfou-container -->
    </div><!-- #content -->

    <?php genfou_after_content(); ?>

    <?php genfou_before_footer(); ?>

    <footer id="colophon" class="site-footer">
        <div class="genfou-container">

            <?php genfou_footer(); ?>

            <?php if ( is_active_sidebar( 'footer-1' ) || is_active_sidebar( 'footer-2' ) || is_active_sidebar( 'footer-3' ) ) : ?>
                <div class="footer-widgets">
                    <?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
                        <div class="footer-widget-area">
                            <?php dynamic_sidebar( 'footer-1' ); ?>
                        </div>
                    <?php endif; ?>

                    <?php if ( is_active_sidebar( 'footer-2' ) ) : ?>
                        <div class="footer-widget-area">
                            <?php dynamic_sidebar( 'footer-2' ); ?>
                        </div>
                    <?php endif; ?>

                    <?php if ( is_active_sidebar( 'footer-3' ) ) : ?>
                        <div class="footer-widget-area">
                            <?php dynamic_sidebar( 'footer-3' ); ?>
                        </div>
                    <?php endif; ?>
                </div><!-- .footer-widgets -->
            <?php endif; ?>

            <div class="site-info">
                <a href="<?php echo esc_url( __( 'https://wordpress.org/', 'genfou' ) ); ?>">
                    <?php
                    /* translators: %s: CMS name, i.e. WordPress. */
                    printf( esc_html__( 'Proudly powered by %s', 'genfou' ), 'WordPress' );
                    ?>
                </a>
                <span class="sep"> | </span>
                <?php
                /* translators: 1: Theme name, 2: Theme author. */
                printf( esc_html__( 'Theme: %1$s by %2$s.', 'genfou' ), 'Genfou', '<a href="https://github.com/optimiertes/genfou">Genfou Team</a>' );
                ?>
            </div><!-- .site-info -->

        </div><!-- .genfou-container -->
    </footer><!-- #colophon -->

    <?php genfou_after_footer(); ?>

</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
