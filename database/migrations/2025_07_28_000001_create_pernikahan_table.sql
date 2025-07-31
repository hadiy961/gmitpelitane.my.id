CREATE TABLE `pernikahan` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `nama_laki_laki` VARCHAR(255) NOT NULL,
    `tempat_lahir_laki_laki` VARCHAR(255) NOT NULL,
    `tanggal_lahir_laki_laki` DATE NOT NULL,
    `tempat_sidi_laki_laki` VARCHAR(255) NOT NULL,
    `tanggal_sidi_laki_laki` DATE NOT NULL,
    `nama_perempuan` VARCHAR(255) NOT NULL,
    `tempat_lahir_perempuan` VARCHAR(255) NOT NULL,
    `tanggal_lahir_perempuan` DATE NOT NULL,
    `tempat_sidi_perempuan` VARCHAR(255) NOT NULL,
    `tanggal_sidi_perempuan` DATE NOT NULL,
    `nama_saksi` VARCHAR(255) NOT NULL,
    `dokumen_pdf_path` VARCHAR(255) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
