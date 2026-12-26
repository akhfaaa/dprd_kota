<?php
require 'config.php';require 'includes/layout.php';require 'includes/report.php';auth();
head('Surat Undangan Rapat');
if($r=pilih_rapat()){
 $s=db()->prepare('SELECT u.no_surat,p.nama,p.jabatan,p.instansi FROM undangan u JOIN peserta p ON p.id=u.peserta_id WHERE u.rapat_id=? ORDER BY u.id');
 $s->execute([$r['id']]);$rows=$s->fetchAll();
 foreach($rows as $u){
  echo '<div class="card doc">';kop('UNDANGAN RAPAT','Nomor: '.($u['no_surat']?:'....................'));
  echo '<p>Kepada Yth.<br><b>'.e($u['nama']).'</b><br>'.e(trim($u['jabatan'].' - '.$u['instansi'],' -')).'<br>di Tempat</p>';
  echo '<p>Dengan hormat,<br>Kami mengundang Bapak/Ibu untuk menghadiri rapat yang akan dilaksanakan pada:</p>';
  info_rapat($r);
  echo '<p>Mengingat pentingnya rapat tersebut, kami mengharapkan kehadiran Bapak/Ibu tepat waktu. Atas perhatiannya kami ucapkan terima kasih.</p>';
  ttd('Ketua Komisi I');echo '</div>';
 }
 if(!$rows)echo '<div class="card">Belum ada undangan untuk rapat ini. Tambahkan di menu Undangan Rapat.</div>';
}
foot();
