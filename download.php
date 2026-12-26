<?php
require 'config.php';auth();
$s=db()->prepare('SELECT judul,file_path FROM dokumentasi WHERE id=?');$s->execute([(int)($_GET['id']??0)]);$d=$s->fetch();
// hanya file di dalam folder uploads yang boleh diunduh
$p=$d&&$d['file_path']?__DIR__.'/uploads/'.basename($d['file_path']):'';
if(!$p||!is_file($p)){http_response_code(404);die('File tidak ditemukan');}
$nama=trim(preg_replace('/[^A-Za-z0-9_-]+/','_',(string)$d['judul']),'_')?:'dokumentasi';
$ext=strtolower(pathinfo($p,PATHINFO_EXTENSION));
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="'.$nama.'.'.$ext.'"');
header('Content-Length: '.filesize($p));
header('X-Content-Type-Options: nosniff');
readfile($p);
