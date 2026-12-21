-- =====================================================================
-- Seed Tambahan Batch 1: 20 Smartphone Kelas Rp 1-3 Jutaan (Des 2026)
-- Database: spk_handphone (PhoneFit)
-- Aman di-import berulang: memakai WHERE NOT EXISTS agar tidak dobel.
-- Kolom `gambar` diset NULL (fallback placeholder.svg hingga diupload).
-- =====================================================================

INSERT INTO handphones (nama, merk, harga, chipset_skala, ram_gb, storage_gb, kamera_skala, gambar, deskripsi)
SELECT * FROM (
    SELECT 'Tecno Spark Go 1' AS nama, 'Tecno' AS merk, 1149000 AS harga, 1 AS chipset_skala, 4 AS ram_gb, 128 AS storage_gb, 2 AS kamera_skala, NULL AS gambar, 'Kelas: Entry-level 4G | RAM/Storage: 4GB/128GB | Sumber harga (Des 2026): https://tekno.kompas.com/read/2026/12/18/12350057/daftar-harga-hp-infinix-itel-tecno-terbaru-di-indonesia-18-desember-2026' AS deskripsi
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM handphones WHERE nama = 'Tecno Spark Go 1');

INSERT INTO handphones (nama, merk, harga, chipset_skala, ram_gb, storage_gb, kamera_skala, gambar, deskripsi)
SELECT * FROM (
    SELECT 'Xiaomi Redmi 14C' AS nama, 'Xiaomi' AS merk, 1399000 AS harga, 2 AS chipset_skala, 6 AS ram_gb, 128 AS storage_gb, 2 AS kamera_skala, NULL AS gambar, 'Display: 6.88 inci imersif | RAM/Storage: 6GB/128GB | Sumber resmi: https://www.mi.co.id/id/product/redmi-14-c/buy/' AS deskripsi
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM handphones WHERE nama = 'Xiaomi Redmi 14C');

INSERT INTO handphones (nama, merk, harga, chipset_skala, ram_gb, storage_gb, kamera_skala, gambar, deskripsi)
SELECT * FROM (
    SELECT 'POCO C75' AS nama, 'Poco' AS merk, 1449000 AS harga, 2 AS chipset_skala, 6 AS ram_gb, 128 AS storage_gb, 2 AS kamera_skala, NULL AS gambar, 'Chipset: MediaTek Helio G81-Ultra | Display: 6.88 inci 120Hz | Baterai: 5160mAh | Kamera: 50MP AI | Fitur: NFC | Sumber resmi: https://www.mi.co.id/id/product/poco-c75/buy/' AS deskripsi
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM handphones WHERE nama = 'POCO C75');

INSERT INTO handphones (nama, merk, harga, chipset_skala, ram_gb, storage_gb, kamera_skala, gambar, deskripsi)
SELECT * FROM (
    SELECT 'Tecno Spark 30C' AS nama, 'Tecno' AS merk, 1480000 AS harga, 2 AS chipset_skala, 8 AS ram_gb, 256 AS storage_gb, 2 AS kamera_skala, NULL AS gambar, 'Chipset: MediaTek Helio G81 | RAM/Storage: 8GB/256GB | Sumber: https://www.gsmarena.com/tecno_spark_30c-reviews-13310p6.php' AS deskripsi
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM handphones WHERE nama = 'Tecno Spark 30C');

INSERT INTO handphones (nama, merk, harga, chipset_skala, ram_gb, storage_gb, kamera_skala, gambar, deskripsi)
SELECT * FROM (
    SELECT 'Vivo Y19s' AS nama, 'Vivo' AS merk, 1499000 AS harga, 2 AS chipset_skala, 4 AS ram_gb, 64 AS storage_gb, 2 AS kamera_skala, NULL AS gambar, 'Kelas: Entry-level 4G | RAM/Storage: 4GB/64GB | Sumber: https://www.gsmarena.com/vivo_y19s-reviews-13436.php' AS deskripsi
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM handphones WHERE nama = 'Vivo Y19s');

INSERT INTO handphones (nama, merk, harga, chipset_skala, ram_gb, storage_gb, kamera_skala, gambar, deskripsi)
SELECT * FROM (
    SELECT 'Oppo A3x' AS nama, 'Oppo' AS merk, 1599000 AS harga, 2 AS chipset_skala, 4 AS ram_gb, 128 AS storage_gb, 2 AS kamera_skala, NULL AS gambar, 'Kelas: Entry-level harian | RAM/Storage: 4GB/128GB | Sumber harga (Des 2026): https://www.blibli.com/jual/no-63009?page=9&start=320' AS deskripsi
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM handphones WHERE nama = 'Oppo A3x');

INSERT INTO handphones (nama, merk, harga, chipset_skala, ram_gb, storage_gb, kamera_skala, gambar, deskripsi)
SELECT * FROM (
    SELECT 'Infinix Smart 20' AS nama, 'Infinix' AS merk, 1699000 AS harga, 2 AS chipset_skala, 4 AS ram_gb, 64 AS storage_gb, 2 AS kamera_skala, NULL AS gambar, 'Kelas: Entry-level harian | RAM/Storage: 4GB/64GB | Sumber harga (Des 2026): https://tekno.kompas.com/read/2026/12/18/12350057/daftar-harga-hp-infinix-itel-tecno-terbaru-di-indonesia-18-desember-2026' AS deskripsi
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM handphones WHERE nama = 'Infinix Smart 20');

INSERT INTO handphones (nama, merk, harga, chipset_skala, ram_gb, storage_gb, kamera_skala, gambar, deskripsi)
SELECT * FROM (
    SELECT 'Vivo Y19s Pro' AS nama, 'Vivo' AS merk, 1799000 AS harga, 2 AS chipset_skala, 4 AS ram_gb, 128 AS storage_gb, 2 AS kamera_skala, NULL AS gambar, 'Kelas: Entry-level tahan lama | RAM/Storage: 4GB/128GB | Sumber harga (Des 2026): https://www.blibli.com/jual/hp-vivo-y-19-s' AS deskripsi
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM handphones WHERE nama = 'Vivo Y19s Pro');

INSERT INTO handphones (nama, merk, harga, chipset_skala, ram_gb, storage_gb, kamera_skala, gambar, deskripsi)
SELECT * FROM (
    SELECT 'Tecno Spark 30 Pro' AS nama, 'Tecno' AS merk, 1912000 AS harga, 3 AS chipset_skala, 8 AS ram_gb, 128 AS storage_gb, 3 AS kamera_skala, NULL AS gambar, 'Chipset: MediaTek Helio G99/G100 class | Display: AMOLED 120Hz | Kamera: 108MP | Baterai: 33W charging | Sumber: https://www.gsmarena.com/tecno_spark_30_pro-reviews-13357p6.php' AS deskripsi
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM handphones WHERE nama = 'Tecno Spark 30 Pro');

INSERT INTO handphones (nama, merk, harga, chipset_skala, ram_gb, storage_gb, kamera_skala, gambar, deskripsi)
SELECT * FROM (
    SELECT 'Tecno Spark 50' AS nama, 'Tecno' AS merk, 2099000 AS harga, 2 AS chipset_skala, 4 AS ram_gb, 128 AS storage_gb, 3 AS kamera_skala, NULL AS gambar, 'Kelas: Harian terjangkau | RAM/Storage: 4GB/128GB | Sumber harga (Des 2026): https://tekno.kompas.com/read/2026/12/18/12350057/daftar-harga-hp-infinix-itel-tecno-terbaru-di-indonesia-18-desember-2026' AS deskripsi
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM handphones WHERE nama = 'Tecno Spark 50');

INSERT INTO handphones (nama, merk, harga, chipset_skala, ram_gb, storage_gb, kamera_skala, gambar, deskripsi)
SELECT * FROM (
    SELECT 'Infinix Hot 70' AS nama, 'Infinix' AS merk, 2199000 AS harga, 3 AS chipset_skala, 4 AS ram_gb, 128 AS storage_gb, 3 AS kamera_skala, NULL AS gambar, 'Kelas: Harian & hiburan | RAM/Storage: 4GB/128GB | Sumber harga (Des 2026): https://tekno.kompas.com/read/2026/12/18/12350057/daftar-harga-hp-infinix-itel-tecno-terbaru-di-indonesia-18-desember-2026' AS deskripsi
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM handphones WHERE nama = 'Infinix Hot 70');

INSERT INTO handphones (nama, merk, harga, chipset_skala, ram_gb, storage_gb, kamera_skala, gambar, deskripsi)
SELECT * FROM (
    SELECT 'Realme Note 80' AS nama, 'Realme' AS merk, 2299000 AS harga, 2 AS chipset_skala, 4 AS ram_gb, 64 AS storage_gb, 2 AS kamera_skala, NULL AS gambar, 'Kelas: Harian terjangkau | RAM/Storage: 4GB/64GB | Sumber harga (Des 2026): https://www.indonesians.id/tekno-sains/1803281938/harga-hp-oppo-dan-realme-9-desember-2026-model-termurah-mulai-rp-22-jutaan' AS deskripsi
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM handphones WHERE nama = 'Realme Note 80');

INSERT INTO handphones (nama, merk, harga, chipset_skala, ram_gb, storage_gb, kamera_skala, gambar, deskripsi)
SELECT * FROM (
    SELECT 'Oppo A6x' AS nama, 'Oppo' AS merk, 2399000 AS harga, 2 AS chipset_skala, 4 AS ram_gb, 64 AS storage_gb, 2 AS kamera_skala, NULL AS gambar, 'Kelas: Harian terjangkau | RAM/Storage: 4GB/64GB | Sumber harga (Des 2026): https://www.indonesians.id/tekno-sains/1803281938/harga-hp-oppo-dan-realme-9-desember-2026-model-termurah-mulai-rp-22-jutaan' AS deskripsi
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM handphones WHERE nama = 'Oppo A6x');

INSERT INTO handphones (nama, merk, harga, chipset_skala, ram_gb, storage_gb, kamera_skala, gambar, deskripsi)
SELECT * FROM (
    SELECT 'Tecno Camon 40' AS nama, 'Tecno' AS merk, 2455000 AS harga, 3 AS chipset_skala, 8 AS ram_gb, 128 AS storage_gb, 4 AS kamera_skala, NULL AS gambar, 'Kelas: Fokus kamera kelas 2 jutaan | RAM/Storage: 8GB/128GB | Sumber harga (Des 2026): https://tekno.kompas.com/read/2026/12/18/12350057/daftar-harga-hp-infinix-itel-tecno-terbaru-di-indonesia-18-desember-2026' AS deskripsi
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM handphones WHERE nama = 'Tecno Camon 40');

INSERT INTO handphones (nama, merk, harga, chipset_skala, ram_gb, storage_gb, kamera_skala, gambar, deskripsi)
SELECT * FROM (
    SELECT 'Tecno Spark 20 Pro NFC' AS nama, 'Tecno' AS merk, 2479000 AS harga, 3 AS chipset_skala, 12 AS ram_gb, 256 AS storage_gb, 3 AS kamera_skala, NULL AS gambar, 'Fitur: NFC, RAM besar 12GB | RAM/Storage: 12GB/256GB | Sumber harga (Des 2026): https://tekno.kompas.com/read/2026/12/18/12350057/daftar-harga-hp-infinix-itel-tecno-terbaru-di-indonesia-18-desember-2026' AS deskripsi
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM handphones WHERE nama = 'Tecno Spark 20 Pro NFC');

INSERT INTO handphones (nama, merk, harga, chipset_skala, ram_gb, storage_gb, kamera_skala, gambar, deskripsi)
SELECT * FROM (
    SELECT 'Infinix Hot 60 Pro' AS nama, 'Infinix' AS merk, 2549000 AS harga, 3 AS chipset_skala, 8 AS ram_gb, 256 AS storage_gb, 3 AS kamera_skala, NULL AS gambar, 'Kelas: Menengah terjangkau | RAM/Storage: 8GB/256GB | Sumber harga (Des 2026): https://tekno.kompas.com/read/2026/12/18/12350057/daftar-harga-hp-infinix-itel-tecno-terbaru-di-indonesia-18-desember-2026' AS deskripsi
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM handphones WHERE nama = 'Infinix Hot 60 Pro');

INSERT INTO handphones (nama, merk, harga, chipset_skala, ram_gb, storage_gb, kamera_skala, gambar, deskripsi)
SELECT * FROM (
    SELECT 'Infinix Hot 60 Pro+' AS nama, 'Infinix' AS merk, 2729000 AS harga, 3 AS chipset_skala, 8 AS ram_gb, 128 AS storage_gb, 3 AS kamera_skala, NULL AS gambar, 'Kelas: Menengah terjangkau | RAM/Storage: 8GB/128GB | Sumber harga (Des 2026): https://tekno.kompas.com/read/2026/12/18/12350057/daftar-harga-hp-infinix-itel-tecno-terbaru-di-indonesia-18-desember-2026' AS deskripsi
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM handphones WHERE nama = 'Infinix Hot 60 Pro+');

INSERT INTO handphones (nama, merk, harga, chipset_skala, ram_gb, storage_gb, kamera_skala, gambar, deskripsi)
SELECT * FROM (
    SELECT 'Infinix Note 50X 5G' AS nama, 'Infinix' AS merk, 2869000 AS harga, 4 AS chipset_skala, 8 AS ram_gb, 256 AS storage_gb, 3 AS kamera_skala, NULL AS gambar, 'Chipset: MediaTek Dimensity 7300 | Display: 120Hz | Baterai: 45W Fast Charging | Fitur: 5G, NFC, XOS 15 | Sumber: https://www.gsmarena.com/infinix_note_50x-reviews-13747p6.php' AS deskripsi
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM handphones WHERE nama = 'Infinix Note 50X 5G');

INSERT INTO handphones (nama, merk, harga, chipset_skala, ram_gb, storage_gb, kamera_skala, gambar, deskripsi)
SELECT * FROM (
    SELECT 'Xiaomi Redmi 17' AS nama, 'Xiaomi' AS merk, 2999000 AS harga, 3 AS chipset_skala, 6 AS ram_gb, 128 AS storage_gb, 3 AS kamera_skala, NULL AS gambar, 'Kelas: Harian 2-3 jutaan | RAM/Storage: 6GB/128GB | Sumber resmi: https://www.mi.co.id/id/product/redmi-14-c/buy/' AS deskripsi
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM handphones WHERE nama = 'Xiaomi Redmi 17');

INSERT INTO handphones (nama, merk, harga, chipset_skala, ram_gb, storage_gb, kamera_skala, gambar, deskripsi)
SELECT * FROM (
    SELECT 'Samsung Galaxy A16' AS nama, 'Samsung' AS merk, 3000000 AS harga, 3 AS chipset_skala, 6 AS ram_gb, 128 AS storage_gb, 3 AS kamera_skala, NULL AS gambar, 'Display: Super AMOLED | Baterai: 25W charging | Fitur: NFC | RAM/Storage: 6GB/128GB | Sumber: https://www.gsmarena.com/samsung_galaxy_a16-reviews-13383p8.php' AS deskripsi
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM handphones WHERE nama = 'Samsung Galaxy A16');
