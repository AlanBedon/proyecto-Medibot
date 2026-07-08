<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

$root = dirname(__DIR__);
loadEnv($root . '/.env');
loadEnv(dirname($root, 2) . '/.env');

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

if ($method === 'GET' && $path === '/health') {
// 14. HEALTH DEL MICROSERVICIO: muestra proveedor de texto, proveedor de imagen y modelos activos.
    $provider = strtolower((string) envValue('AI_PROVIDER', 'groq'));
    respond([
        'status' => 'ok',
        'service' => 'medibot-ai-service',
        'provider' => $provider,
        'image_provider' => envValue('AI_IMAGE_PROVIDER', 'groq'),
        'ollama_url' => envValue('OLLAMA_BASE_URL', 'http://127.0.0.1:11434'),
        'ollama_vision_model' => envValue('OLLAMA_VISION_MODEL', 'moondream'),
        'groq_key' => envValue('GROQ_API_KEY') ? 'configured' : 'missing',
        'model' => envValue('GROQ_MODEL', 'llama-3.3-70b-versatile'),
        'groq_vision_model' => envValue('GROQ_VISION_MODEL', 'meta-llama/llama-4-scout-17b-16e-instruct'),
    ]);
}

if ($method !== 'POST') {
    respond(['error' => 'Metodo no permitido.'], 405);
}

if (! authorized()) {
// 15. SEGURIDAD DEL MICROSERVICIO: Laravel debe enviar el token X-MEDIBOT-TOKEN.
    respond(['error' => 'No autorizado.'], 401);
}

// 16. ENTRADA JSON: el microservicio recibe el cuerpo enviado por Laravel.
$payload = json_decode(file_get_contents('php://input') ?: '{}', true);
if (! is_array($payload)) {
    respond(['error' => 'JSON invalido.'], 422);
}

if ($path === '/generate') {
// 17. ENDPOINT /generate: valida que exista prompt antes de llamar a la IA.
    $prompt = trim((string) ($payload['prompt'] ?? ''));
    if ($prompt === '') {
        respond(['error' => 'El campo prompt es obligatorio.'], 422);
    }

    $result = generateText(
        $prompt,
        (int) ($payload['maxOutputTokens'] ?? 400),
        (float) ($payload['temperature'] ?? 0.35),
        is_array($payload['inlineData'] ?? null) ? $payload['inlineData'] : null
    );

    respond($result, $result['ok'] ? 200 : 502);
}

respond(['error' => 'Ruta no encontrada.'], 404);

function authorized(): bool
{
    $expected = envValue('AI_MICROSERVICE_TOKEN', 'medibot-local-token');
    $header = $_SERVER['HTTP_X_MEDIBOT_TOKEN'] ?? '';

    return $expected !== '' && hash_equals($expected, $header);
}

function generateText(string $prompt, int $tokens, float $temperature, ?array $inlineData = null): array
{
// 18. DECISION IA: si viene imagen usa vision; si solo viene texto usa Groq normal.
    if ($inlineData) {
        $imageProvider = strtolower((string) envValue('AI_IMAGE_PROVIDER', 'groq'));
        if ($imageProvider === 'ollama') {
            $ollama = callOllamaVision($prompt, $tokens, $temperature, $inlineData);
            if (($ollama['ok'] ?? false) && trim((string) ($ollama['text'] ?? '')) !== '') {
                return $ollama;
            }

            return callGroqVision($prompt, $tokens, $temperature, $inlineData, $ollama);
        }

        return callGroqVision($prompt, $tokens, $temperature, $inlineData);
    }

    return callGroq($prompt, $tokens, $temperature, $inlineData);
}

function callOllamaVision(string $prompt, int $tokens, float $temperature, array $inlineData): array
{
    $baseUrl = rtrim(envValue('OLLAMA_BASE_URL', 'http://127.0.0.1:11434'), '/');
    $model = envValue('OLLAMA_VISION_MODEL', 'moondream');
    $timeout = max(10, min((int) envValue('OLLAMA_TIMEOUT', '60'), 180));
    $url = $baseUrl . '/api/chat';

    $body = json_encode([
        'model' => $model,
        'stream' => false,
        'options' => [
            'temperature' => $temperature,
            'num_predict' => $tokens,
        ],
        'messages' => [[
            'role' => 'user',
            'content' => $prompt,
            'images' => [(string) ($inlineData['data'] ?? '')],
        ]],
    ], JSON_UNESCAPED_UNICODE);

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        CURLOPT_POSTFIELDS => $body,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_TIMEOUT => $timeout,
    ]);

    $raw = curl_exec($ch);
    $errno = curl_errno($ch);
    $error = curl_error($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    curl_close($ch);

    if ($errno) {
        return ['ok' => false, 'provider' => 'ollama', 'status' => 0, 'error' => $error];
    }

    $json = json_decode((string) $raw, true);
    if ($status < 200 || $status >= 300) {
        return [
            'ok' => false,
            'provider' => 'ollama',
            'status' => $status,
            'error' => data_get_local($json, 'error') ?: (string) $raw,
        ];
    }

    return [
        'ok' => true,
        'provider' => 'ollama',
        'status' => $status,
        'text' => data_get_local($json, 'message.content') ?: '',
        'raw' => $json,
    ];
}

function callGroq(string $prompt, int $tokens, float $temperature, ?array $inlineData = null): array
{
// 19. IA DE TEXTO: aqui se llama a Groq para chat, triaje y analisis administrativo.
    $apiKey = envValue('GROQ_API_KEY');
    if (! $apiKey) {
        return ['ok' => false, 'provider' => 'groq', 'error' => 'Falta GROQ_API_KEY.'];
    }

    $baseUrl = rtrim(envValue('GROQ_BASE_URL', 'https://api.groq.com/openai/v1'), '/');
    $model = envValue('GROQ_MODEL', 'llama-3.3-70b-versatile');
    $timeout = max(3, min((int) envValue('GROQ_TIMEOUT', '20'), 60));
    $url = $baseUrl . '/chat/completions';

    if ($inlineData) {
        $prompt .= "\n\nNota: este proveedor gratuito no procesa imagenes en esta configuracion. Analiza solo la descripcion textual disponible.";
    }

    $body = json_encode([
        'model' => $model,
        'messages' => [
            [
                'role' => 'system',
                'content' => 'Eres MEDIBOT AI. Responde en espanol claro. No reemplazas criterio medico, no recetes medicamentos y recomienda acudir a urgencias ante senales de alarma.',
            ],
            [
                'role' => 'user',
                'content' => $prompt,
            ],
        ],
        'temperature' => $temperature,
        'max_tokens' => $tokens,
    ], JSON_UNESCAPED_UNICODE);

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $apiKey,
        ],
        CURLOPT_POSTFIELDS => $body,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => $timeout,
        CURLOPT_TIMEOUT => $timeout,
    ]);

    $raw = curl_exec($ch);
    $errno = curl_errno($ch);
    $error = curl_error($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    curl_close($ch);

    if ($errno) {
        return ['ok' => false, 'provider' => 'groq', 'status' => 0, 'error' => $error];
    }

    $json = json_decode((string) $raw, true);
    if ($status < 200 || $status >= 300) {
        return [
            'ok' => false,
            'provider' => 'groq',
            'status' => $status,
            'error' => data_get_local($json, 'error.message') ?: (string) $raw,
        ];
    }

    return [
        'ok' => true,
        'provider' => 'groq',
        'status' => $status,
        'text' => data_get_local($json, 'choices.0.message.content') ?: '',
        'raw' => $json,
    ];
}

function callGroqVision(string $prompt, int $tokens, float $temperature, array $inlineData, ?array $fallback = null): array
{
// 20. IA DE IMAGENES: aqui se llama a Groq Vision con imagen en base64.
    $apiKey = envValue('GROQ_API_KEY');
    if (! $apiKey) {
        return ['ok' => false, 'provider' => 'groq-vision', 'error' => 'Falta GROQ_API_KEY.', 'fallback' => $fallback];
    }

    $baseUrl = rtrim(envValue('GROQ_BASE_URL', 'https://api.groq.com/openai/v1'), '/');
    $model = envValue('GROQ_VISION_MODEL', 'meta-llama/llama-4-scout-17b-16e-instruct');
    $timeout = max(10, min((int) envValue('GROQ_TIMEOUT', '20'), 90));
    $mimeType = (string) ($inlineData['mime_type'] ?? 'application/octet-stream');
    $imageData = (string) ($inlineData['data'] ?? '');
    $url = $baseUrl . '/chat/completions';

    $body = json_encode([
        'model' => $model,
        'messages' => [[
            'role' => 'user',
            'content' => [
                [
                    'type' => 'text',
                    'text' => $prompt,
                ],
                [
                    'type' => 'image_url',
                    'image_url' => [
                        'url' => 'data:' . $mimeType . ';base64,' . $imageData,
                    ],
                ],
            ],
        ]],
        'temperature' => $temperature,
        'max_completion_tokens' => $tokens,
        'stream' => false,
    ], JSON_UNESCAPED_UNICODE);

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $apiKey,
        ],
        CURLOPT_POSTFIELDS => $body,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 8,
        CURLOPT_TIMEOUT => $timeout,
    ]);

    $raw = curl_exec($ch);
    $errno = curl_errno($ch);
    $error = curl_error($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    curl_close($ch);

    if ($errno) {
        return ['ok' => false, 'provider' => 'groq-vision', 'status' => 0, 'error' => $error, 'fallback' => $fallback];
    }

    $json = json_decode((string) $raw, true);
    if ($status < 200 || $status >= 300) {
        return [
            'ok' => false,
            'provider' => 'groq-vision',
            'status' => $status,
            'error' => data_get_local($json, 'error.message') ?: (string) $raw,
            'fallback' => $fallback,
        ];
    }

    return [
        'ok' => true,
        'provider' => 'groq-vision',
        'status' => $status,
        'text' => data_get_local($json, 'choices.0.message.content') ?: '',
        'raw' => $json,
        'fallback' => $fallback,
    ];
}

function respond(array $payload, int $status = 200): void
{
// 21. SALIDA JSON: toda respuesta del microservicio vuelve estructurada a Laravel.
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

function envValue(string $key, ?string $default = null): ?string
{
    $value = $_ENV[$key] ?? getenv($key);
    return $value === false || $value === null || $value === '' ? $default : (string) $value;
}

function loadEnv(string $path): void
{
    if (! is_file($path)) {
        return;
    }

    foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || ! str_contains($line, '=')) {
            continue;
        }

        [$key, $value] = explode('=', $line, 2);
        $key = trim($key);
        $value = trim($value);
        if ((str_starts_with($value, '"') && str_ends_with($value, '"')) || (str_starts_with($value, "'") && str_ends_with($value, "'"))) {
            $value = substr($value, 1, -1);
        }

        $_ENV[$key] = $value;
        putenv($key . '=' . $value);
    }
}

function data_get_local(?array $data, string $path): mixed
{
    $current = $data;
    foreach (explode('.', $path) as $segment) {
        if (! is_array($current) || ! array_key_exists($segment, $current)) {
            return null;
        }
        $current = $current[$segment];
    }

    return $current;
}
