<?php
// MN — Backend PHP simples para formulário de contato
// Recursos: CSRF, sanitização/validação, reCAPTCHA (opcional), gravação em CSV/JSON, envio de e-mail.
declare(strict_types=1);
session_start();

// Configurações
$destinatario = 'contato@advogadosmn.com.br'; // TODO: ajustar para o e-mail real do escritório
$assunto = 'Novo contato pelo site';
$storageDir = __DIR__ . '/storage';
$usarRecaptcha = false; // Defina true e configure as chaves abaixo se desejar
$recaptchaSecret = 'SEU_RECAPTCHA_SECRET';

// Permitir CORS básico se necessário (opcional)
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: no-referrer-when-downgrade');
header('Cache-Control: no-store');

// Método deve ser POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  echo 'Método não permitido';
  exit;
}

// Verificar CSRF
if (empty($_POST['csrf']) || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], (string)$_POST['csrf'])) {
  http_response_code(400);
  echo 'Falha de segurança (CSRF inválido).';
  exit;
}

// Sanitização básica
$nome = trim(filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_STRING) ?? '');
$email = trim(filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL) ?? '');
$telefone = trim(filter_input(INPUT_POST, 'telefone', FILTER_SANITIZE_STRING) ?? '');
$area = trim(filter_input(INPUT_POST, 'area', FILTER_SANITIZE_STRING) ?? '');
$mensagem = trim(filter_input(INPUT_POST, 'mensagem', FILTER_SANITIZE_STRING) ?? '');

// Validação
$erros = [];
if ($nome === '') $erros[] = 'Informe seu nome.';
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $erros[] = 'Informe um e-mail válido.';
if ($telefone === '' || !preg_match('/[0-9\-()\s+]{8,}/', $telefone)) $erros[] = 'Informe um telefone válido.';
if ($area === '') $erros[] = 'Selecione uma área de interesse.';
if ($mensagem === '' || strlen($mensagem) < 10) $erros[] = 'Escreva uma mensagem (mínimo 10 caracteres).';

// reCAPTCHA (opcional)
if ($usarRecaptcha) {
  $token = $_POST['g-recaptcha-response'] ?? '';
  if ($token === '') {
    $erros[] = 'Valide o reCAPTCHA.';
  } else {
    $resp = file_get_contents('https://www.google.com/recaptcha/api/siteverify?secret=' . urlencode($recaptchaSecret) . '&response=' . urlencode($token));
    $data = json_decode($resp, true);
    if (!$data['success']) $erros[] = 'Falha no reCAPTCHA.';
  }
}

if ($erros) {
  http_response_code(422);
  echo implode('\n', $erros);
  exit;
}

// Garantir pasta de storage
if (!is_dir($storageDir)) {
  @mkdir($storageDir, 0775, true);
}

$payload = [
  'nome' => $nome,
  'email' => $email,
  'telefone' => $telefone,
  'area' => $area,
  'mensagem' => $mensagem,
  'ip' => $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0',
  'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
  'data' => date('c')
];

// Salvar JSON
$jsonFile = $storageDir . '/contatos.json';
$lista = [];
if (file_exists($jsonFile)) {
  $lista = json_decode(file_get_contents($jsonFile), true) ?: [];
}
$lista[] = $payload;
file_put_contents($jsonFile, json_encode($lista, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

// Salvar CSV
$csvFile = $storageDir . '/contatos.csv';
$csvHead = ['data','nome','email','telefone','area','mensagem','ip'];
$novoCsv = !file_exists($csvFile);
$fp = fopen($csvFile, 'a');
if ($novoCsv) fputcsv($fp, $csvHead, ';');
fputcsv($fp, [$payload['data'],$nome,$email,$telefone,$area,$mensagem,$payload['ip']], ';');
fclose($fp);

// Enviar e-mail (básico). Em produção, recomendo PHPMailer/SMTP.
$headers = [
  'From: no-reply@advogadosmn.com.br',
  'Reply-To: ' . $email,
  'Content-Type: text/plain; charset=UTF-8'
];
$mensagemEmail = "Novo contato pelo site:\n\n" .
  "Nome: $nome\n" .
  "E-mail: $email\n" .
  "Telefone: $telefone\n" .
  "Área: $area\n" .
  "Mensagem:\n$mensagem\n\n" .
  "Data: {$payload['data']}\nIP: {$payload['ip']}\n";

// Suprimir erro de mail() em ambiente local sem SMTP
@mail($destinatario, $assunto, $mensagemEmail, implode("\r\n", $headers));

// Resposta
http_response_code(200);
echo 'Recebemos seu contato. Em breve retornaremos.';
exit;