<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Aviation hub / product widgets (client doc "Aviation Hub Menu Layout").
 * Included from definitions.php, so $defs and the field helpers ($t, $ta, $im, $col, $url, $rep) are in scope.
 */
// definitions.php reuses $col for the menu loop, so restore the colour-field helper.
$col       = fn( $id, $label, $default = '#0033a1' ) => [ 'id' => $id, 'label' => $label, 'type' => 'color', 'default' => $default ];
$av_accent = $col( 'accent', 'Accent colour', '#0091d1' );
$av_cta    = [ $t( 'cta1_label', 'Primary button label' ), $url( 'cta1_url', 'Primary button link' ), $t( 'cta2_label', 'Secondary button label' ), $url( 'cta2_url', 'Secondary button link' ) ];
$av_yesno  = [ 'no' => 'No', 'yes' => 'Yes' ];

$defs['tt_av_subnav'] = [
	'title'  => 'TT Aviation Sub-menu (sticky)',
	'icon'   => 'eicon-nav-menu',
	'fields' => [
		$av_accent,
		$t( 'label', 'Sector label', 'Tecknotrove Aviation' ),
		$url( 'home_url', 'Sector link', home_url( '/aviation/' ) ),
		$t( 'cta_label', 'Button label', 'Enquire Now' ),
		$url( 'cta_url', 'Button link', '#contact' ),
	],
	'render' => function ( $v ) { tecknotrove_el_render_part( 'aviation/subnav', [], [ 'v' => $v ] ); },
];

$defs['tt_av_hero'] = [
	'title'  => 'TT Aviation Hero',
	'icon'   => 'eicon-banner',
	'fields' => array_merge( [
		$av_accent,
		[ 'id' => 'layout', 'label' => 'Layout', 'type' => 'select', 'options' => [ 'cutout' => 'Framed with cutouts', 'full' => 'Full-screen photo (basic)' ], 'default' => 'cutout' ],
		$t( 'eyebrow', 'Eyebrow (used when there is no breadcrumb)' ),
		$rep( 'crumbs', 'Breadcrumb', [ $t( 'label', 'Label' ), $url( 'url', 'Link (empty for current page)' ) ], [], 'label' ),
		$t( 'h1', 'H1', 'Heading' ),
		$ta( 'intro', 'Intro' ),
		$im( 'image', 'Background image', get_template_directory_uri() . '/assets/images/sector-aviation.jpg' ),
	], $av_cta ),
	'render' => function ( $v ) { tecknotrove_el_render_part( 'aviation/hero', [], [ 'v' => $v ] ); },
];

$defs['tt_av_hub_sections'] = [
	'title'  => 'TT Aviation Hub Sections (2 per row)',
	'icon'   => 'eicon-posts-grid',
	'fields' => [
		$av_accent,
		$t( 'label', 'Small label', 'Aviation hubs' ), $t( 'heading', 'Heading' ), $ta( 'intro', 'Intro' ),
		$rep( 'hubs', 'Hubs', [
			$t( 'title', 'Hub title (H2)' ), $ta( 'intro', 'Short intro' ),
			$ta( 'products', 'Products: one per line as  Name | one-liner | link | image URL (optional)' ),
			$url( 'url', 'Hub page link' ), $t( 'link_label', 'Link label', 'Explore hub' ), $im( 'image', 'Card image' ),
		], [], 'title' ),
	],
	'render' => function ( $v ) { tecknotrove_el_render_part( 'aviation/hub-sections', [], [ 'v' => $v ] ); },
];

$defs['tt_av_tiles'] = [
	'title'  => 'TT Aviation Tiles (products / points / links)',
	'icon'   => 'eicon-gallery-grid',
	'fields' => [
		$av_accent,
		$t( 'label', 'Small label' ), $t( 'heading', 'Heading' ), $ta( 'intro', 'Intro' ),
		[ 'id' => 'columns', 'label' => 'Columns', 'type' => 'select', 'options' => [ '2' => '2', '3' => '3', '4' => '4' ], 'default' => '4' ],
		[ 'id' => 'dark', 'label' => 'Dark background', 'type' => 'select', 'options' => $av_yesno, 'default' => 'no' ],
			[ 'id' => 'layout', 'label' => 'Layout', 'type' => 'select', 'options' => [ 'cards' => 'Cards', 'list' => 'Numbered list (lighter)', 'scroll' => 'Horizontal scroll strip', 'featured' => 'Featured card + image cards', 'showcase' => 'List with image that changes on hover', 'riff' => 'Layered card carousel (riff)', 'story' => 'Story panel (image + titles)' ], 'default' => 'cards' ],
		$rep( 'tiles', 'Tiles', [
			$t( 'icon', 'Icon name (Phosphor, e.g. Cube)', 'Cube' ), $t( 'title', 'Title' ), $ta( 'desc', 'Description' ), $url( 'url', 'Link (optional; empty = not clickable)' ),
			$t( 'cta', 'Link label (default: View)' ), $t( 'badge', 'Badge (e.g. Coming soon)' ), $im( 'image', 'Image (used by Featured and Showcase layouts)' ),
		], [], 'title' ),
	],
	'render' => function ( $v ) { tecknotrove_el_render_part( 'aviation/tiles', [], [ 'v' => $v ] ); },
];

$defs['tt_av_faq'] = [
	'title'  => 'TT Aviation FAQ',
	'icon'   => 'eicon-accordion',
	'fields' => [
		$av_accent, $t( 'label', 'Small label', 'FAQ' ), $t( 'heading', 'Heading', 'Common questions.' ),
		$rep( 'items', 'Questions', [ $t( 'q', 'Question' ), $ta( 'a', 'Answer' ) ], [], 'q' ),
	],
	'render' => function ( $v ) { tecknotrove_el_render_part( 'aviation/faq', [], [ 'v' => $v ] ); },
];

$defs['tt_av_features'] = [
	'title'  => 'TT Aviation Key Features (tabs)',
	'icon'   => 'eicon-tabs',
	'fields' => [
		$av_accent, $t( 'label', 'Small label', 'Key Features' ), $t( 'heading', 'Heading', 'Key features.' ),
		$rep( 'groups', 'Feature groups', [
			$t( 'title', 'Title' ), $t( 'icon', 'Icon name (Phosphor)', 'Cube' ), $ta( 'body', 'Description' ),
			$ta( 'bullets', 'Bullets (one per line)' ), $im( 'image', 'Image' ),
		], [], 'title' ),
	],
	'render' => function ( $v ) { tecknotrove_el_render_part( 'aviation/features', [], [ 'v' => $v ] ); },
];

$defs['tt_av_video'] = [
	'title'  => 'TT Aviation Video Demo',
	'icon'   => 'eicon-video-camera',
	'fields' => [
		$av_accent, $t( 'label', 'Small label', 'Video Demo' ), $t( 'heading', 'Heading' ), $ta( 'body', 'Text' ),
		$url( 'video_url', 'Video URL (YouTube link or MP4 file; empty shows a placeholder)' ),
		$im( 'poster', 'Poster image' ),
	],
	'render' => function ( $v ) { tecknotrove_el_render_part( 'aviation/video', [], [ 'v' => $v ] ); },
];

$defs['tt_av_gallery'] = [
	'title'  => 'TT Aviation Gallery',
	'icon'   => 'eicon-gallery-justified',
	'fields' => [
		$av_accent, $t( 'label', 'Small label', 'Gallery' ), $t( 'heading', 'Heading', 'Gallery.' ),
		$rep( 'images', 'Images (first one is shown large)', [ $im( 'image', 'Image' ), $t( 'caption', 'Caption' ) ], [], 'caption' ),
	],
	'render' => function ( $v ) { tecknotrove_el_render_part( 'aviation/gallery', [], [ 'v' => $v ] ); },
];

$defs['tt_av_notes'] = [
	'title'  => 'TT Aviation Info Strip (equipment types / scenarios)',
	'icon'   => 'eicon-info-box',
	'fields' => [ $av_accent, $rep( 'rows', 'Rows', [ $t( 'label', 'Label' ), $ta( 'text', 'Text' ) ], [], 'label' ) ],
	'render' => function ( $v ) { tecknotrove_el_render_part( 'aviation/notes', [], [ 'v' => $v ] ); },
];

$defs['tt_av_related_content'] = [
	'title'  => 'TT Aviation Related Content (blogs / news / social)',
	'icon'   => 'eicon-posts-grid',
	'fields' => [
		$av_accent, $t( 'heading', 'Heading', 'Related content' ),
		$rep( 'items', 'Items', [
			[ 'id' => 'type', 'label' => 'Type', 'type' => 'select', 'options' => [ 'Blog' => 'Blog', 'News' => 'News', 'Social' => 'Social post' ], 'default' => 'Blog' ],
			$t( 'title', 'Title' ), $url( 'url', 'Link (optional)' ), $t( 'note', 'Note (optional)' ),
		], [], 'title' ),
	],
	'render' => function ( $v ) { tecknotrove_el_render_part( 'aviation/related-content', [], [ 'v' => $v ] ); },
];

$defs['tt_av_cta'] = [
	'title'  => 'TT Aviation Bottom CTA',
	'icon'   => 'eicon-call-to-action',
	'fields' => array_merge( [ $t( 'heading', 'Heading', 'Talk to our aviation team.' ), $ta( 'body', 'Text' ), $im( 'image', 'Photo (right)' ) ], $av_cta ),
	'render' => function ( $v ) { tecknotrove_el_render_part( 'aviation/cta', [], [ 'v' => $v ] ); },
];

$defs['tt_av_marquee'] = [
	'title'  => 'TT Aviation Scrolling Ticker',
	'icon'   => 'eicon-slider-push',
	'fields' => [ $av_accent, $ta( 'items', 'Items (one per line)' ) ],
	'render' => function ( $v ) { tecknotrove_el_render_part( 'aviation/marquee', [], [ 'v' => $v ] ); },
];

$defs['tt_av_map'] = [
	'title'  => 'TT Aviation Simulator Bento (photos)',
	'icon'   => 'eicon-map-pin',
	'fields' => [
		$av_accent, $t( 'label', 'Small label', 'The airside' ), $t( 'heading', 'Heading' ), $ta( 'intro', 'Intro' ),
		$ta( 'items', 'Vehicles (up to 6): one per line as  Name | one-liner | link | image URL (optional)' ),
	],
	'render' => function ( $v ) { tecknotrove_el_render_part( 'aviation/map', [], [ 'v' => $v ] ); },
];

$defs['tt_av_index'] = [
	'title'  => 'TT Aviation Index (hover preview)',
	'icon'   => 'eicon-bullet-list',
	'fields' => [
		$av_accent, $t( 'label', 'Small label' ), $t( 'heading', 'Heading' ),
		$rep( 'rows', 'Rows', [ $t( 'title', 'Title' ), $t( 'desc', 'One-liner' ), $url( 'url', 'Link' ), $im( 'image', 'Preview image' ) ], [], 'title' ),
	],
	'render' => function ( $v ) { tecknotrove_el_render_part( 'aviation/index', [], [ 'v' => $v ] ); },
];

$defs['tt_av_intro'] = [
	'title'  => 'TT Aviation Intro (text over background image)',
	'icon'   => 'eicon-text',
	'fields' => [ $t( 'label', 'Small label' ), $t( 'heading', 'Heading' ), $ta( 'body', 'Text (one paragraph per line)' ), $im( 'image', 'Background image' ) ],
	'render' => function ( $v ) { tecknotrove_el_render_part( 'aviation/intro', [], [ 'v' => $v ] ); },
];
$defs['tt_av_image_cards'] = [
	'title'  => 'TT Aviation Image Cards (hub links)',
	'icon'   => 'eicon-gallery-grid',
	'fields' => [ $t( 'label', 'Small label' ), $t( 'heading', 'Heading' ), $rep( 'cards', 'Cards', [ $t( 'title', 'Title' ), $ta( 'desc', 'Text' ), $url( 'url', 'Link' ), $t( 'link_label', 'Link label', 'Discover more' ), $im( 'image', 'Image' ) ], [], 'title' ) ],
	'render' => function ( $v ) { tecknotrove_el_render_part( 'aviation/image-cards', [], [ 'v' => $v ] ); },
];
$defs['tt_av_stats'] = [
	'title'  => 'TT Aviation Stats (value we deliver)',
	'icon'   => 'eicon-counter',
	'fields' => [ $t( 'label', 'Small label' ), $t( 'heading', 'Heading' ), $ta( 'intro', 'Intro' ), $im( 'image', 'Background photo' ), $rep( 'stats', 'Figures', [ $t( 'value', 'Figure' ), $t( 'label', 'Label' ), $ta( 'note', 'Note' ) ], [], 'label' ) ],
	'render' => function ( $v ) { tecknotrove_el_render_part( 'aviation/stats', [], [ 'v' => $v ] ); },
];
$defs['tt_av_advantage'] = [
	'title'  => 'TT Aviation Advantage (photo + grid)',
	'icon'   => 'eicon-info-box',
	'fields' => [ [ 'id' => 'layout', 'label' => 'Layout', 'type' => 'select', 'options' => [ 'panel' => 'List + photo panel', 'bento' => 'Bento photo grid', 'columns' => 'Expanding photo columns' ], 'default' => 'panel' ], $t( 'label', 'Small label' ), $t( 'heading', 'Heading' ), $ta( 'intro', 'Intro' ), $rep( 'items', 'Advantages', [ $t( 'icon', 'Icon name', 'Cube' ), $t( 'title', 'Title' ), $t( 'tagline', 'Tagline' ), $ta( 'desc', 'Text' ), $im( 'image', 'Photo' ) ], [], 'title' ) ],
	'render' => function ( $v ) { tecknotrove_el_render_part( 'aviation/advantage', [], [ 'v' => $v ] ); },
];
