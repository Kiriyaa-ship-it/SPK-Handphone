-- =====================================================================
-- Seed Tambahan Batch 2: 20 Smartphone Kelas Rp 3-6 Jutaan (Des 2026)
-- Database: spk_handphone (PhoneFit)
-- Aman di-import berulang: memakai WHERE NOT EXISTS agar tidak dobel.
-- Kolom `gambar` diset NULL (fallback placeholder.svg hingga diupload).
-- =====================================================================

INSERT INTO handphones (nama, merk, harga, chipset_skala, ram_gb, storage_gb, kamera_skala, gambar, deskripsi)
SELECT * FROM (
    SELECT 'OPPO Reno12 F' AS nama, 'Oppo' AS merk, 3050000 AS harga, 3 AS chipset_skala, 12 AS ram_gb, 256 AS storage_gb, 3 AS kamera_skala, NULL AS gambar, 'Chipset: MediaTek Dimensity 6300 | Kamera: Triple - 50MP + 8MP + 2MP (Selfie 32MP) | Display: 6.67" OLED | Baterai: 5000mAh 45W SuperVOOC | Sumber (Des 2026): https://www.91mobiles.com/id/daftar-hp-oppo-reno-series' AS deskripsi
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM handphones WHERE nama = 'OPPO Reno12 F');

INSERT INTO handphones (nama, merk, harga, chipset_skala, ram_gb, storage_gb, kamera_skala, gambar, deskripsi)
SELECT * FROM (
    SELECT 'Infinix Note 50 Pro' AS nama, 'Infinix' AS merk, 3169000 AS harga, 3 AS chipset_skala, 8 AS ram_gb, 256 AS storage_gb, 3 AS kamera_skala, NULL AS gambar, 'Kelas: Menengah harian | RAM/Storage: 8GB/256GB | Sumber harga (Des 2026): https://tekno.kompas.com/read/2026/12/18/12350057/daftar-harga-hp-infinix-itel-tecno-terbaru-di-indonesia-18-desember-2026' AS deskripsi
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM handphones WHERE nama = 'Infinix Note 50 Pro');

INSERT INTO handphones (nama, merk, harga, chipset_skala, ram_gb, storage_gb, kamera_skala, gambar, deskripsi)
SELECT * FROM (
    SELECT 'Infinix Note 50S 5G' AS nama, 'Infinix' AS merk, 3369000 AS harga, 4 AS chipset_skala, 8 AS ram_gb, 256 AS storage_gb, 3 AS kamera_skala, NULL AS gambar, 'Jaringan: 5G | RAM/Storage: 8GB/256GB | Sumber harga (Des 2026): https://tekno.kompas.com/read/2026/12/18/12350057/daftar-harga-hp-infinix-itel-tecno-terbaru-di-indonesia-18-desember-2026' AS deskripsi
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM handphones WHERE nama = 'Infinix Note 50S 5G');

INSERT INTO handphones (nama, merk, harga, chipset_skala, ram_gb, storage_gb, kamera_skala, gambar, deskripsi)
SELECT * FROM (
    SELECT 'Vivo Y29' AS nama, 'Vivo' AS merk, 3549000 AS harga, 3 AS chipset_skala, 6 AS ram_gb, 128 AS storage_gb, 3 AS kamera_skala, NULL AS gambar, 'Kelas: Harian & daya tahan | RAM/Storage: 6GB/128GB | Sumber resmi (Des 2026): https://tekno.kompas.com/read/2026/12/01/14150027/update-harga-hp-vivo-dan-iqoo-1-desember-2026-mulai-rp-2-2-jutaan' AS deskripsi
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM handphones WHERE nama = 'Vivo Y29');

INSERT INTO handphones (nama, merk, harga, chipset_skala, ram_gb, storage_gb, kamera_skala, gambar, deskripsi)
SELECT * FROM (
    SELECT 'Samsung Galaxy A17' AS nama, 'Samsung' AS merk, 3599000 AS harga, 3 AS chipset_skala, 8 AS ram_gb, 256 AS storage_gb, 3 AS kamera_skala, NULL AS gambar, 'Chipset: Exynos 1330 | Kamera: Triple - 50MP + 5MP + 2MP | Display: 6.7" Super AMOLED | Baterai: 5000mAh 25W | Sumber (Des 2026): https://www.91mobiles.com/id/daftar-hp-galaxy-a-series' AS deskripsi
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM handphones WHERE nama = 'Samsung Galaxy A17');

INSERT INTO handphones (nama, merk, harga, chipset_skala, ram_gb, storage_gb, kamera_skala, gambar, deskripsi)
SELECT * FROM (
    SELECT 'Tecno Camon 50' AS nama, 'Tecno' AS merk, 3659000 AS harga, 3 AS chipset_skala, 8 AS ram_gb, 128 AS storage_gb, 4 AS kamera_skala, NULL AS gambar, 'Kelas: Fokus kamera kelas 3 jutaan | RAM/Storage: 8GB/128GB | Sumber harga (Des 2026): https://tekno.kompas.com/read/2026/12/18/12350057/daftar-harga-hp-infinix-itel-tecno-terbaru-di-indonesia-18-desember-2026' AS deskripsi
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM handphones WHERE nama = 'Tecno Camon 50');

INSERT INTO handphones (nama, merk, harga, chipset_skala, ram_gb, storage_gb, kamera_skala, gambar, deskripsi)
SELECT * FROM (
    SELECT 'iQOO Z10 5G' AS nama, 'Vivo' AS merk, 3699000 AS harga, 4 AS chipset_skala, 8 AS ram_gb, 128 AS storage_gb, 3 AS kamera_skala, NULL AS gambar, 'Baterai: 7300mAh | Jaringan: 5G | RAM/Storage: 8GB/128GB | Sumber: https://palu.tribunnews.com/techno/189553/harga-hp-vivo-dan-iqoo-bulan-juli-2026-harga-hp-vivo-termurah-hingga-termahal-di-indonesia' AS deskripsi
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM handphones WHERE nama = 'iQOO Z10 5G');

INSERT INTO handphones (nama, merk, harga, chipset_skala, ram_gb, storage_gb, kamera_skala, gambar, deskripsi)
SELECT * FROM (
    SELECT 'iQOO Z10 Lite' AS nama, 'Vivo' AS merk, 3799000 AS harga, 3 AS chipset_skala, 8 AS ram_gb, 128 AS storage_gb, 3 AS kamera_skala, NULL AS gambar, 'Kelas: Performa & harian terjangkau | RAM/Storage: 8GB/128GB | Sumber resmi (Des 2026): https://tekno.kompas.com/read/2026/12/01/14150027/update-harga-hp-vivo-dan-iqoo-1-desember-2026-mulai-rp-2-2-jutaan' AS deskripsi
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM handphones WHERE nama = 'iQOO Z10 Lite');

INSERT INTO handphones (nama, merk, harga, chipset_skala, ram_gb, storage_gb, kamera_skala, gambar, deskripsi)
SELECT * FROM (
    SELECT 'Samsung Galaxy A26 5G' AS nama, 'Samsung' AS merk, 4299000 AS harga, 3 AS chipset_skala, 8 AS ram_gb, 256 AS storage_gb, 3 AS kamera_skala, NULL AS gambar, 'Jaringan: 5G | RAM/Storage: 8GB/256GB | Sumber resmi (Des 2026): https://www.suara.com/tekno/2026/12/16/153326/harga-hp-samsung-galaxy-a-series-per-desember-2026-cek-daftar-lengkapnya' AS deskripsi
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM handphones WHERE nama = 'Samsung Galaxy A26 5G');

INSERT INTO handphones (nama, merk, harga, chipset_skala, ram_gb, storage_gb, kamera_skala, gambar, deskripsi)
SELECT * FROM (
    SELECT 'Oppo A6' AS nama, 'Oppo' AS merk, 4299000 AS harga, 3 AS chipset_skala, 6 AS ram_gb, 128 AS storage_gb, 3 AS kamera_skala, NULL AS gambar, 'Kelas: Menengah harian | RAM/Storage: 6GB/128GB | Sumber resmi (Des 2026): https://tekno.kompas.com/read/2026/12/02/18350017/update-daftar-harga-hp-oppo-dan-realme-2-desember-2026-termurah-rp-2-2-jutaan?page=all' AS deskripsi
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM handphones WHERE nama = 'Oppo A6');

INSERT INTO handphones (nama, merk, harga, chipset_skala, ram_gb, storage_gb, kamera_skala, gambar, deskripsi)
SELECT * FROM (
    SELECT 'Vivo T5' AS nama, 'Vivo' AS merk, 4399000 AS harga, 4 AS chipset_skala, 6 AS ram_gb, 128 AS storage_gb, 3 AS kamera_skala, NULL AS gambar, 'Kelas: Fokus performa T-series | RAM/Storage: 6GB/128GB | Sumber resmi (Des 2026): https://tekno.kompas.com/read/2026/12/01/14150027/update-harga-hp-vivo-dan-iqoo-1-desember-2026-mulai-rp-2-2-jutaan' AS deskripsi
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM handphones WHERE nama = 'Vivo T5');

INSERT INTO handphones (nama, merk, harga, chipset_skala, ram_gb, storage_gb, kamera_skala, gambar, deskripsi)
SELECT * FROM (
    SELECT 'Infinix Note 60' AS nama, 'Infinix' AS merk, 4449000 AS harga, 4 AS chipset_skala, 8 AS ram_gb, 256 AS storage_gb, 3 AS kamera_skala, NULL AS gambar, 'Kelas: Menengah 4 jutaan | RAM/Storage: 8GB/256GB | Sumber harga (Des 2026): https://tekno.kompas.com/read/2026/12/18/12350057/daftar-harga-hp-infinix-itel-tecno-terbaru-di-indonesia-18-desember-2026' AS deskripsi
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM handphones WHERE nama = 'Infinix Note 60');

INSERT INTO handphones (nama, merk, harga, chipset_skala, ram_gb, storage_gb, kamera_skala, gambar, deskripsi)
SELECT * FROM (
    SELECT 'Oppo A6 Pro' AS nama, 'Oppo' AS merk, 4599000 AS harga, 3 AS chipset_skala, 8 AS ram_gb, 128 AS storage_gb, 3 AS kamera_skala, NULL AS gambar, 'Kelas: Menengah Pro | RAM/Storage: 8GB/128GB | Sumber resmi (Des 2026): https://tekno.kompas.com/read/2026/12/02/18350017/update-daftar-harga-hp-oppo-dan-realme-2-desember-2026-termurah-rp-2-2-jutaan?page=all' AS deskripsi
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM handphones WHERE nama = 'Oppo A6 Pro');

INSERT INTO handphones (nama, merk, harga, chipset_skala, ram_gb, storage_gb, kamera_skala, gambar, deskripsi)
SELECT * FROM (
    SELECT 'iQOO Z10R' AS nama, 'Vivo' AS merk, 4599000 AS harga, 4 AS chipset_skala, 8 AS ram_gb, 128 AS storage_gb, 3 AS kamera_skala, NULL AS gambar, 'Kelas: Gaming & performa | RAM/Storage: 8GB/128GB | Sumber resmi (Des 2026): https://tekno.kompas.com/read/2026/12/01/14150027/update-harga-hp-vivo-dan-iqoo-1-desember-2026-mulai-rp-2-2-jutaan' AS deskripsi
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM handphones WHERE nama = 'iQOO Z10R');

INSERT INTO handphones (nama, merk, harga, chipset_skala, ram_gb, storage_gb, kamera_skala, gambar, deskripsi)
SELECT * FROM (
    SELECT 'Samsung Galaxy A17 5G' AS nama, 'Samsung' AS merk, 4799000 AS harga, 3 AS chipset_skala, 8 AS ram_gb, 256 AS storage_gb, 3 AS kamera_skala, NULL AS gambar, 'Jaringan: 5G | RAM/Storage: 8GB/256GB | Sumber resmi (Des 2026): https://www.suara.com/tekno/2026/12/16/153326/harga-hp-samsung-galaxy-a-series-per-desember-2026-cek-daftar-lengkapnya' AS deskripsi
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM handphones WHERE nama = 'Samsung Galaxy A17 5G');

INSERT INTO handphones (nama, merk, harga, chipset_skala, ram_gb, storage_gb, kamera_skala, gambar, deskripsi)
SELECT * FROM (
    SELECT 'Samsung Galaxy A36 5G' AS nama, 'Samsung' AS merk, 4999000 AS harga, 4 AS chipset_skala, 8 AS ram_gb, 256 AS storage_gb, 4 AS kamera_skala, NULL AS gambar, 'Chipset: Snapdragon 6 Gen 3 (AnTuTu ~655k) | Kamera: Triple - 50MP + 8MP + 5MP | Display: 6.7" Super AMOLED | Baterai: 5000mAh 45W | Sumber (Des 2026): https://www.suara.com/tekno/2026/12/16/153326/harga-hp-samsung-galaxy-a-series-per-desember-2026-cek-daftar-lengkapnya' AS deskripsi
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM handphones WHERE nama = 'Samsung Galaxy A36 5G');

INSERT INTO handphones (nama, merk, harga, chipset_skala, ram_gb, storage_gb, kamera_skala, gambar, deskripsi)
SELECT * FROM (
    SELECT 'Vivo V60 Lite' AS nama, 'Vivo' AS merk, 4999000 AS harga, 3 AS chipset_skala, 8 AS ram_gb, 128 AS storage_gb, 4 AS kamera_skala, NULL AS gambar, 'Kelas: V-series portrait & desain | RAM/Storage: 8GB/128GB | Sumber resmi (Des 2026): https://tekno.kompas.com/read/2026/12/01/14150027/update-harga-hp-vivo-dan-iqoo-1-desember-2026-mulai-rp-2-2-jutaan' AS deskripsi
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM handphones WHERE nama = 'Vivo V60 Lite');

INSERT INTO handphones (nama, merk, harga, chipset_skala, ram_gb, storage_gb, kamera_skala, gambar, deskripsi)
SELECT * FROM (
    SELECT 'Oppo A6 Pro 5G' AS nama, 'Oppo' AS merk, 5299000 AS harga, 4 AS chipset_skala, 8 AS ram_gb, 256 AS storage_gb, 3 AS kamera_skala, NULL AS gambar, 'Jaringan: 5G | RAM/Storage: 8GB/256GB | Sumber resmi (Des 2026): https://tekno.kompas.com/read/2026/12/02/18350017/update-daftar-harga-hp-oppo-dan-realme-2-desember-2026-termurah-rp-2-2-jutaan?page=all' AS deskripsi
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM handphones WHERE nama = 'Oppo A6 Pro 5G');

INSERT INTO handphones (nama, merk, harga, chipset_skala, ram_gb, storage_gb, kamera_skala, gambar, deskripsi)
SELECT * FROM (
    SELECT 'Infinix Note 60 Pro' AS nama, 'Infinix' AS merk, 5329000 AS harga, 4 AS chipset_skala, 8 AS ram_gb, 256 AS storage_gb, 4 AS kamera_skala, NULL AS gambar, 'Kelas: Menengah Pro | RAM/Storage: 8GB/256GB | Sumber harga (Des 2026): https://tekno.kompas.com/read/2026/12/18/12350057/daftar-harga-hp-infinix-itel-tecno-terbaru-di-indonesia-18-desember-2026' AS deskripsi
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM handphones WHERE nama = 'Infinix Note 60 Pro');

INSERT INTO handphones (nama, merk, harga, chipset_skala, ram_gb, storage_gb, kamera_skala, gambar, deskripsi)
SELECT * FROM (
    SELECT 'OPPO Reno13' AS nama, 'Oppo' AS merk, 5399000 AS harga, 5 AS chipset_skala, 12 AS ram_gb, 256 AS storage_gb, 4 AS kamera_skala, NULL AS gambar, 'Chipset: MediaTek Dimensity 8350 | Kamera: Triple - 50MP + 8MP + 2MP (Selfie 50MP) | Display: 6.59" AMOLED | Baterai: 5600mAh 80W SuperVOOC | Sumber (Des 2026): https://www.91mobiles.com/id/daftar-hp-oppo-reno-series' AS deskripsi
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM handphones WHERE nama = 'OPPO Reno13');
