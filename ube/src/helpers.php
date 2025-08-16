<?php
function config() {
  static $cfg;
  if (!$cfg) {
    $path = __DIR__ . '/../config/config.php';
    if (!file_exists($path)) {
      $path = __DIR__ . '/../config/config.php';
    }
    $cfg = require $path;
  }
  return $cfg;
}

function db() {
  static $db;
  if (!$db) {
    require_once __DIR__ . '/Database.php';
    $db = new Database(config());
  }
  return $db->pdo();
}

function start_session() {
  if (session_status() === PHP_SESSION_NONE) {
    session_start();
  }
}

function csrf_token() {
  start_session();
  if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
  }
  return $_SESSION['csrf_token'];
}

function csrf_validate($token) {
  start_session();
  return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function redirect($path) {
  $base = rtrim(config()['app']['base_url'], '/');
  if ($base) $path = $base . $path;
  header('Location: ' . $path);
  exit;
}

function e($str) { return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8'); }

function require_login() {
  start_session();
  if (empty($_SESSION['user'])) {
    redirect('/index.php');
  }
}

function user() {
  start_session();
  return $_SESSION['user'] ?? null;
}

function require_role($roles) {
  $u = user();
  if (!$u || !in_array($u['role'], (array)$roles, true)) {
    http_response_code(403);
    echo 'Forbidden';
    exit;
  }
}
