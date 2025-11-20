<?php
function redirect($url) {
    header('Location: ' . $url);
    exit;
}

function safe_get($arr, $key, $default = null) {
    return isset($arr[$key]) ? $arr[$key] : $default;
}

function pickEmail($emails) {
    // Try primary+verified first
    if (is_array($emails)) {
        foreach ($emails as $e) {
            if (!empty($e['primary']) && !empty($e['verified']) && !empty($e['email'])) {
                return $e['email'];
            }
        }
        // Otherwise any verified
        foreach ($emails as $e) {
            if (!empty($e['verified']) && !empty($e['email'])) {
                return $e['email'];
            }
        }
        // Otherwise first available
        foreach ($emails as $e) {
            if (!empty($e['email'])) {
                return $e['email'];
            }
        }
    }
    return null;
}
