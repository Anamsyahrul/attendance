<?php
function csrf_token() {
  if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
  }
  return $_SESSION['csrf'];
}
function csrf_field() {
  $t = htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8');
  echo "<input type='hidden' name='csrf' value='{$t}'>";
}
function csrf_verify() {
  if (($_POST['csrf'] ?? '') !== ($_SESSION['csrf'] ?? '')) {
    http_response_code(400);
    die('Invalid CSRF token');
  }
}