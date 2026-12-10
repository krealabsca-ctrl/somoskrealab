<?php
// Recibe el formulario del modal de contacto y lo envía a ventas@somoskrealab.com
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

const TO   = 'ventas@somoskrealab.com';
const FROM = 'no-reply@somoskrealab.com'; // debe ser una dirección de tu propio dominio

function out(int $code, array $data): void {
    http_response_code($code);
    echo json_encode($data);
    exit;
}
function clean($v, int $max): string {
    return mb_substr(str_replace("\r", '', trim((string)($v ?? ''))), 0, $max);
}
function one(string $v): string {
    return preg_replace('/\s+/', ' ', $v);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') out(405, ['error' => 'method']);

$in = json_decode(file_get_contents('php://input'), true);
if (!is_array($in)) out(400, ['error' => 'bad_json']);

// Honeypot: si viene lleno es un bot; respondemos OK sin enviar nada.
if (clean($in['website'] ?? '', 200) !== '') out(200, ['ok' => true]);

$nombre   = one(clean($in['nombre'] ?? '', 120));
$correo   = one(clean($in['correo'] ?? '', 160));
$servicio = one(clean($in['servicio'] ?? '', 80));
$mensaje  = clean($in['mensaje'] ?? '', 4000);

if ($nombre === '' || mb_strlen($mensaje) < 10 || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    out(400, ['error' => 'invalid']);
}

// Límite simple: 5 envíos cada 10 minutos por IP
$ip   = $_SERVER['REMOTE_ADDR'] ?? 'anon';
$file = sys_get_temp_dir() . '/krealab_rl_' . md5($ip);
$now  = time();
$hits = is_file($file)
    ? array_values(array_filter(array_map('intval', explode(',', (string)file_get_contents($file))), fn($t) => $t > $now - 600))
    : [];
if (count($hits) >= 5) out(429, ['error' => 'rate_limited']);

$subject = '=?UTF-8?B?' . base64_encode('Nuevo proyecto — ' . $nombre) . '?=';
$body    = "Nombre: $nombre\nCorreo: $correo\nServicio: $servicio\n\n$mensaje\n";
$headers = "From: Krealab Web <" . FROM . ">\r\n"
         . "Reply-To: $correo\r\n"
         . "MIME-Version: 1.0\r\n"
         . "Content-Type: text/plain; charset=UTF-8\r\n";

if (!mail(TO, $subject, $body, $headers, '-f' . FROM)) {
    error_log('[contact] mail() falló');
    out(500, ['error' => 'send_failed']);
}

$hits[] = $now;
@file_put_contents($file, implode(',', $hits));
out(200, ['ok' => true]);
