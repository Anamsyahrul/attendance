<?php
class Auth {
  public static function check() {
    return isset($_SESSION['user']);
  }
  public static function user() {
    return $_SESSION['user'] ?? null;
  }
  public static function requireRole($roles = []) {
    if (!self::check() || !in_array(self::user()['role'], $roles)) {
      header('Location: /pkl-tracker/public/?route=login');
      exit;
    }
  }
}