<?php
/**
 * The section drawing: a Chicago two-flat cut open from the street to the stack.
 *
 * Drawn in one coordinate space (1 ft ≈ 23 units, grade at y = 898). The
 * markup shows the finished drawing (copper line in, hot water on, van at the
 * curb) so it reads without JS; story.js rewinds it to the opening state and
 * plays it back along the scroll. Ink lines use non-scaling strokes so line
 * weight stays constant while the camera zooms; pipes scale like real pipe.
 *
 * @package Tubero
 */

defined( 'ABSPATH' ) || exit;

/*
 * Pipe paths (drawing units).
 */
$tubero_p = array(
	'svc'      => 'M86 1160H560C590 1160 600 1150 600 1120V975C600 965 606 960 616 960H692',
	'lead'     => 'M86 1172H548C580 1172 588 1162 588 1132V986C588 976 594 972 604 972H620',
	'cold'     => 'M722 960H756V845H1150V526H1304V488',
	'cold_k'   => 'M1150 784H1318V742',
	'cold_h'   => 'M1052 845V876',
	'hot_a'    => 'M1088 876V858H1166',
	'hot_b'    => 'M1166 858V534H1316V488',
	'hot_k'    => 'M1166 792H1332V742',
	'stack'    => 'M1192 1028V244',
	'bdrain'   => 'M1192 1028H640C586 1028 548 1048 512 1076L232 1270',
	'backup'   => 'M232 1270L512 1076C548 1048 586 1028 640 1028H728',
	'wc'       => 'M1228 540V552Q1228 558 1220 558H1196',
	'kdrain'   => 'M1325 762V790H1196',
	'fdrain'   => 'M960 1002V1028',
	'trap'     => 'M1294 488V508A8 8 0 0 1 1278 508V500H1196',
	'sump'     => 'M1360 1076V866H1470V896',
);

/**
 * Print a supply pipe: graphite ghost, ink casing, coloured water and a flow overlay.
 *
 * @param string $d     Path data.
 * @param string $kind  cold|hot.
 * @param string $group Draw group class used by the timeline.
 * @param bool   $flow  Whether to add a flow overlay.
 */
$tubero_pipe = static function ( $d, $kind, $group, $flow = true ) {
	printf( '<path class="pipe-ghost" d="%s"/>', esc_attr( $d ) );
	printf( '<path class="p-o %2$s" d="%1$s" pathLength="100"/>', esc_attr( $d ), esc_attr( $group ) );
	printf( '<path class="p-%2$s %3$s" d="%1$s" pathLength="100"/>', esc_attr( $d ), esc_attr( $kind ), esc_attr( $group ) );
	if ( $flow ) {
		printf( '<path class="flow flow--%2$s" d="%1$s"/>', esc_attr( $d ), esc_attr( $kind ) );
	}
};

/**
 * Print a cast-iron drain: ink casing with a paper bore.
 *
 * @param string $d Path data.
 */
$tubero_ci = static function ( $d ) {
	printf( '<path class="p-ci" d="%1$s"/><path class="p-ci-i" d="%1$s"/>', esc_attr( $d ) );
};

/**
 * Print an architect's scale figure standing at x with feet on y.
 *
 * @param float  $x    Centre line.
 * @param float  $f    Feet.
 * @param string $kind plain|plumber.
 * @param string $id   Optional id.
 */
$tubero_figure = static function ( $x, $f, $kind = 'plain', $id = '' ) {
	$tone = 'plumber' === $kind ? 'fig--ink' : 'fig--soft';
	$out  = '<g class="fig ' . $tone . '"' . ( $id ? ' id="' . esc_attr( $id ) . '" transform="translate(0 0)"' : '' ) . '>';
	/* Solid silhouette, the way architects draw scale figures: legs, arms, torso, head. */
	$out .= sprintf( '<path class="fig-leg" d="M%1$s %2$sL%3$s %4$sM%5$s %2$sL%6$s %4$s"/>', $x - 5.5, $f - 58, $x - 6.5, $f - 3, $x + 5.5, $x + 6.5 );
	$out .= sprintf( '<path class="fig-arm" d="M%1$s %2$sQ%3$s %4$s %5$s %6$sM%7$s %2$sQ%8$s %4$s %9$s %6$s"/>', $x - 11, $f - 100, $x - 16, $f - 82, $x - 15, $f - 62, $x + 11, $x + 16, $x + 15 );
	$out .= sprintf( '<path d="M%1$s %2$sQ%3$s %4$s %5$s %2$sL%6$s %7$sL%8$s %9$sH%10$sL%11$s %7$sZ"/>', $x - 13, $f - 101, $x, $f - 108, $x + 13, $x + 10, $f - 68, $x + 12, $f - 55, $x - 12, $x - 10 );
	$out .= sprintf( '<rect x="%1$s" y="%2$s" width="6" height="9"/><circle cx="%3$s" cy="%4$s" r="8.5"/>', $x - 3, $f - 111, $x, $f - 118 );
	if ( 'plumber' === $kind ) {
		$out .= sprintf( '<path d="M%1$s %2$sQ%3$s %4$s %5$s %4$sQ%6$s %4$s %7$s %2$sZ"/><path class="fig-brim" d="M%5$s %2$sH%8$s"/>', $x - 9, $f - 120, $x - 8, $f - 130, $x, $x + 8, $x + 9, $x + 16 );
		$out .= sprintf( '<path class="fig-bag" d="M%1$s %2$sh24v15h-24z"/><path class="fig-strap" d="M%3$s %2$sq8 -10 16 0"/>', $x + 12, $f - 63, $x + 16 );
	} else {
		$out .= sprintf( '<rect x="%1$s" y="%2$s" width="7" height="9" rx="1"/>', $x + 13, $f - 70 );
	}
	$out .= '</g>';
	echo $out; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- numeric markup built above.
};

/**
 * Print a bare winter tree (parkway elm): a tapered trunk and a branching crown,
 * grown deterministically so it is the same on every render.
 *
 * @param float $x Trunk centre at the ground.
 * @param float $g Ground line.
 */
$tubero_tree = static function ( $x, $g ) {
	$main = '';
	$twig = '';
	$grow = null;
	$grow = static function ( $bx, $by, $a, $len, $depth, $seed ) use ( &$grow, &$main, &$twig ) {
		$ex  = $bx + cos( $a ) * $len;
		$ey  = $by + sin( $a ) * $len;
		$seg = sprintf( 'M%.1f %.1fL%.1f %.1f', $bx, $by, $ex, $ey );
		if ( $depth >= 4 ) {
			$main .= $seg;
		} else {
			$twig .= $seg;
		}
		if ( 0 === $depth ) {
			return;
		}
		$j      = fmod( abs( sin( $seed * 12.9898 ) * 43758.5453 ), 1 );
		$spread = 0.26 + $j * 0.2;
		$up     = -M_PI / 2;
		$left   = $a - $spread;
		$right  = $a + $spread * 0.85;
		$grow( $ex, $ey, $left + ( $up - $left ) * 0.12, $len * ( 0.7 + $j * 0.1 ), $depth - 1, $seed * 1.7 + 1 );
		$grow( $ex, $ey, $right + ( $up - $right ) * 0.12, $len * ( 0.78 - $j * 0.08 ), $depth - 1, $seed * 2.3 + 2 );
	};
	$top = $g - 168;
	$grow( $x + 2, $top, -M_PI / 2 - 0.05, 52, 6, 1.37 );
	printf(
		'<path class="pf k" d="M%1$.1f %2$.1fC%3$.1f %4$.1f %5$.1f %6$.1f %7$.1f %8$.1fH%9$.1fC%10$.1f %6$.1f %11$.1f %4$.1f %12$.1f %2$.1fZ"/>',
		$x - 6, $g, $x - 4, $g - 60, $x - 2, $g - 120, $x - 1, $top, $x + 5, $x + 4, $x + 6, $x + 7
	);
	printf( '<path class="tree-main" d="%s"/><path class="tree-twig" d="%s"/>', esc_attr( $main ), esc_attr( $twig ) );
};
?>
<svg class="tb-draw" id="tb-draw" viewBox="-250 190 1900 1180" preserveAspectRatio="xMidYMid meet" role="img" aria-labelledby="tb-draw-title tb-draw-desc" focusable="false">
	<title id="tb-draw-title"><?php esc_html_e( 'Illustration: section drawing of a Chicago two-flat', 'tubero' ); ?></title>
	<desc id="tb-draw-desc"><?php esc_html_e( 'A brick two-flat cut open from the street to the roof: the water main and service line under the parkway, the basement with its drains, backflow valve, sump pump and water heater, the kitchen and bathroom above, and the Tubero van at the curb with a plumber at the gate. Illustration of a fictional business.', 'tubero' ); ?></desc>

	<defs>
		<pattern id="tb-h-earth" width="14" height="14" patternUnits="userSpaceOnUse" patternTransform="rotate(45)"><path d="M0 0V14" stroke="#5C5F62" stroke-width=".8" opacity=".4"/></pattern>
		<pattern id="tb-h-conc" width="24" height="24" patternUnits="userSpaceOnUse"><rect width="24" height="24" fill="#E4DDCF"/><circle cx="4" cy="6" r="1" fill="#5C5F62"/><circle cx="15" cy="17" r=".8" fill="#5C5F62"/><circle cx="19" cy="5" r=".6" fill="#5C5F62"/><path d="M7 19l2-3 2 3z" fill="none" stroke="#5C5F62" stroke-width=".5"/></pattern>
		<pattern id="tb-h-road" width="4" height="4" patternUnits="userSpaceOnUse" patternTransform="rotate(-45)"><rect width="4" height="4" fill="#D6CFC1"/><path d="M0 0V4" stroke="#17191C" stroke-width=".6" opacity=".5"/></pattern>
		<clipPath id="tb-clip-sewer"><circle cx="180" cy="1290" r="51"/></clipPath>
		<clipPath id="tb-clip-sump"><rect x="1331" y="1000" width="58" height="111"/></clipPath>
		<clipPath id="tb-clip-rain"><path clip-rule="evenodd" d="M-700 0H2100V892H-700ZM590 200H1450V900H590Z"/></clipPath>
	</defs>

	<g class="tb-world">

		<!-- Sky: darkens for the storm -->
		<rect id="tb-sky" class="sky" x="-900" y="-200" width="3200" height="1096"/>

		<!-- The city beyond -->
		<g class="tb-skyline">
			<path class="gl" d="M-520 898V742H-470V700H-436V742H-404V668H-376V690H-346V612H-310V690H-284V724H-240V560H-222V520H-208V470H-198V428H-190V470H-178V520H-166V560H-150V700H-104V650H-64V700H-24V760H36V690H86V760H136V800H186V898Z"/>
			<path class="gl" d="M-202 428V392M-186 428V400"/>
			<path class="gl" d="M1440 898V780H1500V720H1540V760H1600V690H1640V740H1700V800H1760V700H1800V898Z"/>
		</g>

		<!-- Ground -->
		<rect class="earth" x="-900" y="894" width="3200" height="1400"/>
		<rect class="road" x="-520" y="906" width="900" height="16"/>
		<rect class="conc" x="-520" y="922" width="900" height="22"/>
		<path class="g" d="M-520 922H380M-520 944H380"/>
		<rect class="conc k" x="380" y="893" width="12" height="40"/>
		<rect class="conc k" x="436" y="894" width="48" height="12"/>
		<path class="g" d="M398 898l3-7 2 7M414 898l2-6 3 6M500 898l2-6 2 6M1470 898l3-7 2 7M1520 898l2-6 3 6M1600 898l2-6 2 6"/>

		<!-- What is under the street: frost depth and the clay that Chicago sits on -->
		<path class="g dash" d="M-900 979H620M1440 979H2300"/>
		<text class="t" x="196" y="970">FROST LINE  −3′-6″</text>
		<path class="g" d="M-900 1222C-700 1210 -520 1236 -300 1220S80 1206 300 1226S700 1214 1000 1230S1500 1212 1800 1226S2100 1216 2300 1222"/>
		<text class="t" x="-30" y="1210">FILL + SAND</text>
		<text class="t" x="-30" y="1252">BLUE CLAY</text>

		<!-- Mains under the street -->
		<circle class="pf k2" cx="60" cy="1160" r="26"/>
		<circle class="water" cx="60" cy="1160" r="21"/>
		<circle class="gl" cx="180" cy="1290" r="64"/>
		<circle class="pf k2" cx="180" cy="1290" r="56"/>
		<g clip-path="url(#tb-clip-sewer)"><rect id="tb-sewer-water" class="water water--sewer" x="120" y="1318" width="120" height="80"/></g>

		<!-- Building: room fills -->
		<rect class="pf" x="644" y="822" width="772" height="178"/>
		<rect class="pf" x="644" y="562" width="772" height="238"/>
		<rect class="pf" x="644" y="306" width="772" height="234"/>
		<g id="tb-lit">
			<rect class="lit" x="644" y="306" width="484" height="234"/>
			<rect class="lit" x="1136" y="306" width="280" height="234"/>
			<rect class="lit" x="644" y="562" width="484" height="238"/>
			<rect class="lit" x="1136" y="562" width="280" height="238"/>
		</g>

		<!-- Building: section cut -->
		<rect class="cut k2" x="620" y="226" width="24" height="134"/>
		<rect class="cut k2" x="620" y="507" width="24" height="143"/>
		<rect class="cut k2" x="620" y="800" width="24" height="236"/>
		<path class="g" d="M627 360V500M637 360V500M627 650V800M637 650V800M620 650H644"/>
		<rect class="pf k" x="606" y="500" width="42" height="7"/>
		<rect class="pf k" x="596" y="212" width="54" height="10"/>
		<rect class="pf k" x="604" y="222" width="42" height="8"/>
		<path class="k" d="M612 230v9M628 230v9"/>
		<rect class="cut k2" x="1416" y="270" width="24" height="110"/>
		<rect class="cut k2" x="1416" y="440" width="24" height="200"/>
		<rect class="cut k2" x="1416" y="720" width="24" height="316"/>
		<rect class="pf k" x="1412" y="264" width="32" height="6"/>
		<path class="g" d="M1423 380V440M1433 380V440M1423 640V720M1433 640V720"/>
		<rect class="wood k" x="644" y="284" width="772" height="22"/>
		<path class="k2" d="M644 284H1416"/>
		<rect class="wood k" x="644" y="540" width="772" height="22"/>
		<rect class="wood k" x="644" y="800" width="772" height="22"/>
		<rect class="pf k" x="1128" y="306" width="8" height="74"/>
		<rect class="pf k" x="1128" y="562" width="8" height="78"/>
		<path class="k" d="M997 822V1000M1003 822V1000"/>
		<rect class="pf k" x="991" y="822" width="18" height="4"/>
		<rect class="conc k" x="644" y="1000" width="61" height="14"/>
		<rect class="conc k" x="785" y="1000" width="169" height="14"/>
		<rect class="conc k" x="966" y="1000" width="364" height="14"/>
		<rect class="conc k" x="1390" y="1000" width="26" height="14"/>
		<rect class="pf" x="705" y="1000" width="80" height="44"/>
		<path class="k" d="M705 1000V1044H785V1000"/>
		<path class="g dash" d="M705 1000H785"/>
		<rect class="pf" x="1330" y="1000" width="60" height="112"/>
		<path class="k" d="M1330 1000V1112H1390V1000"/>
		<path class="g dash" d="M1330 1000H1390"/>
		<rect class="conc k" x="604" y="1036" width="56" height="18"/>
		<rect class="conc k" x="1400" y="1036" width="56" height="18"/>
		<path class="k2" d="M-520 906H380V893H392V898H436V894H484V898H620M1440 898H1920"/>

		<!-- Stoop -->
		<path class="conc k" d="M620 800H600V816.7H580V833.3H560V850H540V866.7H520V883.3H500V898H620Z"/>
		<path class="k" d="M506 898V846M614 800V752M506 846L614 752"/>

		<!-- Drains: cast iron -->
		<?php
		$tubero_ci( $tubero_p['bdrain'] );
		$tubero_ci( $tubero_p['stack'] );
		$tubero_ci( $tubero_p['wc'] );
		$tubero_ci( $tubero_p['kdrain'] );
		$tubero_ci( $tubero_p['fdrain'] );
		?>
		<path class="p-ci" d="M1186 244H1198"/>
		<path id="tb-backup" class="p-backup tb-live-only" d="<?php echo esc_attr( $tubero_p['backup'] ); ?>" pathLength="100"/>
		<path class="k2" d="M948 1000H972"/>

		<!-- Backflow valve -->
		<rect class="pf k" x="728" y="1016" width="34" height="24" rx="3"/>
		<path id="tb-flap" class="k2" d="M745 1019V1037" transform="rotate(75 745 1019)"/>
		<circle class="pf k" cx="745" cy="1019" r="2"/>

		<!-- Old lead line and the new copper service -->
		<path class="p-lead-ghost" d="<?php echo esc_attr( $tubero_p['lead'] ); ?>"/>
		<path id="tb-lead" class="p-lead" d="<?php echo esc_attr( $tubero_p['lead'] ); ?>" opacity="0"/>
		<?php $tubero_pipe( $tubero_p['svc'], 'cold', 'tb-svc' ); ?>
		<rect class="pf k" x="424" y="896" width="8" height="256"/>
		<rect class="pf k" x="420" y="890" width="16" height="6"/>
		<path class="pf k" d="M418 1151L438 1169V1151L418 1169Z"/>

		<!-- Supply in the house -->
		<?php
		$tubero_pipe( $tubero_p['cold'], 'cold', 'tb-colddist' );
		$tubero_pipe( $tubero_p['cold_k'], 'cold', 'tb-colddist', false );
		$tubero_pipe( $tubero_p['cold_h'], 'cold', 'tb-colddist', false );
		$tubero_pipe( $tubero_p['hot_a'], 'hot', 'tb-hot-a' );
		$tubero_pipe( $tubero_p['hot_b'], 'hot', 'tb-hot-b' );
		$tubero_pipe( $tubero_p['hot_k'], 'hot', 'tb-hot-b', false );
		?>
		<path class="p-trap" d="<?php echo esc_attr( $tubero_p['trap'] ); ?>"/>
		<rect class="pf k" x="1273" y="497" width="10" height="7"/>

		<!-- Meter and main shut-off -->
		<rect class="pf k" x="692" y="947" width="30" height="26" rx="3"/>
		<circle class="k" cx="707" cy="960" r="7"/>
		<path class="pf k" d="M732 952L748 968V952L732 968Z"/>
		<path class="k" d="M740 952V944H749"/>

		<!-- Water heater -->
		<g class="tb-heater">
			<path class="k" d="M1066 866V822M1074 866V822"/>
			<rect class="pf k" x="1010" y="850" width="22" height="28" rx="9"/>
			<path class="k" d="M1032 862H1052"/>
			<rect class="pf k2" x="1040" y="876" width="60" height="120" rx="7"/>
			<rect class="cut" x="1044" y="884" width="5" height="90"/>
			<rect class="pfh" x="1072" y="884" width="22" height="90"/>
			<path class="k dash" d="M1080 878V966"/>
			<path class="g" d="M1058 878V968"/>
			<rect class="pf g" x="1048" y="920" width="16" height="12"/>
			<path class="pf k" d="M1058 876L1062 866H1078L1082 876"/>
			<path class="k" d="M1040 976H1100"/>
			<path id="tb-flame" class="flame" d="M1063 994C1060 988 1065 984 1066 978C1068 983 1070 984 1071 979C1074 984 1079 988 1077 994Z"/>
			<path class="k" d="M1046 996V1000M1094 996V1000"/>
			<rect class="pf k" x="1100" y="887" width="10" height="9"/>
			<path class="g" d="M1105 896V986H1111"/>
		</g>

		<!-- Sump pit, pump and drain tile -->
		<g clip-path="url(#tb-clip-sump)"><rect id="tb-sump-water" class="water" x="1331" y="1090" width="58" height="60"/></g>
		<path class="p-sump" d="<?php echo esc_attr( $tubero_p['sump'] ); ?>"/>
		<path class="flow flow--sump" d="<?php echo esc_attr( $tubero_p['sump'] ); ?>"/>
		<rect class="pf k" x="1348" y="1076" width="24" height="32" rx="3"/>
		<path class="k" d="M1372 1088H1380"/>
		<circle class="pf k" cx="1383" cy="1088" r="3"/>
		<path class="pf k" d="M1353 952L1367 968H1353L1367 952Z"/>
		<path class="g dash" d="M1465 1046H1390"/>
		<circle class="pf k" cx="1472" cy="1046" r="7"/>
		<path class="g" d="M1466 1046h12M1472 1040v12"/>

		<!-- Kitchen (first floor) -->
		<rect class="pf g" x="1236" y="734" width="176" height="66"/>
		<path class="g" d="M1294 738V796M1352 738V796M1236 792H1412"/>
		<rect class="pf k" x="1230" y="726" width="186" height="8"/>
		<path class="pf k" d="M1300 734V756Q1300 762 1306 762H1344Q1350 762 1350 756V734"/>
		<path class="k" d="M1338 726V700Q1338 692 1330 692H1318V700"/>
		<rect class="pf g" x="1240" y="600" width="172" height="56"/>
		<path class="g" d="M1326 604V652"/>
		<?php $tubero_figure( 1212, 800 ); ?>

		<!-- Front room (first floor) -->
		<rect class="pf g" x="780" y="640" width="90" height="60"/>
		<rect class="g" x="790" y="650" width="70" height="40"/>
		<rect class="pf g" x="742" y="738" width="166" height="26"/>
		<rect class="pf g" x="736" y="762" width="178" height="26"/>
		<rect class="pf g" x="730" y="748" width="14" height="44"/>
		<rect class="pf g" x="906" y="748" width="14" height="44"/>
		<path class="g" d="M742 788V800M908 788V800M950 672V800M940 800H960"/>
		<path class="pf g" d="M935 672H965L958 652H942Z"/>

		<!-- Bedroom (second floor) -->
		<rect class="pf g" x="690" y="470" width="10" height="70"/>
		<rect class="pf g" x="700" y="500" width="200" height="22"/>
		<rect class="pf g" x="700" y="522" width="200" height="10"/>
		<rect class="pf g" x="706" y="488" width="40" height="12" rx="5"/>
		<rect class="pf g" x="896" y="488" width="8" height="52"/>
		<rect class="pf g" x="1020" y="400" width="90" height="140"/>
		<path class="g" d="M1020 435H1110M1020 470H1110M1020 505H1110M1030 435V410M1038 435V414M1046 435V408M1060 470V446M1068 470V450M1034 505V480M1090 505V484M1098 505V478"/>
		<path class="g" d="M880 306V342"/>
		<path class="pf g" d="M866 356H894L888 342H872Z"/>

		<!-- Bathroom (second floor) -->
		<rect class="pf g" x="1236" y="466" width="18" height="40" rx="2"/>
		<path class="pf g" d="M1200 506H1254V512Q1252 528 1238 532V540H1222V532Q1204 526 1200 512Z"/>
		<rect class="g" x="1266" y="488" width="58" height="52"/>
		<rect class="pf k" x="1262" y="480" width="66" height="8"/>
		<path class="k" d="M1296 480V468Q1296 464 1290 464H1284"/>
		<rect class="pf g" x="1272" y="398" width="46" height="58"/>
		<path class="g" d="M1276 390H1314"/>
		<path class="pf g" d="M1330 492H1412V518Q1412 540 1390 540H1352Q1330 540 1330 518Z"/>
		<path class="k" d="M1326 492H1414"/>
		<path class="g" d="M1404 492V404H1390M1386 400L1394 408"/>
		<rect id="tb-vanity-door" class="pf g" x="1268" y="490" width="54" height="48" transform="matrix(0.08 0 0 1 1166.56 0)"/>
		<path id="tb-drip" class="drip" d="M1279 506q-3.5 5 0 7.5q3.5-2.5 0-7.5z"/>
		<path class="drip-pool" d="M1271 538H1289"/>
		<circle id="tb-ring" class="ring" cx="1279" cy="502" r="15" pathLength="100"/>

		<!-- Street furniture -->
		<?php $tubero_tree( 409, 896 ); ?>
		<path class="k2" d="M300 906V700Q300 690 310 690H324"/>
		<path class="lit k" d="M320 690H340L336 700H324Z"/>
		<rect class="pf k" x="294" y="880" width="12" height="26"/>
		<path class="k2" d="M488 898V852"/>
		<circle class="pf k" cx="488" cy="849" r="3.5"/>
		<path class="k" d="M1640 898V846M1640 860H1700M1640 884H1700M1700 898V846"/>

		<!-- The van -->
		<g id="tb-van" transform="translate(0 0)">
			<rect class="pf k" x="-180" y="772" width="220" height="6"/>
			<path class="g" d="M-160 772v6M-130 772v6M-100 772v6M-70 772v6M-40 772v6M-10 772v6M20 772v6"/>
			<path class="k" d="M-170 778V782M30 778V782"/>
			<path class="pf k2" d="M-200 790Q-200 782 -192 782H82V886H-200Z"/>
			<path class="pf k2" d="M82 800H128L160 838Q168 846 168 858V886H82Z"/>
			<path class="pfh k" d="M92 808H124L148 838H92Z"/>
			<path class="g" d="M40 790V884M-120 790V884M168 878H178"/>
			<text class="t-van" x="-178" y="834">TUBERO</text>
			<text class="t-van-s" x="-176" y="853">PLUMBING · CHICAGO</text>
			<text class="t-van-s" x="-176" y="870">(312) 555-0148</text>
			<g class="tb-wheel" transform="rotate(0 -140 888)"><circle class="pf k2" cx="-140" cy="888" r="18"/><circle class="k" cx="-140" cy="888" r="7"/><path class="k" d="M-140 873V903M-155 888H-125"/></g>
			<g class="tb-wheel" transform="rotate(0 118 888)"><circle class="pf k2" cx="118" cy="888" r="18"/><circle class="k" cx="118" cy="888" r="7"/><path class="k" d="M118 873V903M103 888H133"/></g>
		</g>
		<?php $tubero_figure( 462, 894, 'plumber', 'tb-dana' ); ?>

		<!-- Datum levels -->
		<g id="tb-datums" class="tb-datums">
			<?php
			$tubero_levels = array(
				284  => 'ROOF  +26′-8″',
				540  => '2ND FL  +15′-7″',
				800  => '1ST FL  +4′-3″',
				898  => 'GRADE  0′-0″',
				1000 => 'BSMT  −4′-5″',
			);
			foreach ( $tubero_levels as $tubero_y => $tubero_label ) {
				printf(
					'<path class="g dash" d="M1452 %1$dH1612"/><path class="pf k" d="M1612 %1$dL1622 %2$dH1602Z"/><text class="t" x="1474" y="%3$d">%4$s</text>',
					(int) $tubero_y,
					(int) $tubero_y - 12,
					(int) $tubero_y - 8,
					esc_html( $tubero_label )
				);
			}
			?>
		</g>

		<!-- Storm (story only) -->
		<g id="tb-rain" class="tb-rain tb-live-only" clip-path="url(#tb-clip-rain)">
			<?php
			for ( $tubero_r = 0; $tubero_r < 72; $tubero_r++ ) {
				$tubero_rx = -240 + ( $tubero_r * 137 ) % 1880;
				$tubero_ry = 220 + ( $tubero_r * 263 ) % 640;
				printf( '<path d="M%1$d %2$dl-6 24" style="animation-delay:-%3$.2fs"/>', (int) $tubero_rx, (int) $tubero_ry, ( $tubero_r % 9 ) * 0.07 );
			}
			?>
		</g>
	</g>
</svg>
