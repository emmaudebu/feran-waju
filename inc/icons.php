<?php
/**
 * Inline line icons (24×24, stroke = currentColor).
 *
 * @package feran-waju
 */

defined( 'ABSPATH' ) || exit;

function fw_icon( $name, $class = 'icon' ) {
	$paths = array(
		'residential'   => '<path d="M2 21h20"/><path d="M3.5 21V10.5L8 7l4.5 3.5V21"/><path d="M12.5 21V8.5L16.5 5l4 3.5V21"/><path d="M6.5 21v-4h3v4"/><path d="M6 13h4"/><path d="M15 12h3M15 15.5h3"/>',
		'redevelopment' => '<path d="M2.5 11.5 11 4.5l8.5 7"/><path d="M4.5 10v10h7"/><path d="M17.5 10v1.5"/><path d="M14 17.5a3.5 3.5 0 0 1 6.2-2.2"/><path d="M20.5 13v2.5H18"/><path d="M21 17.5a3.5 3.5 0 0 1-6.2 2.2"/><path d="M14.5 22v-2.5H17"/>',
		'land'          => '<path d="M2 21l4-8h12l4 8z"/><path d="M7 17h10" stroke-dasharray="1.5 1.5"/><path d="M12 11.5s-4-3.6-4-6.7a4 4 0 0 1 8 0c0 3.1-4 6.7-4 6.7z"/><circle cx="12" cy="4.8" r="1.3"/>',
		'investments'   => '<path d="M3 21h18"/><path d="M5.5 21v-4M10 21v-7M14.5 21v-5M19 21v-10"/><path d="M4 12.5 9 7.5l3.5 3L20 3"/><path d="M16 3h4v4"/>',
		'repairs'       => '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>',
		'teardown'      => '<path d="M3 11l9-7 9 7"/><path d="M5 9.5V20h14V9.5"/><path d="m9.5 12.5 5 5M14.5 12.5l-5 5"/>',
		'home'          => '<path d="M3 11l9-7 9 7"/><path d="M5 9.5V20h14V9.5"/><path d="M10 20v-5h4v5"/>',
		'builder'       => '<path d="M3 17.5h18v2H3z"/><path d="M5 17.5a7 7 0 0 1 14 0"/><path d="M10 11V6.5h4V11"/>',
		'key'           => '<circle cx="8" cy="15" r="4.5"/><path d="M11.2 11.8 20 3"/><path d="m16 7 3 3M18 5l2 2"/>',
		'handshake'     => '<path d="M2 12.5 6 8.5l3 1.5 3-2 4 .5 6 4"/><path d="m22 12.5-4.5 4.5"/><path d="M2 12.5 8.5 19a1.5 1.5 0 0 0 2.1 0"/><path d="m9 15.5 2.5 2.5a1.5 1.5 0 0 0 2.1 0M11.5 13.5l3 3a1.5 1.5 0 0 0 2.1 0l.9-.9-5-4.6"/>',
		'mail'          => '<rect x="2.5" y="5" width="19" height="14" rx="1"/><path d="m3 6 9 7 9-7"/>',
		'pin'           => '<path d="M12 21.5s-7-6-7-11.5a7 7 0 0 1 14 0c0 5.5-7 11.5-7 11.5z"/><circle cx="12" cy="10" r="2.5"/>',
		'phone'         => '<path d="M21.5 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 1.6 4.2 2 2 0 0 1 3.6 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L7.6 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.8 2z"/>',
		'clock'         => '<circle cx="12" cy="12" r="9.5"/><path d="M12 6.5V12l3.5 2"/>',
		'check'         => '<circle cx="12" cy="12" r="10"/><path d="m7.5 12.5 3 3 6-6.5"/>',
		'document'      => '<path d="M14 2.5H6a1.5 1.5 0 0 0-1.5 1.5v16A1.5 1.5 0 0 0 6 21.5h12a1.5 1.5 0 0 0 1.5-1.5V8z"/><path d="M14 2.5V8h5.5M8 13h8M8 17h5"/>',
		'download'      => '<path d="M12 3v12"/><path d="m7 10.5 5 5 5-5"/><path d="M4 17.5V20a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-2.5"/>',
		'search'        => '<circle cx="10.5" cy="10.5" r="6.5"/><path d="m20 20-4.8-4.8"/>',
		'conversation'  => '<path d="M21 11.5a8.4 8.4 0 0 1-9 8.4 8.9 8.9 0 0 1-3.8-.8L3 21l1.9-4.9A8.4 8.4 0 0 1 3 11.5 8.6 8.6 0 0 1 12 3a8.6 8.6 0 0 1 9 8.5z"/>',
		'shield'        => '<path d="M12 2.5 4.5 5.5v6c0 4.6 3.2 8.4 7.5 10 4.3-1.6 7.5-5.4 7.5-10v-6z"/><path d="m8.5 12 2.5 2.5 4.5-5"/>',
		'clipboard'     => '<rect x="5" y="4" width="14" height="17.5" rx="1"/><path d="M9 4V2.5h6V4"/><path d="m8.5 13 2.5 2.5 4.5-5"/>',
		'facility'      => '<path d="M3 21h18"/><path d="M5 21V4.5h10V21"/><path d="M15 9h4v12"/><path d="M8 8h1.5M10.5 8H12M8 11.5h1.5M10.5 11.5H12M8 15h1.5M10.5 15H12"/><path d="M9 21v-3h2v3"/>',
		'janitorial'    => '<path d="M19.5 2.5 12 10"/><path d="m9.5 9.5 5 5"/><path d="M9.5 9.5c-2.5 0-5 1.5-6 4.5l-1 3 4 4 3-1c3-1 4.5-3.5 4.5-6"/><path d="m6 15 2.5 2.5"/>',
		'civic'         => '<path d="M3 21h18"/><path d="M5 21v-8.5M9.5 21v-8.5M14.5 21v-8.5M19 21v-8.5"/><path d="M3.5 12.5h17"/><path d="M4 12.5 12 7l8 5.5"/><path d="M12 7V2.5h3.5"/>',
		'badge'         => '<circle cx="12" cy="9" r="6"/><path d="m8.5 13.8-1.5 7.7 5-2.5 5 2.5-1.5-7.7"/><path d="m9.5 9 1.8 1.8 3.2-3.3"/>',
		'id'            => '<rect x="2.5" y="5" width="19" height="14" rx="1"/><circle cx="8.5" cy="11" r="2"/><path d="M5.5 16c.5-1.6 1.6-2.5 3-2.5s2.5.9 3 2.5"/><path d="M14 10h4.5M14 13.5h3"/>',
		'hardhat'       => '<path d="M2.5 18h19"/><path d="M4.5 18v-2a7.5 7.5 0 0 1 15 0v2"/><path d="M10 8.7V5.5h4v3.2"/><path d="M8 11.5v2.5M16 11.5v2.5"/>',
		'linkedin'      => '<path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-4 0v7h-4v-7a6 6 0 0 1 6-6z"/><path d="M2 9h4v12H2z"/><circle cx="4" cy="4" r="2"/>',
		'instagram'     => '<rect x="2.5" y="2.5" width="19" height="19" rx="5"/><circle cx="12" cy="12" r="4.2"/><circle cx="17.5" cy="6.5" r=".6"/>',
		'facebook'      => '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>',
	);

	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}

	return sprintf(
		'<svg class="%1$s icon--%2$s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%3$s</svg>',
		esc_attr( $class ),
		esc_attr( $name ),
		$paths[ $name ]
	);
}
