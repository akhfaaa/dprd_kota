<?php
// Bagian bersama untuk semua laporan
function kop($judul,$sub=''){
 echo '<div class="kop"><img src="assets/logo.png" alt="Logo"><div><b>DPRD KOTA BANJARMASIN</b>Komisi I</div></div><h3>'.e($judul).'</h3><p class="sub">'.e($sub).'</p>';
}
function ttd($kanan,$kiri=''){
 echo '<div class="ttd">';
 if($kiri)echo '<div><br>'.e($kiri).'<div class="garis">(..............................)</div></div>';
 echo '<div>Banjarmasin, '.tgl_id(date('Y-m-d')).'<br>'.e($kanan).'<div class="garis">(..............................)</div></div></div>';
}
function tombol_cetak(){return '<button type="button" class="btn s" onclick="print()">Cetak / PDF</button>';}
// Dropdown pilih rapat; mengembalikan data rapat terpilih (default: rapat terbaru)
function pilih_rapat(){
 $all=db()->query('SELECT r.*,a.judul agenda FROM rapat r LEFT JOIN agenda a ON a.id=r.agenda_id ORDER BY r.tanggal DESC,r.id DESC')->fetchAll();
 $id=(int)($_GET['rapat']??0);$pilih=null;
 foreach($all as $r)if($r['id']==$id)$pilih=$r;
 if(!$pilih&&$all)$pilih=$all[0];
 echo '<form class="card np filter" method="get"><div style="flex:1;min-width:220px"><label>Rapat</label><select name="rapat" onchange="this.form.submit()">';
 foreach($all as $r)echo '<option value="'.$r['id'].'"'.($r['id']==$pilih['id']?' selected':'').'>'.e(tgl($r['tanggal']).' - '.$r['judul']).'</option>';
 echo '</select></div><button class="btn">Tampilkan</button>'.tombol_cetak().'</form>';
 if(!$pilih)echo '<div class="card">Belum ada data rapat. Tambahkan rapat terlebih dahulu.</div>';
 return $pilih;
}
function info_rapat($r){
 echo '<table class="info">';
 foreach(['Rapat'=>$r['judul'],'Agenda'=>$r['agenda'],'Hari/tanggal'=>hari($r['tanggal']).', '.tgl_id($r['tanggal']),'Waktu'=>$r['jam']?substr($r['jam'],0,5).' WITA':'-','Tempat'=>$r['tempat']] as $k=>$v)
  echo '<tr><td>'.$k.'</td><td>: '.e($v).'</td></tr>';
 echo '</table>';
}
function hari($d){return ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'][(int)date('w',strtotime($d))];}
