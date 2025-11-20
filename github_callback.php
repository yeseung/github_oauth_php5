<?php
// Exchange code -> access_token, fetch user, emails, save to DB, set session, redirect
session_start();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';

// CSRF state check
$state = safe_get($_GET, 'state');
if (!$state || !isset($_SESSION['oauth2_state']) || $state !== $_SESSION['oauth2_state']) {
    die('잘못된 접근입니다 (state mismatch).');
}
// one-time use
unset($_SESSION['oauth2_state']);

$code = safe_get($_GET, 'code');
if (!$code) {
    die('코드가 전달되지 않았습니다.');
}

// 1) code → access_token
$token_url = 'https://github.com/login/oauth/access_token';
$post = array(
    'client_id'     => GITHUB_CLIENT_ID,
    'client_secret' => GITHUB_CLIENT_SECRET,
    'code'          => $code,
    'redirect_uri'  => BASE_URL . '/github_callback.php'
);

$ch = curl_init($token_url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, array('Accept: application/json'));
$response = curl_exec($ch);
if ($response === false) {
    die('토큰 요청 실패: ' . curl_error($ch));
}
curl_close($ch);

$data = json_decode($response, true);
$access_token = safe_get($data, 'access_token');
if (!$access_token) {
    die('토큰 발급 실패: ' . htmlspecialchars($response, ENT_QUOTES, 'UTF-8'));
}

// 2) 토큰으로 사용자 정보 요청
$user_url = 'https://api.github.com/user';
$ch = curl_init($user_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, array(
    'User-Agent: PHP5-App',
    'Authorization: token ' . $access_token
));
$userJson = curl_exec($ch);
if ($userJson === false) {
    die('유저 정보 요청 실패: ' . curl_error($ch));
}
curl_close($ch);
$userInfo = json_decode($userJson, true);

$github_id  = safe_get($userInfo, 'id');
$login      = safe_get($userInfo, 'login');
$avatar_url = safe_get($userInfo, 'avatar_url');

// 3) 이메일 목록 요청 (비공개 이메일일 수 있으므로)
$email_url = 'https://api.github.com/user/emails';
$ch = curl_init($email_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, array(
    'User-Agent: PHP5-App',
    'Authorization: token ' . $access_token
));
$emailJson = curl_exec($ch);
if ($emailJson === false) {
    // 이메일 없을 수도 있으니 치명적 에러로 보지 않음
    $userEmails = array();
} else {
    $userEmails = json_decode($emailJson, true);
}
curl_close($ch);

$email = pickEmail($userEmails);

// 4) DB 저장 (upsert)
$mysqli = db_connect();

// Ensure unique key (oauth, oauth_id) exists
$mysqli->query("
    CREATE TABLE IF NOT EXISTS member (
        id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
        oauth VARCHAR(32) NOT NULL,
        oauth_id VARCHAR(64) NOT NULL,
        nickname VARCHAR(100) NOT NULL,
        email VARCHAR(191) DEFAULT NULL,
        avatar_url VARCHAR(255) DEFAULT NULL,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        UNIQUE KEY uniq_oauth_id (oauth, oauth_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
");

// upsert via ON DUPLICATE KEY
$sql = "INSERT INTO member (oauth, oauth_id, nickname, email, avatar_url)
        VALUES (?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE
          nickname = VALUES(nickname),
          email = VALUES(email),
          avatar_url = VALUES(avatar_url),
          updated_at = NOW()";

$stmt = $mysqli->prepare($sql);
if (!$stmt) {
    die('쿼리 준비 실패: ' . $mysqli->error);
}
$oauth = 'github';
$nickname = $login ? $login : ('user_' . $github_id);
$stmt->bind_param('sssss', $oauth, $github_id, $nickname, $email, $avatar_url);
if (!$stmt->execute()) {
    die('저장 실패: ' . $stmt->error);
}

// 5) 세션 저장
$_SESSION['user'] = array(
    'provider'   => 'github',
    'oauth_id'   => $github_id,
    'nickname'   => $nickname,
    'email'      => $email,
    'avatar_url' => $avatar_url,
);

$stmt->close();
$mysqli->close();

// 6) 리다이렉트
redirect('index.php');
