<?php
// Darkkey — guarda o endereço atual do túnel do PC. Gerado automaticamente; não edite.
header('Cache-Control: no-store');
$hash = '7a10ab9617d9ce56de88b767c7a02d2d21573a143291f6292b76d28bc2850f21';
$f = __DIR__ . '/backend.json';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $k = isset($_POST['chave']) ? $_POST['chave'] : '';
  if (!hash_equals($hash, hash('sha256', $k))) { http_response_code(403); exit('negado'); }
  $u = isset($_POST['url']) ? trim($_POST['url']) : '';
  if ($u !== '' && !preg_match('#^https://[a-z0-9-]+\.trycloudflare\.com$#', $u)) { http_response_code(400); exit('url'); }
  file_put_contents($f, json_encode(array('url' => $u, 'em' => date('c'))), LOCK_EX);
  exit('ok');
}
header('Content-Type: application/json');
echo file_exists($f) ? file_get_contents($f) : '{"url":""}';
