<?php
require_once __DIR__ . '/helpers.php';

class Auth {
  public static function login($email, $password) {
    $pdo = db();
    $stmt = $pdo->prepare('SELECT id, name, email, role, password_hash FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password_hash'])) {
      start_session();
      $_SESSION['user'] = [
        'id' => $user['id'],
        'name' => $user['name'],
        'email' => $user['email'],
        'role' => $user['role'],
      ];
      return true;
    }
    return false;
  }

  public static function logout() {
    start_session();
    $_SESSION = [];
    session_destroy();
  }
}
