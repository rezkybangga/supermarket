<?php
// middleware.php
require_once 'config/db.php';

/* =====================
   NORMALISASI USER
===================== */
if(!isset($_SESSION['user'])){
  header("Location: login.php");
  exit;
}

if(is_string($_SESSION['user'])){
  $_SESSION['user'] = [
    'username' => $_SESSION['user'],
    'role'     => 'kasir'
  ];
}

$_SESSION['user']['role'] = $_SESSION['user']['role'] ?? 'kasir';

/* =====================
   FUNCTION ROLE CHECK
===================== */
function only($roles = []){
  if(!in_array($_SESSION['user']['role'], $roles)){
    http_response_code(403);
    echo "<h3 style='padding:40px'>⛔ Akses ditolak</h3>";
    exit;
  }
}
