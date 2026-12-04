<?php
if (defined('POS_DB_LOADED')) {
  return;
}
define('POS_DB_LOADED', true);

date_default_timezone_set('Asia/Jakarta');

if (!function_exists('posEnv')) {
  function posEnv(array $keys, $default = null)
  {
    foreach ($keys as $key) {
      $val = getenv($key);
      if ($val !== false && $val !== '') {
        return $val;
      }
      if (isset($_ENV[$key]) && $_ENV[$key] !== '') {
        return $_ENV[$key];
      }
      if (isset($_SERVER[$key]) && $_SERVER[$key] !== '') {
        return $_SERVER[$key];
      }
    }
    return $default;
  }
}

$dbHost = posEnv(['DB_HOST', 'TIDB_HOST', 'MYSQL_HOST'], 'localhost');
$defaultPort = (strpos($dbHost, 'tidbcloud.com') !== false) ? '4000' : '3306';
$dbPort = posEnv(['DB_PORT', 'TIDB_PORT', 'MYSQL_PORT'], $defaultPort);
$dbName = posEnv(['DB_NAME', 'DB_DATABASE', 'TIDB_DATABASE', 'MYSQL_DATABASE'], 'pos_sembako');
$dbUser = posEnv(['DB_USER', 'DB_USERNAME', 'TIDB_USER', 'MYSQL_USER'], 'root');
$dbPass = posEnv(['DB_PASS', 'DB_PASSWORD', 'TIDB_PASSWORD', 'MYSQL_PASSWORD'], '');

$sslFlag = strtolower((string) posEnv(['DB_SSL', 'TIDB_SSL'], ''));
$useSsl = in_array($sslFlag, ['1', 'true', 'yes', 'required'], true)
  || (strpos($dbHost, 'tidbcloud.com') !== false)
  || ($dbHost !== 'localhost' && $dbHost !== '127.0.0.1' && $sslFlag !== 'false' && $sslFlag !== '0');

$options = [
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

if ($useSsl && defined('PDO::MYSQL_ATTR_SSL_CA')) {
  $caCandidates = [
    posEnv(['DB_SSL_CA', 'MYSQL_ATTR_SSL_CA'], ''),
    __DIR__ . '/tidb-ca.pem',
    '/etc/ssl/certs/ca-certificates.crt',
    '/etc/pki/tls/certs/ca-bundle.crt',
  ];
  foreach ($caCandidates as $caPath) {
    if ($caPath !== '' && file_exists($caPath)) {
      $options[PDO::MYSQL_ATTR_SSL_CA] = $caPath;
      break;
    }
  }
  if (defined('PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT')) {
    $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = true;
  }
}

$dsn = "mysql:host={$dbHost};port={$dbPort};dbname={$dbName};charset=utf8mb4";
$pdo = new PDO($dsn, $dbUser, $dbPass, $options);

try {
  $pdo->exec("SET time_zone = '+07:00'");
} catch (PDOException $e) {
  // Ignore if server disallows session time_zone change
}

/* SESSION AMAN (DB-backed untuk serverless Vercel & kompatibel lokal) */
if (session_status() === PHP_SESSION_NONE) {
  require_once __DIR__ . '/session_handler.php';

  $sessionLifetime = 86400;
  ini_set('session.gc_maxlifetime', (string) $sessionLifetime);

  $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
    || (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443);

  session_set_cookie_params([
    'lifetime' => $sessionLifetime,
    'path' => '/',
    'secure' => $isHttps,
    'httponly' => true,
    'samesite' => 'Lax',
  ]);

  $sessionHandler = new DbSessionHandler($pdo, $sessionLifetime);
  session_set_save_handler($sessionHandler, true);
  session_start();
}

require_once __DIR__ . '/app_helpers.php';
