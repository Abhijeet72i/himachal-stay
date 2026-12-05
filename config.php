<?php
define('SITE_NAME', 'Himachal Stay');
define('SITE_URL', 'http://localhost');
define('PHONE_NUMBER', '+91 9816075319');
define('EMAIL_ADDRESS', 'info@himachalstay.in');

define('IMG_BASE', 'https://gofly-wp.egenstheme.com/wp-content/uploads/2025/09/');

if (!function_exists('tour_slug')) {
    function tour_slug(string $title): string
    {
        return trim(strtolower(preg_replace('/[^a-z0-9]+/i', '-', $title)), '-');
    }
}

$destinations = [
    ['Kinnaur', 'Himachal', 'Image-43-1-600x471.webp'],
    ['Chamba', 'Himachal', 'Image-43-2-600x471.webp'],
    ['Spiti Valley', 'Himachal', 'Image-45-600x471.webp'],
    ['Shimla', 'Himachal', 'Image-49-600x471.webp'],
    ['Manali', 'Himachal', 'Image-50-600x471.webp'],
    ['Dharamshala', 'Himachal', 'Image-52-600x471.webp'],
];

$packages = [
    ['Shimla Manali Tour Package', 'Delhi - Shimla - Kufri - Kullu - Manali - Rohtang Pass - Delhi', '5 Night 6 Days', '₹12,999', '₹16,999', 'Hotel Food Pickup n Drop', 'Image-52-1-600x471.webp'],
    ['Manali Tour Package', 'Delhi/Chandigarh - Manali - Solang Valley - Kullu - Kasol - Manikaran - Jibhi - Delhi/Chandigarh', '3 Nights 4 Days', '₹8,999', '₹11,999', 'Round the Clock Service', 'Image-53-600x471.webp'],
    ['Complete Himachal Tour Packages', 'Delhi/Chandigarh - Manali - Solang Valley - Kasol - Manikaran - Shimla - Kufri - Delhi/Chandigarh', '8 Nights 9 Days', '₹19,999', '₹25,999', 'Tour Hotel Food', 'Image-54-600x471.webp'],
    ['Grand Himachal Tour with Amritsar', 'Delhi - Shimla - Manali - Dharamshala - Dalhousie - Amritsar - Delhi', '9 Nights 10 Days', '₹24,999', '₹31,999', 'Family Tour Featured', 'Image-57-600x471.webp'],
    ['Mesmerising Himachal Tour Packages', 'Chandigarh - Shimla - Manali - Dharamshala - Dalhousie - Chandigarh', '7 Nights 8 Days', '₹18,999', '₹23,999', 'Best Seller', 'Image-58-600x471.webp'],
    ['Dharamshala Mcleodganj Tour Packages', 'Chandigarh - Dharamshala - Mcleodganj - Kangra - Chandigarh', '3 Nights 4 Days', '₹9,999', '₹12,999', 'Culture Tour', 'Image-59-600x471.webp'],
    ['Manali Weekend Tour Packages', 'Delhi/Chandigarh - Manali - Solang Valley - Delhi/Chandigarh', '2 Nights 3 Days', '₹6,499', '₹8,999', 'Weekend Deal', 'Image-60-600x471.webp'],
    ['Dharamshala Dalhousie Amritsar Tour Packages', 'Chandigarh - Dharamshala - Dalhousie - Khajjiar - Amritsar', '6 Nights 7 Days', '₹16,999', '₹21,999', 'Group Tour', 'Image-61-600x471.webp'],
    ['Shimla Short Break Packages', 'Delhi/Chandigarh - Shimla - Kufri - Delhi/Chandigarh', '2 Nights 3 Days', '₹6,999', '₹9,999', 'Short Break', 'Image-43-1-600x471.webp'],
    ['Himachal Pradesh Honeymoon Packages', 'Shimla - Manali - Solang Valley - Kullu', '5 Nights 6 Days', '₹17,999', '₹22,999', 'Honeymoon Special', 'Image-43-2-600x471.webp'],
    ['Kinnaur Tour Package', 'Shimla - Sarahan - Sangla - Chitkul - Kalpa - Shimla', '5 Nights 6 Days', '₹18,499', '₹23,499', 'Offbeat Himachal', 'Image-45-600x471.webp'],
    ['Spiti Family Tour Package', 'Shimla - Kalpa - Kaza - Tabo - Chandratal - Manali', '7 Nights 8 Days', '₹28,999', '₹35,999', 'Adventure Tour', 'Image-56-1-600x471.webp'],
    ['Shimla Tour Package', 'Shimla - Kufri - Dalhousie - Manali - Shimla', '2 Night 3 Days', '₹6,999', '₹9,999', 'Top Deals', 'experience-7-650x400.webp'],
    ['Dharamshala Tour Package', 'Chandigarh - Dharamshala - Dalhousie - Khajjiar - Chandigarh', '5 Night 6 Days', '₹14,999', '₹18,999', 'Last Minute Deal', 'experience-9-1-650x400.webp'],
    ['Spiti Group Tour Package', 'Kinnaur - Lahaul - Spiti - Chamba - Dharamshala', 'Custom Tour', '₹24,999', '₹31,999', 'Popular Himachal', 'Image-56-600x471.webp'],
];

$blogs = [
    ['Chandra Taal Lake: Travel Guide, Best Time to Visit(2026)', 'Lakes', 'January 2, 2026', 'blog-image3-400x550.webp'],
    ['12 Magical Places to See Snowfall in Himachal Pradesh (2026 Guide)', 'Himachal', 'December 18, 2025', 'blog-image5-1-400x550.webp'],
    ['Best Time to Visit Spiti Valley: Go on Your Dream Hiking At The Best Time', 'Best Time to Visit', 'December 7, 2025', 'blog-image6-400x550.webp'],
];
