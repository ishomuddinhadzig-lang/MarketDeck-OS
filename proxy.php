<?php
/**
 * MarketDeck v2.5 - Advanced Navigation Proxy
 * Rewrites internal links and forms to enable navigation within the iframe.
 * Uses advanced cURL options to improve compatibility.
 */

// Basic error logging
error_reporting(0);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/proxy_error.log');

// Get URL from query parameter
$url = isset($_GET['url']) ? urldecode($_GET['url']) : null;

if (!$url || !filter_var($url, FILTER_VALIDATE_URL)) {
    http_response_code(400);
    echo "<h1>Error 400: Invalid URL</h1>";
    error_log("Proxy Error: Invalid URL provided.");
    exit;
}

// Initialize cURL
$ch = curl_init();

// Set cURL options for better compatibility
curl_setopt_array($ch, [
    CURLOPT_URL => $url,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 30,
    CURLOPT_SSL_VERIFYPEER => false,
    CURLOPT_SSL_VERIFYHOST => false,
    // Force HTTP/1.1 to avoid HTTP/2 protocol errors
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    // Cookie handling for session persistence
    CURLOPT_COOKIEJAR => __DIR__ . '/cookies.txt',
    CURLOPT_COOKIEFILE => __DIR__ . '/cookies.txt',
    CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
    // Add more realistic browser headers
    CURLOPT_HTTPHEADER => [
        'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
        'Accept: text/html,application/xhtml+xml,application/xml;q=0.9,image/avif,image/webp,image/apng,*/*;q=0.8',
        'Accept-Language: en-US,en;q=0.9,id;q=0.8',
        'Upgrade-Insecure-Requests: 1',
        'Sec-Fetch-Dest: document',
        'Sec-Fetch-Mode: navigate',
        'Sec-Fetch-Site: none',
        'Sec-Fetch-User: ?1',
        'Connection: keep-alive',
        'Cache-Control: max-age=0'
    ],
    CURLOPT_HEADER => false,
    // Handle gzipped content
    CURLOPT_ENCODING => '',
    // Set Referer to the target URL to bypass some checks
    CURLOPT_REFERER => $url
]);

// Execute cURL request
$content = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$final_url = curl_getinfo($ch, CURLINFO_EFFECTIVE_URL); // Get the final URL after redirects
$error = curl_error($ch);

// Close cURL session
curl_close($ch);

// Check for errors
if ($error) {
    http_response_code(500);
    echo "<h1>cURL Error</h1><p>Failed to retrieve content. Details: " . htmlspecialchars($error) . "</p>";
    error_log("Proxy cURL Error for URL ($url): " . $error);
    exit;
}

if ($http_code >= 400) {
    // Don't exit immediately, some sites return 404/403 but still show content we want to see (like captchas or custom error pages)
    // But for API calls or main pages, it usually means failure.
    // Let's log it but pass the content through.
    http_response_code($http_code);
    error_log("Proxy HTTP Error for URL ($url): " . $http_code);
}

// *** NAVIGATION FIX: Rewrite links and forms ***

// Utility function to resolve a relative URL to an absolute one
function resolve_url($relative, $base) {
    if (empty($relative)) return $base;
    if (parse_url($relative, PHP_URL_SCHEME) != '') return $relative;
    if ($relative[0] == '#' || $relative[0] == '?') return $base . $relative;
    
    extract(parse_url($base));
    $path = isset($path) ? $path : '/';
    $path = preg_replace('#/[^/]*$#', '', $path);
    
    if ($relative[0] == '/') {
        $path = '';
    }
    
    $abs = "$host" . (isset($port) ? ':' . $port : '') . "$path/$relative";
    $re = array('#(/\.?/)#', '#/(?!\.\.)[^/]+/\.\./#');
    for ($n = 1; $n > 0; $abs = preg_replace($re, '/', $abs, -1, $n)) {}
    
    return $scheme . '://' . $abs;
}

// Rewrite all relative links ('href' attributes) to point back to the proxy
// Improved regex to handle more cases and be more robust
$content = preg_replace_callback(
    '/\bhref\s*=\s*(["\'])(.*?)\1/i',
    function ($matches) use ($final_url) {
        $href = $matches[2];
        // Ignore empty, javascript, mailto, or anchor links
        if (empty($href) || stripos($href, 'javascript:') === 0 || stripos($href, 'mailto:') === 0 || $href[0] === '#') {
            return $matches[0];
        }
        $absolute_url = resolve_url($href, $final_url);
        $proxied_url = 'proxy.php?url=' . urlencode($absolute_url);
        return 'href="' . htmlspecialchars($proxied_url) . '"';
    },
    $content
);

// Rewrite all form actions to point back to the proxy
$content = preg_replace_callback(
    '/<form[^>]*action=(["\'])(.*?)\1[^>]*>/i',
    function ($matches) use ($final_url) {
        $action = $matches[2];
        $absolute_url = resolve_url($action, $final_url);
        $proxied_url = 'proxy.php?url=' . urlencode($absolute_url);
        return str_replace($action, $proxied_url, $matches[0]);
    },
    $content
);

// Inject a <base> tag to help with other relative assets (images, css, js)
$base_url = htmlspecialchars($final_url, ENT_QUOTES, 'UTF-8');
if (preg_match('/<head>/i', $content)) {
    $content = preg_replace('/<head>/i', '<head><base href="' . $base_url . '">', $content, 1);
} else {
    $content = '<head><base href="' . $base_url . '"></head>' . $content;
}


// Remove headers that might block iframe loading
header_remove('X-Frame-Options');
header_remove('Content-Security-Policy');

// Explicitly allow framing
header('X-Frame-Options: SAMEORIGIN');

echo $content;
?>

