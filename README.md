# Genfou

**Genesis and Foundation for WordPress**

A modern, lightweight WordPress theme combining Genesis Framework architectural patterns with Foundation CSS for responsive, accessible websites.

## Features

- **Genesis-Inspired Hooks**: Extensive action hook system for easy customization
- **Foundation CSS Integration**: Responsive grid system and components via CDN
- **Accessibility Ready**: WCAG-compliant markup and keyboard navigation
- **Block Editor Support**: Full Gutenberg compatibility with custom color palette
- **Performance Optimized**: Minimal footprint with optional emoji removal
- **SEO Friendly**: Clean, semantic HTML5 markup
- **Translation Ready**: Full i18n support with text domain

## Requirements

- WordPress 6.0 or higher
- PHP 8.0 or higher

## Installation

1. Download or clone this repository
2. Upload the `genfou` folder to `/wp-content/themes/`
3. Activate the theme through **Appearance > Themes** in WordPress admin

## Theme Structure

```
genfou/
├── assets/
│   ├── css/
│   │   ├── editor-style.css
│   │   └── theme.css
│   └── js/
│       ├── navigation.js
│       └── theme.js
├── inc/
│   ├── class-genfou-walker-nav-menu.php
│   ├── customizer.php
│   └── template-tags.php
├── template-parts/
│   ├── content.php
│   ├── content-none.php
│   ├── content-page.php
│   └── content-search.php
├── templates/
│   └── full-width.php
├── 404.php
├── archive.php
├── comments.php
├── footer.php
├── functions.php
├── header.php
├── index.php
├── page.php
├── search.php
├── sidebar.php
├── single.php
└── style.css
```

## Genesis-Inspired Hooks

Genfou provides an extensive hook system inspired by the Genesis Framework:

### Structural Hooks
- `genfou_before_header` / `genfou_header` / `genfou_after_header`
- `genfou_before_content` / `genfou_content` / `genfou_after_content`
- `genfou_before_footer` / `genfou_footer` / `genfou_after_footer`

### Entry Hooks
- `genfou_before_entry` / `genfou_after_entry`
- `genfou_entry_header` / `genfou_entry_content` / `genfou_entry_footer`

### Loop Hooks
- `genfou_before_loop` / `genfou_after_loop`
- `genfou_before_while` / `genfou_after_while`

### Example Usage

```php
// Add content before the header
add_action( 'genfou_before_header', function() {
    echo '<div class="announcement-bar">Welcome to our site!</div>';
} );

// Modify entry content
add_action( 'genfou_after_entry_content', function() {
    if ( is_single() ) {
        echo '<div class="author-bio">' . get_the_author_meta( 'description' ) . '</div>';
    }
} );
```

## Widget Areas

- **Primary Sidebar**: Main sidebar for posts and pages
- **Footer Widget 1-3**: Three-column footer widget area

## Page Templates

- **Default**: Standard page with sidebar
- **Full Width**: Full-width layout without sidebar

## Customization

### CSS Custom Properties

Genfou uses CSS custom properties for easy theming:

```css
:root {
    --genfou-primary: #1779ba;
    --genfou-secondary: #767676;
    --genfou-success: #3adb76;
    --genfou-warning: #ffae00;
    --genfou-alert: #cc4b37;
}
```

### Layout Functions

```php
// Get current layout
$layout = genfou_get_layout();

// Check if sidebar should display
if ( genfou_has_sidebar() ) {
    // Sidebar logic
}
```

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)

## License

GPL-2.0-or-later. See [LICENSE](LICENSE) for details.

## Credits

- Inspired by [Genesis Framework](https://www.studiopress.com/genesis/)
- Built with [Foundation CSS](https://get.foundation/)
