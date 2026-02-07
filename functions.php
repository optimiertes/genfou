<?php
/**
 * Genfou Theme Functions and Definitions
 *
 * Genesis and Foundation for WordPress
 *
 * @package Genfou
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Define theme constants
 */
define( 'GENFOU_VERSION', '1.0.0' );
define( 'GENFOU_DIR', get_template_directory() );
define( 'GENFOU_URI', get_template_directory_uri() );

/**
 * ==========================================================================
 * Genesis-Inspired Action Hooks
 * ==========================================================================
 *
 * These hooks follow Genesis Framework conventions for extensibility
 */

/**
 * Structural hooks
 */
function genfou_before_header() {
    do_action( 'genfou_before_header' );
}

function genfou_header() {
    do_action( 'genfou_header' );
}

function genfou_after_header() {
    do_action( 'genfou_after_header' );
}

function genfou_before_content() {
    do_action( 'genfou_before_content' );
}

function genfou_content() {
    do_action( 'genfou_content' );
}

function genfou_after_content() {
    do_action( 'genfou_after_content' );
}

function genfou_before_footer() {
    do_action( 'genfou_before_footer' );
}

function genfou_footer() {
    do_action( 'genfou_footer' );
}

function genfou_after_footer() {
    do_action( 'genfou_after_footer' );
}

/**
 * Entry hooks
 */
function genfou_before_entry() {
    do_action( 'genfou_before_entry' );
}

function genfou_entry_header() {
    do_action( 'genfou_entry_header' );
}

function genfou_before_entry_content() {
    do_action( 'genfou_before_entry_content' );
}

function genfou_entry_content() {
    do_action( 'genfou_entry_content' );
}

function genfou_after_entry_content() {
    do_action( 'genfou_after_entry_content' );
}

function genfou_entry_footer() {
    do_action( 'genfou_entry_footer' );
}

function genfou_after_entry() {
    do_action( 'genfou_after_entry' );
}

/**
 * Sidebar hooks
 */
function genfou_before_sidebar() {
    do_action( 'genfou_before_sidebar' );
}

function genfou_sidebar() {
    do_action( 'genfou_sidebar' );
}

function genfou_after_sidebar() {
    do_action( 'genfou_after_sidebar' );
}

/**
 * Loop hooks
 */
function genfou_before_loop() {
    do_action( 'genfou_before_loop' );
}

function genfou_after_loop() {
    do_action( 'genfou_after_loop' );
}

function genfou_before_while() {
    do_action( 'genfou_before_while' );
}

function genfou_after_while() {
    do_action( 'genfou_after_while' );
}

function genfou_after_endwhile() {
    do_action( 'genfou_after_endwhile' );
}

function genfou_loop_else() {
    do_action( 'genfou_loop_else' );
}

/**
 * ==========================================================================
 * Theme Setup
 * ==========================================================================
 */

if ( ! function_exists( 'genfou_setup' ) ) {
    /**
     * Sets up theme defaults and registers support for various WordPress features.
     */
    function genfou_setup() {
        // Make theme available for translation
        load_theme_textdomain( 'genfou', GENFOU_DIR . '/languages' );

        // Add default posts and comments RSS feed links to head
        add_theme_support( 'automatic-feed-links' );

        // Let WordPress manage the document title
        add_theme_support( 'title-tag' );

        // Enable support for Post Thumbnails on posts and pages
        add_theme_support( 'post-thumbnails' );

        // Set default thumbnail size
        set_post_thumbnail_size( 1200, 630, true );

        // Add custom image sizes
        add_image_size( 'genfou-featured', 1200, 630, true );
        add_image_size( 'genfou-archive', 600, 400, true );
        add_image_size( 'genfou-thumbnail', 300, 200, true );

        // Register navigation menus
        register_nav_menus(
            array(
                'primary' => esc_html__( 'Primary Menu', 'genfou' ),
                'footer'  => esc_html__( 'Footer Menu', 'genfou' ),
                'social'  => esc_html__( 'Social Menu', 'genfou' ),
            )
        );

        // Switch default core markup to output valid HTML5
        add_theme_support(
            'html5',
            array(
                'search-form',
                'comment-form',
                'comment-list',
                'gallery',
                'caption',
                'style',
                'script',
                'navigation-widgets',
            )
        );

        // Set up the WordPress core custom background feature
        add_theme_support(
            'custom-background',
            apply_filters(
                'genfou_custom_background_args',
                array(
                    'default-color' => 'fefefe',
                    'default-image' => '',
                )
            )
        );

        // Add theme support for selective refresh for widgets
        add_theme_support( 'customize-selective-refresh-widgets' );

        // Add support for core custom logo
        add_theme_support(
            'custom-logo',
            array(
                'height'      => 100,
                'width'       => 300,
                'flex-width'  => true,
                'flex-height' => true,
            )
        );

        // Add support for custom header
        add_theme_support(
            'custom-header',
            array(
                'default-image'      => '',
                'width'              => 1920,
                'height'             => 400,
                'flex-width'         => true,
                'flex-height'        => true,
                'header-text'        => true,
                'default-text-color' => '0a0a0a',
            )
        );

        // Add support for full and wide align images
        add_theme_support( 'align-wide' );

        // Add support for responsive embeds
        add_theme_support( 'responsive-embeds' );

        // Add support for editor styles
        add_theme_support( 'editor-styles' );
        add_editor_style( 'assets/css/editor-style.css' );

        // Add support for Block Styles
        add_theme_support( 'wp-block-styles' );

        // Add support for editor color palette
        add_theme_support(
            'editor-color-palette',
            array(
                array(
                    'name'  => esc_html__( 'Primary', 'genfou' ),
                    'slug'  => 'primary',
                    'color' => '#1779ba',
                ),
                array(
                    'name'  => esc_html__( 'Secondary', 'genfou' ),
                    'slug'  => 'secondary',
                    'color' => '#767676',
                ),
                array(
                    'name'  => esc_html__( 'Success', 'genfou' ),
                    'slug'  => 'success',
                    'color' => '#3adb76',
                ),
                array(
                    'name'  => esc_html__( 'Warning', 'genfou' ),
                    'slug'  => 'warning',
                    'color' => '#ffae00',
                ),
                array(
                    'name'  => esc_html__( 'Alert', 'genfou' ),
                    'slug'  => 'alert',
                    'color' => '#cc4b37',
                ),
                array(
                    'name'  => esc_html__( 'White', 'genfou' ),
                    'slug'  => 'white',
                    'color' => '#fefefe',
                ),
                array(
                    'name'  => esc_html__( 'Black', 'genfou' ),
                    'slug'  => 'black',
                    'color' => '#0a0a0a',
                ),
            )
        );

        // Add support for editor font sizes
        add_theme_support(
            'editor-font-sizes',
            array(
                array(
                    'name' => esc_html__( 'Small', 'genfou' ),
                    'size' => 14,
                    'slug' => 'small',
                ),
                array(
                    'name' => esc_html__( 'Normal', 'genfou' ),
                    'size' => 16,
                    'slug' => 'normal',
                ),
                array(
                    'name' => esc_html__( 'Medium', 'genfou' ),
                    'size' => 20,
                    'slug' => 'medium',
                ),
                array(
                    'name' => esc_html__( 'Large', 'genfou' ),
                    'size' => 24,
                    'slug' => 'large',
                ),
                array(
                    'name' => esc_html__( 'Extra Large', 'genfou' ),
                    'size' => 32,
                    'slug' => 'extra-large',
                ),
            )
        );
    }
}
add_action( 'after_setup_theme', 'genfou_setup' );

/**
 * ==========================================================================
 * Content Width
 * ==========================================================================
 */

if ( ! function_exists( 'genfou_content_width' ) ) {
    /**
     * Set the content width in pixels, based on the theme's design and stylesheet.
     */
    function genfou_content_width() {
        $GLOBALS['content_width'] = apply_filters( 'genfou_content_width', 840 );
    }
}
add_action( 'after_setup_theme', 'genfou_content_width', 0 );

/**
 * ==========================================================================
 * Widget Areas
 * ==========================================================================
 */

if ( ! function_exists( 'genfou_widgets_init' ) ) {
    /**
     * Register widget areas.
     */
    function genfou_widgets_init() {
        register_sidebar(
            array(
                'name'          => esc_html__( 'Primary Sidebar', 'genfou' ),
                'id'            => 'sidebar-1',
                'description'   => esc_html__( 'Add widgets here to appear in your primary sidebar.', 'genfou' ),
                'before_widget' => '<section id="%1$s" class="widget %2$s">',
                'after_widget'  => '</section>',
                'before_title'  => '<h2 class="widget-title">',
                'after_title'   => '</h2>',
            )
        );

        register_sidebar(
            array(
                'name'          => esc_html__( 'Footer Widget 1', 'genfou' ),
                'id'            => 'footer-1',
                'description'   => esc_html__( 'Add widgets here to appear in your first footer column.', 'genfou' ),
                'before_widget' => '<section id="%1$s" class="widget %2$s">',
                'after_widget'  => '</section>',
                'before_title'  => '<h2 class="widget-title">',
                'after_title'   => '</h2>',
            )
        );

        register_sidebar(
            array(
                'name'          => esc_html__( 'Footer Widget 2', 'genfou' ),
                'id'            => 'footer-2',
                'description'   => esc_html__( 'Add widgets here to appear in your second footer column.', 'genfou' ),
                'before_widget' => '<section id="%1$s" class="widget %2$s">',
                'after_widget'  => '</section>',
                'before_title'  => '<h2 class="widget-title">',
                'after_title'   => '</h2>',
            )
        );

        register_sidebar(
            array(
                'name'          => esc_html__( 'Footer Widget 3', 'genfou' ),
                'id'            => 'footer-3',
                'description'   => esc_html__( 'Add widgets here to appear in your third footer column.', 'genfou' ),
                'before_widget' => '<section id="%1$s" class="widget %2$s">',
                'after_widget'  => '</section>',
                'before_title'  => '<h2 class="widget-title">',
                'after_title'   => '</h2>',
            )
        );
    }
}
add_action( 'widgets_init', 'genfou_widgets_init' );

/**
 * ==========================================================================
 * Scripts and Styles
 * ==========================================================================
 */

if ( ! function_exists( 'genfou_scripts' ) ) {
    /**
     * Enqueue scripts and styles.
     */
    function genfou_scripts() {
        // Main stylesheet
        wp_enqueue_style(
            'genfou-style',
            get_stylesheet_uri(),
            array(),
            GENFOU_VERSION
        );

        // Foundation CSS (CDN)
        wp_enqueue_style(
            'foundation',
            'https://cdn.jsdelivr.net/npm/foundation-sites@6.8.1/dist/css/foundation.min.css',
            array(),
            '6.8.1'
        );

        // Theme custom styles (loaded after Foundation to allow overrides)
        wp_enqueue_style(
            'genfou-theme',
            GENFOU_URI . '/assets/css/theme.css',
            array( 'foundation', 'genfou-style' ),
            GENFOU_VERSION
        );

        // Navigation script
        wp_enqueue_script(
            'genfou-navigation',
            GENFOU_URI . '/assets/js/navigation.js',
            array(),
            GENFOU_VERSION,
            true
        );

        // Foundation JS (CDN)
        wp_enqueue_script(
            'foundation',
            'https://cdn.jsdelivr.net/npm/foundation-sites@6.8.1/dist/js/foundation.min.js',
            array( 'jquery' ),
            '6.8.1',
            true
        );

        // Theme custom scripts
        wp_enqueue_script(
            'genfou-theme',
            GENFOU_URI . '/assets/js/theme.js',
            array( 'foundation' ),
            GENFOU_VERSION,
            true
        );

        // Comment reply script
        if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
            wp_enqueue_script( 'comment-reply' );
        }

        // Localize script with theme data
        wp_localize_script(
            'genfou-theme',
            'genfouData',
            array(
                'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
                'themeUrl'  => GENFOU_URI,
                'isRtl'     => is_rtl(),
                'i18n'      => array(
                    'expand'   => esc_html__( 'Expand', 'genfou' ),
                    'collapse' => esc_html__( 'Collapse', 'genfou' ),
                ),
            )
        );
    }
}
add_action( 'wp_enqueue_scripts', 'genfou_scripts' );

/**
 * ==========================================================================
 * Template Functions
 * ==========================================================================
 */

if ( ! function_exists( 'genfou_posted_on' ) ) {
    /**
     * Prints HTML with meta information for the current post-date/time.
     */
    function genfou_posted_on() {
        $time_string = '<time class="entry-date published updated" datetime="%1$s">%2$s</time>';
        if ( get_the_time( 'U' ) !== get_the_modified_time( 'U' ) ) {
            $time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time><time class="updated" datetime="%3$s">%4$s</time>';
        }

        $time_string = sprintf(
            $time_string,
            esc_attr( get_the_date( DATE_W3C ) ),
            esc_html( get_the_date() ),
            esc_attr( get_the_modified_date( DATE_W3C ) ),
            esc_html( get_the_modified_date() )
        );

        printf(
            '<span class="posted-on">%1$s <a href="%2$s" rel="bookmark">%3$s</a></span>',
            esc_html_x( 'Posted on', 'post date', 'genfou' ),
            esc_url( get_permalink() ),
            $time_string
        );
    }
}

if ( ! function_exists( 'genfou_posted_by' ) ) {
    /**
     * Prints HTML with meta information for the current author.
     */
    function genfou_posted_by() {
        printf(
            '<span class="byline">%1$s <span class="author vcard"><a class="url fn n" href="%2$s">%3$s</a></span></span>',
            esc_html_x( 'by', 'post author', 'genfou' ),
            esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ),
            esc_html( get_the_author() )
        );
    }
}

if ( ! function_exists( 'genfou_entry_categories' ) ) {
    /**
     * Prints HTML with meta information for the categories.
     */
    function genfou_entry_categories() {
        if ( 'post' === get_post_type() ) {
            $categories_list = get_the_category_list( esc_html__( ', ', 'genfou' ) );
            if ( $categories_list ) {
                printf(
                    '<span class="cat-links">%1$s %2$s</span>',
                    esc_html_x( 'Posted in', 'post categories', 'genfou' ),
                    $categories_list
                );
            }
        }
    }
}

if ( ! function_exists( 'genfou_entry_tags' ) ) {
    /**
     * Prints HTML with meta information for the tags.
     */
    function genfou_entry_tags() {
        if ( 'post' === get_post_type() ) {
            $tags_list = get_the_tag_list( '', esc_html_x( ', ', 'list item separator', 'genfou' ) );
            if ( $tags_list ) {
                printf(
                    '<span class="tags-links">%1$s %2$s</span>',
                    esc_html_x( 'Tagged', 'post tags', 'genfou' ),
                    $tags_list
                );
            }
        }
    }
}

if ( ! function_exists( 'genfou_post_thumbnail' ) ) {
    /**
     * Displays an optional post thumbnail.
     */
    function genfou_post_thumbnail( $size = 'post-thumbnail' ) {
        if ( post_password_required() || is_attachment() || ! has_post_thumbnail() ) {
            return;
        }

        if ( is_singular() ) {
            ?>
            <div class="post-thumbnail">
                <?php the_post_thumbnail( $size ); ?>
            </div>
            <?php
        } else {
            ?>
            <a class="post-thumbnail" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
                <?php
                the_post_thumbnail(
                    $size,
                    array(
                        'alt' => the_title_attribute(
                            array(
                                'echo' => false,
                            )
                        ),
                    )
                );
                ?>
            </a>
            <?php
        }
    }
}

if ( ! function_exists( 'genfou_excerpt_more' ) ) {
    /**
     * Customize the excerpt more string.
     */
    function genfou_excerpt_more( $more ) {
        return sprintf(
            '&hellip; <a class="read-more" href="%1$s">%2$s</a>',
            esc_url( get_permalink() ),
            esc_html__( 'Read More', 'genfou' )
        );
    }
}
add_filter( 'excerpt_more', 'genfou_excerpt_more' );

if ( ! function_exists( 'genfou_excerpt_length' ) ) {
    /**
     * Customize the excerpt length.
     */
    function genfou_excerpt_length( $length ) {
        return 40;
    }
}
add_filter( 'excerpt_length', 'genfou_excerpt_length' );

/**
 * ==========================================================================
 * Custom Template Tags
 * ==========================================================================
 */

if ( ! function_exists( 'genfou_the_posts_navigation' ) ) {
    /**
     * Display navigation to next/previous set of posts.
     */
    function genfou_the_posts_navigation() {
        the_posts_pagination(
            array(
                'mid_size'  => 2,
                'prev_text' => sprintf(
                    '<span class="screen-reader-text">%s</span> &laquo;',
                    esc_html__( 'Previous', 'genfou' )
                ),
                'next_text' => sprintf(
                    '<span class="screen-reader-text">%s</span> &raquo;',
                    esc_html__( 'Next', 'genfou' )
                ),
            )
        );
    }
}

if ( ! function_exists( 'genfou_the_post_navigation' ) ) {
    /**
     * Display navigation to next/previous post.
     */
    function genfou_the_post_navigation() {
        the_post_navigation(
            array(
                'prev_text' => '<span class="nav-subtitle">' . esc_html__( 'Previous Post:', 'genfou' ) . '</span> <span class="nav-title">%title</span>',
                'next_text' => '<span class="nav-subtitle">' . esc_html__( 'Next Post:', 'genfou' ) . '</span> <span class="nav-title">%title</span>',
            )
        );
    }
}

/**
 * ==========================================================================
 * Utility Functions
 * ==========================================================================
 */

if ( ! function_exists( 'genfou_get_layout' ) ) {
    /**
     * Get the current page layout.
     *
     * @return string Layout name (content-sidebar, sidebar-content, full-width-content)
     */
    function genfou_get_layout() {
        $layout = 'content-sidebar';

        // Check for full-width template
        if ( is_page_template( 'templates/full-width.php' ) ) {
            $layout = 'full-width-content';
        }

        // Allow filtering
        return apply_filters( 'genfou_layout', $layout );
    }
}

if ( ! function_exists( 'genfou_has_sidebar' ) ) {
    /**
     * Check if the current page should display a sidebar.
     *
     * @return bool
     */
    function genfou_has_sidebar() {
        $layout = genfou_get_layout();
        return 'full-width-content' !== $layout && is_active_sidebar( 'sidebar-1' );
    }
}

if ( ! function_exists( 'genfou_get_content_class' ) ) {
    /**
     * Get the content area CSS class based on layout.
     *
     * @return string
     */
    function genfou_get_content_class() {
        if ( genfou_has_sidebar() ) {
            return 'genfou-column genfou-small-12 genfou-large-8';
        }
        return 'genfou-column genfou-small-12';
    }
}

if ( ! function_exists( 'genfou_get_sidebar_class' ) ) {
    /**
     * Get the sidebar area CSS class.
     *
     * @return string
     */
    function genfou_get_sidebar_class() {
        return 'genfou-column genfou-small-12 genfou-large-4';
    }
}

/**
 * ==========================================================================
 * Include Additional Files
 * ==========================================================================
 */

// Custom template tags
require_once GENFOU_DIR . '/inc/template-tags.php';

// Customizer additions
require_once GENFOU_DIR . '/inc/customizer.php';

// Custom Walker for navigation
require_once GENFOU_DIR . '/inc/class-genfou-walker-nav-menu.php';

/**
 * ==========================================================================
 * Security Enhancements
 * ==========================================================================
 */

// Remove WordPress version from head
remove_action( 'wp_head', 'wp_generator' );

// Remove Windows Live Writer manifest link
remove_action( 'wp_head', 'wlwmanifest_link' );

// Remove RSD link
remove_action( 'wp_head', 'rsd_link' );

// Remove shortlink
remove_action( 'wp_head', 'wp_shortlink_wp_head' );

/**
 * ==========================================================================
 * Performance Optimizations
 * ==========================================================================
 */

if ( ! function_exists( 'genfou_disable_emojis' ) ) {
    /**
     * Disable WordPress emojis for performance.
     */
    function genfou_disable_emojis() {
        remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
        remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
        remove_action( 'wp_print_styles', 'print_emoji_styles' );
        remove_action( 'admin_print_styles', 'print_emoji_styles' );
        remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
        remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
        remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );

        add_filter( 'tiny_mce_plugins', function( $plugins ) {
            return is_array( $plugins ) ? array_diff( $plugins, array( 'wpemoji' ) ) : array();
        } );

        add_filter( 'wp_resource_hints', function( $urls, $relation_type ) {
            if ( 'dns-prefetch' === $relation_type ) {
                $urls = array_filter( $urls, function( $url ) {
                    return false === strpos( $url, 'https://s.w.org/images/core/emoji/' );
                } );
            }
            return $urls;
        }, 10, 2 );
    }
}
add_action( 'init', 'genfou_disable_emojis' );

/**
 * ==========================================================================
 * Body Classes
 * ==========================================================================
 */

if ( ! function_exists( 'genfou_body_classes' ) ) {
    /**
     * Adds custom classes to the array of body classes.
     *
     * @param array $classes Classes for the body element.
     * @return array
     */
    function genfou_body_classes( $classes ) {
        // Adds a class of hfeed to non-singular pages
        if ( ! is_singular() ) {
            $classes[] = 'hfeed';
        }

        // Adds a class based on layout
        $classes[] = 'layout-' . genfou_get_layout();

        // Adds a class if sidebar is active
        if ( genfou_has_sidebar() ) {
            $classes[] = 'has-sidebar';
        } else {
            $classes[] = 'no-sidebar';
        }

        // Add page slug class
        if ( is_singular() ) {
            global $post;
            $classes[] = 'page-' . $post->post_name;
        }

        return $classes;
    }
}
add_filter( 'body_class', 'genfou_body_classes' );

/**
 * ==========================================================================
 * Admin Enhancements
 * ==========================================================================
 */

if ( ! function_exists( 'genfou_admin_styles' ) ) {
    /**
     * Add custom admin styles.
     */
    function genfou_admin_styles() {
        echo '<style>
            .appearance_page_genfou-theme-options .genfou-admin-header {
                background: linear-gradient(135deg, #1779ba 0%, #0c4c7a 100%);
                color: #fff;
                padding: 20px;
                margin: -10px -20px 20px;
                border-radius: 0;
            }
            .appearance_page_genfou-theme-options .genfou-admin-header h1 {
                color: #fff;
                margin: 0;
            }
        </style>';
    }
}
add_action( 'admin_head', 'genfou_admin_styles' );
