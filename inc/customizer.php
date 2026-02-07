<?php
/**
 * Genfou Theme Customizer
 *
 * @package Genfou
 * @since 1.0.0
 */

if ( ! function_exists( 'genfou_customize_register' ) ) :
    /**
     * Add postMessage support for site title and description for the Theme Customizer.
     *
     * @param WP_Customize_Manager $wp_customize Theme Customizer object.
     */
    function genfou_customize_register( $wp_customize ) {
        $wp_customize->get_setting( 'blogname' )->transport         = 'postMessage';
        $wp_customize->get_setting( 'blogdescription' )->transport  = 'postMessage';
        $wp_customize->get_setting( 'header_textcolor' )->transport = 'postMessage';

        if ( isset( $wp_customize->selective_refresh ) ) {
            $wp_customize->selective_refresh->add_partial(
                'blogname',
                array(
                    'selector'        => '.site-title a',
                    'render_callback' => 'genfou_customize_partial_blogname',
                )
            );
            $wp_customize->selective_refresh->add_partial(
                'blogdescription',
                array(
                    'selector'        => '.site-description',
                    'render_callback' => 'genfou_customize_partial_blogdescription',
                )
            );
        }

        // Add Genfou Theme Options Panel
        $wp_customize->add_panel(
            'genfou_theme_options',
            array(
                'title'       => __( 'Genfou Options', 'genfou' ),
                'description' => __( 'Customize your Genfou theme settings.', 'genfou' ),
                'priority'    => 130,
            )
        );

        // Colors Section
        $wp_customize->add_section(
            'genfou_colors',
            array(
                'title'    => __( 'Theme Colors', 'genfou' ),
                'panel'    => 'genfou_theme_options',
                'priority' => 10,
            )
        );

        // Primary Color
        $wp_customize->add_setting(
            'genfou_primary_color',
            array(
                'default'           => '#1779ba',
                'sanitize_callback' => 'sanitize_hex_color',
                'transport'         => 'postMessage',
            )
        );

        $wp_customize->add_control(
            new WP_Customize_Color_Control(
                $wp_customize,
                'genfou_primary_color',
                array(
                    'label'   => __( 'Primary Color', 'genfou' ),
                    'section' => 'genfou_colors',
                )
            )
        );

        // Secondary Color
        $wp_customize->add_setting(
            'genfou_secondary_color',
            array(
                'default'           => '#767676',
                'sanitize_callback' => 'sanitize_hex_color',
                'transport'         => 'postMessage',
            )
        );

        $wp_customize->add_control(
            new WP_Customize_Color_Control(
                $wp_customize,
                'genfou_secondary_color',
                array(
                    'label'   => __( 'Secondary Color', 'genfou' ),
                    'section' => 'genfou_colors',
                )
            )
        );

        // Layout Section
        $wp_customize->add_section(
            'genfou_layout',
            array(
                'title'    => __( 'Layout Options', 'genfou' ),
                'panel'    => 'genfou_theme_options',
                'priority' => 20,
            )
        );

        // Container Width
        $wp_customize->add_setting(
            'genfou_container_width',
            array(
                'default'           => '1200',
                'sanitize_callback' => 'absint',
                'transport'         => 'postMessage',
            )
        );

        $wp_customize->add_control(
            'genfou_container_width',
            array(
                'label'       => __( 'Container Width (px)', 'genfou' ),
                'section'     => 'genfou_layout',
                'type'        => 'number',
                'input_attrs' => array(
                    'min'  => 800,
                    'max'  => 1600,
                    'step' => 10,
                ),
            )
        );

        // Sidebar Position
        $wp_customize->add_setting(
            'genfou_sidebar_position',
            array(
                'default'           => 'right',
                'sanitize_callback' => 'genfou_sanitize_sidebar_position',
            )
        );

        $wp_customize->add_control(
            'genfou_sidebar_position',
            array(
                'label'   => __( 'Sidebar Position', 'genfou' ),
                'section' => 'genfou_layout',
                'type'    => 'select',
                'choices' => array(
                    'right' => __( 'Right Sidebar', 'genfou' ),
                    'left'  => __( 'Left Sidebar', 'genfou' ),
                    'none'  => __( 'No Sidebar', 'genfou' ),
                ),
            )
        );

        // Typography Section
        $wp_customize->add_section(
            'genfou_typography',
            array(
                'title'    => __( 'Typography', 'genfou' ),
                'panel'    => 'genfou_theme_options',
                'priority' => 30,
            )
        );

        // Base Font Size
        $wp_customize->add_setting(
            'genfou_base_font_size',
            array(
                'default'           => '16',
                'sanitize_callback' => 'absint',
                'transport'         => 'postMessage',
            )
        );

        $wp_customize->add_control(
            'genfou_base_font_size',
            array(
                'label'       => __( 'Base Font Size (px)', 'genfou' ),
                'section'     => 'genfou_typography',
                'type'        => 'number',
                'input_attrs' => array(
                    'min'  => 12,
                    'max'  => 24,
                    'step' => 1,
                ),
            )
        );

        // Footer Section
        $wp_customize->add_section(
            'genfou_footer',
            array(
                'title'    => __( 'Footer Options', 'genfou' ),
                'panel'    => 'genfou_theme_options',
                'priority' => 40,
            )
        );

        // Footer Copyright Text
        $wp_customize->add_setting(
            'genfou_footer_copyright',
            array(
                'default'           => '',
                'sanitize_callback' => 'wp_kses_post',
                'transport'         => 'postMessage',
            )
        );

        $wp_customize->add_control(
            'genfou_footer_copyright',
            array(
                'label'       => __( 'Footer Copyright Text', 'genfou' ),
                'description' => __( 'Custom copyright text for the footer. Leave empty for default.', 'genfou' ),
                'section'     => 'genfou_footer',
                'type'        => 'textarea',
            )
        );

        // Show Footer Widgets
        $wp_customize->add_setting(
            'genfou_show_footer_widgets',
            array(
                'default'           => true,
                'sanitize_callback' => 'genfou_sanitize_checkbox',
            )
        );

        $wp_customize->add_control(
            'genfou_show_footer_widgets',
            array(
                'label'   => __( 'Show Footer Widgets', 'genfou' ),
                'section' => 'genfou_footer',
                'type'    => 'checkbox',
            )
        );

        // Blog Section
        $wp_customize->add_section(
            'genfou_blog',
            array(
                'title'    => __( 'Blog Options', 'genfou' ),
                'panel'    => 'genfou_theme_options',
                'priority' => 50,
            )
        );

        // Show Author Bio
        $wp_customize->add_setting(
            'genfou_show_author_bio',
            array(
                'default'           => true,
                'sanitize_callback' => 'genfou_sanitize_checkbox',
            )
        );

        $wp_customize->add_control(
            'genfou_show_author_bio',
            array(
                'label'   => __( 'Show Author Bio on Single Posts', 'genfou' ),
                'section' => 'genfou_blog',
                'type'    => 'checkbox',
            )
        );

        // Show Related Posts
        $wp_customize->add_setting(
            'genfou_show_related_posts',
            array(
                'default'           => true,
                'sanitize_callback' => 'genfou_sanitize_checkbox',
            )
        );

        $wp_customize->add_control(
            'genfou_show_related_posts',
            array(
                'label'   => __( 'Show Related Posts on Single Posts', 'genfou' ),
                'section' => 'genfou_blog',
                'type'    => 'checkbox',
            )
        );

        // Excerpt Length
        $wp_customize->add_setting(
            'genfou_excerpt_length',
            array(
                'default'           => '40',
                'sanitize_callback' => 'absint',
            )
        );

        $wp_customize->add_control(
            'genfou_excerpt_length',
            array(
                'label'       => __( 'Excerpt Length (words)', 'genfou' ),
                'section'     => 'genfou_blog',
                'type'        => 'number',
                'input_attrs' => array(
                    'min'  => 10,
                    'max'  => 100,
                    'step' => 5,
                ),
            )
        );
    }
endif;
add_action( 'customize_register', 'genfou_customize_register' );

/**
 * Render the site title for the selective refresh partial.
 *
 * @return void
 */
function genfou_customize_partial_blogname() {
    bloginfo( 'name' );
}

/**
 * Render the site tagline for the selective refresh partial.
 *
 * @return void
 */
function genfou_customize_partial_blogdescription() {
    bloginfo( 'description' );
}

/**
 * Sanitize checkbox values.
 *
 * @param bool $checked Whether the checkbox is checked.
 * @return bool
 */
function genfou_sanitize_checkbox( $checked ) {
    return ( ( isset( $checked ) && true === $checked ) ? true : false );
}

/**
 * Sanitize sidebar position.
 *
 * @param string $input Sidebar position value.
 * @return string
 */
function genfou_sanitize_sidebar_position( $input ) {
    $valid = array( 'right', 'left', 'none' );
    return in_array( $input, $valid, true ) ? $input : 'right';
}

/**
 * Binds JS handlers to make Theme Customizer preview reload changes asynchronously.
 */
function genfou_customize_preview_js() {
    wp_enqueue_script(
        'genfou-customizer',
        GENFOU_URI . '/assets/js/customizer.js',
        array( 'customize-preview' ),
        GENFOU_VERSION,
        true
    );
}
add_action( 'customize_preview_init', 'genfou_customize_preview_js' );

/**
 * Output customizer CSS.
 */
function genfou_customizer_css() {
    $primary_color    = get_theme_mod( 'genfou_primary_color', '#1779ba' );
    $secondary_color  = get_theme_mod( 'genfou_secondary_color', '#767676' );
    $container_width  = get_theme_mod( 'genfou_container_width', '1200' );
    $base_font_size   = get_theme_mod( 'genfou_base_font_size', '16' );

    $css = ':root {';

    if ( '#1779ba' !== $primary_color ) {
        $css .= '--genfou-primary: ' . esc_attr( $primary_color ) . ';';
    }

    if ( '#767676' !== $secondary_color ) {
        $css .= '--genfou-secondary: ' . esc_attr( $secondary_color ) . ';';
    }

    if ( '1200' !== $container_width ) {
        $css .= '--genfou-container-max: ' . esc_attr( $container_width ) . 'px;';
    }

    $css .= '}';

    if ( '16' !== $base_font_size ) {
        $css .= 'html { font-size: ' . esc_attr( $base_font_size ) . 'px; }';
    }

    if ( ':root {}' !== $css ) {
        wp_add_inline_style( 'genfou-style', $css );
    }
}
add_action( 'wp_enqueue_scripts', 'genfou_customizer_css', 20 );
