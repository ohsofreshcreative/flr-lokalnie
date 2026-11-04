<?php

/**
 * Theme setup.
 */

namespace App;

use Illuminate\Support\Facades\Vite;

/**
 * Inject styles into the block editor.
 *
 * @return array
 */
add_filter('block_editor_settings_all', function ($settings) {
	// Wczytujemy CSS jako string (nie @import url()) — WP przepuszcza każdy
	// wpis 'styles' przez PostCSS, żeby przeskalować selektory pod
	// .editor-styles-wrapper, a @import w tym kontekście potrafi się cicho
	// wykrzaczyć (tylko console.warn), zabijając cały blok stylów.
	$settings['styles'][] = [
		'css' => Vite::content('resources/css/editor.css'),
	];

	return $settings;
});

/**
 * Inject styles into the classic (TinyMCE) editor.
 */
add_filter('mce_css', function ($mce_css) {
	$editor_css = Vite::asset('resources/css/editor.css');

	return $mce_css ? "{$mce_css},{$editor_css}" : $editor_css;
});

/*--- ACF BLOCK EXPANDED EDITOR ---*/

add_filter('acf/register_block_type_args', function ($block) {
	if (! str_starts_with($block['name'] ?? '', 'acf/')) {
		return $block;
	}

	$block['acf_block_version'] = 3;
	$block['api_version'] = 3;
	$block['expanded_editor_buttons'] = true;
	$block['hide_fields_in_sidebar'] = true;
	$block['auto_inline_editing'] = false;

	return $block;
});

/**
 * Inject scripts into the block editor.
 *
 * @return void
 */
add_filter('admin_head', function () {
	if (! get_current_screen()?->is_block_editor()) {
		return;
	}

	$dependencies = json_decode(Vite::content('editor.deps.json'));

	foreach ($dependencies as $dependency) {
		if (! wp_script_is($dependency)) {
			wp_enqueue_script($dependency);
		}
	}

	echo Vite::withEntryPoints([
		'resources/js/editor.js',
	])->toHtml();
});

/**
 * Use the generated theme.json file.
 *
 * @return string
 */
add_filter('theme_file_path', function ($path, $file) {
	return $file === 'theme.json'
		? public_path('build/assets/theme.json')
		: $path;
}, 10, 2);

/**
 * Register the initial theme setup.
 *
 * @return void
 */
add_action('after_setup_theme', function () {

	// Dodaj wsparcie dla WooCommerce
	add_theme_support('woocommerce');
	add_theme_support('wc-product-gallery-zoom');
	add_theme_support('wc-product-gallery-lightbox');
	add_theme_support('wc-product-gallery-slider');

	/**
	 * Disable full-site editing support.
	 *
	 * @link https://wptavern.com/gutenberg-10-5-embeds-pdfs-adds-verse-block-color-options-and-introduces-new-patterns
	 */
	remove_theme_support('block-templates');

	/**
	 * Register the navigation menus.
	 *
	 * @link https://developer.wordpress.org/reference/functions/register_nav_menus/
	 */
	register_nav_menus([
		'primary_navigation' => __('Primary Navigation', 'sage'),
	]);

	/**
	 * Disable the default block patterns.
	 *
	 * @link https://developer.wordpress.org/block-editor/developers/themes/theme-support/#disabling-the-default-block-patterns
	 */
	remove_theme_support('core-block-patterns');

	/**
	 * Enable plugins to manage the document title.
	 *
	 * @link https://developer.wordpress.org/reference/functions/add_theme_support/#title-tag
	 */
	add_theme_support('title-tag');

	/**
	 * Enable post thumbnail support.
	 *
	 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
	 */
	add_theme_support('post-thumbnails');

	/**
	 * Enable responsive embed support.
	 *
	 * @link https://developer.wordpress.org/block-editor/how-to-guides/themes/theme-support/#responsive-embedded-content
	 */
	add_theme_support('responsive-embeds');

	/**
	 * Enable HTML5 markup support.
	 *
	 * @link https://developer.wordpress.org/reference/functions/add_theme_support/#html5
	 */
	add_theme_support('html5', [
		'caption',
		'comment-form',
		'comment-list',
		'gallery',
		'search-form',
		'script',
		'style',
	]);

	/**
	 * Enable selective refresh for widgets in customizer.
	 *
	 * @link https://developer.wordpress.org/reference/functions/add_theme_support/#customize-selective-refresh-widgets
	 */
	add_theme_support('customize-selective-refresh-widgets');
}, 20);

/*--- WOOCOMMERCE PHP FILES ---*/

array_map(function ($file) {
  require_once $file;
}, array_merge(
  glob(get_theme_file_path('app/Woo/*.php')) ?: [],
  glob(get_theme_file_path('app/Woo/*/*.php')) ?: []
));


/**
 * Register the theme sidebars.
 *
 * @return void
 */
add_action('widgets_init', function () {
	$defaultConfig = [
		'before_widget' => '<section class="footer_widget widget %1$s %2$s">',
		'after_widget' => '</section>',
		'before_title' => '<h4 class="widget-title text-h5 text-p-lighter mb-4 flex">',
		'after_title' => '</h4>',
	];

	register_sidebar([
		'name' => __('Primary', 'sage'),
		'id' => 'sidebar-primary',
	] + $defaultConfig);

	register_sidebar([
		'name' => __('Footer 1', 'sage'),
		'id'   => 'sidebar-footer-1',
	] + $defaultConfig);

	register_sidebar([
		'name' => __('Footer 2', 'sage'),
		'id'   => 'sidebar-footer-2',
	] + $defaultConfig);

	register_sidebar([
		'name' => __('Footer 3', 'sage'),
		'id'   => 'sidebar-footer-3',
	] + $defaultConfig);

	register_sidebar([
		'name' => __('Footer 4', 'sage'),
		'id'   => 'sidebar-footer-4',
	] + $defaultConfig);
});


/*-- CLEAN TEXT PASTE ---*/

// Wymusza plain paste w ACF WYSIWYG (także w blokach ACF)
add_filter('acf/fields/wysiwyg/settings', function ($settings) {
    // tryb: wklejaj jako czysty tekst
    $settings['paste_as_text'] = true;

    // dopalacz dla TinyMCE (czyści style/spany itd.)
    $settings['tinymce'] = array_merge($settings['tinymce'] ?? [], [
        'paste_as_text' => true,
        'paste_auto_cleanup_on_paste' => true,
        'paste_remove_styles' => true,
        'paste_remove_spans' => true,
        'valid_elements' => '', // opcjonalnie: nie pozwalaj na żadne tagi
    ]);

    return $settings;
});


add_action('template_redirect', function () {
    // Sprawdzamy, czy jesteśmy na stronie produktu i czy ma ona ustawione pole "coming_soon".
    if (is_product() && get_post_meta(get_the_ID(), 'coming_soon', true)) {
        
        // Zamiast wstrzykiwać HTML, renderujemy nasz dedykowany widok Blade.
        // Funkcja \Roots\view() jest kluczowa w Sage.
        echo \Roots\view('coming-soon');
        
        // Zatrzymujemy dalsze wykonywanie skryptu, aby WordPress/WooCommerce
        // nie próbował załadować standardowego szablonu produktu.
        exit;
    }
});
