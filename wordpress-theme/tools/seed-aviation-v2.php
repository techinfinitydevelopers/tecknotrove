<?php
/**
 * Aviation industry page, Nov 2026 wireframe ("Aviation_New_Website_Wireframe_Nov.xlsx", sheet "Aviation Page"):
 * hero image + H1 + Get In Touch / Brochure, intro, three hub image cards, value we deliver (stats),
 * Tecknotrove Advantage (from the old website's "Tecknotrove Advantage" page), CTA, footer.
 * Look and feel: large images, basic layout (references: cae.com, thoroughtec.com TMS page).
 * Runs the earlier seeds first, then replaces the industry page:
 *   php -r 'require "C:/xampp/htdocs/tecknotrove/wp-load.php"; require ".../tools/seed-aviation-v2.php";'
 * [Placeholder ...] markers are intentional: figures the client still has to supply.
 */
require __DIR__ . '/seed-aviation-copy.php';
$live = $av . 'live/'; // client photos from tecknotrove.com/industries/aviation (gallery + banner)
$new  = $av . 'new/';  // client-supplied photos (Downloads/Tecknotrove/Aviation Images, 2026-12-15)

tt_set_elementor( $av_page, [
	// Hero + navbar kept as the earlier cutout design (user request 2026-12-15).
	$hero( [], 'Aviation Training Simulators for Airports, Airlines and Ground Handlers',
		'', // intro text moved to the section below (user request 2026-12-15)
		$new . 'pushback-sim-4.webp', 'Request a Quote', 'Download the Airside Simulator Brochure' ),
	tt_section( 'tt_av_intro', [
		'label' => 'Aviation training',
		'heading' => 'Simulators and VR training for every role on the airside and in the hangar.',
		'image' => tt_img( $new . 'airside-terrain-banner.webp' ),
		'body' => "Tecknotrove designs and manufactures training simulators and VR training solutions for the aviation industry. Our simulators are built for airports, airlines, ground handlers, aviation training institutes and MRO training institutes, and they cover the equipment and vehicles that operate on the airside: aircraft pushback and towing, cargo loaders, baggage tractors, catering trucks, passenger buses, fire trucks and airside light vehicles.
Every system is designed and built at our manufacturing facility in Gujarat, India, and supplied worldwide through authorised distribution and integration partners in India, the Middle East, Africa, Europe and Southeast Asia.
Since 2002, Tecknotrove has delivered more than 1,000 simulation projects across 28 countries.",
	] ),
	tt_section( 'tt_av_hub_sections', [
		'accent' => '#0091d1', 'label' => 'What we offer', 'heading' => 'Explore our aviation training solutions',
		'intro' => 'Three areas of aviation training. Open one to see what it covers.',
		'hubs' => tt_rows( array_map( function ( $g, $meta ) {
			return [
				'title' => $g['title'], 'intro' => $meta[0], 'url' => tt_link( $g['url'] ), 'link_label' => 'Explore ' . $g['title'], 'image' => tt_img( $meta[1] ),
				'products' => implode( "
", array_map( fn( $it ) => $it[0] . ' |  | ' . $it[1], $g['items'] ) ),
			];
		}, tecknotrove_av_nav(), [
			[ 'Operator and driver training for the vehicles on the apron: pushback, cargo loaders, baggage tractors, catering trucks, boarding bridges, ARFF and refuelling.', $new . 'pushback-sim-4.webp' ],
			[ 'Line maintenance, MRO and hangar management training, without taking an aircraft out of service.', $new . 'airside-safety-training.webp' ],
			[ 'Digital twins, integrated simulation training centres (ISTC), the Training Management System (TMS) and clinical testing.', $new . 'istc-aviation.webp' ],
		] ) ),
	] ),
	tt_section( 'tt_av_stats', [
		'label' => 'Value we deliver', 'heading' => 'Measurable results on the ramp.',
		'intro' => 'Operators who train on a simulator before they touch live equipment cause fewer incidents, burn less fuel and turn aircraft around faster.',
		'image' => tt_img( $new . 'airport-driving-simulator.webp' ),
		'stats' => tt_rows( [
			[ 'value' => '[XX]%', 'label' => 'Accidents prevented', 'note' => 'Fewer airside incidents and less damage to aircraft and equipment.' ],
			[ 'value' => '[XX]%', 'label' => 'Fuel saved', 'note' => 'Training runs on the simulator, not on live equipment.' ],
			[ 'value' => '[XX]%', 'label' => 'Faster turnaround time', 'note' => 'Operators reach standard sooner and work more consistently.' ],
		] ),
	] ),
	tt_section( 'tt_av_advantage', [
		'layout' => 'bento',
		'label' => 'Tecknotrove Advantage', 'heading' => 'Why airports and ground handlers choose Tecknotrove',
		'intro' => 'More than two decades of simulation projects, built in-house and supported worldwide.',
		'items' => tt_rows( [
			[ 'icon' => 'Globe', 'image' => tt_img( $new . 'airside-terrain-banner.webp' ), 'title' => 'Global Experience', 'tagline' => 'Trusted in 36+ countries.', 'desc' => 'Installations across Asia, the Middle East, Africa and beyond, for defence, OEM and training institute clients.' ],
			[ 'icon' => 'Factory', 'image' => tt_img( $new . 'cargo-loader-3.webp' ), 'title' => 'State-of-the-Art Manufacturing', 'tagline' => 'Designed and built to perfection.', 'desc' => 'Design, engineering, fabrication and testing are all done in-house.' ],
			[ 'icon' => 'Headset', 'image' => tt_img( $new . 'pushback-sim-1.webp' ), 'title' => 'Comprehensive Support', 'tagline' => 'Your uptime is our priority.', 'desc' => 'Fast technical response, and an international warranty on every system.' ],
			[ 'icon' => 'Lightning', 'image' => tt_img( $new . 'ground-handling-dual-monitor.webp' ), 'title' => 'Continuous Innovation', 'tagline' => "Training that's better than real.", 'desc' => 'Ongoing R&D in realistic simulation and virtual reality.' ],
			[ 'icon' => 'Wrench', 'image' => tt_img( $new . 'baggage-tractor-simulator.webp' ), 'title' => 'OEM Alliances', 'tagline' => 'Built with equipment makers.', 'desc' => 'We work with OEMs to replicate the dynamics and controls of real equipment.' ],
			[ 'icon' => 'Handshake', 'image' => tt_img( $new . 'istc-aviation.webp' ), 'title' => 'Integrated Simulation Training Centres', 'tagline' => "Training isn't your business. It's ours.", 'desc' => 'From needs analysis and curriculum to centre design, technology set-up and TMS integration.' ],
			[ 'icon' => 'SteeringWheel', 'image' => tt_img( $new . 'cargo-loader-simulator.webp' ), 'title' => 'Customised Solutions', 'tagline' => 'Your goals, our shared mission.', 'desc' => 'We work with you at every stage, from the first challenge to the final refinement.' ],
			[ 'icon' => 'SealCheck', 'image' => tt_img( $new . 'tms.webp' ), 'title' => 'World-class Products', 'tagline' => 'ISO 9001:2015 certified.', 'desc' => 'Military-grade quality assurance on every system we deliver.' ],
		] ),
	] ),
	tt_section( 'tt_av_cta', [
		'heading' => 'Plan your aviation training programme with Tecknotrove',
		'body' => 'Tell us which equipment you need to train on and how your airport is laid out. We will recommend the right simulator configuration and send a detailed quote.',
		'cta1_label' => 'Get In Touch', 'cta1_url' => tt_link( home_url( '/contact/' ) ),
		'cta2_label' => 'Download Brochure', 'cta2_url' => tt_link( '#brochure' ),
		'image' => tt_img( $new . 'pushback-sim-4.webp' ),
	] ),
] );

/* Swap the old aviation photos for the client-supplied ones on every hub and product page. */
$swap = [
	'images/sector-aviation.jpg'        => 'images/aviation/new/pushback-sim-4.webp',
	'aviation/cargo-hero.jpg'           => 'aviation/new/cargo-loader-3.webp',
	'aviation/cargo-sim-view.jpg'       => 'aviation/new/cargo-loader-simulator.webp',
	'aviation/teamplay.jpg'             => 'aviation/new/ground-handling-dual-monitor.webp',
	'aviation/training-module.jpg'      => 'aviation/new/airside-safety-training.webp',
	'aviation/cargo-station.jpg'        => 'aviation/new/pushback-sim-1.webp',
	'aviation/instructor-module.jpg'    => 'aviation/new/tms.webp',
	'aviation/terrain-1.jpg'            => 'aviation/new/airside-driving-simulator.webp',
];
$walk = function ( $x ) use ( &$walk, $swap ) {
	if ( is_array( $x ) ) return array_map( $walk, $x );
	return is_string( $x ) ? strtr( $x, $swap ) : $x;
};
foreach ( get_posts( [ 'post_type' => [ 'hub', 'product' ], 'numberposts' => -1, 'post_status' => 'any', 'fields' => 'ids' ] ) as $pid ) {
	$raw = get_post_meta( $pid, '_elementor_data', true );
	if ( ! $raw ) continue;
	$data = json_decode( $raw, true );
	if ( ! is_array( $data ) ) continue;
	update_post_meta( $pid, '_elementor_data', wp_slash( wp_json_encode( $walk( $data ) ) ) );
	delete_post_meta( $pid, '_elementor_css' );
}

if ( class_exists( '\Elementor\Plugin' ) ) \Elementor\Plugin::$instance->files_manager->clear_cache();
echo "aviation v2 applied: page #$av_page\n";
