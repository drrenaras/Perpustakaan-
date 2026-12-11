-- Jalankan di tab SQL phpMyAdmin pada database db_perpustakaan
-- Akun login awal: nama user = admin, password = admin123
INSERT INTO user (nama_user, password) VALUES ('admin', '$2y$10$9woyzxUqnBfyVGCdfdb7cej5Ir.JMlvnhra9QyJcpheaTjn69ortq');
INSERT INTO kategori_buku (nama_kategori, keterangan) VALUES
 ('Teknologi', 'Pemrograman dan komputer'),
 ('Novel', 'Fiksi dan sastra'),
 ('Sains', 'Ilmu pengetahuan alam');
