<?php
/**
 * Chrisentia Solutions – Theme Functions
 */

if ( ! function_exists( 'cs_asset' ) ) {
    function cs_asset( $path ) {
        return get_template_directory_uri() . '/assets/' . ltrim( $path, '/' );
    }
}

/* ---------------------------------------------------------------
 * Theme Setup
 * ------------------------------------------------------------ */
add_action( 'after_setup_theme', function () {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'custom-logo' );
    add_theme_support( 'html5', [
        'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script',
    ] );

    register_nav_menus( [
        'primary' => __( 'Primary Menu', 'chrisentia-solutions' ),
    ] );
} );

/* ---------------------------------------------------------------
 * Body Classes – add Tailwind base classes
 * ------------------------------------------------------------ */
add_filter( 'body_class', function ( $classes ) {
    $classes[] = 'bg-background';
    $classes[] = 'text-on-surface';
    $classes[] = 'font-body-lg';
    $classes[] = 'overflow-x-hidden';
    return $classes;
} );

/* ---------------------------------------------------------------
 * Tailwind CDN + Config  (output first in <head>)
 * ------------------------------------------------------------ */
add_action( 'wp_head', 'cs_output_tailwind', 1 );
function cs_output_tailwind() {
    $config = [
        'darkMode' => 'class',
        'theme'    => [
            'extend' => [
                'colors' => [
                    'on-secondary-container'   => '#5a1c00',
                    'on-primary-container'     => '#531900',
                    'surface-container-high'   => '#ffe2d8',
                    'on-error-container'       => '#93000a',
                    'on-surface-variant'       => '#5b4137',
                    'error'                    => '#ba1a1a',
                    'on-tertiary'              => '#ffffff',
                    'secondary-fixed-dim'      => '#ffb599',
                    'surface-tint'             => '#a63b00',
                    'background'               => '#fff8f6',
                    'on-secondary-fixed'       => '#370e00',
                    'surface'                  => '#fff8f6',
                    'surface-container'        => '#ffe9e2',
                    'primary-fixed'            => '#ffdbce',
                    'surface-bright'           => '#fff8f6',
                    'on-tertiary-container'    => '#002e53',
                    'primary-container'        => '#ff5f03',
                    'secondary-fixed'          => '#ffdbce',
                    'secondary'                => '#a63b00',
                    'tertiary-fixed'           => '#d2e4ff',
                    'inverse-surface'          => '#3e2c26',
                    'on-tertiary-fixed-variant' => '#00497f',
                    'on-secondary'             => '#ffffff',
                    'secondary-container'      => '#fc6c29',
                    'on-background'            => '#271812',
                    'surface-dim'              => '#f0d4ca',
                    'primary'                  => '#a63b00',
                    'tertiary-fixed-dim'       => '#a0c9ff',
                    'surface-container-highest' => '#f9dcd2',
                    'on-primary-fixed-variant' => '#7f2b00',
                    'surface-variant'          => '#f9dcd2',
                    'surface-container-low'    => '#fff1ec',
                    'on-surface'               => '#271812',
                    'on-primary'               => '#ffffff',
                    'on-error'                 => '#ffffff',
                    'on-secondary-fixed-variant' => '#7f2b00',
                    'tertiary-container'       => '#0197ff',
                    'primary-fixed-dim'        => '#ffb599',
                    'tertiary'                 => '#0061a6',
                    'on-tertiary-fixed'        => '#001c37',
                    'surface-container-lowest' => '#ffffff',
                    'error-container'          => '#ffdad6',
                    'outline-variant'          => '#e4bfb1',
                    'on-primary-fixed'         => '#370e00',
                    'inverse-primary'          => '#ffb599',
                    'outline'                  => '#8f7065',
                    'inverse-on-surface'       => '#ffede7',
                ],
                'borderRadius' => [
                    'DEFAULT' => '1rem',
                    'lg'      => '2rem',
                    'xl'      => '3rem',
                    'full'    => '9999px',
                ],
                'spacing' => [
                    'container-max'    => '1440px',
                    'gutter'           => '24px',
                    'base'             => '8px',
                    'margin-desktop'   => '64px',
                    'margin-mobile'    => '20px',
                ],
                'fontFamily' => [
                    'h3'          => [ 'Hanken Grotesk' ],
                    'h1'          => [ 'Hanken Grotesk' ],
                    'body-sm'     => [ 'Inter' ],
                    'label-caps'  => [ 'Hanken Grotesk' ],
                    'h2'          => [ 'Hanken Grotesk' ],
                    'h1-mobile'   => [ 'Hanken Grotesk' ],
                    'body-lg'     => [ 'Inter' ],
                ],
                'fontSize' => [
                    'h3'         => [ '32px', [ 'lineHeight' => '1.1',  'letterSpacing' => '-0.02em', 'fontWeight' => '500' ] ],
                    'h1'         => [ '64px', [ 'lineHeight' => '1.08', 'letterSpacing' => '-0.03em', 'fontWeight' => '500' ] ],
                    'body-sm'    => [ '14px', [ 'lineHeight' => '1.6',  'letterSpacing' => '0',       'fontWeight' => '400' ] ],
                    'label-caps' => [ '12px', [ 'lineHeight' => '1.0',  'letterSpacing' => '0.1em',   'fontWeight' => '600' ] ],
                    'h2'         => [ '48px', [ 'lineHeight' => '1.08', 'letterSpacing' => '-0.03em', 'fontWeight' => '500' ] ],
                    'h1-mobile'  => [ '40px', [ 'lineHeight' => '1.08', 'letterSpacing' => '-0.03em', 'fontWeight' => '500' ] ],
                    'body-lg'    => [ '16px', [ 'lineHeight' => '1.6',  'letterSpacing' => '0',       'fontWeight' => '400' ] ],
                ],
            ],
        ],
    ];

    echo '<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>' . "\n";
    echo '<script>tailwind.config = ' . wp_json_encode( $config ) . ';</script>' . "\n";
}

/* ---------------------------------------------------------------
 * Favicon
 * ------------------------------------------------------------ */
add_action( 'wp_head', function () {
    echo '<link rel="icon" type="image/jpeg" href="' . esc_url( cs_asset( 'images/logo-chrisentia.jpg' ) ) . '" />' . "\n";
}, 2 );

/* ---------------------------------------------------------------
 * Google Fonts & Material Symbols preconnect
 * ------------------------------------------------------------ */
add_action( 'wp_head', function () {
    echo '<link rel="preconnect" href="https://fonts.googleapis.com" />' . "\n";
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />' . "\n";
}, 3 );

/* ---------------------------------------------------------------
 * Enqueue Styles & Scripts
 * ------------------------------------------------------------ */
add_action( 'wp_enqueue_scripts', function () {
    wp_enqueue_style(
        'cs-fonts',
        'https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600;900&family=Inter:wght@400;500;600&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap',
        [],
        null
    );

    wp_enqueue_style(
        'cs-app',
        cs_asset( 'css/app.css' ),
        [ 'cs-fonts' ],
        '1.0.0'
    );

    wp_enqueue_script(
        'cs-main',
        cs_asset( 'js/main.js' ),
        [],
        '1.0.0',
        true  // load in footer
    );
} );
