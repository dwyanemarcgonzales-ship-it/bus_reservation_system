<?php
session_start();

define('API_BASE_URL', 'http://localhost:5000/api/');

function api_request($endpoint, $method='GET', $data=null) {
    $url = API_BASE_URL . ltrim($endpoint, '/');
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
    if ($data !== null) {
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    }
    $body = curl_exec($ch);
    if ($body === false) {
        $err = curl_error($ch);
        curl_close($ch);
        die("<h2>API Connection Error</h2><p>Bus Reservation API is not running. Start it first at <b>http://localhost:5000/api/health.php</b>.</p><p>$err</p>");
    }
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    $json = json_decode($body, true);
    if ($json === null) {
        die("<h2>API Error</h2><pre>".htmlspecialchars($body)."</pre>");
    }
    if ($code >= 400 || (isset($json['success']) && !$json['success'])) {
        return $json;
    }
    return $json;
}
function api_health_check() {
    $res = api_request('health.php');
    return isset($res['success']) && $res['success'];
}
function require_login() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: index.php');
        exit;
    }
}
function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
?>