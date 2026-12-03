<?php
/**
 * Homepage content: services, prices, projects, reviews, FAQ, form choices.
 *
 * Everything here is sample content for a fictional business. Services and
 * reviews can be replaced from the admin (see inc/cpt.php); the rest is
 * filterable. Prices in the story, the services, the price list and the
 * estimator all come from tubero_price_list(), so they cannot disagree.
 *
 * @package Tubero
 */

defined( 'ABSPATH' ) || exit;

/**
 * Job types the request form accepts (the whitelist), keyed by slug.
 *
 * @return array<string,string>
 */
function tubero_jobs() {
	return apply_filters(
		'tubero_jobs',
		array(
			'drain'        => __( 'Drain or sewer', 'tubero' ),
			'water-heater' => __( 'Water heater', 'tubero' ),
			'flood'        => __( 'Basement flooding', 'tubero' ),
			'service-line' => __( 'Lead or water service line', 'tubero' ),
			'leak'         => __( 'Leak, toilet, tap or fixture', 'tubero' ),
			'emergency'    => __( 'Emergency (burst pipe, backup)', 'tubero' ),
			'other'        => __( 'Something else', 'tubero' ),
		)
	);
}

/**
 * Urgency choices (whitelist).
 *
 * @return array<string,string>
 */
function tubero_urgencies() {
	return array(
		'window'   => __( 'Book a window', 'tubero' ),
		'today'    => __( 'Today, if you can', 'tubero' ),
		'flexible' => __( 'I’m flexible', 'tubero' ),
	);
}

/**
 * Arrival windows (whitelist for the checkbox group).
 *
 * @return array<string,string>
 */
function tubero_windows() {
	return array(
		'w08' => __( '8–10 am', 'tubero' ),
		'w10' => __( '10–12', 'tubero' ),
		'w12' => __( '12–2 pm', 'tubero' ),
		'w14' => __( '2–4 pm', 'tubero' ),
		'w16' => __( '4–6 pm', 'tubero' ),
	);
}

/**
 * Building types (whitelist) and the estimator's multiplier for each.
 *
 * @return array<string,array{0:string,1:float}>
 */
function tubero_buildings() {
	return array(
		'house'     => array( __( 'House or bungalow', 'tubero' ), 1.0 ),
		'two-flat'  => array( __( 'Two-flat', 'tubero' ), 1.1 ),
		'greystone' => array( __( 'Greystone or three-flat', 'tubero' ), 1.2 ),
		'condo'     => array( __( 'Condo unit', 'tubero' ), 1.0 ),
	);
}

/**
 * The sample price list, grouped. Each item: [ name, low, high ] in dollars.
 * A high of 0 means a fixed price.
 *
 * @return array
 */
function tubero_price_list() {
	return apply_filters(
		'tubero_price_list',
		array(
			'drain'        => array(
				'name'  => __( 'Drains & sewer', 'tubero' ),
				'items' => array(
					array( __( 'Sink, tub or shower drain cleared', 'tubero' ), 165, 240 ),
					array( __( 'Main sewer rodded to the street', 'tubero' ), 295, 450 ),
					array( __( 'Camera inspection, recording included', 'tubero' ), 225, 325 ),
					array( __( 'Sewer spot repair, outside', 'tubero' ), 3800, 7500 ),
				),
			),
			'water-heater' => array(
				'name'  => __( 'Water heaters', 'tubero' ),
				'items' => array(
					array( __( 'Tank replacement, 40–50 gal gas, installed', 'tubero' ), 1650, 2100 ),
					array( __( 'Tankless, installed', 'tubero' ), 3900, 5200 ),
					array( __( 'Flush, anode and safety check', 'tubero' ), 189, 249 ),
				),
			),
			'flood'        => array(
				'name'  => __( 'Flood control', 'tubero' ),
				'items' => array(
					array( __( 'Backflow valve, fitted', 'tubero' ), 2450, 3400 ),
					array( __( 'Sump pump replaced', 'tubero' ), 650, 950 ),
					array( __( 'Battery back-up sump', 'tubero' ), 1100, 1500 ),
					array( __( 'Overhead sewer conversion', 'tubero' ), 9500, 16000 ),
				),
			),
			'service-line' => array(
				'name'  => __( 'Water lines', 'tubero' ),
				'items' => array(
					array( __( 'Lead line assessment', 'tubero' ), 189, 0 ),
					array( __( 'Main shut-off valve replaced', 'tubero' ), 425, 600 ),
					array( __( 'Lead service line replaced, curb to meter', 'tubero' ), 6500, 12000 ),
				),
			),
			'leak'         => array(
				'name'  => __( 'Leaks & fixtures', 'tubero' ),
				'items' => array(
					array( __( 'Leak find & fix', 'tubero' ), 165, 320 ),
					array( __( 'Faucet installed', 'tubero' ), 185, 260 ),
					array( __( 'Toilet replaced (your choice of toilet)', 'tubero' ), 295, 420 ),
				),
			),
		)
	);
}

/**
 * Surcharges for timing, used by the price list footnote and the estimator.
 *
 * @return array<string,array{0:string,1:int}>
 */
function tubero_timing_fees() {
	return array(
		'window'      => array( __( 'In a booked two-hour window', 'tubero' ), 0 ),
		'same-day'    => array( __( 'Same day', 'tubero' ), 95 ),
		'after-hours' => array( __( 'After hours, nights and Sundays', 'tubero' ), 195 ),
	);
}

/**
 * Format a whole-dollar amount.
 *
 * @param int $amount Dollars.
 * @return string
 */
function tubero_money( $amount ) {
	return '$' . number_format_i18n( (int) $amount );
}

/**
 * Services. Uses published tubero_service posts when there are any.
 *
 * Each: num, title, summary, turnaround, items (list), job, sheet (story index or -1).
 *
 * @return array
 */
function tubero_services() {
	$from_posts = tubero_services_from_posts();
	if ( $from_posts ) {
		return $from_posts;
	}
	return apply_filters(
		'tubero_services',
		array(
			array(
				'title'      => __( 'Drains & sewer', 'tubero' ),
				'summary'    => __( 'Slow sinks, a gurgling floor drain, the main line that backs up every spring.', 'tubero' ),
				'turnaround' => __( 'Same day', 'tubero' ),
				'items'      => array(
					__( 'Rodding from the cleanout to the street', 'tubero' ),
					__( 'Camera inspection: you get the recording', 'tubero' ),
					__( 'Clay and cast-iron spot repairs, outside and under the slab', 'tubero' ),
				),
				'job'        => 'drain',
				'sheet'      => -1,
			),
			array(
				'title'      => __( 'Water heaters', 'tubero' ),
				'summary'    => __( 'Repair when it’s worth it, replacement when it isn’t, and we say which.', 'tubero' ),
				'turnaround' => __( 'Usually same day', 'tubero' ),
				'items'      => array(
					__( 'Tank and tankless, gas and electric', 'tubero' ),
					__( 'Flue draft, relief valve and gas pressure checked every time', 'tubero' ),
					__( 'Old tank hauled away', 'tubero' ),
				),
				'job'        => 'water-heater',
				'sheet'      => 3,
			),
			array(
				'title'      => __( 'Flood control', 'tubero' ),
				'summary'    => __( 'For basements that take water whenever the city’s sewers fill.', 'tubero' ),
				'turnaround' => __( '1–3 days', 'tubero' ),
				'items'      => array(
					__( 'Backflow valves on the main drain', 'tubero' ),
					__( 'Sump pumps, battery back-ups and drain tile', 'tubero' ),
					__( 'Overhead sewer conversions, permits included', 'tubero' ),
				),
				'job'        => 'flood',
				'sheet'      => 2,
			),
			array(
				'title'      => __( 'Lead service lines', 'tubero' ),
				'summary'    => __( 'Find out what brings your water in, then replace it with copper.', 'tubero' ),
				'turnaround' => __( 'One dig, usually one day', 'tubero' ),
				'items'      => array(
					__( 'Assessment at the meter, written result', 'tubero' ),
					__( 'Replacement from the curb stop to the meter', 'tubero' ),
					__( 'Permits, city paperwork and the parkway put back', 'tubero' ),
				),
				'job'        => 'service-line',
				'sheet'      => 1,
			),
			array(
				'title'      => __( 'Leaks & fixtures', 'tubero' ),
				'summary'    => __( 'The stain on the ceiling, the toilet that runs all night, the tap you’ve stopped using.', 'tubero' ),
				'turnaround' => __( 'Same day', 'tubero' ),
				'items'      => array(
					__( 'Leak tracing before any wall is opened', 'tubero' ),
					__( 'Toilets, faucets, disposals, shut-off valves', 'tubero' ),
					__( 'Partial and whole-house repipes', 'tubero' ),
				),
				'job'        => 'leak',
				'sheet'      => 4,
			),
			array(
				'title'      => __( 'Emergencies, 24/7', 'tubero' ),
				'summary'    => __( 'Burst pipes, sewage backups, no heat or hot water in January.', 'tubero' ),
				'turnaround' => __( 'Call, don’t book', 'tubero' ),
				'items'      => array(
					__( 'A plumber on call every night of the year', 'tubero' ),
					__( 'Water stopped first, repairs quoted after', 'tubero' ),
					__( 'Photos and notes for your insurer', 'tubero' ),
				),
				'job'        => 'emergency',
				'sheet'      => -1,
			),
		)
	);
}

/**
 * Services from the tubero_service post type, if any are published.
 *
 * Title = service, excerpt = summary, each line of the content = an item,
 * meta tubero_turnaround / tubero_job.
 *
 * @return array
 */
function tubero_services_from_posts() {
	if ( ! post_type_exists( 'tubero_service' ) ) {
		return array();
	}
	$posts = get_posts(
		array(
			'post_type'      => 'tubero_service',
			'post_status'    => 'publish',
			'posts_per_page' => 12,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'date'       => 'ASC',
			),
		)
	);
	$out   = array();
	foreach ( $posts as $post ) {
		$job   = (string) get_post_meta( $post->ID, 'tubero_job', true );
		$items = array_filter( array_map( 'trim', explode( "\n", wp_strip_all_tags( $post->post_content ) ) ) );
		$out[] = array(
			'title'      => get_the_title( $post ),
			'summary'    => wp_strip_all_tags( get_the_excerpt( $post ) ),
			'turnaround' => (string) get_post_meta( $post->ID, 'tubero_turnaround', true ),
			'items'      => array_values( $items ),
			'job'        => array_key_exists( $job, tubero_jobs() ) ? $job : 'other',
			'sheet'      => -1,
		);
	}
	return $out;
}

/**
 * Reviews. Uses published tubero_testimonial posts when there are any.
 *
 * Each: quote, name, where, job, when.
 *
 * @return array
 */
function tubero_reviews() {
	if ( post_type_exists( 'tubero_testimonial' ) ) {
		$posts = get_posts(
			array(
				'post_type'      => 'tubero_testimonial',
				'post_status'    => 'publish',
				'posts_per_page' => 6,
			)
		);
		if ( $posts ) {
			return array_map(
				static function ( $post ) {
					return array(
						'quote' => wp_strip_all_tags( $post->post_content ),
						'name'  => get_the_title( $post ),
						'where' => (string) get_post_meta( $post->ID, 'tubero_where', true ),
						'job'   => (string) get_post_meta( $post->ID, 'tubero_job_done', true ),
						'when'  => get_the_date( 'M Y', $post ),
					);
				},
				$posts
			);
		}
	}
	return apply_filters(
		'tubero_reviews',
		array(
			array(
				'quote' => __( 'The quote said $1,650. The invoice said $1,650. I didn’t know that was a thing a plumber could do.', 'tubero' ),
				'name'  => 'Dwayne R.',
				'where' => __( 'Portage Park, bungalow', 'tubero' ),
				'job'   => __( 'Water heater replaced', 'tubero' ),
				'when'  => __( 'Oct 2026', 'tubero' ),
			),
			array(
				'quote' => __( 'Our basement took water in 2023. The backflow valve went in that spring, and the July storm came and went with the floor dry.', 'tubero' ),
				'name'  => 'Priya & Tom H.',
				'where' => __( 'Logan Square, two-flat', 'tubero' ),
				'job'   => __( 'Backflow valve and sump', 'tubero' ),
				'when'  => __( 'Aug 2026', 'tubero' ),
			),
			array(
				'quote' => __( 'They found the leak behind the vanity without opening the whole wall. One hole, one loose joint, done by eleven.', 'tubero' ),
				'name'  => 'Marisol G.',
				'where' => __( 'Irving Park, condo', 'tubero' ),
				'job'   => __( 'Leak find & fix', 'tubero' ),
				'when'  => __( 'Jun 2026', 'tubero' ),
			),
			array(
				'quote' => __( 'Dana texted when she was twenty minutes out, put drop cloths down to the basement, and showed me the lead pipe she’d taken out.', 'tubero' ),
				'name'  => 'Hannah K.',
				'where' => __( 'Avondale, two-flat', 'tubero' ),
				'job'   => __( 'Lead service line replaced', 'tubero' ),
				'when'  => __( 'May 2026', 'tubero' ),
			),
		)
	);
}

/**
 * Before/after projects (drawn in template-parts/sections/project-drawing.php).
 *
 * @return array
 */
function tubero_projects() {
	return apply_filters(
		'tubero_projects',
		array(
			array(
				'id'     => 'lead',
				'tab'    => __( 'Lead line, Avondale', 'tubero' ),
				'title'  => __( 'A 1924 lead line, replaced in one dig.', 'tubero' ),
				'facts'  => array(
					__( 'Two-flat, built 1924', 'tubero' ),
					__( '1 day on site', 'tubero' ),
					tubero_money( 8900 ) . ' ' . __( 'paid', 'tubero' ),
				),
				'before' => array(
					__( 'Lead line with a gooseneck at the main, 1924', 'tubero' ),
					__( 'Meter on the lead, no shut-off before it', 'tubero' ),
					__( 'Gate valve seized open', 'tubero' ),
				),
				'after'  => array(
					__( 'Copper type K, 1″, curb stop to meter', 'tubero' ),
					__( 'Ball valve each side of the meter', 'tubero' ),
					__( 'Trench backfilled, parkway re-sodded', 'tubero' ),
				),
			),
			array(
				'id'     => 'flood',
				'tab'    => __( 'Flood control, Logan Square', 'tubero' ),
				'title'  => __( 'A basement that flooded twice, dry since.', 'tubero' ),
				'facts'  => array(
					__( 'Two-flat, garden unit', 'tubero' ),
					__( '2 days on site', 'tubero' ),
					tubero_money( 3650 ) . ' ' . __( 'paid', 'tubero' ),
				),
				'before' => array(
					__( 'Floor drain open to the combined sewer', 'tubero' ),
					__( 'Storm water back through the drain, 9″ deep', 'tubero' ),
					__( 'Sump pit with no pump', 'tubero' ),
				),
				'after'  => array(
					__( 'Backflow valve on the main, access cover in the slab', 'tubero' ),
					__( 'Floor drain dry through the July storm', 'tubero' ),
					__( 'Sump pump with battery back-up', 'tubero' ),
				),
			),
			array(
				'id'     => 'stack',
				'tab'    => __( 'Bathroom stack, Pilsen', 'tubero' ),
				'title'  => __( 'A cracked cast-iron stack, swapped without losing the tile.', 'tubero' ),
				'facts'  => array(
					__( 'Greystone, 2nd floor', 'tubero' ),
					__( '3 days on site', 'tubero' ),
					tubero_money( 5400 ) . ' ' . __( 'paid', 'tubero' ),
				),
				'before' => array(
					__( 'Cast-iron stack split along a seam', 'tubero' ),
					__( 'Galvanised supply, rusted at the elbows', 'tubero' ),
					__( 'Ceiling below stained and soft', 'tubero' ),
				),
				'after'  => array(
					__( 'New stack through the chase, wall opened from the back', 'tubero' ),
					__( 'Copper supply with new shut-offs', 'tubero' ),
					__( 'Ceiling below patched, ready to paint', 'tubero' ),
				),
			),
		)
	);
}

/**
 * Frequently asked questions.
 *
 * @return array<int,array{0:string,1:string}>
 */
function tubero_faqs() {
	return apply_filters(
		'tubero_faqs',
		array(
			array(
				__( 'Do you charge just to come out?', 'tubero' ),
				__( 'Not in a booked window. We quote a flat price on site; if you say no, you pay nothing. Same-day visits add $95 and nights, Sundays and holidays add $195, and we tell you that before anyone gets in the van.', 'tubero' ),
			),
			array(
				__( 'How does the two-hour window work?', 'tubero' ),
				__( 'You pick a window when you book. Your plumber texts when they leave the job before yours, with a name and a photo. If we miss the window, the call-out is free and we say sorry in person.', 'tubero' ),
			),
			array(
				__( 'How do I know if my water line is lead?', 'tubero' ),
				__( 'Find the pipe where it comes through the front wall, before the meter. Lead is dull grey, scratches to bright silver with a key, and a magnet won’t stick to it. If you’re not sure, our assessment gives you a written answer. The City of Chicago also offers free water-test kits through 311.', 'tubero' ),
			),
			array(
				__( 'Will the city help pay to replace a lead line?', 'tubero' ),
				__( 'Chicago runs lead-line replacement programmes for some homeowners, and the rules change. Check your eligibility before you book us; if waiting for a programme makes more sense for you, we’ll say so.', 'tubero' ),
			),
			array(
				__( 'Will a backflow valve stop my basement flooding?', 'tubero' ),
				__( 'It stops sewage and storm water coming back up through your drains, which is how most Chicago basements flood. It does nothing for water seeping through the walls; that needs drain tile and a sump. We look at both and tell you which one you have.', 'tubero' ),
			),
			array(
				__( 'Are your plumbers licensed?', 'tubero' ),
				__( 'Every plumber holds an Illinois plumbing licence, and the number is printed on every quote and invoice. We carry liability insurance and pull the permits the job needs. (Tubero is a fictional company: the licence number on this page is a sample.)', 'tubero' ),
			),
			array(
				__( 'What’s guaranteed?', 'tubero' ),
				__( 'Two years on our labour for every repair, plus the manufacturer’s warranty on parts, written on the invoice. If something we fixed fails, we come back for free.', 'tubero' ),
			),
		)
	);
}

/**
 * Sheet numbers of the homepage sections, continuing the story's P–00…P–05.
 *
 * @return array<string,int>
 */
function tubero_sheets() {
	return array(
		'services'  => 6,
		'emergency' => 7,
		'why'       => 8,
		'work'      => 9,
		'about'     => 10,
		'reviews'   => 11,
		'prices'    => 12,
		'faq'       => 13,
		'book'      => 14,
	);
}

/**
 * Primary navigation fallback (used when no menu is assigned).
 *
 * @return array<string,string> anchor => label
 */
function tubero_nav_items() {
	return apply_filters(
		'tubero_nav_items',
		array(
			'services' => __( 'Services', 'tubero' ),
			'work'     => __( 'Projects', 'tubero' ),
			'reviews'  => __( 'Reviews', 'tubero' ),
			'prices'   => __( 'Prices', 'tubero' ),
			'faq'      => __( 'FAQ', 'tubero' ),
			'book'     => __( 'Contact', 'tubero' ),
		)
	);
}
