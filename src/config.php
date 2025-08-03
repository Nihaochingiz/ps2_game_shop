<?php
$host = 'db';
$dbname = 'ps2_games_db';
$username = 'ps2_user';
$password = 'mysecretpassword';

// Настройки IGDB API
define('IGDB_CLIENT_ID', getenv('IGDB_CLIENT_ID'));
define('IGDB_CLIENT_SECRET', getenv('IGDB_CLIENT_SECRET'));
define('IGDB_ACCESS_TOKEN', '');

// Получаем токен для IGDB API
function getIgdbToken() {
    $url = 'https://id.twitch.tv/oauth2/token';
    $data = [
        'client_id' => IGDB_CLIENT_ID,
        'client_secret' => IGDB_CLIENT_SECRET,
        'grant_type' => 'client_credentials'
    ];

    $options = [
        'http' => [
            'header' => "Content-type: application/x-www-form-urlencoded\r\n",
            'method' => 'POST',
            'content' => http_build_query($data)
        ]
    ];

    $context = stream_context_create($options);
    $result = file_get_contents($url, false, $context);
    $response = json_decode($result, true);
    
    return $response['access_token'] ?? '';
}

// Инициализируем токен
if (IGDB_CLIENT_ID && IGDB_CLIENT_SECRET) {
    define('IGDB_ACCESS_TOKEN', getIgdbToken());
}

// Подключение к PostgreSQL
try {
    $pdo = new PDO("pgsql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Could not connect to the database: " . $e->getMessage());
}

// Функция для получения обложки игры из IGDB
function getGameCover($gameTitle) {
    if (!IGDB_ACCESS_TOKEN) return 'images/ps2-default.jpg';
    
    $url = 'https://api.igdb.com/v4/covers';
    $data = "fields url; search \"$gameTitle\"; where game.version_parent = null & game.platform = 8; limit 1;";
    
    $options = [
        'http' => [
            'header' => [
                'Client-ID: ' . IGDB_CLIENT_ID,
                'Authorization: Bearer ' . IGDB_ACCESS_TOKEN,
                'Content-Type: text/plain'
            ],
            'method' => 'POST',
            'content' => $data
        ]
    ];

    try {
        $context = stream_context_create($options);
        $result = file_get_contents($url, false, $context);
        $response = json_decode($result, true);
        
        if (!empty($response[0]['url'])) {
            return 'https:' . str_replace('t_thumb', 't_cover_big', $response[0]['url']);
        }
    } catch (Exception $e) {
        error_log("IGDB API error: " . $e->getMessage());
    }
    
    return 'images/ps2-default.jpg';
}
?>