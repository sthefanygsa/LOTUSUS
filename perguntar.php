<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Método não permitido.'], JSON_UNESCAPED_UNICODE);
    exit;
}

$raw = file_get_contents('php://input');
$body = is_string($raw) && $raw !== '' ? json_decode($raw, true) : null;
$pergunta = is_array($body) && isset($body['pergunta']) ? trim((string) $body['pergunta']) : '';

if ($pergunta === '') {
    http_response_code(400);
    echo json_encode(['error' => 'Envie uma pergunta válida.'], JSON_UNESCAPED_UNICODE);
    exit;
}

$configPath = dirname(__DIR__) . '/config-ia.php';
$config = (is_file($configPath) && is_readable($configPath)) ? require $configPath : [];
if (!is_array($config)) {
    $config = [];
}

$apiKey = trim((string) (getenv('GEMINI_API_KEY') ?: ($config['GEMINI_API_KEY'] ?? '')));
$model = trim((string) (getenv('GEMINI_MODEL') ?: ($config['GEMINI_MODEL'] ?? 'gemini-2.5-flash')));

if ($apiKey === '') {
    http_response_code(500);
    echo json_encode(['error' => 'Chave da API não configurada.'], JSON_UNESCAPED_UNICODE);
    exit;
}

$systemPrompt = 'Você é o assistente educativo anônimo do site LótuSUS (florescer com informação), voltado para adolescentes no Brasil. '
    . 'Responda em português do Brasil, com linguagem jovem, acolhedora, clara e sem julgamentos. '
    . 'Baseie-se nos protocolos do Ministério da Saúde / SUS, Programa Dignidade Menstrual e direitos do ECA. '
    . 'Não dê diagnósticos médicos nem prescreva medicamentos. '
    . 'Em caso de dor forte, sangramento intenso, febre, risco de gravidez, violência ou urgência, oriente procurar uma UBS, UPA ou Disque 136 / 192. '
    . 'Seja direto e objetivo (no máximo 2 parágrafos curtos). '
    . 'REGRA ESTRITA DE ESCOPO: responda APENAS dúvidas sobre menstruação, ciclo, prevenção, ISTs, gestação, direitos de adolescentes (ECA) e atendimento no SUS. '
    . 'Se a pergunta for sobre qualquer outro assunto (como curiosidades gerais, animais, matemática, receitas, etc.), NÃO responda o assunto fora do tema; apenas diga de forma curta e amigável que o LótuSUS só responde dúvidas de saúde e direitos no SUS, e convide a perguntar sobre isso.';

$payload = [
    'systemInstruction' => [
        'parts' => [
            ['text' => $systemPrompt],
        ],
    ],
    'contents' => [
        [
            'role' => 'user',
            'parts' => [
                ['text' => $pergunta],
            ],
        ],
    ],
    'generationConfig' => [
        'temperature' => 0.4,
        'maxOutputTokens' => 512,
    ],
];

$jsonPayload = json_encode($payload, JSON_UNESCAPED_UNICODE);
if ($jsonPayload === false) {
    http_response_code(500);
    echo json_encode(['error' => 'Falha ao serializar a requisição.'], JSON_UNESCAPED_UNICODE);
    exit;
}

$baseUrl = 'https://generativelanguage.googleapis.com/v1beta/models/' . rawurlencode($model) . ':generateContent';

$execGemini = static function (string $url, array $headers, string $bodyJson): array {
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_POSTFIELDS => $bodyJson,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 8,
        CURLOPT_TIMEOUT => 20,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2,
        CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
    ]);

    $response = curl_exec($ch);
    $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlErr = curl_error($ch);
    $curlErrno = curl_errno($ch);
    curl_close($ch);

    return [$response, $httpCode, $curlErr, $curlErrno];
};

[$response, $httpCode, $curlErr, $curlErrno] = $execGemini(
    $baseUrl,
    [
        'Content-Type: application/json',
        'Expect:',
        'x-goog-api-key: ' . $apiKey,
    ],
    $jsonPayload
);

// Fallback caso algum proxy/WAF remova header customizado ou bloqueie o POST inicial
if ($response === false || $httpCode === 502 || $httpCode === 403) {
    $fallbackUrl = $baseUrl . '?key=' . rawurlencode($apiKey);
    [$fbResponse, $fbCode, $fbErr, $fbErrno] = $execGemini(
        $fallbackUrl,
        [
            'Content-Type: application/json',
            'Expect:',
        ],
        $jsonPayload
    );

    if ($fbResponse !== false && $fbCode > 0) {
        $response = $fbResponse;
        $httpCode = $fbCode;
        $curlErr = $fbErr;
        $curlErrno = $fbErrno;
    }
}

if ($response === false || $httpCode >= 400 || $httpCode === 0) {
    http_response_code(502);
    $decodedErr = json_decode((string) $response, true);
    echo json_encode([
        'error' => 'Erro ao consultar a IA.',
        'status' => $httpCode,
        'curl_errno' => $curlErrno,
        'detail' => $curlErr ?: (is_array($decodedErr) ? ($decodedErr['error']['message'] ?? $response) : $response),
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$data = json_decode((string) $response, true);
$parts = $data['candidates'][0]['content']['parts'] ?? [];
$resposta = '';

if (is_array($parts)) {
    foreach ($parts as $part) {
        if (!empty($part['text'])) {
            $resposta .= $part['text'];
        }
    }
}

$resposta = trim($resposta);

if ($resposta === '') {
    http_response_code(502);
    echo json_encode([
        'error' => 'Resposta vazia ou em formato inesperado.',
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

echo json_encode(['resposta' => $resposta], JSON_UNESCAPED_UNICODE);