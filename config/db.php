<?php
$pdo = new PDO(
  "mysql:host=localhost;dbname=pos_sembako;charset=utf8",
  "root",
  "",
  [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
  ]
);

/* SESSION AMAN */
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
