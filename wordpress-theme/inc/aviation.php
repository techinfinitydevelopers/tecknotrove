<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Aviation hub structure (client doc "Aviation Hub Menu Layout"):
 * industry page (/aviation/) -> hub pages (/aviation/gse-simulators/) -> product pages (/products/cargo-loader-simulator/).
 * Hubs are a CPT; a product belongs to a hub through the `tt_hub_id` meta. Pages are built with Elementor widgets.
 */
function tecknotrove_register_hub_cpt() {
	register_post_type( 'hub', [
		'labels' => [
			'name'          => 'Hubs',
			'singular_name' => 'Hub',
			'add_new_item'  => 'Add New Hub',
			'edit_item'     => 'Edit Hub',
		],
		'public'       => true,
		'has_archive'  => false,
		'show_in_rest' => true,
		'menu_icon'    => 'dashicons-networking',
		'supports'     => [ 'title', 'page-attributes' ],
		'rewrite'      => [ 'slug' => 'aviation', 'with_front' => false ],
	] );
}
add_action( 'init', 'tecknotrove_register_hub_cpt' );

/** Product -> hub link (select box on the product edit screen). */
function tecknotrove_hub_product_meta_box() {
	add_meta_box( 'tt_product_hub', 'Hub', function ( $post ) {
		wp_nonce_field( 'tt_product_hub', 'tt_product_hub_nonce' );
		$cur = (int) get_post_meta( $post->ID, 'tt_hub_id', true );
		echo '<select name="tt_hub_id" class="widefat"><option value="">None</option>';
		foreach ( get_posts( [ 'post_type' => 'hub', 'numberposts' => -1, 'orderby' => 'menu_order title', 'order' => 'ASC' ] ) as $h ) {
			printf( '<option value="%d"%s>%s</option>', $h->ID, selected( $cur, $h->ID, false ), esc_html( $h->post_title ) );
		}
		echo '</select>';
	}, 'product', 'side' );
}
add_action( 'add_meta_boxes', 'tecknotrove_hub_product_meta_box' );

add_action( 'save_post_product', function ( $post_id ) {
	if ( ! isset( $_POST['tt_product_hub_nonce'] ) || ! wp_verify_nonce( $_POST['tt_product_hub_nonce'], 'tt_product_hub' ) ) return;
	if ( ! current_user_can( 'edit_post', $post_id ) ) return;
	update_post_meta( $post_id, 'tt_hub_id', (int) ( $_POST['tt_hub_id'] ?? 0 ) );
} );

/** Hubs in menu order. */
function tecknotrove_av_hubs() {
	return get_posts( [ 'post_type' => 'hub', 'numberposts' => -1, 'post_status' => 'publish', 'orderby' => 'menu_order title', 'order' => 'ASC' ] );
}

function tecknotrove_av_hub_products( $hub_id ) {
	return get_posts( [
		'post_type' => 'product', 'numberposts' => -1, 'post_status' => 'publish',
		'meta_key' => 'tt_hub_id', 'meta_value' => (int) $hub_id, 'orderby' => 'menu_order title', 'order' => 'ASC',
	] );
}

/** True on the Aviation industry page, hub pages and Aviation product pages (these get the Aviation navbar). */
function tecknotrove_is_aviation() {
	if ( is_singular( 'hub' ) || is_page( 'aviation' ) ) return true;
	if ( is_singular( 'product' ) ) {
		$sector = get_page_by_path( 'aviation', OBJECT, 'sector' );
		return $sector && (int) get_post_meta( get_the_ID(), 'tt_sector_id', true ) === $sector->ID;
	}
	return false;
}

/** Menu data for the Aviation sub-navigation: [ [hub post, [product posts]] ]. */
function tecknotrove_av_menu() {
	$out = [];
	foreach ( tecknotrove_av_hubs() as $h ) {
		$out[] = [ 'hub' => $h, 'products' => tecknotrove_av_hub_products( $h->ID ) ];
	}
	return $out;
}

add_action( 'init', function () {
	$s = get_option( 'elementor_cpt_support', [] );
	if ( is_array( $s ) && ! in_array( 'hub', $s, true ) ) { $s[] = 'hub'; update_option( 'elementor_cpt_support', $s ); }
}, 20 );

/**
 * Section heading with a highlighter bar behind its second half.
 * "*text*" marks the highlighted part explicitly; otherwise the second sentence, or the last two words, are highlighted.
 */
function tecknotrove_av_heading( $text ) {
	$text = trim( (string) $text );
	if ( '' === $text ) return '';
	if ( preg_match( '/^(.*?)\*(.+?)\*(.*)$/su', $text, $m ) ) {
		[ $a, $hl, $b ] = [ $m[1], $m[2], $m[3] ];
	} elseif ( preg_match( '/^(.+?[.!?])\s+(.+)$/su', $text, $m ) ) {
		[ $a, $hl, $b ] = [ $m[1], $m[2], '' ];
		return esc_html( $a ) . '<br><span class="tt-hl">' . esc_html( $hl ) . '</span>'; // second sentence starts its own line
	} else {
		$w = preg_split( '/\s+/', $text );
		$n = count( $w ) >= 4 ? 2 : 1;
		if ( count( $w ) < 2 ) return esc_html( $text );
		[ $a, $hl, $b ] = [ implode( ' ', array_slice( $w, 0, -$n ) ) . ' ', implode( ' ', array_slice( $w, -$n ) ), '' ];
	}
	return esc_html( $a ) . '<span class="tt-hl">' . esc_html( $hl ) . '</span>' . esc_html( $b );
}

/**
 * Aviation menu as per the Nov wireframe ("Aviation Menu" sheet): three groups, each with its items.
 * An item links to its page when one exists, otherwise to the group's hub page.
 */
function tecknotrove_av_nav() {
	$hub  = function ( $slug ) { $p = get_page_by_path( $slug, OBJECT, 'hub' ); return $p ? get_permalink( $p ) : home_url( '/aviation/' ); };
	$prod = function ( $slug, $fallback ) { $p = get_page_by_path( $slug, OBJECT, 'product' ); return $p ? get_permalink( $p ) : $fallback; };
	$page = function ( $slug, $fallback ) { $p = get_page_by_path( $slug ); return $p ? get_permalink( $p ) : $fallback; };
	$a = $hub( 'gse-simulators' ); $m = $hub( 'aircraft-maintenance-training' ); $t = $hub( 'supported-technologies' );
	return [
		[ 'title' => 'Airside Simulators', 'url' => $a, 'items' => [
			[ 'Aircraft Pushback Simulator', $prod( 'aircraft-pushback-simulator', $a ) ],
			[ 'Cargo Loader Simulator', $prod( 'cargo-loader-simulator', $a ) ],
			[ 'Baggage Tractor Simulator', $prod( 'baggage-tractor-simulator', $a ) ],
			[ 'Catering Truck Simulator', $prod( 'catering-truck-simulator', $a ) ],
			[ 'Passenger Boarding Bridge Simulator', $a ],
			[ 'Airport Driving Simulator', $hub( 'airside-driving-simulators' ) ],
			[ 'ARFF Simulator', $prod( 'arff-simulator', $a ) ],
			[ 'Aircraft Refueling Simulator', $a ],
		] ],
		[ 'title' => 'Aircraft Maintenance Training Solutions', 'url' => $m, 'items' => [
			[ 'Line Maintenance Training Solution', $prod( 'line-maintenance-training', $m ) ],
			[ 'MRO Training Solution', $prod( 'mro-training', $m ) ],
			[ 'Hangar Management Training Solution', $m ],
		] ],
		[ 'title' => 'Technologies and Solutions', 'url' => $t, 'items' => [
			[ 'Digital Twins', $page( 'digital-twins', $t ) ],
			[ 'ISTC', $page( 'istc', $t ) ],
			[ 'TMS', $t ],
			[ 'Clinical Testing', $t ],
		] ],
	];
}
