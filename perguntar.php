<?php
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Método não permitido.'], JSON_UNESCAPED_UNICODE);
    exit;
}

$raw = file_get_contents('php://input');
$body = json_decode($raw, true);
$pergunta = isset($body['pergunta']) ? trim((string) $body['pergunta']) : '';

if ($pergunta === '') {
    http_response_code(400);
    echo json_encode(['error' => 'Envie uma pergunta válida.'], JSON_UNESCAPED_UNICODE);
    exit;
}

$configPath = dirname(__DIR__) . '/config-ia.php';
$config = file_exists($configPath) ? require $configPath : [];
$apiKey = getenv('GEMINI_API_KEY') ?: ($config['GEMINI_API_KEY'] ?? '');
$model = getenv('GEMINI_MODEL') ?: ($config['GEMINI_MODEL'] ?? 'gemini-2.5-flash');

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

$url = 'https://generativelanguage.googleapis.com/v1beta/models/' . rawurlencode($model) . ':generateContent';

$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => [
        'Content-Type: application/json',
        'x-goog-api-key: ' . $apiKey,
    ],
    CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_UNICODE),
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 30,
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlErr = curl_error($ch);
curl_close($ch);

if ($response === false || $httpCode >= 400) {
    http_response_code(502);
    $decodedErr = json_decode((string) $response, true);
    echo json_encode([
        'error' => 'Erro ao consultar a IA.',
        'status' => $httpCode,
        'detail' => $curlErr ?: ($decodedErr['error']['message'] ?? $response),
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$data = json_decode($response, true);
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
        'raw_response' => $data,
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

echo json_encode(['resposta' => $resposta], JSON_UNESCAPED_UNICODE);