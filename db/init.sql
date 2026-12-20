SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS moods (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode VARCHAR(30) NOT NULL UNIQUE,
  nama VARCHAR(50) NOT NULL,
  emoji VARCHAR(10) NOT NULL,
  deskripsi VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS rekomendasi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  mood_id INT NOT NULL,
  nama VARCHAR(120) NOT NULL,
  jenis ENUM('makanan','minuman') NOT NULL,
  alasan VARCHAR(255) NOT NULL,
  FOREIGN KEY (mood_id) REFERENCES moods(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS catatan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  mood_id INT NOT NULL,
  nama_item VARCHAR(120) NOT NULL,
  jenis ENUM('makanan','minuman') NOT NULL,
  rating TINYINT NOT NULL DEFAULT 5,
  catatan TEXT NULL,
  tanggal DATE NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (mood_id) REFERENCES moods(id)
) ENGINE=InnoDB;

INSERT INTO moods (id, kode, nama, emoji, deskripsi) VALUES
(1,'senang','Senang','😄','Lagi bahagia? Rayakan dengan yang segar dan meriah.'),
(2,'sedih','Sedih','😢','Butuh pelukan hangat lewat makanan dan minuman nyaman.'),
(3,'stres','Stres','😫','Tarik napas dulu, pilih yang menenangkan pikiran.'),
(4,'lelah','Lelah','😴','Isi ulang energi dengan asupan yang mengenyangkan.'),
(5,'marah','Marah','😡','Dinginkan kepala dengan yang segar atau pedas penyalur emosi.'),
(6,'bosan','Bosan','🥱','Cari rasa baru supaya harimu lebih seru.'),
(7,'cemas','Cemas','😰','Pilih yang lembut dan hangat untuk menenangkan hati.');

INSERT INTO rekomendasi (mood_id, nama, jenis, alasan) VALUES
(1,'Es krim vanila dan buah','makanan','Manis dan dingin, cocok untuk merayakan hari yang baik.'),
(1,'Pizza keju','makanan','Enak dinikmati bersama teman atau keluarga.'),
(1,'Boba brown sugar','minuman','Manis dan menyenangkan, pas untuk suasana ceria.'),
(1,'Es kelapa muda','minuman','Segar dan ringan untuk menemani hari bahagia.'),
(1,'Salad buah','makanan','Warna-warni dan segar, menambah semangat.'),
(2,'Bubur ayam hangat','makanan','Lembut dan hangat, terasa menenangkan.'),
(2,'Cokelat panas','minuman','Cokelat sering dikaitkan dengan rasa nyaman.'),
(2,'Mi kuah ayam','makanan','Kuah hangat memberi rasa nyaman seperti masakan rumah.'),
(2,'Es krim cokelat','makanan','Pilihan klasik untuk menemani hari yang berat.'),
(2,'Teh jahe madu','minuman','Hangat di tenggorokan dan menenangkan badan.'),
(3,'Teh chamomile','minuman','Aromanya ringan dan biasa dipilih untuk relaksasi.'),
(3,'Pisang dan oatmeal','makanan','Ringan di perut dan memberi energi stabil.'),
(3,'Cokelat hitam','makanan','Camilan kecil untuk jeda sejenak dari tekanan.'),
(3,'Wedang jahe','minuman','Hangat dan menenangkan saat kepala terasa penuh.'),
(3,'Salad alpukat','makanan','Segar dengan lemak sehat, tidak membuat berat.'),
(4,'Nasi dengan ayam dan sayur','makanan','Karbohidrat dan protein untuk mengisi tenaga.'),
(4,'Smoothie pisang','minuman','Cepat diminum dan memberi energi.'),
(4,'Telur dadar dan roti','makanan','Praktis dan bergizi saat tidak sempat memasak.'),
(4,'Air kelapa','minuman','Membantu mengganti cairan tubuh yang hilang.'),
(4,'Kopi susu','minuman','Kafein ringan untuk membantu tetap terjaga.'),
(5,'Es jeruk peras','minuman','Segar dan membantu mendinginkan suasana hati.'),
(5,'Seblak pedas','makanan','Pedasnya bisa jadi penyalur emosi (secukupnya).'),
(5,'Es teh tawar','minuman','Sederhana, dingin, dan menyegarkan.'),
(5,'Rujak buah','makanan','Segar, asam, pedas, dan manis dalam satu porsi.'),
(5,'Mi goreng pedas','makanan','Pilihan klasik untuk melepas kesal.'),
(6,'Takoyaki','makanan','Rasa unik dan seru dimakan sambil mengobrol.'),
(6,'Bubble tea rasa baru','minuman','Coba varian yang belum pernah kamu pesan.'),
(6,'Kimbap atau sushi roll','makanan','Bentuk dan rasa berbeda dari menu harian.'),
(6,'Es kopi kelapa','minuman','Perpaduan unik yang menyegarkan.'),
(6,'Camilan keripik pedas manis','makanan','Teman santai saat tidak ada kegiatan.'),
(7,'Susu hangat','minuman','Hangat dan sederhana, menenangkan sebelum istirahat.'),
(7,'Sup ayam bening','makanan','Lembut di perut dan terasa nyaman.'),
(7,'Teh melati','minuman','Aroma bunganya menenangkan.'),
(7,'Pisang kukus','makanan','Ringan dan mudah dicerna saat perut terasa tidak nyaman.'),
(7,'Bubur kacang hijau','makanan','Hangat, manis lembut, dan mengenyangkan.');
