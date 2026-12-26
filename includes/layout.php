<?php
// Ikon SVG (gaya garis) untuk menu, profil, dan tombol keluar
function ic($n){
$p=[
'dashboard'=>'<rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/>',
'agenda'=>'<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
'rapat'=>'<path d="M3 4h18M5 4v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V4M12 16v4M8 20h8"/>',
'peserta'=>'<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>',
'undangan'=>'<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/>',
'kehadiran'=>'<rect x="8" y="2" width="8" height="4" rx="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="m9 14 2 2 4-4"/>',
'notulen'=>'<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M16 13H8M16 17H8M10 9H8"/>',
'dokumentasi'=>'<path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3z"/><circle cx="12" cy="13" r="3"/>',
'laporan'=>'<path d="M3 3v18h18"/><path d="M7 16V9M12 16V5M17 16v-4"/>',
'keluar'=>'<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/>',
'admin'=>'<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/>',
'user'=>'<circle cx="12" cy="8" r="4"/><path d="M4 21v-1a6 6 0 0 1 6-6h4a6 6 0 0 1 6 6v1"/>',
];
if($n==='kunci')$p[$n]='<rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/>';
$d=$p[$n]??'<circle cx="12" cy="12" r="9"/>';
return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.$d.'</svg>';
}
// Avatar profil: inisial nama + lencana sesuai peran (admin = perisai emas, user = hijau)
function avatar($nama,$role,$kecil=false){
$w=preg_split('/\s+/',trim((string)$nama))?:[];$s='';
foreach(array_slice($w,0,2) as $x)$s.=function_exists('mb_substr')?mb_substr($x,0,1):substr($x,0,1);
$s=function_exists('mb_strtoupper')?mb_strtoupper($s):strtoupper($s);
$a=$role==='admin';
return '<span class="av '.($a?'a':'u').($kecil?' s':'').'">'.e($s?:'?').'<s>'.ic($a?'admin':'user').'</s></span>';
}
function head($title){global $MOD;$m=$_GET['m']??'';$cur=basename($_SERVER['SCRIPT_NAME']);
$nama=$_SESSION['u']['nama']??'';$role=$_SESSION['u']['role']??'user';
$it=['index'=>['index.php','Dashboard',$cur=='index.php','dashboard']];
foreach($MOD as $k=>$v)$it[$k]=['crud.php?m='.$k,$v[0],$cur=='crud.php'&&$m==$k,$k];
$lap=['laporan'=>['laporan.php','Laporan rapat','laporan'],'lap_undangan'=>['laporan_undangan.php','Surat undangan','undangan'],'lap_hadir'=>['laporan_hadir.php','Daftar hadir','kehadiran'],'lap_notulen'=>['laporan_notulen.php','Laporan notulen','notulen'],'lap_rekap'=>['laporan_rekap.php','Rekap kehadiran','peserta']];
foreach($lap as $k=>$v)$it[$k]=[$v[0],$v[1],$cur==$v[0],$v[2]];
if($role==='admin')$it['pengguna']=['pengguna.php','Kelola pengguna',$cur=='pengguna.php','user'];
$it['password']=['password.php','Ganti password',$cur=='password.php','kunci'];
// Pengelompokan menu; modul yang belum terdaftar otomatis masuk "Lainnya"
$G=['Beranda'=>['index'],'Persiapan rapat'=>['agenda','rapat','peserta','undangan'],'Pelaksanaan'=>['kehadiran','notulen','dokumentasi'],'Pelaporan'=>array_keys($lap),'Akun'=>['pengguna','password']];
$used=call_user_func_array('array_merge',array_values($G));
$sisa=array_diff(array_keys($it),$used);if($sisa)$G['Lainnya']=array_values($sisa);
?><!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?=e($title)?> - Komisi I DPRD Banjarmasin</title><link rel="stylesheet" href="assets/style.css"></head><body>
<div id="ov" onclick="document.getElementById('sb').classList.remove('open');this.classList.remove('show')"></div>
<aside id="sb">
<div class="br"><span class="lg"><img src="assets/logo.png" alt="Logo DPRD"></span><div><b>Komisi I</b><small>DPRD Banjarmasin</small></div></div>
<nav>
<?php foreach($G as $g=>$ks){$h='';foreach($ks as $k){if(!isset($it[$k]))continue;$i=$it[$k];
$h.='<a href="'.e($i[0]).'"'.($i[2]?' class="on" aria-current="page"':'').'><i>'.ic($i[3]).'</i><span>'.e($i[1]).'</span></a>';}
if($h)echo '<div class="gl">'.e($g).'</div>'.$h;} ?>
</nav>
<div class="pf"><?=avatar($nama,$role)?><div class="pi"><div class="nm" title="<?=e($nama)?>"><?=e($nama)?></div><span class="rl <?=$role==='admin'?'a':'u'?>"><?=$role==='admin'?'Administrator':'Pengguna'?></span></div><a class="lo" href="logout.php" title="Keluar" aria-label="Keluar"><?=ic('keluar')?></a></div>
</aside>
<main><div class="top"><div><button class="btn s" id="mn" aria-label="Buka menu" onclick="document.getElementById('sb').classList.toggle('open');document.getElementById('ov').classList.toggle('show')">&#9776;</button> <h2><?=e($title)?></h2></div>
<div class="np"><span class="me"><?=avatar($nama,$role,true)?><span class="nm"><?=e($nama)?></span><span class="rl <?=$role==='admin'?'a':'u'?>"><?=$role==='admin'?'Admin':'User'?></span></span> <a class="btn s" href="logout.php">Keluar</a></div></div>
<?php }
function foot(){echo '</main></body></html>';}
