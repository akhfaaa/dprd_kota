<?php
require 'config.php';require 'includes/layout.php';auth();
$m=$_GET['m']??'';if(!isset($MOD[$m]))die('Modul tidak ditemukan');
list($title,$F)=$MOD[$m];$pdo=db();$msg='';$adm=is_admin();
if(isset($_SESSION['msg'])){$msg=$_SESSION['msg'];unset($_SESSION['msg']);}
$R=[];foreach($F as $f)if(isref($f[2])){$t=substr($f[2],4);$c=$t==='peserta'?'nama':'judul';$R[$t]=$pdo->query("SELECT id,$c FROM $t ORDER BY id DESC")->fetchAll(PDO::FETCH_KEY_PAIR);}
if($_SERVER['REQUEST_METHOD']==='POST'&&$adm){chk();
 try{
  if(($_POST['a']??'')==='del'){$id=(int)$_POST['id'];
   $files=[];$w=['dokumentasi'=>'d.id=?','rapat'=>'d.rapat_id=?','agenda'=>'r.agenda_id=?'];
   if(isset($w[$m])){$o=$pdo->prepare("SELECT d.file_path FROM dokumentasi d JOIN rapat r ON r.id=d.rapat_id WHERE {$w[$m]}");$o->execute([$id]);$files=$o->fetchAll(PDO::FETCH_COLUMN);}
   $pdo->prepare("DELETE FROM $m WHERE id=?")->execute([$id]);
   foreach($files as $p)if($p&&is_file($p))unlink($p);
   $msg='Data dihapus.';
  }else{
   $id=(int)($_POST['id']??0);$cols=[];$vals=[];
   foreach($F as $f){$n=$f[0];
    if($f[2]==='file'){
     if(!empty($_FILES[$n]['name'])){
      if($_FILES[$n]['error']!==0)throw new Exception('Unggah foto gagal. Ukuran maksimal 5 MB');
      $info=@getimagesize($_FILES[$n]['tmp_name']);$mt=$info['mime']??'';$ext=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$mt]??null;
      if(!$ext||$_FILES[$n]['size']>5000000)throw new Exception('Foto harus JPG/PNG/WEBP, maks 5 MB');
      $p='uploads/'.bin2hex(random_bytes(8)).'.'.$ext;move_uploaded_file($_FILES[$n]['tmp_name'],$p);$cols[]=$n;$vals[]=$p;}
     continue;}
    $v=trim($_POST[$n]??'');if(isref($f[2]))$v=(int)$v;if($v===''&&in_array($f[2],['date','time'],true))$v=null;
    if(isref($f[2])&&!isset($R[substr($f[2],4)][$v]))throw new Exception($f[1].' belum dipilih. Isi data '.$f[1].' terlebih dahulu');
    $cols[]=$n;$vals[]=$v;}
   if($m==='undangan'||$m==='kehadiran'){$c=$pdo->prepare("SELECT COUNT(*) FROM $m WHERE rapat_id=? AND peserta_id=? AND id<>?");$c->execute([(int)$_POST['rapat_id'],(int)$_POST['peserta_id'],$id]);if($c->fetchColumn())throw new Exception('Peserta ini sudah tercatat pada rapat tersebut');}
   if($m==='notulen'){$c=$pdo->prepare('SELECT COUNT(*) FROM notulen WHERE rapat_id=? AND id<>?');$c->execute([(int)$_POST['rapat_id'],$id]);if($c->fetchColumn())throw new Exception('Rapat ini sudah punya notulen. Ubah notulen yang ada');}
   $lama=null;if($id&&$m==='dokumentasi'&&in_array('file_path',$cols,true)){$o=$pdo->prepare('SELECT file_path FROM dokumentasi WHERE id=?');$o->execute([$id]);$lama=$o->fetchColumn();}
   if(!$id&&$m==='agenda'){$cols[]='created_by';$vals[]=$_SESSION['u']['id'];}
   if($id){$pdo->prepare("UPDATE $m SET ".implode(',',array_map(function($c){return "$c=?";},$cols))." WHERE id=?")->execute(array_merge($vals,[$id]));}
   else{$pdo->prepare("INSERT INTO $m (".implode(',',$cols).") VALUES (".implode(',',array_fill(0,count($cols),'?')).")")->execute($vals);}
   if($lama&&is_file($lama))unlink($lama);
   $msg='Data tersimpan.';}
  $_SESSION['msg']=$msg;header('Location: crud.php?m='.$m);exit;
 }catch(Exception $x){$msg='Gagal: '.$x->getMessage();}
}
$edit=null;if($adm&&isset($_GET['edit'])){$s=$pdo->prepare("SELECT * FROM $m WHERE id=?");$s->execute([(int)$_GET['edit']]);$edit=$s->fetch()?:null;}
head($title);
if($msg)echo '<div class="card msg">'.e($msg).'</div>';
if($adm&&($edit||isset($_GET['new']))){
 echo '<form class="card" method="post" enctype="multipart/form-data" style="margin-bottom:14px"><b>'.($edit?'Ubah':'Tambah').' '.e($title).'</b><input type="hidden" name="t" value="'.e(csrf()).'"><input type="hidden" name="id" value="'.(int)($edit['id']??0).'">';
 foreach($F as $f){$n=$f[0];$t=$f[2];$v=$edit[$n]??'';echo '<label>'.e($f[1]).'</label>';
  if($t==='area')echo '<textarea name="'.$n.'" rows="4">'.e($v).'</textarea>';
  elseif($t==='file')echo '<input type="file" name="'.$n.'" accept="image/*">';
  elseif(is_array($t)){echo '<select name="'.$n.'">';foreach($t as $o)echo '<option'.($o==$v?' selected':'').'>'.e($o).'</option>';echo '</select>';}
  elseif(isref($t)){echo '<select name="'.$n.'">';foreach($R[substr($t,4)] as $i=>$l)echo '<option value="'.$i.'"'.($i==$v?' selected':'').'>'.e($l).'</option>';echo '</select>';}
  else echo '<input type="'.$t.'" name="'.$n.'" value="'.e($t==='time'?substr((string)$v,0,5):$v).'" required>';}
 echo '<div style="margin-top:14px"><button class="btn">Simpan</button> <a class="btn s" href="crud.php?m='.$m.'">Batal</a></div></form>';}
if($adm)echo '<div class="np" style="margin-bottom:10px"><a class="btn" href="crud.php?m='.$m.'&new=1">+ Tambah '.e($title).'</a></div>';else echo '<p class="mu">Mode lihat saja (user).</p>';
echo '<div class="card tw"><table><tr>';foreach($F as $f)echo '<th>'.e($f[1]).'</th>';if($adm)echo '<th></th>';echo '</tr>';
$rows=$pdo->query("SELECT * FROM $m ORDER BY id DESC")->fetchAll();
foreach($rows as $r){echo '<tr>';
 foreach($F as $f){$v=$r[$f[0]];$t=$f[2];
  if(isref($t))$o=e($R[substr($t,4)][$v]??'-');
  elseif($t==='file')$o=$v?'<a href="'.e($v).'" target="_blank"><img class="th" src="'.e($v).'" alt=""></a><br><a class="btn s np" href="download.php?id='.(int)$r['id'].'">Download</a>':'-';
  elseif($t==='date')$o=tgl($v);
  elseif($f[0]==='status')$o='<span class="bd">'.e($v).'</span>';
  elseif($t==='area')$o=nl2br(e($v));
  else $o=e($v);
  echo '<td>'.$o.'</td>';}
 if($adm)echo '<td class="nw np"><a class="btn e" href="crud.php?m='.$m.'&edit='.$r['id'].'">Ubah</a><form method="post" style="display:inline" onsubmit="return confirm(\'Hapus data ini?\')"><input type="hidden" name="t" value="'.e(csrf()).'"><input type="hidden" name="a" value="del"><input type="hidden" name="id" value="'.$r['id'].'"><button class="btn d">Hapus</button></form></td>';
 echo '</tr>';}
if(!$rows)echo '<tr><td colspan="9">Belum ada data.</td></tr>';
echo '</table></div>';foot();
