<?php
// Local equivalent of Vercel's public/ directory and PHP function.
if (parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) === '/api/register.php') {
    require __DIR__ . '/api/register.php';
    return true;
}
return false;
