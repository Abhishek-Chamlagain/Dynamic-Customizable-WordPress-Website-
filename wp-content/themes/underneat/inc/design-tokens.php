<?php
/**
 * UNDERNEAT Design Tokens
 * 
 * Defines the professional design system for the brand.
 */

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Get design tokens
 */
function underneat_get_tokens()
{
	return [
		'colors' => [
			'primary' => [
				'500' => '#FF6B6B', // Main brand color (Coral/Salmon)
				'600' => '#FA5252',
				'700' => '#F03E3E',
				'pink' => '#ff73a6', // Underneat brand pink
			],
			'secondary' => [
				'300' => '#E5C8A8', // Main nude/beige
				'400' => '#D4B59A',
				'500' => '#C4A57B',
			],
			'neutral' => [
				'white' => '#FFFFFF',
				'off-white' => '#FAFAFA',
				'50' => '#FAFAFA',
				'100' => '#F5F5F5',
				'200' => '#E5E5E5',
				'300' => '#D4D4D4',
				'400' => '#A3A3A3',
				'500' => '#737373',
				'600' => '#525252',
				'700' => '#404040',
				'800' => '#262626',
				'900' => '#171717',
				'black' => '#000000',
				'footer' => '#2D2520', // Dark brown/charcoal
			],
		],
		'typography' => [
			'primary' => '"Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif',
			'secondary' => '"Poppins", sans-serif',
		],
		'spacing' => [
			'0' => '0',
			'1' => '0.25rem',
			'2' => '0.5rem',
			'4' => '1rem',
			'8' => '2rem',
		],
		'radius' => [
			'sm' => '2px',
			'md' => '4px',
			'lg' => '8px',
			'xl' => '12px',
			'full' => '9999px',
		],
		'shadow' => [
			'base' => '0 1px 3px 0 rgba(0, 0, 0, 0.1)',
			'lg' => '0 10px 15px -3px rgba(0, 0, 0, 0.1)',
		]
	];
}

/**
 * Generate CSS Variables from tokens
 */
function underneat_generate_css_vars()
{
	$tokens = underneat_get_tokens();
	$css = ":root {\n";

	// Colors
	foreach ($tokens['colors'] as $category => $variants) {
		foreach ($variants as $key => $value) {
			$css .= "  --un-color-{$category}-{$key}: {$value};\n";
		}
	}

	// Typography
	$css .= "  --un-font-primary: {$tokens['typography']['primary']};\n";
	$css .= "  --un-font-secondary: {$tokens['typography']['secondary']};\n";

	// Spacing
	foreach ($tokens['spacing'] as $key => $value) {
		$css .= "  --un-spacing-{$key}: {$value};\n";
	}

	// Radius
	foreach ($tokens['radius'] as $key => $value) {
		$css .= "  --un-radius-{$key}: {$value};\n";
	}

	// Shadows
	foreach ($tokens['shadow'] as $key => $value) {
		$css .= "  --un-shadow-{$key}: {$value};\n";
	}

	$css .= "}\n";

	return $css;
}
