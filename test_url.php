<?php
$originalUrl = "http://email-mkg-app.test/index.php?route=unsubscribe&email=test@example.com&token=abc";
$encoded = urlencode($originalUrl);
echo "Encoded: " . $encoded . "\n";
$fullUrl = "http://email-mkg-app.test/index.php?route=tracking/click&log_id=123&url=" . $encoded;
echo "Full URL: " . $fullUrl . "\n";
