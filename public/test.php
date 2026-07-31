<?php
echo '<h2>PHP Version: ' . PHP_VERSION . '</h2>';
echo '<p>ZipArchive: ' . (class_exists('ZipArchive') ? '✅' : '❌') . '</p>';
echo '<p>PDO MySQL: ' . (extension_loaded('pdo_mysql') ? '✅' : '❌') . '</p>';
echo '<p>Mbstring: ' . (extension_loaded('mbstring') ? '✅' : '❌') . '</p>';
echo '<p>OpenSSL: ' . (extension_loaded('openssl') ? '✅' : '❌') . '</p>';
echo '<p>Tokenizer: ' . (extension_loaded('tokenizer') ? '✅' : '❌') . '</p>';
echo '<p>putenv(): ' . (function_exists('putenv') ? '✅' : '❌ BLOQUEADO') . '</p>';
echo '<p>Memory limit: ' . ini_get('memory_limit') . '</p>';
