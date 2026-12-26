<?php
require 'config.php';require 'includes/layout.php';auth();
if(!is_admin()){http_response_code(403);die('Halaman ini hanya untuk admin');}
$pdo=db();$saya=(int)$_SESSION['u']['id'];$msg=$_SESSION['msg']??'';unset($_SESSION['msg']);
if($_SERVER['REQUEST_METHOD']==='POST'){chk();
 try{
  $id=(int)($_POST['id']??0);
  if(($_POST['a']??'')==='del'){
   if($id===$saya)throw new Exception('Akun yang sedang dipakai tidak bisa dihapus');
   $pdo->beginTransaction();
   $pdo->prepare('UPDATE agenda SET created_by=NULL WHERE created_by=?')->execute([$id]);
   $pdo->prepare('DELETE FROM users WHERE id=?')->execute([$id]);
   $pdo->commit();
   $_SESSION['msg']='Pengguna dihapus.';
  }else{
   $nama=trim($_POST['nama']??'');$un=trim($_POST['username']??'');$pw=$_POST['password']??'';
   $role=($_POST['role']??'')==='admin'?'admin':'user';
   if($nama===''||strlen($nama)>100)throw new Exception('Nama wajib diisi, maksimal 100 karakter');
   if(!preg_match('/^[A-Za-z0-9_.]{3,50}$/',$un))throw new Exception('Username 3-50 karakter: huruf, angka, titik, atau garis bawah');
   if((!$id||$pw!=='')&&strlen($pw)<8)throw new Exception('Password minimal 8 karakter');
   if($id===$saya&&$role!=='admin')throw new Exception('Peran akun sendiri tidak bisa diturunkan');
   $c=$pdo->prepare('SELECT COUNT(*) FROM users WHERE username=? AND id<>?');$c->execute([$un,$id]);
   if($c->fetchColumn())throw new Exception('Username sudah dipakai');
   if($id){
    $pdo->prepare('UPDATE users SET nama=?,username=?,role=? WHERE id=?')->execute([$nama,$un,$role,$id]);
    if($pw!==''){$h=password_hash($pw,PASSWORD_DEFAULT);
     $pdo->prepare('UPDATE users SET password_hash=? WHERE id=?')->execute([$h,$id]);
     if($id===$saya)$_SESSION['u']['v']=md5($h);}
   }else{
    $pdo->prepare('INSERT INTO users (username,password_hash,nama,role) VALUES (?,?,?,?)')->execute([$un,password_hash($pw,PASSWORD_DEFAULT),$nama,$role]);
   }
   $_SESSION['msg']='Pengguna tersimpan.';
  }
  header('Location: pengguna.php');exit;
 }catch(Exception $x){if($pdo->inTransaction())$pdo->rollBack();$msg='Gagal: '.$x->getMessage();}
}
$edit=null;if(isset($_GET['edit'])){$s=$pdo->prepare('SELECT id,nama,username,role FROM users WHERE id=?');$s->execute([(int)$_GET['edit']]);$edit=$s->fetch()?:null;}
head('Kelola Pengguna');
if($msg)echo '<div class="card msg">'.e($msg).'</div>';
if($edit||isset($_GET['new'])){
 // saat gagal simpan, isian sebelumnya tetap tampil
 $v=function($k)use($edit){return e($_POST[$k]??$edit[$k]??'');};
 $r=$_POST['role']??$edit['role']??'user';
 echo '<form class="card" method="post" style="margin-bottom:14px" autocomplete="off"><b>'.($edit?'Ubah':'Tambah').' pengguna</b><input type="hidden" name="t" value="'.e(csrf()).'"><input type="hidden" name="id" value="'.(int)($edit['id']??0).'">';
 echo '<label>Nama lengkap</label><input name="nama" maxlength="100" value="'.$v('nama').'" required>';
 echo '<label>Username</label><input name="username" maxlength="50" value="'.$v('username').'" required>';
 echo '<label>'.($edit?'Password baru (kosongkan jika tidak diubah)':'Password (minimal 8 karakter)').'</label><input type="password" name="password" minlength="8" autocomplete="new-password"'.($edit?'':' required').'>';
 echo '<label>Peran</label><select name="role"><option value="user"'.($r==='user'?' selected':'').'>Pengguna (lihat saja)</option><option value="admin"'.($r==='admin'?' selected':'').'>Administrator</option></select>';
 echo '<div style="margin-top:14px"><button class="btn">Simpan</button> <a class="btn s" href="pengguna.php">Batal</a></div></form>';
}
echo '<div style="margin-bottom:10px"><a class="btn" href="pengguna.php?new=1">+ Tambah pengguna</a></div>';
echo '<div class="card tw"><table><tr><th>Nama</th><th>Username</th><th>Peran</th><th></th></tr>';
foreach($pdo->query('SELECT id,nama,username,role FROM users ORDER BY nama') as $u){
 echo '<tr><td>'.e($u['nama']).'</td><td>'.e($u['username']).'</td><td><span class="bd">'.($u['role']==='admin'?'Administrator':'Pengguna').'</span></td><td class="nw"><a class="btn e" href="pengguna.php?edit='.$u['id'].'">Ubah</a>';
 if((int)$u['id']!==$saya)echo ' <form method="post" style="display:inline" onsubmit="return confirm(\'Hapus pengguna ini?\')"><input type="hidden" name="t" value="'.e(csrf()).'"><input type="hidden" name="a" value="del"><input type="hidden" name="id" value="'.$u['id'].'"><button class="btn d">Hapus</button></form>';
 echo '</td></tr>';
}
echo '</table></div>';foot();
