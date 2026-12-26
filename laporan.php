<?php
require 'config.php';require 'includes/layout.php';require 'includes/report.php';auth();
$dari=$_GET['dari']??date('Y-01-01');$sd=$_GET['sampai']??date('Y-12-31');
$s=db()->prepare("SELECT r.*,a.judul agenda,
(SELECT COUNT(*) FROM undangan WHERE rapat_id=r.id) und,
(SELECT COUNT(*) FROM kehadiran WHERE rapat_id=r.id AND status='Hadir') hadir,
(SELECT COUNT(*) FROM kehadiran WHERE rapat_id=r.id AND status='Izin') izin,
(SELECT COUNT(*) FROM kehadiran WHERE rapat_id=r.id AND status='Tidak Hadir') absen,
(SELECT COUNT(*) FROM dokumentasi WHERE rapat_id=r.id) dok,
(SELECT keputusan FROM notulen WHERE rapat_id=r.id ORDER BY id DESC LIMIT 1) kep
FROM rapat r LEFT JOIN agenda a ON a.id=r.agenda_id WHERE r.tanggal BETWEEN ? AND ? ORDER BY r.tanggal");
$s->execute([$dari,$sd]);$rows=$s->fetchAll();
head('Laporan Rapat');
echo '<form class="card np filter" method="get"><div><label>Dari</label><input type="date" name="dari" value="'.e($dari).'"></div><div><label>Sampai</label><input type="date" name="sampai" value="'.e($sd).'"></div><button class="btn">Tampilkan</button>'.tombol_cetak().'</form>';
echo '<div class="card doc">';kop('LAPORAN RAPAT KOMISI I','Periode '.tgl_id($dari).' s/d '.tgl_id($sd));
echo '<div class="tw"><table class="data"><tr><th>Rapat</th><th>Tanggal</th><th>Undangan</th><th>Hadir</th><th>Izin</th><th>Tidak hadir</th><th>Dok.</th><th>Hasil keputusan</th></tr>';
foreach($rows as $r)echo '<tr><td>'.e($r['judul']).'<br><small class="mu">'.e($r['agenda']).' - '.e($r['tempat']).'</small></td><td>'.tgl($r['tanggal']).'</td><td>'.$r['und'].'</td><td>'.$r['hadir'].'</td><td>'.$r['izin'].'</td><td>'.$r['absen'].'</td><td>'.$r['dok'].'</td><td>'.nl2br(e($r['kep']?:'Belum ada notulen')).'</td></tr>';
if(!$rows)echo '<tr><td colspan="8">Tidak ada rapat pada periode ini.</td></tr>';
echo '</table></div>';ttd('Ketua Komisi I');echo '</div>';foot();
