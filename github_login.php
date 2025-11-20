<?php
session_start();
require_once __DIR__ . '/config.php';

$client_id = GITHUB_CLIENT_ID;
$redirect_uri = BASE_URL . '/github_callback.php';

// scope: user:email (public & private email list)
// state: basic CSRF protection token in session
$state = bin2hex(openssl_random_pseudo_bytes(16));
$_SESSION['oauth2_state'] = $state;

$params = http_build_query(array(
    'client_id'    => $client_id,
    'redirect_uri' => $redirect_uri,
    'scope'        => 'user:email',
    'state'        => $state
));

$authorizeURL = 'https://github.com/login/oauth/authorize?' . $params;
header('Location: ' . $authorizeURL);
exit;
