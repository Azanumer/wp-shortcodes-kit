<?php
/**
 * Plugin Name:       WP Shortcodes Kit
 * Plugin URI:        https://github.com/Azanumer/wp-shortcodes-kit
 * Description:       A small, dependency-free set of genuinely useful shortcodes — buttons, callout notes, columns, accordions, countdowns, highlights and date helpers. No settings page, no bloat, minimal scoped CSS.
 * Version:           1.0.0
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            Azanumer
 * Author URI:        https://github.com/Azanumer
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       wp-shortcodes-kit
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'WSK_VERSION', '1.0.0' );

/**
 * Print the kit's scoped CSS once, the first time any styled shortcode renders.
 */
function wsk_maybe_print_css() {
    static $printed = false;
    if ( $printed ) {
        return;
    }
    $printed = true;
    ?>
    <style>
    .wsk-btn{display:inline-block;padding:.55em 1.2em;border-radius:4px;background:#2271b1;color:#fff !important;text-decoration:none;font-weight:600;line-height:1.4}
    .wsk-btn:hover{background:#135e96}
    .wsk-btn-secondary{background:#50575e}
    .wsk-btn-secondary:hover{background:#3c434a}
    .wsk-btn-outline{background:transparent;color:#2271b1 !important;box-shadow:inset 0 0 0 2px #2271b1}
    .wsk-btn-outline:hover{background:#2271b1;color:#fff !important}
    .wsk-note{border-left:4px solid #2271b1;background:#f6f7f7;padding:.8em 1em;margin:1em 0}
    .wsk-note-warning{border-left-color:#d63638;background:#fcf0f1}
    .wsk-note-success{border-left-color:#00a32a;background:#edfaef}
    .wsk-note-title{font-weight:700;display:block;margin-bottom:.25em}
    .wsk-highlight{background:#fff8c5;padding:0 .2em;border-radius:2px}
    .wsk-columns{display:flex;flex-wrap:wrap;gap:1.5em;margin:1em 0}
    .wsk-columns>*{flex:1 1 0;min-width:200px}
    .wsk-accordion{border:1px solid #dcdcde;border-radius:4px;margin:1em 0}
    .wsk-accordion>summary{cursor:pointer;padding:.7em 1em;font-weight:600;list-style:none}
    .wsk-accordion>summary::-webkit-details-marker{display:none}
    .wsk-accordion>summary::before{content:"\25B8  "}
    .wsk-accordion[open ]>summary::before{content:"\25BE  "}
    .wsk-accordion>div{padding:0 1em 1em}
    .wsk-countdown{font-variant-numeric:tabular-nums;font-weight:700}
    </style>
    <?php
}

/**
 * [year] — the current year, e.g. for copyright footers.
 *
 * @return string
 */
function wsk_shortcode_year() {
    return esc_html( date_i18n( 'Y' ) );
}
add_shortcode( 'year', 'wsk_shortcode_year' );

/**
 * [current_date format="F j, Y"] — today's date in any PHP date format.
 *
 * @param array $atts Shortcode attributes.
 * @return string
 */
function wsk_shortcode_current_date( $atts ) {
    $atts = shortcode_atts( array(
        'format' => get_option( 'date_format', 'F j, Y' ),
    ), $atts, 'current_date' );
    return esc_html( date_i18n( $atts['format'] ) );
}
add_shortcode( 'current_date', 'wsk_shortcode_current_date' );

/**
 * [site_name] — the site title from Settings → General.
 *
 * @return string
 */
function wsk_shortcode_site_name() {
    return esc_html( get_bloginfo( 'name' ) );
}
add_shortcode( 'site_name', 'wsk_shortcode_site_name' );

/**
 * [button url="..." text="..." style="primary|secondary|outline" target="_blank"]
 *
 * @param array $atts Shortcode attributes.
 * @return string
 */
function wsk_shortcode_button( $atts ) {
    $atts = shortcode_atts( array(
        'url'    => '#',
        'text'   => __( 'Click here', 'wp-shortcodes-kit' ),
        'style'  => 'primary',
        'target' => '',
    ), $atts, 'button' );

    $style = in_array( $atts['style'], array( 'primary', 'secondary', 'outline' ), true ) ? $atts['style'] : 'primary';
    $class = 'wsk-btn' . ( 'primary' !== $style ? ' wsk-btn-' . $style : '' );

    $target = '';
    if ( '_blank' === $atts['target'] ) {
        $target = ' target="_blank" rel="noopener noreferrer"';
    }

    wsk_maybe_print_css();
    return sprintf(
        '<a class="%s" href="%s"%s>%s</a>',
        esc_attr( $class ),
        esc_url( $atts['url'] ),
        $target,
        esc_html( $atts['text'] )
    );
}
add_shortcode( 'button', 'wsk_shortcode_button' );

/**
 * [note type="info|warning|success" title="..."]...[/note] — a callout box.
 *
 * @param array  $atts    Shortcode attributes.
 * @param string $content Enclosed content.
 * @return string
 */
function wsk_shortcode_note( $atts, $content = '' ) {
    $atts = shortcode_atts( array(
        'type'  => 'info',
        'title' => '',
    ), $atts, 'note' );

    $type  = in_array( $atts['type'], array( 'info', 'warning', 'success' ), true ) ? $atts['type'] : 'info';
    $title = '' !== $atts['title'] ? '<span class="wsk-note-title">' . esc_html( $atts['title'] ) . '</span>' : '';

    wsk_maybe_print_css();
    return '<div class="wsk-note wsk-note-' . esc_attr( $type ) . '">' . $title . do_shortcode( wp_kses_post( $content ) ) . '</div>';
}
add_shortcode( 'note', 'wsk_shortcode_note' );

/**
 * [highlight]...[/highlight] — yellow marker highlight.
 *
 * @param array  $atts    Shortcode attributes (unused).
 * @param string $content Enclosed content.
 * @return string
 */
function wsk_shortcode_highlight( $atts, $content = '' ) {
    wsk_maybe_print_css();
    return '<mark class="wsk-highlight">' . do_shortcode( wp_kses_post( $content ) ) . '</mark>';
}
add_shortcode( 'highlight', 'wsk_shortcode_highlight' );

/**
 * [columns] [column]...[/column] [column]...[/column] [/columns] — equal-width flex columns.
 *
 * @param array  $atts    Shortcode attributes (unused).
 * @param string $content Enclosed content.
 * @return string
 */
function wsk_shortcode_columns( $atts, $content = '' ) {
    wsk_maybe_print_css();
    return '<div class="wsk-columns">' . do_shortcode( $content ) . '</div>';
}
add_shortcode( 'columns', 'wsk_shortcode_columns' );

/**
 * [column]...[/column] — one column inside [columns].
 *
 * @param array  $atts    Shortcode attributes (unused).
 * @param string $content Enclosed content.
 * @return string
 */
function wsk_shortcode_column( $atts, $content = '' ) {
    return '<div>' . do_shortcode( wp_kses_post( $content ) ) . '</div>';
}
add_shortcode( 'column', 'wsk_shortcode_column' );

/**
 * [accordion title="..."]...[/accordion] — a <details> disclosure block, no JS needed.
 *
 * @param array  $atts    Shortcode attributes.
 * @param string $content Enclosed content.
 * @return string
 */
function wsk_shortcode_accordion( $atts, $content = '' ) {
    $atts = shortcode_atts( array(
        'title' => __( 'Show more', 'wp-shortcodes-kit' ),
        'open'  => '',
    ), $atts, 'accordion' );

    wsk_maybe_print_css();
    return sprintf(
        '<details class="wsk-accordion"%s><summary>%s</summary><div>%s</div></details>',
        ! empty( $atts['open'] ) ? ' open' : '',
        esc_html( $atts['title'] ),
        do_shortcode( wp_kses_post( $content ) )
    );
}
add_shortcode( 'accordion', 'wsk_shortcode_accordion' );

/**
 * [countdown date="2027-01-01 00:00" label="..."] — live countdown, one tiny inline script.
 *
 * @param array $atts Shortcode attributes.
 * @return string
 */
function wsk_shortcode_countdown( $atts ) {
    $atts = shortcode_atts( array(
        'date'  => '',
        'label' => '',
    ), $atts, 'countdown' );

    $timestamp = strtotime( $atts['date'] );
    if ( false === $timestamp ) {
        return '';
    }

    static $script_printed = false;
    $script = '';
    if ( ! $script_printed ) {
        $script_printed = true;
        $script = "<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.wsk-countdown[data-target]').forEach(function (el) {
        var target = parseInt(el.getAttribute('data-target'), 10) * 1000;
        var tick = function () {
            var diff = Math.max(0, target - Date.now());
            var d = Math.floor(diff / 86400000);
            var h = Math.floor(diff / 3600000) % 24;
            var m = Math.floor(diff / 60000) % 60;
            var s = Math.floor(diff / 1000) % 60;
            el.textContent = d + 'd ' + ('0' + h).slice(-2) + 'h ' + ('0' + m).slice(-2) + 'm ' + ('0' + s).slice(-2) + 's';
            if (diff > 0) { setTimeout(tick, 1000); }
        };
        tick();
    });
});
</script>";
    }

    $label = '' !== $atts['label'] ? esc_html( $atts['label'] ) . ' ' : '';
    return $label . '<span class="wsk-countdown" data-target="' . (int) $timestamp . '"></span>' . $script;
}
add_shortcode( 'countdown', 'wsk_shortcode_countdown' );
