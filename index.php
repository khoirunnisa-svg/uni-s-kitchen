<?php
// index.php - Halaman Home Uni's Kitchen
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Uni's Kitchen - Katering & Sedekah Jumat</title>
    <!-- Menggunakan Google Font untuk kesan aesthetic -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <style>
        /* Palet Warna Coklat Aesthetic */
        :root {
            --cream: #FDFBF7;       /* Background utama */
            --light-brown: #E8D8C3; /* Aksen terang */
            --mocha: #A67B5B;       /* Warna utama (tombol, highlight) */
            --dark-brown: #4A3B32;  /* Warna teks utama & footer */
        }

        body { 
            font-family: 'Poppins', sans-serif; 
            margin: 0; 
            padding: 0; 
            background-color: var(--cream);
            color: var(--dark-brown);
        }

        h1, h2 { 
            font-family: 'Playfair Display', serif; /* Font elegan untuk judul */
            color: var(--dark-brown);
        }

        /* --- Section Hero --- */
        .hero { 
            background: linear-gradient(rgba(74, 59, 50, 0.7), rgba(74, 59, 50, 0.7)), url('https://images.unsplash.com/photo-1555939594-58d7cb561ad1?q=80&w=1000&auto=format&fit=crop') center/cover;
            color: var(--cream); 
            text-align: center; 
            padding: 100px 20px; 
        }
        
        .hero h1 { 
            color: var(--cream); 
            font-size: 3rem;
            margin-bottom: 10px;
        }
        
        .hero p { 
            font-size: 1.2rem;
            margin-bottom: 30px;
        }

        /* --- Tombol --- */
        .btn { 
            background-color: var(--mocha); 
            color: var(--cream); 
            padding: 12px 24px; 
            text-decoration: none; 
            border-radius: 30px; 
            font-weight: 600;
            transition: 0.3s;
            border: 2px solid var(--mocha);
        }
        
        .btn:hover { 
            background-color: transparent;
            color: var(--cream);
        }

        .btn-outline {
            background-color: transparent;
            border: 2px solid var(--dark-brown);
            color: var(--dark-brown);
        }

        .btn-outline:hover {
            background-color: var(--dark-brown);
            color: var(--cream);
        }

        /* --- Layout Section --- */
        .section { 
            padding: 60px 20px; 
            text-align: center; 
            max-width: 800px;
            margin: 0 auto;
        }

        .section p {
            line-height: 1.8;
            color: #7A6A5E;
        }

        /* --- Footer --- */
        .footer { 
            background-color: var(--dark-brown); 
            color: var(--light-brown); 
            text-align: center; 
            padding: 30px 20px; 
            margin-top: 40px;
        }
    </style>
</head>
<body>
    <nav style="background:#4A3B32; padding:12px 20px; display:flex; gap:20px; justify-content:center;">
    <a href="/uni-kitchen/index.php" style="color:#FDFBF7; text-decoration:none; font-weight:600;">Home</a>
    <a href="/uni-kitchen/pages/menu.php" style="color:#FDFBF7; text-decoration:none; font-weight:600;">Menu</a>
    <a href="/uni-kitchen/pages/keranjang.php" style="color:#FDFBF7; text-decoration:none; font-weight:600;">Keranjang</a>
    <a href="/uni-kitchen/admin/login.php" style="color:#FDFBF7; text-decoration:none; font-weight:600;">Admin</a>
</nav>

    <!-- Section Hero -->
    <div class="hero">
        <h1>Selamat Datang di Uni's Kitchen</h1>
        <p>Katering Lezat & Program Sedekah Jumat</p>
        <a href="pages/menu.php" class="btn">Pesan Sekarang</a>
    </div>

    <!-- Section Tentang -->
    <div class="section">
        <h2>Tentang Kami</h2>
        <p>Uni's Kitchen menyediakan berbagai macam menu katering rumahan yang lezat, higienis, dan dibuat dengan bahan-bahan pilihan. Kami percaya bahwa makanan yang baik tidak hanya mengenyangkan, tetapi juga menghangatkan hati.</p>
    </div>

    <!-- Section Sedekah -->
    <div class="section" style="background-color: var(--light-brown); border-radius: 20px; margin-bottom: 40px; padding: 40px;">
        <h2>Program Sedekah Jumat</h2>
        <p>Mari berbagi kebaikan di hari Jumat. Setiap pesanan Anda, sebagian akan disalurkan untuk program sedekah kami. Bersama, kita sebarkan kehangatan melalui makanan.</p>
        <br>
        <a href="pages/sedekah.php" class="btn btn-outline">Ikut Sedekah</a>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>&copy; 2026 Uni's Kitchen. All rights reserved.</p>
    </div>

</body>
</html>