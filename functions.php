<?php
function custom_theme_assets() {
  wp_enqueue_style(
    'custom-style',
    get_stylesheet_uri()
  );
}
add_action('wp_enqueue_scripts', 'custom_theme_assets');
function custom_theme_menus() {
  register_nav_menus([
    'primary' => 'Primary Menu',
  ]);
}

function custom_footer_widgets() {
    register_sidebar( array(
        'name'          => 'Footer Widget Area',
        'id'            => 'footer-1',
        'description'   => 'Widgets added here will appear in the footer',
        'before_widget' => '<div class="footer-widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4>',
        'after_title'   => '</h4>',
    ) );
}
add_action( 'widgets_init', 'custom_footer_widgets' );
add_theme_support('custom-logo', [
    'height' => 100,
    'width'  => 300,
    'flex-height' => true,
    'flex-width'  => true,
]);
add_theme_support('post-thumbnails');
