<?php
require 'config.php';require 'includes/layout.php';auth();
$msg=$_SESSION['msg']??'';unset($_SESSION['msg']);
if($_SERVER['REQUEST_METHOD']==='POST'){chk();
 $id=(int)$_SESSION['u']['id'];$lama=$_POST['lama']??'';$baru=$_POST['baru']??'';
 $s=db()->prepare('SELECT password_hash FROM users WHERE id=?');$s->execute([$id]);
 if(!password_verify($lama,(string)$s->fetchColumn()))$msg='Gagal: password lama salah';
 elseif(strlen($baru)<8)$msg='Gagal: password baru minimal 8 karakter';
 elseif($baru!==($_POST['ulang']??''))$msg='Gagal: ulangan password baru tidak sama';
 else{
  $h=password_hash($baru,PASSWORD_DEFAULT);
  db()->prepare('UPDATE users SET password_hash=? WHERE id=?')->execute([$h,$id]);
  session_regenerate_id(true);$_SESSION['u']['v']=md5($h);
  $_SESSION['msg']='Password berhasil diganti.';header('Location: password.php');exit;
 }
}
head('Ganti Password');
if($msg)echo '<div class="card msg">'.e($msg).'</div>';
echo '<form class="card" method="post" style="max-width:420px"><input type="hidden" name="t" value="'.e(csrf()).'">';
echo '<label>Password lama</label><input type="password" name="lama" autocomplete="current-password" required>';
echo '<label>Password baru (minimal 8 karakter)</label><input type="password" name="baru" minlength="8" autocomplete="new-password" required>';
echo '<label>Ulangi password baru</label><input type="password" name="ulang" minlength="8" autocomplete="new-password" required>';
echo '<div style="margin-top:14px"><button class="btn">Ganti password</button></div></form>';
foot();
