<?php
$_SERVER['REQUEST_URI'] = '/index.php?route=tracking/click&log_id=123&url=http%3A%2F%2Femail-mkg-app.test%2Findex.php%3Froute%3Dunsubscribe%26email%3Doptin%40email.com%26token%3D8f6d2';
parse_str(parse_url($_SERVER['REQUEST_URI'], PHP_URL_QUERY), $_GET);
var_dump($_GET['url']);
