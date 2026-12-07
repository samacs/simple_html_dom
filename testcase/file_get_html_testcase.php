<?php
// -----------------------------------------------------------------------------
// setup
error_reporting(E_ALL);
require_once('../simple_html_dom.php');

$str = '<html><body><p id="p1">hello</p><p id="p2">world</p></body></html>';
$filename = tempnam(sys_get_temp_dir(), 'shd');
file_put_contents($filename, $str);

// -----------------------------------------------------------------------------
// file_get_html with the default offset reads the whole file
$dom = file_get_html($filename);
assert($dom!==false);
assert($dom->find('p', 0)->plaintext=='hello');
assert($dom->find('p', 1)->plaintext=='world');
assert($dom->save()==$str);
$dom->clear();

// -----------------------------------------------------------------------------
// an explicit offset of -1 (the old default) also reads the whole file
$dom = file_get_html($filename, false, null, -1, -1, true, true, DEFAULT_TARGET_CHARSET, false);
assert($dom!==false);
assert($dom->find('p#p2', 0)->plaintext=='world');
assert($dom->save()==$str);
$dom->clear();

// -----------------------------------------------------------------------------
// a positive offset still skips the beginning of the file
$dom = file_get_html($filename, false, null, strlen('<html><body>'));
assert($dom!==false);
assert($dom->find('body', 0)===null);
assert($dom->find('p', 0)->plaintext=='hello');
$dom->clear();

// -----------------------------------------------------------------------------
// tear down
unlink($filename);
unset($dom);
