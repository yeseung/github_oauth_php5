<?php
session_start();
require_once __DIR__ . '/config.php';

if (defined('FORCE_HTTPS') && FORCE_HTTPS) {
    if (empty($_SERVER['HTTPS']) || $_SERVER['HTTPS'] === 'off') {
        $httpsUrl = 'https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
        header('Location: ' . $httpsUrl);
        exit;
    }
}

$user = isset($_SESSION['user']) ? $_SESSION['user'] : null;
?>
<!DOCTYPE html>
<html lang="ko">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>GitHub Login (PHP5)</title>
<style>
body { font-family: system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, sans-serif; margin: 24px; }
.btn { display:inline-block; padding:10px 14px; border:1px solid #000; text-decoration:none; }
.card { border:1px solid #ddd; padding:16px; border-radius:8px; max-width:640px; }
.row { margin-top: 16px; }
small { color:#666; }
pre { background:#f8f8f8; padding:12px; overflow:auto; }
</style>
</head>
<body>
<h1>GitHub 로그인 데모 (PHP5)</h1>

<?php if (!$user): ?>
    <div class="card">
        <p>아래 버튼을 눌러 GitHub 계정으로 로그인하세요.</p>
        <p class="row">
            <a class="btn" href="github_login.php">Sign in with GitHub</a>
        </p>
        <p class="row"><small>테스트 후, <code>config.php</code>의 BASE_URL 및 GitHub OAuth 설정의 Callback URL을 꼭 일치시키세요.</small></p>
    </div>
<?php else: ?>
    <div class="card">
        <h2>로그인 완료 🎉</h2>
        <?php if (!empty($user['avatar_url'])): ?>
            <p><img src="<?php echo htmlspecialchars($user['avatar_url'], ENT_QUOTES, 'UTF-8'); ?>" width="80" height="80" alt="avatar" style="border-radius:50%;"></p>
        <?php endif; ?>
        <p><strong><?php echo htmlspecialchars($user['nickname'], ENT_QUOTES, 'UTF-8'); ?></strong> 님 환영합니다.</p>
        <?php if (!empty($user['email'])): ?>
            <p>Email: <?php echo htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8'); ?></p>
        <?php endif; ?>
        <p>Provider: GitHub</p>
        <p class="row"><a class="btn" href="logout.php">로그아웃</a></p>
        <h3>세션 내용</h3>
        <pre><?php echo htmlspecialchars(print_r($_SESSION, true), ENT_QUOTES, 'UTF-8'); ?></pre>
    </div>
<?php endif; ?>

</body>
</html>
