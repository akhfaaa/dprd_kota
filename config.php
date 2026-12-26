<?php
session_start();
define('DB_HOST','localhost'); define('DB_NAME','web_dprdkota'); define('DB_USER','root'); define('DB_PASS','');
function db(){static $p=null;if(!$p)$p=new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4',DB_USER,DB_PASS,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);return $p;}
function e($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
// Akun diperiksa ulang tiap halaman: akun yang dihapus atau passwordnya direset langsung keluar
function auth(){
 if(!empty($_SESSION['u'])){$s=db()->prepare('SELECT nama,role,password_hash FROM users WHERE id=?');$s->execute([$_SESSION['u']['id']]);$u=$s->fetch();
  if($u&&($_SESSION['u']['v']??'')===md5($u['password_hash'])){$_SESSION['u']['nama']=$u['nama'];$_SESSION['u']['role']=$u['role'];return;}
  $_SESSION=[];}
 header('Location: login.php');exit;}
function is_admin(){return ($_SESSION['u']['role']??'')==='admin';}
function csrf(){if(empty($_SESSION['t']))$_SESSION['t']=bin2hex(random_bytes(16));return $_SESSION['t'];}
function chk(){if(!hash_equals($_SESSION['t']??'',$_POST['t']??''))die('Token tidak valid');}
function tgl($d){return $d?date('d-m-Y',strtotime($d)):'-';}
function tgl_id($d){if(!$d)return '-';$b=[1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];$t=strtotime($d);return date('j',$t).' '.$b[(int)date('n',$t)].' '.date('Y',$t);}
function isref($t){return is_string($t)&&strpos($t,'ref:')===0;}
$ST=['Direncanakan','Berjalan','Selesai'];
// Definisi modul: [judul, [[kolom, label, tipe]]]. Tipe: text|date|time|area|file|array pilihan|ref:tabel
$MOD=[
'agenda'=>['Agenda',[['judul','Judul agenda','text'],['tanggal','Tanggal','date'],['kategori','Kategori',['Pembahasan Raperda','Pengawasan','Hearing / RDP','Kunjungan Kerja']],['status','Status',$ST],['uraian','Uraian','area']]],
'rapat'=>['Rapat',[['judul','Nama rapat','text'],['agenda_id','Agenda','ref:agenda'],['tanggal','Tanggal','date'],['jam','Jam','time'],['tempat','Tempat','text'],['status','Status',$ST]]],
'peserta'=>['Peserta',[['nama','Nama','text'],['jabatan','Jabatan','text'],['instansi','Instansi','text']]],
'undangan'=>['Undangan Rapat',[['rapat_id','Rapat','ref:rapat'],['peserta_id','Peserta','ref:peserta'],['no_surat','No. surat','text'],['status','Status',['Draft','Terkirim']]]],
'kehadiran'=>['Daftar Kehadiran',[['rapat_id','Rapat','ref:rapat'],['peserta_id','Peserta','ref:peserta'],['status','Kehadiran',['Hadir','Izin','Tidak Hadir']]]],
'notulen'=>['Notulen Rapat',[['rapat_id','Rapat','ref:rapat'],['isi','Isi pembahasan','area'],['keputusan','Hasil keputusan','area']]],
'dokumentasi'=>['Dokumentasi Rapat',[['rapat_id','Rapat','ref:rapat'],['judul','Judul','text'],['ket','Keterangan','text'],['file_path','Foto','file']]],
];
