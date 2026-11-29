<?php
if (!defined('ABSPATH')) { exit; }

add_action('init', function () {
    register_post_type('property', [
        'labels' => [
            'name' => 'Properties',
            'singular_name' => 'Property',
            'add_new_item' => 'Add New Property',
            'edit_item' => 'Edit Property',
            'all_items' => 'All Properties',
            'view_item' => 'View Property',
            'search_items' => 'Search Properties',
        ],
        'public' => true,
        'has_archive' => 'properties',
        'rewrite' => ['slug' => 'property'],
        'menu_icon' => 'dashicons-building',
        'supports' => ['title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'author'],
        'show_in_rest' => true,
    ]);

    $taxes = [
        'listing_type' => ['Listing Type', 'Listing Types', false, 'listing-type'], // Buy/Rent
        'property_category' => ['Property Category', 'Property Categories', true, 'property-category'], // Residential/Commercial
        'property_type' => ['Property Type', 'Property Types', true, 'property-type'],
        'city' => ['City', 'Cities', true, 'city'],
        'locality' => ['Locality', 'Localities', true, 'locality'],
        'furnishing' => ['Furnishing', 'Furnishing', true, 'furnishing'],
        'property_status' => ['Property Status', 'Property Statuses', true, 'property-status'],
    ];
    foreach ($taxes as $slug => $cfg) {
        register_taxonomy($slug, ['property'], [
            'labels' => ['name' => $cfg[1], 'singular_name' => $cfg[0]],
            'public' => true,
            'hierarchical' => (bool)$cfg[2],
            'show_in_rest' => true,
            'rewrite' => ['slug' => $cfg[3]],
        ]);
    }
});
