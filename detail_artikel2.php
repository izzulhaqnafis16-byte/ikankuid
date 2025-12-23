<?php

session_start();

$artikel_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;



// Data simulasi (Digunakan untuk mencari konten)

$artikel_data = [

    1 => [

        'judul' => 'Tips Memelihara Ikan Cupang Pemula', 

        'tanggal' => '1/11/2025', 

        'konten' => 'Ikan Cupang (Betta fish) adalah ikan hias yang populer. Untuk pemula, penting untuk memastikan akuarium minimal 5 liter, air bersih, dan makanan pelet berkualitas. Hindari mencampur Cupang jantan, karena mereka agresif.
            
            1. Wadah Ideal: Gunakan wadah minimal 2-4 liter agar sirip tidak rusak.
            2. Air Endapan: Gunakan air yang diendapkan semalam untuk menetralkan klorin.
            3. Ganti Air: Kuras air tiap 3-7 hari dan tambahkan garam ikan anti-jamur.
            4. Daun Ketapang: Masukkan daun ketapang kering untuk menstabilkan pH air.
            5. Jemur Pagi: Jemur 15 menit (jam 8-10 pagi) untuk membasmi bakteri.
            6. Pakan Nutrisi: Beri jentik, kutu air, atau pelet berkualitas dalam porsi pas.
            7. Latih Mental: Gunakan cermin agar ikan flaring dan tetap agresif/lincah.',

        'sumber' => 'https://www.kelaskita.com/artikel/tips-cara-merawat-ikan-cupang/'
    ],

    
    2 => [

        'judul' => 'Cara Tepat Mengganti Air Akuarium', 

        'tanggal' => '20/7/2023', 

        'konten' => 'Mengganti air tidak boleh sembarangan karena dapat merusak ekosistem. Berikut panduan praktisnya:

            1. Aturan Penggantian Awal: Untuk akuarium baru, lakukan kuras sedikit demi sedikit setelah 2 bulan pertama.
            2. Volume Rutin: Lakukan pergantian air minimal 20% dari total volume setiap 2 minggu sekali untuk menjaga kestabilan oksigen.
            3. Menangani Air Keruh: Jika air sangat keruh, ganti 50% air (jangan 100%). Ulangi proses ini setiap 3-4 hari hingga air jernih kembali. Gunakan filter untuk hasil maksimal.
            4. Ukuran & Populasi: 
            - Idealnya ganti 10-15% air setiap minggu.
            - Jika akuarium penuh ikan, naikkan menjadi 25% setiap minggu.
            - Jika ikan sedikit, air bisa bertahan bersih 2-4 minggu.
            5. Kebersihan Fisik: Selain ganti air, bersihkan lumut/alga di dinding kaca agar ikan tidak mudah terserang penyakit.

            Penting: Hindari mengganti air 100% sekaligus karena suhu dan pH yang berubah drastis bisa membuat ikan stres dan mati mendadak.',
        
        'sumber' => 'https://suryadutainternasional.com/waktu-yang-tepat-mengganti-air-aquarium/'
    ],

    3 => [

        'judul' => 'Mengenal Penyakit Ikan Koki', 

        'tanggal' => '29/11/2023', 

        'konten' => 'Kesehatan ikan mas koki sangat bergantung pada kualitas air dan pakan. Berikut adalah deretan penyakit yang sering menyerang:

            1. Swim Bladder: Gangguan kantung renang akibat pakan buruk atau suhu ekstrem. Gejala: Ikan berenang terbalik atau mengambang.
            2. Jamur: Muncul akibat air kotor atau stres. Ditandai dengan bercak putih kapas pada kulit dan ikan tampak lesu.
            3. Aeromonas: Infeksi bakteri Aeromonas Hydrophila karena air terkontaminasi. Gejala: Adanya luka terbuka (borok) pada kulit ikan.
            4. White Spot: Disebabkan parasit Ich. Ditandai bintik putih kecil menyerupai garam di sekujur tubuh ikan.
            5. Cacing Jangkar: Parasit yang menempel di sirip atau punggung. Perlu dicabut manual dengan pinset dan diobati dengan garam ikan.
            6. Kutu Ikan (Argulus): Kutu krustasea yang menghisap darah. Masuk lewat ikan baru atau tanaman air yang tidak steril.
            7. Cacar Ikan (Carp Pox): Penyakit menular akibat virus, namun tidak mematikan. Dicegah dengan menjaga imun dan kualitas air.
            8. Pembusukan Mulut: Akibat bakteri karena akuarium terlalu padat. Menyebabkan ikan sulit makan dan mulut tampak rusak/berjamur.

            Pastikan melakukan karantina untuk ikan baru guna mencegah penularan penyakit di akuarium utama.',

        
        'sumber' => 'https://cppetindo.com/pet-torial/penyakit-ikan-koki/'
    ],

    4 => [

        'judul' => 'Panduan Memilih Filter Akuarium', 

        'tanggal' => '7/11/2023', 

        'konten' => 'Filter bukan sekadar hiasan, melainkan jantung ekosistem akuarium yang menjaga kualitas air melalui proses filtrasi mekanis (kotoran padat), biologis (bakteri pengurai), dan kimiawi (zat beracun).

            Fungsi Utama Filter:
            - Mengubah amoniak beracun dari kotoran ikan menjadi nitrat yang lebih aman.
            - Menjaga kejernihan air dan menambah kadar oksigen terlarut.
            - Mengurangi frekuensi kuras air secara manual.

            Jenis-Jenis Filter:
            1. Filter Internal: Dipasang di dalam air. Hemat listrik dan praktis, namun memakan ruang renang ikan.
            2. Filter Eksternal (Canister): Di luar akuarium. Kapasitas media besar dan tidak mengganggu estetika pemandangan bawah air.
            3. Hang On Filter (Filter Gantung): Portable dan mudah dipasang di dinding akuarium. Cocok untuk aquascape kecil.
            4. Sponge Filter: Menggunakan spons sebagai media. Sangat aman untuk benih udang atau ikan kecil.
            5. Top Filter: Filter standar yang diletakkan di atas akuarium. Daya saring tinggi dan mudah dirawat.

            Tips Memilih Filter:
            - Sesuaikan kapasitas filter dengan volume air akuarium Anda.
            - Gunakan media filter yang lengkap (Mekanis: Kapas/Spons; Biologis: Ceramic Ring/Bioball; Kimiawi: Karbon Aktif).
            - Pilih filter yang memiliki fitur kontrol aliran air agar arus tidak terlalu kencang bagi ikan yang tidak pandai berenang.
            - Pertimbangkan fitur Self-Priming untuk mempermudah pemeliharaan saat menyalakan alat pertama kali.',
        
        'sumber' => 'https://suryadutainternasional.com/filter-aquarium/'
    ],

    5 => [

        'judul' => 'Jenis Tanaman Aquascape Pemula', 

        'tanggal' => '13/11/2025', 

        'konten' => 'Aquascaping adalah seni menciptakan lanskap bawah air. Bagi pemula, pilihlah tanaman yang tahan banting dan minim perawatan (Low Maintenance). Berikut daftarnya:

            1. Java Moss: Tumbuh cepat di segala kualitas air dan cahaya. Sangat cantik menempel di batu atau kayu.
            2. Hygrophila Difformis (Water Wisteria): Tanaman merambat yang kuat, tumbuh baik meski dengan cahaya sedang.
            3. Dwarf Baby Tears: Tanaman karpet populer. Daunnya lebat dan mudah menyebar jika cahaya tercukupi.
            4. Lilaeopsis: Menyerupai rumput padang rumput (tinggi 5cm). Cocok untuk karpet akuarium yang rapi.
            5. Dwarf Hairgrass: Tanaman karpet yang sangat populer dan mampu tumbuh di berbagai kondisi air.
            6. Marsilea Minuta: Daun mirip semanggi. Jika cahaya tinggi, ia akan merayap di dasar; jika kurang, ia tumbuh ke atas.
            7. Amazon Sword: Memiliki daun lebar seperti pedang. Sangat cocok sebagai latar belakang (background) dan tempat sembunyi ikan.
            8. African Water Fern (Bolbitis): Tumbuh dari rimpang dan mudah menempel di kayu. Sangat awet hingga bertahun-tahun.
            9. Anubias Nana: Tanaman paling tahan banting. Tetap subur meski tanpa injeksi CO2 tambahan.
            10. Java Fern: Sangat direkomendasikan. Hindari cahaya terlalu kuat agar daun tidak transparan atau kecoklatan.

            Tanaman-tanaman di atas rata-rata toleran terhadap suhu 22-28°C dan tidak membutuhkan peralatan canggih untuk tetap hidup.',

        'sumber' => 'https://bibitbunga.com/tanaman-aquascape-untuk-pemula-yang-mudah-perawatannya/'
    ],
];



$artikel = isset($artikel_data[$artikel_id]) ? $artikel_data[$artikel_id] : null;



if (!$artikel) {

    // Handle jika artikel tidak ditemukan

    header("Location: artikel2.php");

    exit;

}

?>

<!DOCTYPE html>

<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo htmlspecialchars($artikel['judul']); ?> - IKANKU.ID</title>

    <link rel="stylesheet" href="style.css"> 

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    

    <style>

        body {
            background-color: #F4F6F9; 
            padding-top: 60px;

        }

        header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;

        }

        .article-container {
            max-width: 800px;
            margin: 20px auto;
            padding: 30px;
            background-color: #FFFFFF;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);

        }

        .article-container h1 {

            color: #1E3D5D;
            margin-bottom: 10px;
            font-size: 2em;

        }

        .article-meta {

            color: #888;
            font-size: 0.9em;
            margin-bottom: 25px;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;

        }

        .article-content {

            line-height: 1.8;
            color: #333;
            font-size: 1.1em;

        }

        .article-content p {
            margin-bottom: 20px;
        }

        .back-link {
            display: block;
            margin-top: 30px;
            color: #FFD700;
            text-decoration: none;
            font-weight: bold;
            transition: color 0.3s;

        }

        .back-link:hover {
            color: #1E3D5D;
        }

    </style>

</head>

<body>

<header>
    <div class="logo"><span>IKANKU.ID</span></div>
    <nav>
        <a href="home.php">Beranda</a>
        <a href="login.php">Produk</a>
        <a href="detail_artikel2.php" style="border-bottom: 2px solid #FFD700;">Artikel</a>
    </nav>
    <div class="nav-buttons">
        <?php if(isset($_SESSION['user'])): ?>
            <!-- CART -->
            <a href="cart.php" class="cart-icon">
                <i class="fas fa-shopping-cart"></i>
                <?php if (!empty($_SESSION['cart'])): ?>
                    <span class="cart-count"><?= array_sum(array_column($_SESSION['cart'], 'qty')) ?></span>
                <?php endif; ?>
            </a>

            <!-- NOTIFIKASI -->
            <a href="profil.php?tab=notif" class="notif-icon">
                <i class="fas fa-bell"></i>
            </a>

            <!-- PROFIL -->
            <a href="profil.php" class="btn-profil">
                <i class="fas fa-user"></i>
            </a>
        <?php else: ?>
            <!-- Tampilkan Login jika belum login -->
            <a href="login.php" class="btn-login">
                <i class="fas fa-sign-in-alt"></i> Login
            </a>
        <?php endif; ?>
    </div>
</header>



    <div class="artikel-wrapper">
        <div class="article-container">


        <a href="artikel2.php" class="back-link"><i class="fas fa-arrow-left"></i> Kembali ke Daftar Artikel</a>

        

        <h1><?php echo htmlspecialchars($artikel['judul']); ?></h1>

        <div class="article-meta">

            Dipublikasikan pada: <?php echo htmlspecialchars($artikel['tanggal']); ?>

        </div>

        

        <div class="article-content">

            <p><?php echo nl2br(htmlspecialchars($artikel['konten'])); ?></p>

            <?php if (!empty($artikel['sumber']) && $artikel['sumber'] !== '#'): ?>
            <p style="margin-top: 40px; border-top: 1px dashed #ccc; padding-top: 10px; font-size: 0.9em;">
            <strong>Sumber Artikel:</strong> 
            <a href="<?php echo htmlspecialchars($artikel['sumber']); ?>" target="_blank" style="color: #1E3D5D; text-decoration: underline;">
                <?php echo htmlspecialchars($artikel['sumber']); ?>
                </a>
            </p>
        <?php endif; ?>

            </div>

        </div>
    </div>




    <footer>

        <p>&copy; <?= date("Y") ?> IKANKU.ID. Hak Cipta Dilindungi.</p>

    </footer>

</body>

</html>