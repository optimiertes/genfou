/**
 * Genfou Navigation
 *
 * Handles mobile menu toggle and keyboard navigation for dropdowns.
 *
 * @package Genfou
 * @since 1.0.0
 */

( function() {
    'use strict';

    /**
     * Initialize navigation functionality.
     */
    function init() {
        const menuToggle = document.querySelector( '.menu-toggle' );
        const navMenu = document.querySelector( '.nav-menu' );

        if ( ! menuToggle || ! navMenu ) {
            return;
        }

        // Mobile menu toggle
        menuToggle.addEventListener( 'click', function() {
            const expanded = menuToggle.getAttribute( 'aria-expanded' ) === 'true';
            menuToggle.setAttribute( 'aria-expanded', ! expanded );
            navMenu.classList.toggle( 'toggled' );
        } );

        // Handle dropdown keyboard navigation
        const menuItems = navMenu.querySelectorAll( '.menu-item-has-children' );

        menuItems.forEach( function( menuItem ) {
            const link = menuItem.querySelector( 'a' );
            const submenu = menuItem.querySelector( '.sub-menu' );

            if ( ! link || ! submenu ) {
                return;
            }

            // Add keyboard support for dropdowns
            link.addEventListener( 'keydown', function( e ) {
                // Enter or Space key
                if ( e.key === 'Enter' || e.key === ' ' ) {
                    if ( submenu.style.display === 'block' ) {
                        submenu.style.display = '';
                    } else {
                        // Close other open submenus
                        closeAllSubmenus();
                        submenu.style.display = 'block';
                    }
                }

                // Arrow down key
                if ( e.key === 'ArrowDown' ) {
                    e.preventDefault();
                    submenu.style.display = 'block';
                    const firstLink = submenu.querySelector( 'a' );
                    if ( firstLink ) {
                        firstLink.focus();
                    }
                }

                // Escape key
                if ( e.key === 'Escape' ) {
                    submenu.style.display = '';
                    link.focus();
                }
            } );

            // Handle submenu link keyboard navigation
            const submenuLinks = submenu.querySelectorAll( 'a' );
            submenuLinks.forEach( function( submenuLink, index ) {
                submenuLink.addEventListener( 'keydown', function( e ) {
                    // Arrow up key
                    if ( e.key === 'ArrowUp' ) {
                        e.preventDefault();
                        if ( index === 0 ) {
                            link.focus();
                        } else {
                            submenuLinks[ index - 1 ].focus();
                        }
                    }

                    // Arrow down key
                    if ( e.key === 'ArrowDown' ) {
                        e.preventDefault();
                        if ( index < submenuLinks.length - 1 ) {
                            submenuLinks[ index + 1 ].focus();
                        }
                    }

                    // Escape key
                    if ( e.key === 'Escape' ) {
                        submenu.style.display = '';
                        link.focus();
                    }
                } );
            } );
        } );

        // Close submenus when clicking outside
        document.addEventListener( 'click', function( e ) {
            if ( ! e.target.closest( '.menu-item-has-children' ) ) {
                closeAllSubmenus();
            }
        } );

        /**
         * Close all open submenus.
         */
        function closeAllSubmenus() {
            const openSubmenus = navMenu.querySelectorAll( '.sub-menu[style*="display: block"]' );
            openSubmenus.forEach( function( submenu ) {
                submenu.style.display = '';
            } );
        }

        // Handle window resize
        let resizeTimer;
        window.addEventListener( 'resize', function() {
            clearTimeout( resizeTimer );
            resizeTimer = setTimeout( function() {
                // Reset mobile menu state on desktop
                if ( window.innerWidth > 639 ) {
                    menuToggle.setAttribute( 'aria-expanded', 'false' );
                    navMenu.classList.remove( 'toggled' );
                }
            }, 250 );
        } );
    }

    // Initialize when DOM is ready
    if ( document.readyState === 'loading' ) {
        document.addEventListener( 'DOMContentLoaded', init );
    } else {
        init();
    }
} )();
