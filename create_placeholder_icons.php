<?php
/**
 * Create SVG Placeholder Icons untuk Default Shops
 * Run: php create_placeholder_icons.php
 */

function createSVGIcon($name, $filename) {
    // Color mapping untuk setiap marketplace
    $colors = [
        'shopee' => ['bg' => '#EE4D2D', 'text' => '#FFFFFF'],
        'tokopedia' => ['bg' => '#008C45', 'text' => '#FFFFFF'],
        'lazada' => ['bg' => '#0066CC', 'text' => '#FFFFFF'],
        'bukalapak' => ['bg' => '#FF5722', 'text' => '#FFFFFF'],
        'blibli' => ['bg' => '#FF6600', 'text' => '#FFFFFF'],
        'kyou' => ['bg' => '#FF6B6B', 'text' => '#FFFFFF'],
    ];
    
    $color_set = isset($colors[$name]) ? $colors[$name] : ['bg' => '#00ffff', 'text' => '#0a0e27'];
    
    $svg = <<<SVG
<?xml version="1.0" encoding="UTF-8"?>
<svg width="200" height="200" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
    <!-- Background -->
    <rect width="200" height="200" fill="{$color_set['bg']}" rx="15"/>
    
    <!-- Border -->
    <rect x="5" y="5" width="190" height="190" fill="none" stroke="{$color_set['text']}" stroke-width="2" rx="15"/>
    
    <!-- Shop name -->
    <text x="100" y="110" font-size="48" font-weight="bold" text-anchor="middle" dominant-baseline="middle" fill="{$color_set['text']}" font-family="Arial, sans-serif">
        {$name}
    </text>
</svg>
SVG;
    
    // Create directory if not exists
    @mkdir(dirname($filename), 0777, true);
    
    // Write file
    return file_put_contents($filename, $svg) ? true : false;
}

// Ensure directory exists
if (!is_dir('assets/img/shops')) {
    mkdir('assets/img/shops', 0777, true);
}

// Create icons
$shops = [
    'shopee' => 'assets/img/shops/shopee.svg',
    'tokopedia' => 'assets/img/shops/tokopedia.svg',
    'lazada' => 'assets/img/shops/lazada.svg',
    'bukalapak' => 'assets/img/shops/bukalapak.svg',
    'blibli' => 'assets/img/shops/blibli.svg',
];

$results = [];
foreach ($shops as $name => $filename) {
    $results[$name] = createSVGIcon($name, $filename) ? 'Created' : 'Failed';
}

// If run from web, return JSON
if (php_sapi_name() !== 'cli') {
    header('Content-Type: application/json');
    echo json_encode(['success' => true, 'results' => $results]);
}

return $results;
?>
