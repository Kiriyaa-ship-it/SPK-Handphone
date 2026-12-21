-- =====================================================================
-- Seed Tambahan: 4 Smartphone Terbaru (PhoneFit / spk_handphone)
-- Catatan: Kolom `gambar` diset NULL agar tidak menimpa file upload manual.
-- Setelah import pada instalasi baru, upload foto melalui Admin > Edit.
-- =====================================================================

INSERT INTO handphones (nama, merk, harga, chipset_skala, ram_gb, storage_gb, kamera_skala, gambar, deskripsi)
SELECT * FROM (
    SELECT
        'Samsung Galaxy A56 5G' AS nama,
        'Samsung' AS merk,
        6199000 AS harga,
        4 AS chipset_skala,
        8 AS ram_gb,
        256 AS storage_gb,
        4 AS kamera_skala,
        NULL AS gambar,
        'Chipset: Exynos 1580 (4nm, AnTuTu ~909k) | Kamera: Triple - 50MP f/1.8 OIS + 12MP f/2.2 UW + 5MP f/2.4 Macro | Display: 6.7" Super AMOLED 120Hz FHD+ HDR10+ | Baterai: 5000mAh 45W | Fitur: IP67, Gorilla Glass Victus+, Stereo Speaker, eSIM | OS: Android 15 One UI 7 | Sumber: https://www.gsmarena.com/samsung_galaxy_a56-13603.php' AS deskripsi
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM handphones WHERE nama = 'Samsung Galaxy A56 5G');

INSERT INTO handphones (nama, merk, harga, chipset_skala, ram_gb, storage_gb, kamera_skala, gambar, deskripsi)
SELECT * FROM (
    SELECT
        'POCO X7 Pro 5G' AS nama,
        'Poco' AS merk,
        5199000 AS harga,
        5 AS chipset_skala,
        8 AS ram_gb,
        256 AS storage_gb,
        4 AS kamera_skala,
        NULL AS gambar,
        'Chipset: MediaTek Dimensity 8400-Ultra (4nm, AnTuTu ~1.57M-1.70M) | Kamera: Dual - 50MP f/1.5 OIS + 8MP f/2.2 UW | Display: 6.67" AMOLED 120Hz 1.5K Dolby Vision 3200nits | Baterai: 6000mAh 90W HyperCharge | Fitur: IP68/IP69, Gorilla Glass 7i, UFS 4.0 | OS: Android 15 HyperOS | Sumber: https://www.gsmarena.com/xiaomi_poco_x7_pro-13582.php' AS deskripsi
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM handphones WHERE nama = 'POCO X7 Pro 5G');

INSERT INTO handphones (nama, merk, harga, chipset_skala, ram_gb, storage_gb, kamera_skala, gambar, deskripsi)
SELECT * FROM (
    SELECT
        'Xiaomi Redmi Note 14 Pro 5G' AS nama,
        'Xiaomi' AS merk,
        4399000 AS harga,
        4 AS chipset_skala,
        8 AS ram_gb,
        256 AS storage_gb,
        4 AS kamera_skala,
        NULL AS gambar,
        'Chipset: MediaTek Dimensity 7300-Ultra (4nm, AnTuTu ~684k) | Kamera: Triple - 200MP f/1.7 OIS + 8MP f/2.2 UW + 2MP Macro | Display: 6.67" AMOLED 120Hz 1.5K Dolby Vision 3000nits | Baterai: 5110mAh | Fitur: IP68, Gorilla Glass Victus 2, eSIM, Hi-Res Audio | OS: Android 14 HyperOS | Sumber: https://www.gsmarena.com/xiaomi_redmi_note_14_pro_5g-review-2784p4.php' AS deskripsi
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM handphones WHERE nama = 'Xiaomi Redmi Note 14 Pro 5G');

INSERT INTO handphones (nama, merk, harga, chipset_skala, ram_gb, storage_gb, kamera_skala, gambar, deskripsi)
SELECT * FROM (
    SELECT
        'iQOO Z9 5G' AS nama,
        'Vivo' AS merk,
        4299000 AS harga,
        4 AS chipset_skala,
        8 AS ram_gb,
        256 AS storage_gb,
        3 AS kamera_skala,
        NULL AS gambar,
        'Chipset: Snapdragon 7 Gen 3 (4nm) | Kamera: Dual - 50MP f/1.8 + auxiliary | Display: 6.78" AMOLED 144Hz 1.5K 4500nits | Baterai: 6000mAh | Fitur: IP64, Bluetooth 5.4, Wi-Fi 6, In-display Fingerprint | OS: Android 14 | Sumber: https://www.gsmarena.com/vivo_iqoo_z9_(china)-12959.php' AS deskripsi
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM handphones WHERE nama = 'iQOO Z9 5G');
