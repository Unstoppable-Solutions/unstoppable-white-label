<?php
/**
 * Label Cleanup.
 *
 * Turns a WordPress admin menu or admin bar title into a plain, readable name.
 *
 * @package Unstoppable_White_Label
 */

namespace Unstoppable\WhiteLabel\Core;

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Labels Class.
 *
 * @since 1.2.30
 */
class Labels {

	/**
	 * Clean a menu or admin bar title for display in the settings screen.
	 *
	 * WordPress builds several titles with a count badge and hidden
	 * screen-reader text nested inside it. The Comments menu, for example, is
	 *
	 *     Comments <span class="awaiting-mod"><span class="pending-count">0</span>
	 *     <span class="comments-in-moderation-text screen-reader-text">0 Comments
	 *     in moderation</span></span>
	 *
	 * so flattening it with wp_strip_all_tags() alone produces the nonsense
	 * "Comments 00 Comments in moderation". Plugins do the same: Yoast's menu
	 * arrives as "Yoast SEO 11 notification".
	 *
	 * Count and screen-reader spans are therefore removed before the remaining
	 * markup is flattened.
	 *
	 * @since 1.2.30
	 *
	 * @param string $title Raw title, possibly containing markup.
	 * @return string Plain label, or '' if nothing is left.
	 */
	public static function clean( $title ) {
		$label = (string) $title;

		// Drop count badges and screen-reader text, with whatever they nest.
		$label = preg_replace(
			'#<span[^>]*class=["\'][^"\']*(?:count|awaiting-mod|update-plugins|screen-reader-text)[^"\']*["\'][^>]*>.*?</span>#is',
			' ',
			$label
		);

		// Any remaining markup is not part of the name.
		$label = wp_strip_all_tags( $label );

		// A badge that was not in a span can still leave a trailing number.
		$label = preg_replace( '/\s*\d+\s*$/', '', $label );

		// Collapse the whitespace the removals left behind.
		$label = preg_replace( '/\s+/u', ' ', $label );

		return trim( $label );
	}
}
