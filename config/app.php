<?php
session_start(); require_once __DIR__.'/database.php';
function e($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function user(){return $_SESSION['user']??null;}
function require_login(){if(!user()){ $dir=basename(dirname($_SERVER['PHP_SELF'])); header('Location: '.(in_array($dir,['admin','vet'],true)?'../login.php':'login.php')); exit;}}
function flash($m,$type='success'){$_SESSION['flash']=[$m,$type];}
function getflash(){ $x=$_SESSION['flash']??null; unset($_SESSION['flash']); return $x; }
?>
