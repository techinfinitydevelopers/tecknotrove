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

tt_set_elementor( $av_page, [
	// Hero + navbar kept as the earlier cutout design (user request 2026-12-15).
	$hero( [], 'Aviation Training Simulators for Airports, Airlines and Ground Handlers',
		"Tecknotrove designs and manufactures training simulators and VR training solutions for the aviation industry. Our simulators are built for airports, airlines, ground handlers, aviation training institutes and MRO training institutes, and they cover the equipment and vehicles that operate on the airside: aircraft pushback and towing, cargo loaders, baggage tractors, catering trucks, passenger buses, fire trucks and airside light vehicles.\nEvery system is designed and built at our manufacturing facility in Gujarat, India, and supplied worldwide through authorised distribution and integration partners in India, the Middle East, Africa, Europe and Southeast Asia. Since 2002, Tecknotrove has delivered more than 1,000 simulation projects across 28 countries.",
		$img . 'sector-aviation.jpg', 'Request a Quote', 'Download the Airside Simulator Brochure' ),
	tt_section( 'tt_av_intro', [
		'label' => 'Aviation training',
		'heading' => 'Simulators and VR training for *every role on the airside and in the hangar.*',
		'body' => "Tecknotrove designs and manufactures training simulators and VR training solutions for the aviation industry. Our simulators are built for airports, airlines, ground handlers, aviation training institutes and MRO training institutes.\nEvery system is designed and built at our own manufacturing facility in India and supplied worldwide through authorised distribution and integration partners.",
	] ),
	tt_section( 'tt_av_image_cards', [
		'label' => 'What we offer', 'heading' => 'Explore our *aviation training solutions*',
		'cards' => tt_rows( [
			[ 'title' => 'Airside Simulators', 'desc' => 'Operator and driver training for the vehicles on the apron: pushback, cargo loaders, baggage tractors, catering trucks, boarding bridges, ARFF and refuelling.', 'url' => tt_link( $hub_u( 'gse-simulators' ) ), 'link_label' => 'Discover more', 'image' => tt_img( $live . 'airside-pushback-apron.webp' ) ],
			[ 'title' => 'Aircraft Maintenance Training Solutions', 'desc' => 'Line maintenance, MRO and hangar management training, without taking an aircraft out of service.', 'url' => tt_link( $hub_u( 'aircraft-maintenance-training' ) ), 'link_label' => 'Discover more', 'image' => tt_img( $live . 'airside-safety-simulator.webp' ) ],
			[ 'title' => 'Technologies and Solutions', 'desc' => 'Digital twins, integrated simulation training centres (ISTC), the Training Management System (TMS) and clinical testing.', 'url' => tt_link( $hub_u( 'supported-technologies' ) ), 'link_label' => 'Discover more', 'image' => tt_img( $live . 'simulation-training-lab.webp' ) ],
		] ),
	] ),
	tt_section( 'tt_av_stats', [
		'label' => 'Value we deliver', 'heading' => 'Measurable results *on the ramp.*',
		'intro' => 'Operators who train on a simulator before they touch live equipment cause fewer incidents, burn less fuel and turn aircraft around faster.',
		'image' => tt_img( $live . 'airport-driving-simulator.webp' ),
		'stats' => tt_rows( [
			[ 'value' => '[XX]%', 'label' => 'Accidents prevented', 'note' => 'Fewer airside incidents and less damage to aircraft and equipment.' ],
			[ 'value' => '[XX]%', 'label' => 'Fuel saved', 'note' => 'Training runs on the simulator, not on live equipment.' ],
			[ 'value' => '[XX]%', 'label' => 'Faster turnaround time', 'note' => 'Operators reach standard sooner and work more consistently.' ],
		] ),
	] ),
	tt_section( 'tt_av_advantage', [
		'label' => 'Tecknotrove Advantage', 'heading' => 'Why airports and ground handlers *choose Tecknotrove*',
		'intro' => 'More than two decades of simulation projects, built in-house and supported worldwide.',
		'items' => tt_rows( [
			[ 'icon' => 'Globe', 'image' => tt_img( $live . 'airport-sunset-banner.webp' ), 'title' => 'Global Experience', 'tagline' => 'Trusted in 36+ countries.', 'desc' => 'Installations across Asia, the Middle East, Africa and beyond, for defence, OEM and training institute clients.' ],
			[ 'icon' => 'Factory', 'image' => tt_img( $live . 'towing-simulator-cab.webp' ), 'title' => 'State-of-the-Art Manufacturing', 'tagline' => 'Designed and built to perfection.', 'desc' => 'Design, engineering, fabrication and testing are all done in-house.' ],
			[ 'icon' => 'Headset', 'image' => tt_img( $live . 'airport-bus-simulator.webp' ), 'title' => 'Comprehensive Support', 'tagline' => 'Your uptime is our priority.', 'desc' => 'Fast technical response, and an international warranty on every system.' ],
			[ 'icon' => 'Lightning', 'image' => tt_img( $live . 'airside-safety-simulator.webp' ), 'title' => 'Continuous Innovation', 'tagline' => "Training that's better than real.", 'desc' => 'Ongoing R&D in realistic simulation and virtual reality.' ],
			[ 'icon' => 'Wrench', 'image' => tt_img( $live . 'arff-simulator.webp' ), 'title' => 'OEM Alliances', 'tagline' => 'Built with equipment makers.', 'desc' => 'We work with OEMs to replicate the dynamics and controls of real equipment.' ],
			[ 'icon' => 'Handshake', 'image' => tt_img( $live . 'simulation-training-lab.webp' ), 'title' => 'Integrated Simulation Training Centres', 'tagline' => "Training isn't your business. It's ours.", 'desc' => 'From needs analysis and curriculum to centre design, technology set-up and TMS integration.' ],
			[ 'icon' => 'SteeringWheel', 'image' => tt_img( $live . 'simulator-taxiway.webp' ), 'title' => 'Customised Solutions', 'tagline' => 'Your goals, our shared mission.', 'desc' => 'We work with you at every stage, from the first challenge to the final refinement.' ],
			[ 'icon' => 'SealCheck', 'image' => tt_img( $live . 'pushback-simulator-operator.webp' ), 'title' => 'World-class Products', 'tagline' => 'ISO 9001:2015 certified.', 'desc' => 'Military-grade quality assurance on every system we deliver.' ],
		] ),
	] ),
	tt_section( 'tt_av_cta', [
		'heading' => 'Plan your aviation training programme *with Tecknotrove*',
		'body' => 'Tell us which equipment you need to train on and how your airport is laid out. We will recommend the right simulator configuration and send a detailed quote.',
		'cta1_label' => 'Get In Touch', 'cta1_url' => tt_link( home_url( '/contact/' ) ),
		'cta2_label' => 'Download Brochure', 'cta2_url' => tt_link( '#brochure' ),
		'image' => tt_img( $live . 'towing-simulator-cab.webp' ),
	] ),
] );

if ( class_exists( '\Elementor\Plugin' ) ) \Elementor\Plugin::$instance->files_manager->clear_cache();
echo "aviation v2 applied: page #$av_page\n";
