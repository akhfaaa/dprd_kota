-- Data contoh FIKTIF untuk demo. Import satu kali saja, setelah database.sql.
USE web_dprdkota;
SET NAMES utf8mb4;
START TRANSACTION;
INSERT INTO agenda (judul,tanggal,kategori,status,uraian) VALUES ('[Contoh] Evaluasi Pelayanan Administrasi Kependudukan','2026-11-10','Hearing / RDP','Selesai','Data contoh untuk demo.');
SET @a=LAST_INSERT_ID();
INSERT INTO rapat (agenda_id,judul,tanggal,jam,tempat,status) VALUES (@a,'[Contoh] Rapat Dengar Pendapat','2026-11-10','10:00','Ruang Rapat Komisi I','Selesai');
SET @r=LAST_INSERT_ID();
INSERT INTO peserta (nama,jabatan,instansi) VALUES ('[Contoh] Peserta A','Anggota','DPRD Kota Banjarmasin');
SET @p1=LAST_INSERT_ID();
INSERT INTO peserta (nama,jabatan,instansi) VALUES ('[Contoh] Peserta B','Anggota','DPRD Kota Banjarmasin');
SET @p2=LAST_INSERT_ID();
INSERT INTO peserta (nama,jabatan,instansi) VALUES ('[Contoh] Peserta C','Kepala Bidang','Dinas Terkait');
SET @p3=LAST_INSERT_ID();
INSERT INTO undangan (rapat_id,peserta_id,no_surat,status) VALUES (@r,@p1,'CONTOH/001','Terkirim'),(@r,@p2,'CONTOH/002','Terkirim'),(@r,@p3,'CONTOH/003','Terkirim');
INSERT INTO kehadiran (rapat_id,peserta_id,status) VALUES (@r,@p1,'Hadir'),(@r,@p2,'Izin'),(@r,@p3,'Hadir');
INSERT INTO notulen (rapat_id,isi,keputusan) VALUES (@r,'Contoh isi pembahasan mengenai pelayanan administrasi kependudukan.','Contoh keputusan: instansi terkait menyampaikan laporan tindak lanjut.');
COMMIT;
