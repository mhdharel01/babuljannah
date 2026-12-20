<?php
// mcp.php - Lightweight Read-Only MCP JSON-RPC Endpoint for Pondok Pesantren Babul Jannah
require_once __DIR__ . '/config/db.php';

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Accept');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    echo json_encode([
        'name' => 'Pondok Pesantren Babul Jannah PSB',
        'version' => '1.0.0',
        'protocolVersion' => '2025-03-26',
        'capabilities' => [
            'tools' => ['listChanged' => false],
            'resources' => ['subscribe' => false, 'listChanged' => false],
        ],
        'serverCard' => 'https://ponpesbabuljannah.com/.well-known/mcp/server-card.json',
    ], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    exit();
}

$raw = file_get_contents('php://input');
$req = json_decode($raw ?: '{}', true);
$id = $req['id'] ?? null;
$method = $req['method'] ?? '';

$tools = [
    [
        'name' => 'get_psb_info',
        'description' => 'Get Pondok Pesantren Babul Jannah admissions info, programs (SMP IT, SMA IT, Takhasus), fees, and contact details.',
        'inputSchema' => [
            'type' => 'object',
            'properties' => new stdClass(),
        ],
    ],
    [
        'name' => 'get_active_waves',
        'description' => 'List active PSB registration waves (gelombang) and schedules.',
        'inputSchema' => [
            'type' => 'object',
            'properties' => new stdClass(),
        ],
    ],
    [
        'name' => 'get_latest_news',
        'description' => 'Get latest news and announcements from Pondok Pesantren Babul Jannah.',
        'inputSchema' => [
            'type' => 'object',
            'properties' => [
                'limit' => [
                    'type' => 'integer',
                    'description' => 'Maximum number of news articles to return (1-10).',
                    'default' => 5,
                ],
            ],
        ],
    ],
];

function mcp_ok($id, $result) {
    echo json_encode(['jsonrpc' => '2.0', 'id' => $id, 'result' => $result], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit();
}

function mcp_err($id, $code, $message) {
    echo json_encode(['jsonrpc' => '2.0', 'id' => $id, 'error' => ['code' => $code, 'message' => $message]], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit();
}

switch ($method) {
    case 'initialize':
        mcp_ok($id, [
            'protocolVersion' => '2025-03-26',
            'capabilities' => [
                'tools' => ['listChanged' => false],
                'resources' => ['subscribe' => false, 'listChanged' => false],
            ],
            'serverInfo' => [
                'name' => 'ponpes-babul-jannah-psb',
                'version' => '1.0.0',
            ],
        ]);
        break;

    case 'notifications/initialized':
        http_response_code(202);
        exit();

    case 'tools/list':
        mcp_ok($id, ['tools' => $tools]);
        break;

    case 'tools/call':
        $params = $req['params'] ?? [];
        $tool_name = $params['name'] ?? '';
        $args = $params['arguments'] ?? [];

        if ($tool_name === 'get_psb_info') {
            $data = [
                'institution' => 'Pondok Pesantren Babul Jannah',
                'location' => 'Kota Dumai, Riau, Indonesia',
                'tahun_ajaran' => get_tahun_ajaran_aktif(),
                'biaya_tes_pendaftaran' => get_biaya_tes(),
                'programs' => ['SMP IT (Terakreditasi A)', 'SMA IT', 'Takhasus Al-Qur\'an 30 Juz'],
                'urls' => [
                    'home' => 'https://ponpesbabuljannah.com/',
                    'formulir' => 'https://ponpesbabuljannah.com/formulir.php',
                    'status' => 'https://ponpesbabuljannah.com/status.php',
                    'profil' => 'https://ponpesbabuljannah.com/profil.php',
                    'kontak' => 'https://ponpesbabuljannah.com/kontak.php',
                    'syarat_ketentuan' => 'https://ponpesbabuljannah.com/syarat-ketentuan.php',
                ],
                'contact' => [
                    'whatsapp' => '+6281170789988',
                    'email' => 'pondokpesantrenbabuljannah2023@gmail.com',
                ],
            ];
            mcp_ok($id, ['content' => [['type' => 'text', 'text' => json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)]]]);
        } elseif ($tool_name === 'get_active_waves') {
            $waves = [];
            try {
                $stmt = $db->query("SELECT id, nama_gelombang, tahun_ajaran, tgl_buka, tgl_tutup, tgl_ujian, tgl_pengumuman, jenjang_dibuka FROM gelombang WHERE status = 'aktif' AND tgl_tutup >= CURDATE() ORDER BY tgl_buka ASC");
                $waves = $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
            } catch (Throwable $e) {}
            mcp_ok($id, ['content' => [['type' => 'text', 'text' => json_encode(['active_waves' => $waves], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)]]]);
        } elseif ($tool_name === 'get_latest_news') {
            $limit = max(1, min(10, (int)($args['limit'] ?? 5)));
            $news = [];
            try {
                $stmt = $db->prepare("SELECT id, judul, kategori, tanggal, created_at FROM berita ORDER BY id DESC LIMIT :lim");
                $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
                $stmt->execute();
                $news = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
            } catch (Throwable $e) {}
            mcp_ok($id, ['content' => [['type' => 'text', 'text' => json_encode(['news' => $news], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)]]]);
        } else {
            mcp_err($id, -32601, "Unknown tool: {$tool_name}");
        }
        break;

    default:
        mcp_err($id, -32601, "Method not found: {$method}");
}
