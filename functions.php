<?php
//INFO: For feature specific functions, refer to induvidual function files. 

// Exit if accessed directly
	if (!defined('ABSPATH')) {
		exit;
	}

// Custom error handler to suppress deprecation notices from third-party plugins
// while keeping them visible for /shared-themes files
	set_error_handler( function( $errno, $errstr, $errfile, $errline ) {
		// Only handle deprecation notices
		if ( $errno === E_DEPRECATED || $errno === E_USER_DEPRECATED ) {
			// Suppress if the error comes from a plugin
			if ( strpos( $errfile, '/wp-content/plugins/' ) !== false ) {
				return true; // Suppress this error
			}
		}
		// For all other errors or errors from /shared-themes, use default handler
		return false;
	}, E_DEPRECATED | E_USER_DEPRECATED );

// Load timezone fixes (handles multiple plugins/widgets not showing correct time)
	require_once( get_template_directory() . '/functions/timezone.php' );

// Load compatibility checker (runs on WP updates, detects conflicts)
	require_once( get_template_directory() . '/functions/compatibility-check.php' );

//--- Theme Support -->
	function fanx_theme_setup() {	
		add_theme_support('post-thumbnails'); //Thumbnails	
		add_theme_support('sticky-posts'); //Sticky Posts
	
	//--- Menu Registration -->
		register_nav_menus(array( 
		//Main Menu & Main Cat/TaX Pages:: 
			'products' => __('Purchase Menu', 'fanx-theme'), //Purchase - Main Menu
			'event-info' => __('Event Info Menu', 'fanx-theme'), //Event Info - Main Menu
			'guests' => __('Guests Menu', 'fanx-theme'), //Guests Lists - Main Menu
			'experiences' => __('eXperiences Menu', 'fanx-theme'), //eXperiences - Main Menu
			'hoteltravel' => __('Hotel/Travel Menu', 'fanx-theme'), //Hotels & Travel - Main Menu
			'participate' => __('Participate Menu', 'fanx-theme'), //Industry/Participate - Main Menu
			'updates' => __('Blog/Updates Menu', 'fanx-theme'), // News/Updates - Main Menu
			'about' => __('About Menu', 'fanx-theme'), //About Us/Info - Main Menu

		//eXperience Submenus for subcategories::
			'fandoms' => __('Fandoms Menu', 'fanx-theme'), //Fandoms Pages Sub-Menu
			'features' => __('Features/Activities Menu', 'fanx-theme'), //Features & Activities Pages Sub-Menu
			'cosplay' => __('Cosplay Menu', 'fanx-theme'), //Cosplay Pages Sub-Menu

		//Participate Submenus:: 
			'exhibitor-info' => __('Exhibitor Info Menu', 'fanx-theme'), //Exhibitor Info Pages Sub-Menu
			'panel-info' => __('Programming Info Menu', 'fanx-theme'), //Programming Info Pages Sub-Menu

		//Footer Menus:: 
			'footer' => __('Footer Menu', 'fanx-theme'), //Footer Menu
			'socket' => __('Socket Menu', 'fanx-theme'), //Socket Menu

		)); //Menu Registration End <---
	}//Add Support End <---

	add_action('after_setup_theme', 'fanx_theme_setup'); //FanX Theme Setup

//--- END Theme Support Setup <--s

//Theme Styles Support 
	//Enqueue Styles and Scripts --->
		function fanx_enqueue_assets() {

		//Main Stylesheet
			wp_enqueue_style('fanx-style', get_template_directory_uri() . '/style.css', array(), wp_get_theme()->get('Version')); //Stylesheet 

		//Branding Stylesheets 
			//FANX Main Branding ::
				wp_enqueue_style('fanx-branding', get_template_directory_uri() . '/branding/styles/fanx.css', array(), wp_get_theme()->get('Version')); //Branding CSS - 2026
			//Template Parts ::
				wp_enqueue_style('template-parts', get_template_directory_uri() . '/template-parts/template-parts.css', array(), wp_get_theme()->get('Version')); //Template Parts CSS - 2026
			//Profile CPTs ::
				wp_enqueue_style('profiles', get_template_directory_uri() . '/template-parts/profiles/profiles.css', array(), wp_get_theme()->get('Version')); //Template Parts CSS - 2026
			//Schedules ::
				wp_enqueue_style('schedules', get_template_directory_uri() . '/template-parts/schedules/schedules.css', array(), wp_get_theme()->get('Version')); //Schedules CSS -- 2026
			//Icons ::
				wp_enqueue_style('icons-styles', get_template_directory_uri() . '/branding/fonts/icons.css', array(), wp_get_theme()->get('Version')); //Icons CSS

		//External Stylesheets
			wp_enqueue_style('google-material-icons', 'https://fonts.googleapis.com/icon?family=Material+Icons', array(), wp_get_theme()->get('Version')); //Google Material Icons
		}
		add_action('wp_enqueue_scripts', 'fanx_enqueue_assets');

	//Front end JavaScript
		function fanx_enqueue_scripts(){
			wp_enqueue_script('fanx-scripts', get_template_directory_uri() . '/js/scripts.js', array(), '1.0.2', true);
			wp_enqueue_script('template-parts', get_template_directory_uri() . '/template-parts/template-parts.js', array(), wp_get_theme()->get('Version'), true);
		}
		add_action('wp_enqueue_scripts', 'fanx_enqueue_scripts');

	//ADMIN JavaScript
		function fanx_enqueue_admin_scripts() {
			wp_enqueue_script('fanx-admin-scripts', get_template_directory_uri() . '/js/admin-scripts.js', array(), '1.0.0', true);
			wp_enqueue_style('google-material-icons', 'https://fonts.googleapis.com/icon?family=Material+Icons'); //Google Material Icons (Admin)
		}
		add_action('admin_enqueue_scripts', 'fanx_enqueue_admin_scripts');
	
	//End Enqueue Styles and Scripts <---

	//Font Awesome ---->

add_action('wp_enqueue_scripts', function() {
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css');
});

	//Color Palette Support - Dev Tools Form (ACF)
	add_action( 'wp_head', function() {
    ?>
    <style>
    :root {
	/** Dark Colors */
        --color_drk: <?php echo esc_attr( get_field( 'color_drk', 'option' ) ); ?>;
        --color_base: <?php echo esc_attr( get_field( 'color_base', 'option' ) ); ?>;
        --color_prim: <?php echo esc_attr( get_field( 'color_prim', 'option' ) ); ?>;
        --color_acc: <?php echo esc_attr( get_field( 'color_acc', 'option' ) ); ?>;

	/** Light Colors */
        --color_lght: <?php echo esc_attr( get_field( 'color_lght', 'option' ) ); ?>;
        --color_base_lght: <?php echo esc_attr( get_field( 'color_base_lght', 'option' ) ); ?>;
        --color_prim_lght: <?php echo esc_attr( get_field( 'color_prim_lght', 'option' ) ); ?>;
        --color_acc_lght: <?php echo esc_attr( get_field( 'color_acc_lght', 'option' ) ); ?>;
	
	/** Bright Colors */
        --color_brht: <?php echo esc_attr( get_field( 'color_brht', 'option' ) ); ?>;
        --color_base_brht: <?php echo esc_attr( get_field( 'color_base_brht', 'option' ) ); ?>;
        --color_prim_brht: <?php echo esc_attr( get_field( 'color_prim_brht', 'option' ) ); ?>;
        --color_acc_brht: <?php echo esc_attr( get_field( 'color_acc_brht', 'option' ) ); ?>;
    
	/** True Colors */
		--color_tru_wht: <?php echo esc_attr( get_field( 'color_fnt_wht', 'option' ) ); ?>;
        --color_tru_blk: <?php echo esc_attr( get_field( 'color_fnt_blk', 'option' ) ); ?>;
	}
    </style>

    <?php
} ); //END Color Palette <--- 

//Include Additional Theme Files --->
	$theme_files = [
		//Functions - Front End
			'functions/shortcode.php',
			'functions/tag-cats.php',
		//Branding
			
		//Plugins - Third Party	
			//ACF
			'acf/tweaks.php', //ACF Tweaks & Shortcode Support
			'acf/fields/icon_picker/tabs.php', //ACF Icon Picker Tabs
			//Yoast SEO
			'seo/yoast-tweaks.php', //Yoast SEO Tweaks
			//Simply Static
			'simply-static/system-level-exports.php', //System-level scheduled exports & backups
			//'simply-static/sitemap-integration.php', //Sitemap integration 
		//Admin Tools 	
			'admin/white-label.php', //Admin White Labeling
			'admin/customadmin.php', //Custom Admin Features	
			'admin/post-rules.php', //Post Editor Locking System (there can only be one)
		//Admin Widgets 
			//Backup Feed 	
			'admin/backup-feed/static-backups.php', //Static Backups Feed
			'admin/backup-feed/wordpress-backups.php', //WordPress Backups Feed
			'admin/backup-feed/github-pushes.php', //GitHub Pushes Feed
			'admin/backup-feed/backup-widget.php', //Consolidated Backup & Repository Widget with Tabs
			//Event Mode
			'admin/event-mode-widget.php', //Event Mode Toggle Widget
			//System Diagnose 
			'admin/sys-diagnose/site-debug-log.php', //Debug Log Dashboard Widget
			'admin/sys-diagnose/wp-cron-log.php', //WP_CRON Log
			'admin/sys-diagnose/widget.php', //Widget Main Tab Structure
			'admin/exports/pre-export-checker.php', //Pre-Export Health Check
			'admin/sys-diagnose/export-health-widget.php', //Export Manager Dashboard Widget
			//Exports
			'admin/exports/user-export-scheduler.php', //Export Scheduler - One-Time Exports via wp-cron
			'admin/exports/single/post-export-table.php', //Post Export Database Table Manager
			'admin/exports/single/post-export-metabox.php', //Post Export Metabox
			'admin/exports/single/post-export-scheduler.php', //Post Export Scheduler - Single Post Exports via Custom Table
			//Activity Feed 
			'admin/activity-feed/activity-log.php', //Activity Logging & Dashboard Widget
			'admin/activity-feed/admin-page.php', //Activity Log Landing Pagee
			'admin/activity-feed/dashboard-widget.php' //Dashboard Widget
	];
//END Theme Files <---

	foreach ($theme_files as $file) {
		$filepath = get_parent_theme_file_path($file);
		if (file_exists($filepath)) {
			include $filepath;
		}
	}

//Theme Updates Check ---> Triggered by Stylesheet Version Number
if ( file_exists( get_template_directory() . '/admin/theme-update-checker/plugin-update-checker.php' ) ) {
    require get_template_directory() . '/admin/theme-update-checker/plugin-update-checker.php';
    $myUpdateChecker = \YahnisElsts\PluginUpdateChecker\v5\PucFactory::buildUpdateChecker(
        'https://github.com/FanX-Websites/FanX-Theme-2026',
        get_template_directory() . '/style.css', //Theme updates reliant on Stylesheet Versions
        'fanx-theme'
    );
		$myUpdateChecker->setBranch('main');
}


//Filters
	add_filter('simply_static_use_cache', '__return_false'); 


//Images 
	function fanx_manage_mimes($mimes) {
    $allow = [
        'svg'  => 'image/svg+xml',
        'webp' => 'image/webp',
        'ico'  => 'image/x-icon',
    ];

    $block = ['exe', 'php', 'js'];

    foreach ($allow as $ext => $mime) {
        $mimes[$ext] = $mime;
    }

    foreach ($block as $ext) {
        unset($mimes[$ext]);
    }

    return $mimes;
}
add_filter('upload_mimes', 'fanx_manage_mimes');

function fanx_fix_svg_filetype($data, $file, $filename, $mimes) {
    $ext = pathinfo($filename, PATHINFO_EXTENSION);
    if ($ext === 'svg') {
        $data['ext']  = 'svg';
        $data['type'] = 'image/svg+xml';
    }
    return $data;
}
add_filter('wp_check_filetype_and_ext', 'fanx_fix_svg_filetype', 10, 4);


//PROTECT THE THINGS --->
	
	/*** Block User Enumeration */
	function df_block_user_enum_attempt() {
		// Only run on frontend
		if ( is_admin() ) {
			return;
		}
		
		// Block ?author=123 style enumeration attempts
		if ( isset( $_GET['author'] ) && is_numeric( $_GET['author'] ) ) {
			wp_safe_redirect( home_url(), 301 );
			exit;
		}
		
		// Block /author/username/ archive pages
		if ( is_author() ) {
			wp_safe_redirect( home_url(), 301 );
			exit;
		}
	}
	add_action( 'template_redirect', 'df_block_user_enum_attempt' );

	/*** Disable Date Archives */
	function df_disable_date_archives() {
		// Only run on frontend
		if ( is_admin() ) {
			return;
		}
		
		// Block all date-based archives (year, month, day)
		if ( is_date() ) {
			wp_safe_redirect( home_url(), 301 );
			exit;
		}
	}
	add_action( 'template_redirect', 'df_disable_date_archives' );

//End protect the things <---


//REMOVE THE THINGS --->
	/* ---Remove Gutenberg Block Library CSS from loading on the frontend -->*/
		function smartwp_remove_wp_block_library_css(){
			wp_dequeue_style( 'wp-block-library' ); 
			wp_dequeue_style( 'wp-block-library-theme' ); 
			wp_dequeue_style( 'wc-block-style' ); // Remove WooCommerce block CSS
		}
		add_action( 'wp_enqueue_scripts', 'smartwp_remove_wp_block_library_css', 100 );

		add_filter( 'use_block_editor_for_post_type', '__return_false', 10 );
		
	/** End Gutenberg - */	


//FLUSH THE THINGS --->
	//remove_action('shutdown', 'wp_ob_end_flush_all', 1);  //Flush error
	//flush_rewrite_rules(); //Flush Rules
// Prevent non-production sites from being indexed - DO NOT SYNC TO LIVE
if ( 'production' !== wp_get_environment_type() ) {
    add_filter( 'wpseo_robots', function() {
        return 'noindex, nofollow';
    });
    add_action( 'wp_head', function() {
        echo '<meta name="robots" content="noindex, nofollow">' . "\n";
    }, 1 );
}

// Increase media upload size limits
add_filter( 'upload_size_limit', function() {
    return 512 * 1024 * 1024; // 512MB limit
}, 20 );

add_filter( 'wp_max_upload_size', function() {
    return 512 * 1024 * 1024; // 512MB limit
}, 20 );

add_filter( 'wp_import_post_data_raw', function( $post_data ) {
    return $post_data;
} );

