<?php
/**
 * Advanced Content Proxy for Marketplace Display in Windows
 * Mengambil content dari marketplace dan modify untuk display dalam window
 */

// Error handling
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

header('Content-Type: application/json; charset=utf-8');

$url = isset($_GET['url']) ? urldecode($_GET['url']) : null;

// Debug logging
$log_file = __DIR__ . '/content_proxy_debug.log';
$debug_msg = date('Y-m-d H:i:s') . " | URL: " . $url . "\n";
file_put_contents($log_file, $debug_msg, FILE_APPEND);

if (!$url) {
    echo json_encode([
        'success' => false,
        'error' => 'No URL provided'
    ]);
    exit;
}

// Simple validation - allow marketplace URLs
if (!preg_match('/^https?:\/\/(shopee|tokopedia|lazada|bukalapak|blibli|kyo)/, $url)) {
    echo json_encode([
        'success' => false,
        'error' => 'Invalid marketplace URL'
    ]);
    exit;
}

try {
    // Fetch with aggressive headers
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false,
        // Force HTTP/1.1
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        // Cookie handling
        CURLOPT_COOKIEJAR => __DIR__ . '/cookies.txt',
        CURLOPT_COOKIEFILE => __DIR__ . '/cookies.txt',
        CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
        CURLOPT_HTTPHEADER => [
            'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
            'Accept: text/html,application/xhtml+xml,application/xml;q=0.9,image/webp,image/apng,*/*;q=0.8',
            'Accept-Language: id-ID,id;q=0.9,en-US;q=0.8,en;q=0.7',
            'Connection: keep-alive',
            'Upgrade-Insecure-Requests: 1',
            'Sec-Fetch-Dest: document',
            'Sec-Fetch-Mode: navigate',
            'Sec-Fetch-Site: none',
            'Sec-Fetch-User: ?1',
            'Cache-Control: max-age=0',
        ],
        CURLOPT_ENCODING => '',
        CURLOPT_REFERER => $url
    ]);
    
    $html = curl_exec($ch);
    $http_code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $content_type = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
    curl_close($ch);
    
    if (!$html || $http_code >= 400) {
        echo json_encode([
            'success' => false,
            'error' => 'Failed to load content (HTTP ' . $http_code . ')'
        ]);
        exit;
    }
    
    // Parse URL for base resolution
    $parts = parse_url($url);
    $base_scheme = $parts['scheme'] ?? 'https';
    $base_host = $parts['host'] ?? '';
    $base_port = (isset($parts['port']) && !in_array($parts['port'], [80, 443])) ? ':' . $parts['port'] : '';
    $base_path = isset($parts['path']) ? dirname($parts['path']) : '/';
    
    $base_url = $base_scheme . '://' . $base_host . $base_port;
    $base_full = $base_url . ($base_path === '/' ? '' : $base_path);
    
    // Process HTML to make it compatible with MarketDeck window display
    
    // 1. Remove X-Frame-Options and CSP meta tags
    $html = preg_replace('/<meta[^>]*(?:X-Frame-Options|Content-Security-Policy)[^>]*>/i', '', $html);
    
    // 2. Fix relative URLs for src attributes (images, scripts)
    $html = preg_replace_callback(
        '/src=["\'](?!(?:https?:|\/\/|data:|javascript:))([^"\']+)["\']/i',
        function ($m) use ($base_url, $base_full) {
            $path = $m[1];
            return 'src="' . (strpos($path, '/') === 0 ? $base_url . $path : $base_full . '/' . $path) . '"';
        },
        $html
    );
    
    // 3. Fix relative URLs for href attributes
    $html = preg_replace_callback(
        '/href=["\'](?!(?:https?:|\/\/|#|mailto:|javascript:|data:))([^"\']+)["\']/i',
        function ($m) use ($base_url, $base_full) {
            $path = $m[1];
            return 'href="' . (strpos($path, '/') === 0 ? $base_url . $path : $base_full . '/' . $path) . '"';
        },
        $html
    );
    
    // 4. Fix form actions
    $html = preg_replace_callback(
        '/action=["\'](?!(?:https?:|\/\/|#|mailto:|javascript:))([^"\']+)["\']/i',
        function ($m) use ($base_url, $base_full) {
            $path = $m[1];
            return 'action="' . (strpos($path, '/') === 0 ? $base_url . $path : $base_full . '/' . $path) . '"';
        },
        $html
    );
    
    // 5. Inject base tag for better URL resolution
    $html = preg_replace('/<head[^>]*>/i', '<head><base href="' . htmlspecialchars($base_url) . '">', $html);
    
    // 6. Add sandboxing inline
    // Inject script untuk handle navigation dalam window
    $navigation_handler = <<<'JS'
    <script>
    (function() {
        // Override link clicks untuk load dalam MarketDeck window
        document.addEventListener('click', function(e) {
            if (e.target.tagName === 'A') {
                // Jika external, open normally
                // Jika same-domain, load dalam window
                const href = e.target.getAttribute('href');
                if (href && !href.startsWith('#') && !href.startsWith('javascript:')) {
                    // Biarkan normal behavior (akan di-handle oleh fetch)
                }
            }
        }, true);
        
        // Disable alert/confirm yang mengganggu
        if (window.location.origin !== '<<ORIGIN>>') {
            window.alert = function() {};
            window.confirm = function() { return true; };
        }
    })();
    </script>
    JS;
    
    $navigation_handler = str_replace('<<ORIGIN>>', $base_url, $navigation_handler);
    $html = str_ireplace('</head>', $navigation_handler . '</head>', $html);
    
    // 7. Extract body content (untuk cleaner display)
    if (preg_match('/<body[^>]*>(.*)<\/body>/is', $html, $matches)) {
        $body_content = $matches[1];
    } else {
        $body_content = $html;
    }
    
    // 8. Extract styles dari head
    $styles = [];
    if (preg_match_all('/<style[^>]*>(.*?)<\/style>/is', $html, $matches)) {
        $styles = $matches[1];
    }
    
    // Return JSON dengan:
    // - HTML content
    // - Styles
    // - Base URL untuk navigation
    echo json_encode([
        'success' => true,
        'content' => $body_content,
        'styles' => $styles,
        'base_url' => $base_url,
        'full_html' => $html, // Full HTML jika butuh
        'timestamp' => date('Y-m-d H:i:s')
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>
