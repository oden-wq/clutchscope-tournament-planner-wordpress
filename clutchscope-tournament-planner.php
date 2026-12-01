<?php
/**
 * Plugin Name: ClutchScope Tournament Planner
 * Plugin URI: https://github.com/oden-wq/clutchscope-tournament-planner-wordpress
 * Description: Generate round-robin pairings for 2–32 teams, with byes and an optional reversed second leg.
 * Version: 1.0.2
 * Requires at least: 6.5
 * Requires PHP: 7.4
 * Author: WebFinance
 * Author URI: https://clutchscope.com/
 * License: MIT
 * License URI: https://opensource.org/license/mit/
 * Text Domain: clutchscope-tournament-planner
 *
 * @package clutchscope_tournament_planner
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Register the local widget assets. */
function clutchscope_tournament_planner_register_assets() {
	wp_register_style( 'clutchscope-tournament-planner', plugins_url( 'assets/widget.css', __FILE__ ), array(), '1.0.2' );
	wp_register_script( 'clutchscope-tournament-planner', plugins_url( 'assets/widget.js', __FILE__ ), array(), '1.0.2', true );
}
add_action( 'wp_enqueue_scripts', 'clutchscope_tournament_planner_register_assets' );

/**
 * Render an independent local-only calculator.
 *
 * @param array $atts Shortcode attributes.
 * @return string Widget HTML.
 */
function clutchscope_tournament_planner_render( $atts = array() ) {
	$atts = shortcode_atts( array( 'show_link' => 'no' ), $atts, 'clutchscope_tournament_planner' );
	clutchscope_tournament_planner_register_assets();
	wp_enqueue_style( 'clutchscope-tournament-planner' );
	wp_enqueue_script( 'clutchscope-tournament-planner' );
	$messages = array(
		'invalid' => __( 'Enter 2–32 different team names, one per line, with at most 80 characters each. Names must be unique regardless of case.', 'clutchscope-tournament-planner' ),
		'round' => __( 'Round', 'clutchscope-tournament-planner' ),
		'bye' => __( 'bye', 'clutchscope-tournament-planner' ),
		'versus' => __( 'vs', 'clutchscope-tournament-planner' ),
		'ready' => __( 'Result ready.', 'clutchscope-tournament-planner' ),
		'empty' => __( 'Enter your values, then select Calculate.', 'clutchscope-tournament-planner' ),
		'calculate' => __( 'Calculate', 'clutchscope-tournament-planner' ),
		'download' => __( 'Download result', 'clutchscope-tournament-planner' ),
		'noscript' => __( 'JavaScript is needed for this local calculator. No inputs are sent to a server.', 'clutchscope-tournament-planner' ),
	);
	ob_start();
	?>
<section class="wfp-tool wp-exclude-emoji clutchscope_tournament_planner-tool" aria-label="<?php echo esc_attr__( 'ClutchScope Tournament Planner', 'clutchscope-tournament-planner' ); ?>" data-messages="<?php echo esc_attr( wp_json_encode( $messages ) ); ?>">
<h3><?php esc_html_e( 'ClutchScope Tournament Planner', 'clutchscope-tournament-planner' ); ?></h3>
<p><?php esc_html_e( 'Pairings only: no venues, start times, rankings or balanced home/away runs. A and B identify pairings rather than home and away. Use 2–32 unique team names.', 'clutchscope-tournament-planner' ); ?></p>
<form>
<label class="wfp-wide"><span><?php esc_html_e( 'Team names — one per line', 'clutchscope-tournament-planner' ); ?></span><textarea data-field="teams" maxlength="3200" rows="6">North Squad
South Squad
East Squad
West Squad</textarea></label>
<label class="wfp-wide wfp-check"><input type="checkbox" data-field="double"><span><?php esc_html_e( 'Add a reversed second leg', 'clutchscope-tournament-planner' ); ?></span></label>
<div class="wfp-wide wfp-actions"><button type="submit"><?php esc_html_e( 'Calculate', 'clutchscope-tournament-planner' ); ?></button><button type="button" data-action="download" disabled><?php esc_html_e( 'Download result', 'clutchscope-tournament-planner' ); ?></button></div>
</form>
<p class="wfp-error wp-exclude-emoji" role="alert" data-error></p>
<div class="wfp-result"><p class="wp-exclude-emoji" role="status" aria-live="polite" data-status><?php esc_html_e( 'Enter your values, then select Calculate.', 'clutchscope-tournament-planner' ); ?></p><textarea class="wp-exclude-emoji" data-result readonly aria-label="<?php echo esc_attr__( 'Calculated result', 'clutchscope-tournament-planner' ); ?>" hidden></textarea></div>
<noscript><p><?php esc_html_e( 'JavaScript is needed for this local calculator. No inputs are sent to a server.', 'clutchscope-tournament-planner' ); ?></p></noscript>
<?php if ( in_array( strtolower( $atts['show_link'] ), array( 'yes', 'true', '1' ), true ) ) : ?>
<p><a href="https://clutchscope.com/"><?php esc_html_e( 'ClutchScope — esports news and tournament coverage', 'clutchscope-tournament-planner' ); ?></a></p>
<?php endif; ?>
</section>
	<?php
	return ob_get_clean();
}
add_shortcode( 'clutchscope_tournament_planner', 'clutchscope_tournament_planner_render' );
