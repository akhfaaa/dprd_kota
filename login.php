<?php
require 'config.php';$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){chk();
 $s=db()->prepare('SELECT * FROM users WHERE username=?');$s->execute([trim($_POST['username']??'')]);$u=$s->fetch();
 if($u&&password_verify($_POST['password']??'',$u['password_hash'])){session_regenerate_id(true);$_SESSION['u']=['id'=>$u['id'],'nama'=>$u['nama'],'role'=>$u['role'],'v'=>md5($u['password_hash'])];header('Location: index.php');exit;}
 $err='Username atau password salah.';}
?><!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login - Komisi I DPRD Banjarmasin</title><link rel="stylesheet" href="assets/style.css"></head>
<body class="lg"><div class="lb"><img src="assets/logo.png" alt="Logo DPRD Kota Banjarmasin"><h1>Manajemen Agenda &amp; Rapat</h1><p class="mu">Komisi I DPRD Kota Banjarmasin</p>
<form method="post"><input type="hidden" name="t" value="<?=e(csrf())?>"><label>Username</label><input name="username" required autofocus><label>Password</label><input type="password" name="password" required>
<div class="err"><?=e($err)?></div><button class="btn" style="width:100%">Masuk</button></form></div></body></html>
