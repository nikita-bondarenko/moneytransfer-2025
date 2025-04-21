<?php
//THEME SUPPORTS
add_action('after_setup_theme', function () {
	add_theme_support('title-tag');
	add_theme_support('post-thumbnails');
});


//THEME EXTRAS
//require_once get_template_directory() . '/inc/post-types.php';
//require_once get_template_directory() . '/inc/spa.php';
//require_once get_template_directory() . '/inc/ajax.php';
require_once get_template_directory() . '/inc/theme-image.php';



//THEME MENUS
add_action('after_setup_theme', 'theme_register_nav_menu');

function theme_register_nav_menu()
{
	register_nav_menu('main', 'Top Menu');
}


//THEME STYLES & SCRIPTS
add_action('wp_enqueue_scripts', 'theme_styles_and_scripts');

function theme_styles_and_scripts()
{
	$ver = time();
	$css_url = get_template_directory_uri() . '/css/';
	$js_url = get_template_directory_uri() . '/js/';

	//Enqueue main theme style	
	//Enqueue additional .css files
	wp_enqueue_style('styles-1', get_template_directory_uri() . '/_next/static/css/021e50c0da58b3e3.css', array(), $ver);
	wp_enqueue_style('styles-2', get_template_directory_uri() . '/_next/static/css/e5edd72f07c20099.css', array(), $ver);

	//Enqueue .js files	
	// wp_enqueue_script('main-js', $js_url . 'main.js', array('jquery'), $ver);

	wp_enqueue_script('script-1', get_template_directory_uri() . '/scripts/main.js', array(), $ver,  array(
        'in_footer' => true,
    ));
	
}


//ENABLING - DISABLING GUTENBERG FOR CERTAIN POST TYPES
add_filter('use_block_editor_for_post_type', 'theme_gutenberg_support_for_post_types', 10, 2);

function theme_gutenberg_support_for_post_types($use_block_editor, $post_type)
{
	if ($post_type == 'post') {
		return true;
	} else {
		return false;
	}
}




