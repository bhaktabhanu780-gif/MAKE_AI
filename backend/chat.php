<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['error'=>'Method not allowed']); exit; }
$input = json_decode(file_get_contents('php://input'), true);
$message = trim((string)($input['message'] ?? ''));
if ($message === '' || mb_strlen($message) > 12000) { http_response_code(400); echo json_encode(['error'=>'Enter a message under 12,000 characters.']); exit; }
// Add a server-side AI provider integration here. Never put API keys in frontend JavaScript.
http_response_code(503);
echo json_encode(['error'=>'AI provider not configured. Add your provider integration on the server.']);
