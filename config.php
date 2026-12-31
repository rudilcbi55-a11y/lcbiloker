<?php
session_start();
date_default_timezone_set('Asia/Jakarta');
$DB_HOST='127.0.0.1'; $DB_NAME='lcb_recruitment'; $DB_USER='root'; $DB_PASS='';
try { $pdo=new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4",$DB_USER,$DB_PASS,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]); }
catch(Throwable $e){ http_response_code(500); die('Database belum siap. Import database.sql melalui phpMyAdmin, lalu refresh. Detail: '.htmlspecialchars($e->getMessage())); }
function h($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function admin(){if(empty($_SESSION['admin_id'])){header('Location: login.php');exit;}}
function base_url(){ $https=(!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off'); return ($https?'https':'http').'://'.($_SERVER['HTTP_HOST']??'localhost').rtrim(dirname($_SERVER['SCRIPT_NAME']),'/\\'); }
?>
