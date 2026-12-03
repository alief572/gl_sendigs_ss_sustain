-- Khusus database Docker lokal. Jangan dijalankan di server remote.
-- User uji: uji_lokal / uji_lokal_123 (jabatan 0), meniru cabang user jabatan 0 yang sudah ada.
DELETE FROM dk_user WHERE pn_uname = 'uji_lokal';
INSERT INTO dk_user (pn_id, pn_uname, pn_name, pn_pass, pn_jabatan, pn_akses, pn_wilayah, kdcab, insert_date, update_date, sts_marketing)
SELECT 9999999, 'uji_lokal', 'Uji Lokal', MD5('uji_lokal_123'), pn_jabatan, pn_akses, pn_wilayah, kdcab, NOW(), NOW(), sts_marketing
FROM dk_user WHERE pn_jabatan = '0' ORDER BY pn_id LIMIT 1;
