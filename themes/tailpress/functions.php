<?php

/**
 * Theme setup.
 */
function tailpress_setup() {
	add_theme_support( 'title-tag' );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'tailpress' ),
		)
	);

	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
		)
	);

    add_theme_support( 'custom-logo' );
	add_theme_support( 'post-thumbnails' );

	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );

	add_theme_support( 'editor-styles' );
	add_editor_style( 'css/editor-style.css' );
}

add_action( 'after_setup_theme', 'tailpress_setup' );

/**
 * Enqueue theme assets.
 */
function tailpress_enqueue_scripts() {
	$theme = wp_get_theme();

	wp_enqueue_style( 'tailpress', tailpress_asset( 'css/app.css' ), array(), $theme->get( 'Version' ) );
	wp_enqueue_script( 'tailpress', tailpress_asset( 'js/app.js' ), array(), $theme->get( 'Version' ) );
}

add_action( 'wp_enqueue_scripts', 'tailpress_enqueue_scripts' );

/**
 * Get asset path.
 *
 * @param string  $path Path to asset.
 *
 * @return string
 */
function tailpress_asset( $path ) {
	if ( wp_get_environment_type() === 'production' ) {
		return get_stylesheet_directory_uri() . '/' . $path;
	}

	return add_query_arg( 'time', time(),  get_stylesheet_directory_uri() . '/' . $path );
}

/**
 * Adds option 'li_class' to 'wp_nav_menu'.
 *
 * @param string  $classes String of classes.
 * @param mixed   $item The current item.
 * @param WP_Term $args Holds the nav menu arguments.
 *
 * @return array
 */
function tailpress_nav_menu_add_li_class( $classes, $item, $args, $depth ) {
	if ( isset( $args->li_class ) ) {
		$classes[] = $args->li_class;
	}

	if ( isset( $args->{"li_class_$depth"} ) ) {
		$classes[] = $args->{"li_class_$depth"};
	}

	return $classes;
}

add_filter( 'nav_menu_css_class', 'tailpress_nav_menu_add_li_class', 10, 4 );

/**
 * Adds option 'submenu_class' to 'wp_nav_menu'.
 *
 * @param string  $classes String of classes.
 * @param mixed   $item The current item.
 * @param WP_Term $args Holds the nav menu arguments.
 *
 * @return array
 */
function tailpress_nav_menu_add_submenu_class( $classes, $args, $depth ) {
	if ( isset( $args->submenu_class ) ) {
		$classes[] = $args->submenu_class;
	}

	if ( isset( $args->{"submenu_class_$depth"} ) ) {
		$classes[] = $args->{"submenu_class_$depth"};
	}

	return $classes;
}

add_filter( 'nav_menu_submenu_css_class', 'tailpress_nav_menu_add_submenu_class', 10, 3 );


// =========================================================================
// Disable the emoji's
// =========================================================================
function disable_emojis() {
    remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
    remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
    remove_action( 'wp_print_styles', 'print_emoji_styles' );
    remove_action( 'admin_print_styles', 'print_emoji_styles' );    
    remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
    remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );  
    remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
    
    // Remove from TinyMCE
    add_filter( 'tiny_mce_plugins', 'disable_emojis_tinymce' );
}
add_action( 'init', 'disable_emojis' );

function disable_emojis_tinymce( $plugins ) {
    if ( is_array( $plugins ) ) {
        return array_diff( $plugins, array( 'wpemoji' ) );
    } else {
        return array();
    }
}
// =========================================================================
// REMOVE USELESS FROM BACKEND
// =========================================================================
function remove_screenoptions() {
    echo '<style type="text/css">
    #screen-meta-links,.notice.is-dismissible, .notice.notice-warning, .wcpdf-extensions-ad{ display: none; }
    #wpcontent { background:#fff;}
    </style>';
}
//add_action('admin_head', 'remove_screenoptions');
function no_update_notification() {
    remove_action('admin_notices', 'update_nag', 3);
}
add_action('admin_notices', 'no_update_notification', 1);


function remove_dashboard_widgets() {
  global $wp_meta_boxes;
  unset($wp_meta_boxes['dashboard']['normal']['core']['dashboard_right_now']);  //remove at-a-glance
  unset($wp_meta_boxes['dashboard']['side']['core']['dashboard_secondary']);    //remove WordPress-newsfeed
  unset($wp_meta_boxes['dashboard']['side']['core']['dashboard_quick_press']);  //remove quick-draft
}
add_action('wp_dashboard_setup', 'remove_dashboard_widgets');

// =========================================================================
// REMOVE USELESS FROM FRONTEND
// =========================================================================
function wpbeginner_remove_version() {
    return '';
}
add_filter('the_generator', 'wpbeginner_remove_version');

// remove wp version number from scripts and styles
function remove_css_js_version( $src ) {
    if( strpos( $src, '?ver=' ) )
        $src = remove_query_arg( 'ver', $src );
    return $src;
}
add_filter( 'style_loader_src', 'remove_css_js_version', 9999 );
add_filter( 'script_loader_src', 'remove_css_js_version', 9999 );

remove_action('wp_head', 'wlwmanifest_link');
remove_action('wp_head', 'wp_generator');
remove_action ('wp_head', 'rsd_link');
remove_action('wp_head', 'wp_shortlink_wp_head');
remove_action('wp_head', 'feed_links_extra', 3); // Remove Every Extra Links to Rss Feeds.
remove_action('wp_head', 'feed_links', 2);
remove_action('wp_head', 'wc_products_rss_feed');
remove_action('wp_head', 'adjacent_posts_rel_link_wp_head'); // Remove pagination Previous Next Articles
// Remove API & JSON Embed
remove_action( 'wp_head','rest_output_link_wp_head');
remove_action( 'wp_head','wp_oembed_add_discovery_links');
remove_action( 'wp_head','rest_output_link_header', 11);
// Remove useless styles
add_action( 'wp_print_styles', 'remove_styles', 100 );
function remove_styles(){
    //wp_deregister_style('dashicons');
}
// Remove useless scripts
add_action('wp_enqueue_scripts', 'remove_scripts', 100);
function remove_scripts(){
    wp_dequeue_style( 'wp-block-library' );
    wp_dequeue_style( 'wp-block-library-theme' );
    wp_dequeue_style( 'wc-blocks-style' );
}

// =========================================================================
// REMOVE USELESS FROM WOOCOMMERCE
// =========================================================================
add_filter( 'woocommerce_marketing_menu_items', '__return_empty_array' );

add_filter( 'woocommerce_admin_features', 'disable_features' );
function disable_features( $features ) {
    $marketing = array_search('marketing', $features);
    unset( $features[$marketing] );
    return $features;
}

add_filter( 'woocommerce_admin_disabled', '__return_true' );

/* Disable extensions menu WooCommerce */
add_action( 'admin_menu', 'wcbloat_remove_admin_addon_submenu', 999 );
function wcbloat_remove_admin_addon_submenu() {
    remove_submenu_page( 'woocommerce', 'wc-addons');
}

add_filter( 'woocommerce_allow_marketplace_suggestions', '__return_false', 999 ); //Extension suggestions
add_filter( 'woocommerce_helper_suppress_admin_notices', '__return_true' ); //Connect to woocommerce.com

/* Disable WooCommerce dashboard status widget */
add_action('wp_dashboard_setup', 'wcbloat_disable_woocommerce_status');
function wcbloat_disable_woocommerce_status() {
    remove_meta_box('woocommerce_dashboard_status', 'dashboard', 'normal');
}

/* Disable WooCommerce widgets */
add_action('widgets_init', 'wphelp_disable_widgets_woo', 99);
function wphelp_disable_widgets_woo() {
    unregister_widget('WC_Widget_Products');
    unregister_widget('WC_Widget_Product_Categories');
    unregister_widget('WC_Widget_Product_Tag_Cloud');
    unregister_widget('WC_Widget_Cart');
    unregister_widget('WC_Widget_Layered_Nav');
    unregister_widget('WC_Widget_Layered_Nav_Filters');
    unregister_widget('WC_Widget_Price_Filter');
    unregister_widget('WC_Widget_Product_Search');
    unregister_widget('WC_Widget_Recently_Viewed');
    unregister_widget('WC_Widget_Recent_Reviews');
    unregister_widget('WC_Widget_Top_Rated_Products');
    unregister_widget('WC_Widget_Rating_Filter');
}

/* Disable styles and scripts WooCommerce */
add_action('wp_enqueue_scripts', 'wphelp_disable_scripts_woocommerce', 99);
function wphelp_disable_scripts_woocommerce() {
    if(function_exists('is_woocommerce')) {
        if(!is_woocommerce() && !is_cart() && !is_checkout() && !is_account_page() && !is_product() && !is_product_category() && !is_shop()) {
            //Styles
            wp_dequeue_style('woocommerce-general');
            wp_dequeue_style('woocommerce-layout');
            wp_dequeue_style('woocommerce-smallscreen');
            wp_dequeue_style('woocommerce_frontend_styles');
            wp_dequeue_style('woocommerce_fancybox_styles');
            wp_dequeue_style('woocommerce_chosen_styles');
            wp_dequeue_style('woocommerce_prettyPhoto_css');
            //Scripts
            wp_dequeue_script('wc_price_slider');
            wp_dequeue_script('wc-single-product');
            wp_dequeue_script('wc-add-to-cart');
            wp_dequeue_script('wc-checkout');
            wp_dequeue_script('wc-add-to-cart-variation');
            wp_dequeue_script('wc-single-product');
            wp_dequeue_script('wc-cart');
            wp_dequeue_script('wc-chosen');
            wp_dequeue_script('woocommerce');
            wp_dequeue_script('prettyPhoto');
            wp_dequeue_script('prettyPhoto-init');
            wp_dequeue_script('jquery-blockui');
            wp_dequeue_script('jquery-placeholder');
            wp_dequeue_script('fancybox');
            wp_dequeue_script('jqueryui');
        }
    }
}

/* Disable password strength meter */ 
// function wphelp_disable_password_strength_meter() {
//     wp_dequeue_script( 'wc-password-strength-meter' );
// }
// add_action( 'wp_print_scripts', 'wphelp_disable_password_strength_meter', 10 );

/** Remove product data tabs */
function my_remove_product_tabs( $tabs ) {
  unset( $tabs['additional_information'] ); // Remove the additional information tab
  return $tabs;
}
add_filter( 'woocommerce_product_tabs', 'my_remove_product_tabs', 98 );

// =========================================================================
// REMOVE USELESS FROM BACKEND
// =========================================================================
// add_action('wp_dashboard_setup', 'remove_dashboard_widgets');
// function remove_dashboard_widgets() {
//   global $wp_meta_boxes;
//   unset($wp_meta_boxes['dashboard']['normal']['core']['dashboard_right_now']);  //remove at-a-glance
//   unset($wp_meta_boxes['dashboard']['side']['core']['dashboard_secondary']);    //remove WordPress-newsfeed
//   unset($wp_meta_boxes['dashboard']['side']['core']['dashboard_quick_press']);  //remove quick-draft
// }

// =========================================================================
// ADD SVG SUPPORT
// =========================================================================
/**
 * Allow SVG uploads for administrator users.
 */
add_filter(
	'upload_mimes',
	function ( $upload_mimes ) {
		// By default, only administrator users are allowed to add SVGs.
		// To enable more user types edit or comment the lines below but beware of
		// the security risks if you allow any user to upload SVG files.
		if ( ! current_user_can( 'administrator' ) ) {
			return $upload_mimes;
		}

		$upload_mimes['svg']  = 'image/svg+xml';
		$upload_mimes['svgz'] = 'image/svg+xml';

		return $upload_mimes;
	}
);

/**
 * Add SVG files mime check.
 */
add_filter(
	'wp_check_filetype_and_ext',
	function ( $wp_check_filetype_and_ext, $file, $filename, $mimes, $real_mime ) {

		if ( ! $wp_check_filetype_and_ext['type'] ) {

			$check_filetype  = wp_check_filetype( $filename, $mimes );
			$ext             = $check_filetype['ext'];
			$type            = $check_filetype['type'];
			$proper_filename = $filename;

			if ( $type && 0 === strpos( $type, 'image/' ) && 'svg' !== $ext ) {
				$ext  = false;
				$type = false;
			}

			$wp_check_filetype_and_ext = compact( 'ext', 'type', 'proper_filename' );
		}

		return $wp_check_filetype_and_ext;

	},
	10,
	5
);

//#####################################################
// CUSTOM MENUS ##
//#####################################################
function register_footer_menus() {
    register_nav_menu('footer_legal', 'Footer Legal');
    register_nav_menu('footer_resources', 'Footer Resources');
    register_nav_menu('footer_company', 'Footer Company');
    register_nav_menu('footer_quicklinks', 'Footer Quicklinks');
    register_nav_menu('footer_alternatives', 'Footer Alternatives');
}
function register_top_menus() {
    register_nav_menu('top_main_menu', 'Top Main');
}
add_action('init', 'register_footer_menus');
add_action('init', 'register_top_menus');





/**
 * Fetch events from Tixello Core API (cu caching prin transient).
 */
function tixello_fetch_events_core() {
    $transient_key = 'tixello_events_core_v1';
    $cached        = get_transient( $transient_key );

    if ( false !== $cached ) {
        return $cached;
    }

    $api_key = defined( 'TIXELLO_API_KEY' )
        ? TIXELLO_API_KEY
        : '4Ln4AsAdwe63AjIuNVVx3kPFlhyc1JPHXbNTkynDFsg85XUPgMgDrTCAzFbf4nut';

    $response = wp_remote_get(
        'https://core.tixello.com/api/v1/public/events',
        [
            'headers' => [
                'X-API-Key' => $api_key,
            ],
            'timeout' => 10,
        ]
    );

    if ( is_wp_error( $response ) ) {
        return [];
    }

    $body = wp_remote_retrieve_body( $response );
    $data = json_decode( $body, true );

    $events = [];

    if ( is_array( $data ) ) {
        if ( isset( $data['data'] ) && is_array( $data['data'] ) ) {
            $events = $data['data'];
        } elseif ( isset( $data['events'] ) && is_array( $data['events'] ) ) {
            $events = $data['events'];
        } else {
            $events = $data;
        }
    }

    if ( ! is_array( $events ) ) {
        $events = [];
    }

    // Cache 5 minute
    set_transient( $transient_key, $events, 5 * MINUTE_IN_SECONDS );

    return $events;
}

/**
 * Helper: formatează data din ISO în ceva uman (ex: 30 Nov 2025).
 */
function tixello_format_event_date( $iso_string ) {
    if ( empty( $iso_string ) ) {
        return '';
    }

    try {
        $dt = new DateTime( $iso_string );
    } catch ( Exception $e ) {
        return '';
    }

    return $dt->format( 'j M Y' );
}

/**
 * Helper: formatează timpul "HH:MM:SS" în "HH:MM".
 */
function tixello_format_event_time( $time_string ) {
    if ( empty( $time_string ) ) {
        return '';
    }

    $parts = explode( ':', $time_string );
    if ( count( $parts ) < 2 ) {
        return esc_html( $time_string );
    }

    return sprintf( '%02d:%02d', intval( $parts[0] ), intval( $parts[1] ) );
}

/**
 * Shortcode: [tixello_events type="Concert"]
 * Filtrează evenimentele după event_types.name și afișează:
 *  - Titlu: numele tipului + număr evenimente (click → /search?type=...)
 *  - Buton "View all" (→ /search?type=...)
 *  - Pills:
 *      - primul pill: "All (X)" = toate evenimentele din type-ul respectiv
 *      - restul: genurile (event_genres.name) + count, link → /search?genre=&type=
 *  - Grid 8 coloane (ultima se vede pe jumătate)
 */
function tixello_events_by_type_shortcode( $atts ) {
    $atts = shortcode_atts(
        [
            'type'  => '',   // event_types.name după care filtrezi (ex: "Concert")
            'limit' => 0,    // opțional: limită maximă de evenimente
        ],
        $atts,
        'tixello_events'
    );

    $filter_type = trim( $atts['type'] );
    $limit       = intval( $atts['limit'] );

    $events_raw = tixello_fetch_events_core();

    if ( empty( $events_raw ) || ! is_array( $events_raw ) ) {
        return '<p class="text-sm text-slate-500">No events available.</p>';
    }

    $STORAGE_BASE = 'https://core.tixello.com/storage/';

    $full_storage_url = function( $path ) use ( $STORAGE_BASE ) {
        if ( empty( $path ) ) {
            return '';
        }
        if ( preg_match( '#^https?://#i', $path ) ) {
            return esc_url( $path );
        }
        $path = ltrim( $path, '/' );
        return esc_url( $STORAGE_BASE . $path );
    };

    $filtered_events = [];
    $genre_counts    = [];

    // Filtrare după event_types.name (dacă e setat atributul "type")
    foreach ( $events_raw as $ev ) {
        if ( ! is_array( $ev ) ) {
            continue;
        }

        if ( $filter_type !== '' ) {
            $has_type = false;

            if ( ! empty( $ev['event_types'] ) && is_array( $ev['event_types'] ) ) {
                foreach ( $ev['event_types'] as $type_obj ) {
                    if ( ! empty( $type_obj['name'] ) && strcasecmp( $type_obj['name'], $filter_type ) === 0 ) {
                        $has_type = true;
                        break;
                    }
                }
            }

            if ( ! $has_type ) {
                continue;
            }
        }

        $filtered_events[] = $ev;
    }

    if ( empty( $filtered_events ) ) {
        if ( $filter_type !== '' ) {
            return '<p class="text-sm text-slate-500">No events found for type <strong>' . esc_html( $filter_type ) . '</strong>.</p>';
        }

        return '<p class="text-sm text-slate-500">No events available.</p>';
    }

    // Limită (dacă a fost setată)
    if ( $limit > 0 && count( $filtered_events ) > $limit ) {
        $filtered_events = array_slice( $filtered_events, 0, $limit );
    }

    // Construim counts pentru genres, pe baza evenimentelor filtrate
    foreach ( $filtered_events as $ev ) {
        if ( ! empty( $ev['event_genres'] ) && is_array( $ev['event_genres'] ) ) {
            foreach ( $ev['event_genres'] as $g ) {
                if ( empty( $g['name'] ) ) {
                    continue;
                }
                $name = $g['name'];
                if ( ! isset( $genre_counts[ $name ] ) ) {
                    $genre_counts[ $name ] = 0;
                }
                $genre_counts[ $name ]++;
            }
        }
    }

    ksort( $genre_counts );

    // Titlul de sus + View all
    $events_count = count( $filtered_events );
    $search_base  = home_url( '/search/' );
    $title_label  = $filter_type !== '' ? $filter_type : 'All events';

    // Link pentru type (view all)
    if ( $filter_type !== '' ) {
        $type_url = add_query_arg( 'type', $filter_type, $search_base );
    } else {
        $type_url = $search_base;
    }

    ob_start();
    ?>
    <section class="tixello-events-by-type my-8">
        <!-- Titlu tip eveniment + count + View all -->
        <div class="mb-4 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold text-slate-900">
                    <?php if ( $filter_type !== '' && $type_url ) : ?>
                        <a
                            href="<?php echo esc_url( $type_url ); ?>"
                            class="hover:underline decoration-slate-400 decoration-2 underline-offset-4"
                        >
                            <?php echo esc_html( $title_label ); ?>
                            <span class="ml-1 text-sm font-normal text-slate-500">
                                (<?php echo intval( $events_count ); ?>)
                            </span>
                        </a>
                    <?php else : ?>
                        <?php echo esc_html( $title_label ); ?>
                        <span class="ml-1 text-sm font-normal text-slate-500">
                            (<?php echo intval( $events_count ); ?>)
                        </span>
                    <?php endif; ?>
                </h2>
            </div>

            <?php if ( $filter_type !== '' && $type_url ) : ?>
                <div>
                    <a
                        href="<?php echo esc_url( $type_url ); ?>"
                        class="inline-flex items-center rounded-full border border-slate-300 bg-white px-3 py-1 text-xs font-medium text-slate-700 hover:border-slate-400 hover:bg-slate-50 transition"
                    >
                        View all
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <!-- Pills: ALL + genuri -->
        <?php if ( $events_count > 0 || ! empty( $genre_counts ) ) : ?>
            <div class="mb-4 flex flex-wrap gap-2">
                <?php if ( $filter_type !== '' && $type_url ) : ?>
                    <?php
                    // Primul pill: ALL (numărul total de evenimente din acest type)
                    $all_url = $type_url; // /search?type=<type>
                    ?>
                    <a
                        href="<?php echo esc_url( $all_url ); ?>"
                        class="inline-flex items-center rounded-full border border-slate-900 bg-slate-900 px-3 py-1 text-xs font-medium text-white hover:bg-slate-800 hover:border-slate-900 transition"
                    >
                        <span>All</span>
                        <span class="ml-1 text-[10px] text-slate-200">
                            (<?php echo intval( $events_count ); ?>)
                        </span>
                    </a>
                <?php endif; ?>

                <?php if ( ! empty( $genre_counts ) ) : ?>
                    <?php foreach ( $genre_counts as $genre_name => $count ) : ?>
                        <?php
                        $genre_args = [ 'genre' => $genre_name ];
                        if ( $filter_type !== '' ) {
                            $genre_args['type'] = $filter_type;
                        }
                        $genre_url = add_query_arg( $genre_args, $search_base );
                        ?>
                        <a
                            href="<?php echo esc_url( $genre_url ); ?>"
                            class="inline-flex items-center rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-medium text-slate-700 hover:border-slate-400 hover:bg-white transition"
                        >
                            <span><?php echo esc_html( $genre_name ); ?></span>
                            <span class="ml-1 text-[10px] text-slate-400">
                                (<?php echo intval( $count ); ?>)
                            </span>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <!-- Grid 8 coloane, ultima coloană se vede doar pe jumătate -->
        <div class="relative overflow-x-hidden">
            <div class="grid grid-cols-8 gap-4 -mr-[6.25%]">
                <?php foreach ( $filtered_events as $ev ) : ?>
                    <?php
                    $poster_url   = $full_storage_url( isset( $ev['poster_url'] ) ? $ev['poster_url'] : '' );
                    $start_date   = isset( $ev['start_date'] ) ? tixello_format_event_date( $ev['start_date'] ) : '';
                    $end_date     = isset( $ev['end_date'] ) ? tixello_format_event_date( $ev['end_date'] ) : '';
                    $start_time   = isset( $ev['start_time'] ) ? tixello_format_event_time( $ev['start_time'] ) : '';
                    $title        = isset( $ev['title'] ) ? $ev['title'] : '';
                    $price_from   = isset( $ev['price_from'] ) ? $ev['price_from'] : null;
                    $venue_name   = isset( $ev['venue']['name'] ) ? $ev['venue']['name'] : '';
                    $venue_addr   = isset( $ev['venue']['address'] ) ? $ev['venue']['address'] : '';
                    $venue_city   = isset( $ev['venue']['city'] ) ? $ev['venue']['city'] : '';

                    $event_url = '';
                    if ( isset( $ev['tenant']['event_url'] ) && ! empty( $ev['tenant']['event_url'] ) ) {
                        $event_url = $ev['tenant']['event_url'];
                    } elseif ( ! empty( $ev['event_website_url'] ) ) {
                        $event_url = $ev['event_website_url'];
                    } elseif ( ! empty( $ev['website_url'] ) ) {
                        $event_url = $ev['website_url'];
                    } elseif ( ! empty( $ev['facebook_url'] ) ) {
                        $event_url = $ev['facebook_url'];
                    }

                    $event_url = $event_url ? esc_url( $event_url ) : '';
                    ?>
                    <div class="group flex flex-col rounded-xl border border-slate-200 bg-white/80 p-3 text-xs text-slate-700 shadow-sm transition hover:border-slate-400 hover:bg-white">
                        <?php if ( $event_url ) : ?>
                        <a href="<?php echo $event_url; ?>" target="_blank" rel="noopener noreferrer" class="flex flex-col h-full">
                        <?php endif; ?>

                            <!-- Poster -->
                            <div class="mb-2 aspect-[3/4] w-full overflow-hidden rounded-lg bg-slate-100">
                                <?php if ( $poster_url ) : ?>
                                    <img
                                        src="<?php echo $poster_url; ?>"
                                        alt="<?php echo esc_attr( $title ); ?>"
                                        class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
                                        loading="lazy"
                                    />
                                <?php endif; ?>
                            </div>

                            <!-- Date / time -->
                            <div class="mb-1 text-[11px] text-slate-500">
                                <?php if ( $start_date ) : ?>
                                    <span><?php echo esc_html( $start_date ); ?></span>
                                <?php endif; ?>

                                <?php if ( $end_date ) : ?>
                                    <span> – <?php echo esc_html( $end_date ); ?></span>
                                <?php endif; ?>

                                <?php if ( $start_time ) : ?>
                                    <span class="block"><?php echo esc_html( $start_time ); ?></span>
                                <?php endif; ?>
                            </div>

                            <!-- Title -->
                            <h3 class="mb-1 line-clamp-2 text-sm font-semibold text-slate-900">
                                <?php echo esc_html( $title ); ?>
                            </h3>

                            <!-- Price + venue -->
                            <div class="mt-auto space-y-1 text-[11px]">
                                <?php if ( ! is_null( $price_from ) ) : ?>
                                    <div class="font-semibold text-slate-800">
                                        From <?php echo esc_html( $price_from ); ?> RON
                                    </div>
                                <?php endif; ?>

                                <?php if ( $venue_name ) : ?>
                                    <div class="font-medium text-slate-800">
                                        <?php echo esc_html( $venue_name ); ?>
                                    </div>
                                <?php endif; ?>

                                <?php if ( $venue_addr || $venue_city ) : ?>
                                    <div class="text-slate-500">
                                        <?php echo esc_html( $venue_addr ); ?>
                                        <?php if ( $venue_city ) : ?>
                                            <?php echo $venue_addr ? ', ' : ''; ?>
                                            <?php echo esc_html( $venue_city ); ?>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                        <?php if ( $event_url ) : ?>
                        </a>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php

    return ob_get_clean();
}
add_shortcode( 'tixello_events', 'tixello_events_by_type_shortcode' );


/**
 * 1) Rewrite pentru /events/{slug}/
 */
add_action( 'init', function () {
    // Tag de query pentru slug
    add_rewrite_tag( '%tixello_event_slug%', '([^&]+)' );

    // URL: /events/slug-ul-evenimentului/
    add_rewrite_rule(
        '^events/([^/]+)/?$',
        'index.php?tixello_event_slug=$matches[1]',
        'top'
    );
} );

/**
 * 2) Adăugăm query var în WP
 */
add_filter( 'query_vars', function ( $vars ) {
    $vars[] = 'tixello_event_slug';
    return $vars;
} );

/**
 * 3) Alegem template-ul pentru single event
 *    Va folosi fișierul tixello-event-single.php din tema.
 */
add_filter( 'template_include', function ( $template ) {
    $slug = get_query_var( 'tixello_event_slug' );

    if ( $slug ) {
        $new_template = locate_template( 'tixello-event-single.php' );
        if ( $new_template ) {
            return $new_template;
        }
    }

    return $template;
} );

/**
 * 4) Helper: ia un eveniment după slug din API (folosește lista generală)
 *    Se bazează că ai deja tixello_fetch_events_core() definit (din shortcode).
 */
function tixello_get_event_by_slug( $slug ) {
    if ( empty( $slug ) ) {
        return null;
    }

    // Folosim helperul global care ia toate evenimentele din API
    if ( ! function_exists( 'tixello_fetch_events_core' ) ) {
        return null; // dacă nu există, deocamdată nu avem ce face
    }

    $events = tixello_fetch_events_core();
    if ( empty( $events ) || ! is_array( $events ) ) {
        return null;
    }

    foreach ( $events as $event ) {
        if ( ! is_array( $event ) ) {
            continue;
        }

        if ( isset( $event['slug'] ) && $event['slug'] === $slug ) {
            return $event;
        }
    }

    return null;
}