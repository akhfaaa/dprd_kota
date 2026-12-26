<?php
require 'config.php';require 'includes/layout.php';require 'includes/report.php';auth();
head('Daftar Hadir Rapat');
if($r=pilih_rapat()){
 // peserta yang diundang ditambah peserta yang tercatat hadir tanpa undangan
 $s=db()->prepare('SELECT p.nama,p.jabatan,p.instansi,k.status FROM peserta p LEFT JOIN kehadiran k ON k.peserta_id=p.id AND k.rapat_id=?
  WHERE k.id IS NOT NULL OR EXISTS(SELECT 1 FROM undangan u WHERE u.peserta_id=p.id AND u.rapat_id=?) ORDER BY p.id');
 $s->execute([$r['id'],$r['id']]);$rows=$s->fetchAll();
 echo '<div class="card doc">';kop('DAFTAR HADIR RAPAT');info_rapat($r);
 echo '<div class="tw"><table class="data"><tr><th>No</th><th>Nama</th><th>Jabatan</th><th>Instansi</th><th>Keterangan</th><th style="width:130px">Tanda tangan</th></tr>';
 foreach($rows as $i=>$p)echo '<tr style="height:38px"><td>'.($i+1).'</td><td>'.e($p['nama']).'</td><td>'.e($p['jabatan']).'</td><td>'.e($p['instansi']).'</td><td>'.e($p['status']).'</td><td>'.($i+1).'.</td></tr>';
 if(!$rows)echo '<tr><td colspan="6">Belum ada peserta yang diundang.</td></tr>';
 echo '</table></div>';ttd('Pimpinan Rapat');echo '</div>';
}
foot();
