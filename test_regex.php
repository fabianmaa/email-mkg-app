<?php
$body = '<a href="https://example.com">Double quotes</a><br><a href=\'https://example.com\'>Single quotes</a><br><a class="btn" href="https://example.com">With class</a>';

$baseUrl = 'http://email-mkg-app.test/index.php';
$logId = 123;

$body = preg_replace_callback('/href=([\'"]?)([^>\'"]+)\1/i', function($matches) use ($baseUrl, $logId) {
    if (empty($matches[1])) {
       $quote = '"'; // if no quotes were used in href=http://..., default to double quotes
       $originalUrl = $matches[2];
    } else {
       $quote = $matches[1];
       $originalUrl = $matches[2];
    }
    
    if (strpos($originalUrl, 'mailto:') === 0 || 
        strpos($originalUrl, '#') === 0 || 
        strpos($originalUrl, '{{') !== false) {
        return $matches[0];
    }
    
    $trackingUrl = $baseUrl . "?route=tracking/click&log_id=$logId&url=" . urlencode($originalUrl);
    return 'href="' . $trackingUrl . '"';
}, $body);

file_put_contents('test_regex_out.txt', $body);
