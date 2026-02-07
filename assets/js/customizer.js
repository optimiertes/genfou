/**
 * Genfou Theme Customizer live preview
 *
 * @package Genfou
 * @since 1.0.0
 */

( function( $ ) {
    'use strict';

    // Site title
    wp.customize( 'blogname', function( value ) {
        value.bind( function( to ) {
            $( '.site-title a' ).text( to );
        } );
    } );

    // Site description
    wp.customize( 'blogdescription', function( value ) {
        value.bind( function( to ) {
            $( '.site-description' ).text( to );
        } );
    } );

    // Header text color
    wp.customize( 'header_textcolor', function( value ) {
        value.bind( function( to ) {
            if ( 'blank' === to ) {
                $( '.site-title, .site-description' ).css( {
                    clip: 'rect(1px, 1px, 1px, 1px)',
                    position: 'absolute'
                } );
            } else {
                $( '.site-title, .site-description' ).css( {
                    clip: 'auto',
                    position: 'relative'
                } );
                $( '.site-title a, .site-description' ).css( {
                    color: to
                } );
            }
        } );
    } );

    // Primary color
    wp.customize( 'genfou_primary_color', function( value ) {
        value.bind( function( to ) {
            document.documentElement.style.setProperty( '--genfou-primary', to );
        } );
    } );

    // Secondary color
    wp.customize( 'genfou_secondary_color', function( value ) {
        value.bind( function( to ) {
            document.documentElement.style.setProperty( '--genfou-secondary', to );
        } );
    } );

    // Container width
    wp.customize( 'genfou_container_width', function( value ) {
        value.bind( function( to ) {
            document.documentElement.style.setProperty( '--genfou-container-max', to + 'px' );
        } );
    } );

    // Base font size
    wp.customize( 'genfou_base_font_size', function( value ) {
        value.bind( function( to ) {
            $( 'html' ).css( 'font-size', to + 'px' );
        } );
    } );

    // Footer copyright
    wp.customize( 'genfou_footer_copyright', function( value ) {
        value.bind( function( to ) {
            if ( to ) {
                $( '.site-info' ).html( to );
            }
        } );
    } );

} )( jQuery );
