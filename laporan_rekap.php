<?php
require 'config.php';require 'includes/layout.php';require 'includes/report.php';auth();
$dari=($_GET['dari']??'')?:date('Y-01-01');$sd=($_GET['sampai']??'')?:date('Y-12-31');
$s=db()->prepare("SELECT p.nama,p.jabatan,p.instansi,
 SUM(k.status='Hadir') hadir,SUM(k.status='Izin') izin,SUM(k.status='Tidak Hadir') absen,COUNT(*) total
 FROM kehadiran k JOIN peserta p ON p.id=k.peserta_id JOIN rapat r ON r.id=k.rapat_id
 WHERE r.tanggal BETWEEN ? AND ? GROUP BY p.id,p.nama,p.jabatan,p.instansi ORDER BY p.nama");
$s->execute([$dari,$sd]);$rows=$s->fetchAll();
head('Rekap Kehadiran Peserta');
echo '<form class="card np filter" method="get"><div><label>Dari</label><input type="date" name="dari" value="'.e($dari).'"></div><div><label>Sampai</label><input type="date" name="sampai" value="'.e($sd).'"></div><button class="btn">Tampilkan</button>'.tombol_cetak().'</form>';
echo '<div class="card doc">';kop('REKAPITULASI KEHADIRAN PESERTA RAPAT','Periode '.tgl_id($dari).' s/d '.tgl_id($sd));
echo '<div class="tw"><table class="data"><tr><th>No</th><th>Nama</th><th>Jabatan</th><th>Instansi</th><th>Hadir</th><th>Izin</th><th>Tidak hadir</th><th>Persentase hadir</th></tr>';
foreach($rows as $i=>$p)echo '<tr><td>'.($i+1).'</td><td>'.e($p['nama']).'</td><td>'.e($p['jabatan']).'</td><td>'.e($p['instansi']).'</td><td>'.(int)$p['hadir'].'</td><td>'.(int)$p['izin'].'</td><td>'.(int)$p['absen'].'</td><td>'.round($p['hadir']/$p['total']*100).'%</td></tr>';
if(!$rows)echo '<tr><td colspan="8">Belum ada data kehadiran pada periode ini.</td></tr>';
echo '</table></div>';ttd('Ketua Komisi I');echo '</div>';foot();
