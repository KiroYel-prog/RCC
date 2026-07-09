<?php
// Place this as index.php in /htdocs/ root
// Redirects all traffic to certificate-system/public/
\ = ltrim(parse_url(\['REQUEST_URI'], PHP_URL_PATH), '/');
\ = __DIR__ . '/certificate-system/public/' . \;
if (\ !== '' && file_exists(\) && is_file(\)) {
    return false;
}
\['SCRIPT_FILENAME'] = __DIR__ . '/certificate-system/public/index.php';
require __DIR__ . '/certificate-system/public/index.php';
