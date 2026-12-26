<?php
require 'config.php';require 'includes/layout.php';require 'includes/report.php';auth();
head('Laporan Notulen');
if($r=pilih_rapat()){
 $s=db()->prepare('SELECT isi,keputusan FROM notulen WHERE rapat_id=? ORDER BY id');$s->execute([$r['id']]);$rows=$s->fetchAll();
 echo '<div class="card doc">';kop('NOTULEN RAPAT');info_rapat($r);
 foreach($rows as $n)echo '<p><b>Isi pembahasan</b><br>'.nl2br(e($n['isi'])).'</p><p><b>Hasil keputusan</b><br>'.nl2br(e($n['keputusan'])).'</p>';
 if(!$rows)echo '<p>Belum ada notulen untuk rapat ini.</p>';
 ttd('Pimpinan Rapat','Notulis');echo '</div>';
}
foot();
