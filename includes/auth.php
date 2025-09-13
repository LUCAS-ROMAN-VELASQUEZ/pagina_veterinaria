<?php
// includes/auth.php

// Inicia sesión si no está iniciada
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

/* ==================== Utilidades de path/URL ==================== */

/**
 * Devuelve el path base del proyecto tomando el primer segmento
 * del SCRIPT_NAME. Ej: "/pagina_veterinaria".
 */
function app_base_path(): string {
  $script = $_SERVER['SCRIPT_NAME'] ?? '/';
  $parts  = explode('/', trim($script, '/'));          // ["pagina_veterinaria","panel","gestor.php"]
  $base   = isset($parts[0]) && $parts[0] !== '' ? '/' . $parts[0] : '';
  return $base;                                        // "/pagina_veterinaria" o ""
}

/** URL absoluta del proyecto + ruta relativa (normaliza la barra). */
function app_url(string $relative = ''): string {
  $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
  $host   = $_SERVER['HTTP_HOST'] ?? 'localhost';
  $base   = app_base_path();
  $path   = '/' . ltrim($relative, '/');
  return "{$scheme}://{$host}{$base}{$path}";
}

/**
 * Igual que app_url, pero el nombre ayuda a recordar que lo usamos
 * para construir rutas internas de la app.
 */
function app_path(string $relative = ''): string {
  return app_url($relative);
}

/** Redirección a una ruta del proyecto. */
function redirect(string $relativePath): void {
  header('Location: ' . app_url($relativePath));
  exit;
}

/* ==================== Sesión y roles ==================== */

/** Devuelve el ID de usuario logueado (o null). */
function current_user_id(): ?int {
  return isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
}

/** Devuelve el nombre de usuario (o null). */
function current_user_name(): ?string {
  return $_SESSION['user_name'] ?? null;
}

/**
 * Devuelve el rol actual. Soporta ambas claves por compatibilidad:
 * 'user_role' (recomendado) o 'user_rol' (antiguo).
 */
function current_user_role(): ?string {
  return $_SESSION['user_role'] ?? $_SESSION['user_rol'] ?? null;
}

/** Exige que haya sesión iniciada; si no, vuelve al login. */
function require_login(): void {
  if (empty($_SESSION['user_id'])) {
    redirect('index.php?error=' . rawurlencode('Inicia sesión'));
  }
}

/**
 * Exige uno o varios roles. Ejemplos:
 *   require_role('gestor');
 *   require_role(['gestor','veterinario']);
 */
function require_role($roles): void {
  if (empty($_SESSION['user_id'])) {
    redirect('index.php?error=' . rawurlencode('Inicia sesión'));
  }
  $rol = current_user_role();
  if (is_string($roles)) { $roles = [$roles]; }
  if (!in_array($rol, $roles, true)) {
    redirect('index.php?error=' . rawurlencode('No autorizado'));
  }
}

/* ==================== Atajos prácticos ==================== */

/** URL absoluta al logout. */
function logout_path(): string {
  return app_path('/auth/logout.php');
}

/** URL absoluta al panel según rol actual. */
function panel_path(): string {
  $role = current_user_role();
  return app_path($role === 'gestor' ? '/panel/gestor.php' : '/panel/veterinario.php');
}

/* Alias por compatibilidad con código antiguo que llamaba panel_url(). */
function panel_url(): string {
  return panel_path();
}
