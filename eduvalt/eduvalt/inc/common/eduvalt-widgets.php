<?php

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function eduvalt_widgets_init() {

    $footer_style_2_switch = get_theme_mod( 'footer_style_2_switch', false );

    /**
     * Blog sidebar
     */
    register_sidebar( [
        'name'          => esc_html__( 'Blog Sidebar', 'eduvalt' ),
        'id'            => 'blog-sidebar',
        'before_widget' => '<div id="%1$s" class="blog-widget widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ] );

    $footer_widgets = get_theme_mod( 'footer_widget_number', 4 );

    // Footer Default
    for ( $num = 1; $num <= $footer_widgets; $num++ ) {
        register_sidebar( [
            'name'          => sprintf( esc_html__( 'Footer widget no. %1$s', 'eduvalt' ), $num ),
            'id'            => 'footer-' . $num,
            'description'   => sprintf( esc_html__( 'Footer Column %1$s', 'eduvalt' ), $num ),
            'before_widget' => '<div id="%1$s" class="footer-widget column-'.$num.' %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h4 class="fw-title">',
            'after_title'   => '</h4>',
        ] );
    }

    // Product Sidebar
    register_sidebar(array(
        'name' => esc_html__('Product Sidebar', 'eduvalt'),
        'id' => 'product-sidebar',
        'before_widget' => '<div id="%1$s" class="shop-widget widget side-cat %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h4 class="widget-title">',
        'after_title' => '</h4>',
    ));
    
    if (class_exists('Tribe__Events__Main')) {
        register_sidebar(array(
            'name' => esc_html__('Event Sidebar', 'eduvalt'),
            'id' => 'event-sidebar',
            'before_widget' => '<div id="%1$s" class="event-widgets widget side-cat %2$s">',
            'after_widget' => '</div>',
            'before_title' => '<h4 class="ew-title">',
            'after_title' => '</h4>',
        ));
    }

}
add_action( 'widgets_init', 'eduvalt_widgets_init' );