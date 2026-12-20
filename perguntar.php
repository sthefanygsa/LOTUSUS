<?php
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Método não permitido.']);
    exit;
}

$raw = file_get_contents('php://input');
$body = json_decode($raw, true);
$pergunta = isset($body['pergunta']) ? trim((string) $body['pergunta']) : '';

if ($pergunta === '') {
    http_response_code(400);
    echo json_encode(['error' => 'Envie uma pergunta válida.']);
    exit;
}

$configPath = dirname(__DIR__) . '/config-ia.php';
$config = file_exists($configPath) ? require $configPath : [];
$apiKey = getenv('GEMINI_API_KEY') ?: ($config['GEMINI_API_KEY'] ?? '');

if ($apiKey === '') {
    http_response_code(500);
    echo json_encode(['error' => 'Chave da API não configurada.']);
    exit;
}

$systemPrompt = "Você é o assistente educativo anônimo do site LótuSUS (florescer com informação), voltado para adolescentes no Brasil. "
    . "Responda em português do Brasil, com linguagem jovem, acolhedora, clara e sem julgamentos. "
    . "Baseie-se nos protocolos do Ministério da Saúde / SUS, Programa Dignidade Menstrual e direitos do ECA. "
    . "Não dê diagnósticos médicos nem prescreva medicamentos. "
    . "Em caso de dor forte, sangramento intenso, febre, risco de gravidez, violência ou urgência, oriente procurar uma UBS, UPA ou Disque 136 / 192. "
    . "Seja direto e objetivo (no máximo 2 parágrafos curtos)."
    . " REGRA ESTRITA DE ESCOPO: responda APENAS dúvidas sobre menstruação, ciclo, prevenção, ISTs, gestação, direitos de adolescentes (ECA) e atendimento no SUS. "
    . "Se a pergunta for sobre qualquer outro assunto (como curiosidades gerais, animais, matemática, receitas, etc.), NÃO responda o assunto fora do tema; apenas diga de forma curta e amigável que o LótuSUS só responde dúvidas de saúde e direitos no SUS, e convide a perguntar sobre isso.";

$payload = [
    'model' => 'gemini-3.5-flash-lite',
    'input' => $systemPrompt . "\n\nPergunta do usuário: " . $pergunta,
];

$url = 'https://generativelanguage.googleapis.com/v1beta/interactions';

$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => [
        'Content-Type: application/json',
        'x-goog-api-key: ' . $apiKey,
    ],
    CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_UNICODE),
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 20,
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlErr = curl_error($ch);
curl_close($ch);

if ($response === false || $httpCode >= 400) {
    http_response_code(502);
    echo json_encode([
        'error' => 'Erro ao consultar a IA.',
        'detail' => $curlErr ?: $response,
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$data = json_decode($response, true);

$resposta = null;

if (!empty($data['steps']) && is_array($data['steps'])) {
    foreach (array_reverse($data['steps']) as $step) {
        if (($step['type'] ?? '') === 'model_output' && !empty($step['content']) && is_array($step['content'])) {
            foreach ($step['content'] as $item) {
                if (($item['type'] ?? '') === 'text' && !empty($item['text'])) {
                    $resposta = $item['text'];
                    break 2;
                }
            }
        }
    }
}

$resposta = $resposta
    ?? $data['output'][0]['content'][0]['text']
    ?? $data['outputs'][0]['text']
    ?? $data['response']
    ?? null;

if (!$resposta) {
    echo json_encode([
        'resposta' => 'Resposta recebida, mas em formato diferente do esperado.',
        'raw_response' => $data,
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

echo json_encode(['resposta' => $resposta], JSON_UNESCAPED_UNICODE);