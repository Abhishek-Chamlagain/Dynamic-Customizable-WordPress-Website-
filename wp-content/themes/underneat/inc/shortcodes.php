<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Shortcode for View Size Chart Button
 * Usage: [view_size_chart text="View Full Size Chart" class="btn-primary-outline"]
 */
function underneat_size_chart_button_shortcode($atts)
{
    if (is_admin())
        return '';

    // Default Attributes
    $atts = shortcode_atts([
        'text' => 'View Full Size Chart',
        'class' => 'btn-primary-outline',
        'url' => home_url('/size-guide'),
    ], $atts, 'view_size_chart');

    // Build the Button HTML
    $output = sprintf(
        '<a href="%s" class="%s">%s</a>',
        esc_url($atts['url']),
        esc_attr($atts['class']),
        esc_html($atts['text'])
    );

    return $output;
}
add_shortcode('view_size_chart', 'underneat_size_chart_button_shortcode');
