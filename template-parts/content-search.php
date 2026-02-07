<?php
/**
 * Template part for displaying results in search pages
 *
 * @package Genfou
 * @since 1.0.0
 */

?>

<?php genfou_before_entry(); ?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'hentry' ); ?>>

    <?php genfou_entry_header(); ?>

    <header class="entry-header">
        <?php the_title( sprintf( '<h2 class="entry-title"><a href="%s" rel="bookmark">', esc_url( get_permalink() ) ), '</a></h2>' ); ?>

        <?php if ( 'post' === get_post_type() ) : ?>
            <div class="entry-meta">
                <?php
                genfou_posted_on();
                genfou_posted_by();
                ?>
            </div><!-- .entry-meta -->
        <?php endif; ?>
    </header><!-- .entry-header -->

    <?php genfou_post_thumbnail( 'genfou-thumbnail' ); ?>

    <?php genfou_before_entry_content(); ?>

    <div class="entry-summary">
        <?php the_excerpt(); ?>
    </div><!-- .entry-summary -->

    <?php genfou_after_entry_content(); ?>

    <?php genfou_entry_footer(); ?>

    <footer class="entry-footer">
        <?php genfou_entry_categories(); ?>
    </footer><!-- .entry-footer -->

</article><!-- #post-<?php the_ID(); ?> -->

<?php genfou_after_entry(); ?>
