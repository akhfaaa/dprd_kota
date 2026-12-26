<?php
require 'config.php';require 'includes/layout.php';auth();$pdo=db();head('Dashboard');
echo '<div class="grid">';
foreach($MOD as $k=>$v){$n=$pdo->query("SELECT COUNT(*) FROM $k")->fetchColumn();echo '<a class="card stat" href="crud.php?m='.$k.'"><b>'.(int)$n.'</b><span>'.e($v[0]).'</span></a>';}
echo '</div><div class="card tw"><b>Rapat mendatang</b><table><tr><th>Rapat</th><th>Tanggal</th><th>Tempat</th><th>Status</th></tr>';
$q=$pdo->query("SELECT * FROM rapat WHERE status<>'Selesai' AND tanggal>=CURDATE() ORDER BY tanggal LIMIT 10")->fetchAll();
foreach($q as $r)echo '<tr><td>'.e($r['judul']).'</td><td>'.tgl($r['tanggal']).' '.e(substr((string)$r['jam'],0,5)).'</td><td>'.e($r['tempat']).'</td><td><span class="bd">'.e($r['status']).'</span></td></tr>';
if(!$q)echo '<tr><td colspan="4">Belum ada rapat.</td></tr>';
echo '</table></div>';foot();
