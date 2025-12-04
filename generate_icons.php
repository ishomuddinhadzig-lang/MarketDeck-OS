<?php
/**
 * Generate Default Shop Icons
 * Create placeholder icons jika download gagal
 */

function createShopIcon($shop_name, $color = '#00ffff', $filename = null) {
    // Create image resource
    $width = 200;
    $height = 200;
    $image = imagecreatetruecolor($width, $height);
    
    // Colors
    $bg_color = imagecolorallocate($image, 10, 14, 39); // Dark bg
    $text_color = imagecolorallocate($image, 0, 255, 255); // Cyan
    $border_color = imagecolorallocate($image, 0, 153, 255); // Blue
    
    // Fill background
    imagefilledrectangle($image, 0, 0, $width - 1, $height - 1, $bg_color);
    
    // Draw border
    imagerectangle($image, 0, 0, $width - 1, $height - 1, $border_color);
    imagerectangle($image, 5, 5, $width - 6, $height - 6, $border_color);
    
    // Draw text
    $font_size = 5; // GD built-in font size
    $text = strtoupper(substr($shop_name, 0, 3));
    $text_bbox = imagettfbbox(30, 0, __DIR__ . '/arial.ttf', $text);
    
    // Center text (fallback if TTF not available)
    $text_x = ($width - 60) / 2;
    $text_y = ($height - 20) / 2;
    
    imagestring($image, 5, $text_x, $text_y, $text, $text_color);
    
    // Add shop name at bottom
    $shop_short = strtoupper(substr($shop_name, 0, 10));
    imagestring($image, 3, 10, $height - 30, $shop_short, $text_color);
    
    // Save file
    if (!$filename) {
        $filename = __DIR__ . '/assets/img/shops/' . strtolower($shop_name) . '.png';
    }
    
    // Create directory if not exists
    @mkdir(dirname($filename), 0777, true);
    
    return imagepng($image, $filename) ? $filename : false;
    imagedestroy($image);
}

// Generate icons for default shops
$shops = ['shopee', 'tokopedia', 'lazada', 'bukalapak', 'blibli'];
$results = [];

foreach ($shops as $shop) {
    $result = createShopIcon($shop);
    $results[$shop] = $result ? 'Created' : 'Failed';
}

return $results;
?>
