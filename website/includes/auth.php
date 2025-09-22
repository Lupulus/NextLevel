<?php
// includes/auth.php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

function is_logged_in(): bool {
  return !empty($_SESSION['user_id']);
}

function user_role(): ?string {
  return $_SESSION['role'] ?? null; // ex: 'admin' ou 'user'
}

function is_admin(): bool {
  return user_role() === 'admin';
}

function require_login(string $redirect = '../authentification/login.php'): void {
  if (!is_logged_in()) {
    header('Location: ' . $redirect);
    exit;
  }
}

function require_admin(string $redirect = '/index.php'): void {
  if (!is_admin()) {
    header('Location: ' . $redirect);
    exit;
  }
}
