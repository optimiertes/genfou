/**
 * Genfou Theme JavaScript
 *
 * Main theme JavaScript file for enhanced functionality.
 *
 * @package Genfou
 * @since 1.0.0
 */

( function( $ ) {
    'use strict';

    /**
     * Genfou Theme Object
     */
    const Genfou = {

        /**
         * Initialize all theme functionality.
         */
        init: function() {
            this.initFoundation();
            this.initSmoothScroll();
            this.initBackToTop();
            this.initResponsiveEmbeds();
            this.initAccessibility();
        },

        /**
         * Initialize Foundation components.
         */
        initFoundation: function() {
            if ( typeof Foundation !== 'undefined' ) {
                $( document ).foundation();
            }
        },

        /**
         * Initialize smooth scrolling for anchor links.
         */
        initSmoothScroll: function() {
            $( 'a[href*="#"]' )
                .not( '[href="#"]' )
                .not( '[href="#0"]' )
                .not( '[data-toggle]' )
                .on( 'click', function( e ) {
                    if (
                        location.pathname.replace( /^\//, '' ) === this.pathname.replace( /^\//, '' ) &&
                        location.hostname === this.hostname
                    ) {
                        let target = $( this.hash );
                        target = target.length ? target : $( '[name=' + this.hash.slice( 1 ) + ']' );

                        if ( target.length ) {
                            e.preventDefault();
                            $( 'html, body' ).animate(
                                {
                                    scrollTop: target.offset().top - 80
                                },
                                500
                            );

                            // Update focus for accessibility
                            target.attr( 'tabindex', '-1' );
                            target.focus();
                        }
                    }
                } );
        },

        /**
         * Initialize back to top button.
         */
        initBackToTop: function() {
            const $backToTop = $( '<button />', {
                'class': 'back-to-top',
                'aria-label': 'Back to top',
                'html': '&uarr;'
            } ).appendTo( 'body' );

            // Show/hide based on scroll position
            $( window ).on( 'scroll', function() {
                if ( $( this ).scrollTop() > 300 ) {
                    $backToTop.addClass( 'visible' );
                } else {
                    $backToTop.removeClass( 'visible' );
                }
            } );

            // Scroll to top on click
            $backToTop.on( 'click', function( e ) {
                e.preventDefault();
                $( 'html, body' ).animate( { scrollTop: 0 }, 500 );
            } );
        },

        /**
         * Make embedded content responsive.
         */
        initResponsiveEmbeds: function() {
            const $embeds = $( 'iframe[src*="youtube.com"], iframe[src*="vimeo.com"], iframe[src*="dailymotion.com"]' );

            $embeds.each( function() {
                const $this = $( this );

                // Skip if already wrapped
                if ( $this.parent().hasClass( 'responsive-embed' ) ) {
                    return;
                }

                // Wrap in responsive container
                $this.wrap( '<div class="responsive-embed widescreen"></div>' );
            } );
        },

        /**
         * Enhance accessibility.
         */
        initAccessibility: function() {
            // Add focus visible class for keyboard navigation
            document.body.addEventListener( 'keydown', function( e ) {
                if ( e.key === 'Tab' ) {
                    document.body.classList.add( 'keyboard-navigation' );
                }
            } );

            document.body.addEventListener( 'mousedown', function() {
                document.body.classList.remove( 'keyboard-navigation' );
            } );

            // Handle skip link focus
            $( '.skip-link' ).on( 'click', function( e ) {
                const $target = $( $( this ).attr( 'href' ) );
                if ( $target.length ) {
                    $target.attr( 'tabindex', '-1' );
                    $target.focus();
                }
            } );
        }
    };

    /**
     * Initialize when document is ready.
     */
    $( document ).ready( function() {
        Genfou.init();
    } );

    /**
     * Expose Genfou object globally for extensibility.
     */
    window.Genfou = Genfou;

} )( jQuery );
