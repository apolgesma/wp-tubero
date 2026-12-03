<?php
/**
 * The homepage story: one section drawing, six sheets.
 *
 * Each state carries its copy, its camera frames in drawing units
 * ("x y width height", desktop and mobile) and its drawing notes (anchor
 * points for the callouts). The JS reads all of it from the markup, so this
 * array is the single source for text, camera and notes.
 *
 * @package Tubero
 */

defined( 'ABSPATH' ) || exit;

/**
 * Story states.
 *
 * @return array
 */
function tubero_story_states() {
	$states = array(
		array(
			'id'     => 'building',
			'name'   => __( 'Building', 'tubero' ),
			'kicker' => tubero_opt( 'hero_kicker' ),
			'title'  => tubero_opt( 'hero_heading' ),
			'body'   => tubero_opt( 'hero_lede' ),
			'meta'   => __( 'Licensed & insured · flat-rate quotes · two-hour arrival windows', 'tubero' ),
			'rect'   => '170 188 1480 1180',
			'rect_m' => '380 196 1080 900',
			'notes'  => array(),
			'cta'    => 'hero',
		),
		array(
			'id'     => 'street',
			'name'   => __( 'Street', 'tubero' ),
			'kicker' => __( 'The street', 'tubero' ),
			'title'  => __( 'Under the parkway, a lead pipe brings in your water.', 'tubero' ),
			'body'   => __( 'Chicago required lead service lines until 1986. We test yours, then replace it with copper from the curb stop to the meter: one narrow trench, usually one day, lawn put back.', 'tubero' ),
			'fact'   => array( __( 'Lead line assessment', 'tubero' ), '$189', __( 'Sample price', 'tubero' ) ),
			'rect'   => '-40 830 790 470',
			'rect_m' => '0 868 800 392',
			'notes'  => array(
				array( 60, 1136, 'ur', __( 'Water main', 'tubero' ) ),
				array( 428, 1010, 'r', __( 'Curb stop (B-box)', 'tubero' ) ),
				array( 330, 1160, 'ur', __( 'New copper, type K', 'tubero' ) ),
				array( 236, 1172, 'dr', __( '1924 lead line, abandoned', 'tubero' ) ),
				array( 707, 948, 'ul', __( 'Meter + main shut-off', 'tubero' ) ),
			),
			'link'   => array( __( 'Book a service-line check', 'tubero' ), 'service-line' ),
		),
		array(
			'id'     => 'basement',
			'name'   => __( 'Basement', 'tubero' ),
			'kicker' => __( 'The basement', 'tubero' ),
			'title'  => __( 'When a storm fills the sewer, the water looks for your basement.', 'tubero' ),
			'body'   => __( 'Chicago’s combined sewers carry rain and waste in the same pipe. In a downpour they back up through the lowest drain in the house. A backflow valve shuts that door; a sump pump handles the groundwater.', 'tubero' ),
			'fact'   => array( __( 'Backflow valve, fitted', 'tubero' ), '$2,450', __( 'Sample price', 'tubero' ) ),
			'rect'   => '160 640 1300 640',
			'rect_m' => '520 840 600 300',
			'notes'  => array(
				array( 198, 1236, 'ur', __( 'Combined sewer, surcharged', 'tubero' ) ),
				array( 745, 1036, 'dr', __( 'Backflow valve: closed', 'tubero' ) ),
				array( 960, 1000, 'ur', __( 'Floor drain: dry', 'tubero' ) ),
				array( 1360, 1076, 'ul', __( 'Sump pump + drain tile', 'tubero' ) ),
			),
			'link'   => array( __( 'Book a flood-proofing visit', 'tubero' ), 'flood' ),
		),
		array(
			'id'     => 'heater',
			'name'   => __( 'Water heater', 'tubero' ),
			'kicker' => __( 'The water heater', 'tubero' ),
			'title'  => __( 'Eleven years is a good life for a water heater.', 'tubero' ),
			'body'   => __( 'We check the anode, the flue draft and the relief valve, then tell you plainly whether it’s a repair or a replacement. Tank or tankless, usually fitted the same day.', 'tubero' ),
			'fact'   => array( __( 'Tank replacement, installed', 'tubero' ), '$1,650', __( 'Sample price', 'tubero' ) ),
			'rect'   => '950 800 360 230',
			'rect_m' => '985 818 250 204',
			'notes'  => array(
				array( 1021, 850, 'ul', __( 'Expansion tank', 'tubero' ) ),
				array( 1106, 892, 'r', __( 'T&P relief valve', 'tubero' ) ),
				array( 1078, 952, 'r', __( 'Anode rod: 80% spent', 'tubero' ) ),
				array( 1055, 926, 'l', __( 'Installed 2015', 'tubero' ) ),
			),
			'link'   => array( __( 'Book a water-heater check', 'tubero' ), 'water-heater' ),
		),
		array(
			'id'     => 'kitchen-bath',
			'name'   => __( 'Kitchen & bath', 'tubero' ),
			'kicker' => __( 'Kitchen & bath', 'tubero' ),
			'title'  => __( 'Every drip has a joint somewhere behind it.', 'tubero' ),
			'body'   => __( 'Old Chicago walls hide cast iron meeting PVC and galvanised steel meeting copper. We trace the leak first and open only what we need to, then leave the floor cleaner than we found it.', 'tubero' ),
			'fact'   => array( __( 'Leak find & fix', 'tubero' ), '$165', __( 'Sample price', 'tubero' ) ),
			'rect'   => '1100 290 350 545',
			'rect_m' => '1120 296 330 530',
			'notes'  => array(
				array( 1278, 501, 'ul', __( 'Slip-joint nut, ¼ turn loose', 'tubero' ) ),
				array( 1192, 420, 'l', __( 'Cast-iron stack, 1924', 'tubero' ) ),
				array( 1158, 690, 'l', __( 'Hot + cold risers', 'tubero' ) ),
			),
			'link'   => array( __( 'Book a leak repair', 'tubero' ), 'leak' ),
		),
		array(
			'id'     => 'visit',
			'name'   => __( 'The visit', 'tubero' ),
			'kicker' => __( 'The visit', 'tubero' ),
			/* translators: the technician's name is fictional. */
			'title'  => __( 'Dana’s at the gate between 8 and 10.', 'tubero' ),
			'body'   => __( 'Pick a two-hour arrival window. A licensed Tubero plumber turns up inside it, quotes a flat price before any work starts, and the invoice matches the quote.', 'tubero' ),
			'fact'   => array( __( 'Next arrival window', 'tubero' ), tubero_opt( 'next_slot' ), __( 'Sample slot', 'tubero' ) ),
			'rect'   => '-220 600 1140 380',
			'rect_m' => '-210 640 740 300',
			'notes'  => array(
				array( 462, 770, 'ur', __( 'Dana Reyes, licensed plumber', 'tubero' ) ),
				array( -40, 784, 'ul', __( 'Van stocked for first-visit fixes', 'tubero' ) ),
			),
			'cta'    => 'book',
		),
	);

	/**
	 * Filter the homepage story states.
	 *
	 * @param array $states Story states.
	 */
	return apply_filters( 'tubero_story_states', $states );
}
