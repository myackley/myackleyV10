<?php
/**
 * Functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package myackleyV10
 * @since 1.0.0
 */

add_action('wp_enqueue_scripts', function() {
    wp_enqueue_style('myackleyV10', get_stylesheet_directory_uri() . '/style.css');
});

function myackleyV10_register_pattern_categories() {

    if ( function_exists( 'register_block_pattern_category' ) ) {

        register_block_pattern_category(

            'hero',

            array(

                'label' => __( 'Hero', 'myackleyV10' ),

                'description' => __( 'Patterns for top of page', 'myackleyV10' ),

            )

        );

        register_block_pattern_category(

            'intro',

            array(

                'label' => __( 'Intro', 'myackleyV10' ),

                'description' => __( 'Patterns for intro of Home page', 'myackleyV10' ),

            )

        );

    }

}

add_action( 'init', 'myackleyV10_register_pattern_categories' );


add_filter( 'render_block_core/post-title', function( $block_content, $block ) {
	if(!empty($block["attrs"]["className"]) && $block["attrs"]["className"] != "portfolio-query") return $block_content;
		
	return sprintf("%s<div style='margin-bottom:%s'><p><em>Created: %s</em> | <a href='%s' target='_blank' rel='noopener'>View Website</a></p><p>%s</p><p>%s</p></div>",$block_content,"10px",DateTime::createFromFormat('Ymd', get_field("created_date"))->format('m/d/Y'),get_field("url"),get_field("about"),get_field("solutions"));
}, 10, 2 );
