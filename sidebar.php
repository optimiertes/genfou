<?php
/**
 * The sidebar containing the main widget area
 *
 * @package Genfou
 * @since 1.0.0
 */

if ( ! is_active_sidebar( 'sidebar-1' ) ) {
    return;
}
?>

<?php genfou_before_sidebar(); ?>

<aside id="secondary" class="widget-area <?php echo esc_attr( genfou_get_sidebar_class() ); ?>">

    <?php
    genfou_sidebar();
    dynamic_sidebar( 'sidebar-1' );
    ?>

</aside><!-- #secondary -->

<?php genfou_after_sidebar(); ?>
