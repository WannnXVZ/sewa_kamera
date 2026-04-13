<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Camera 88 - Rental Kamera Samarinda</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Arial', sans-serif; }
    body { background-color: #fff; color: #333; }

    /* Header & Nav */
    header { padding: 15px 5%; display: flex; justify-content: space-between; align-items: center; }
    .nav-links { list-style: none; display: flex; gap: 20px; font-weight: bold; font-size: 13px; flex: 1; }
    
    /* Logo & Brand Tengah */
    .brand-wrapper {
        display: flex;
        align-items: center;
        gap: 15px;
        flex: 2;
        justify-content: center;
    }
    .logo-circle { height: 70px; }
    .logo-text { height: 35px; }

    /* Tombol Logout Kanan */
    .logout-section { flex: 1; display: flex; justify-content: flex-end; }
    .logout-btn img { height: 28px; cursor: pointer; }

    /* Search Bar - Sekarang dengan Background Hitam sesuai Gambar */
    .search-container { 
        background-color: #000; 
        padding: 15px 0; 
        display: flex; 
        justify-content: center; 
    }
    .search-bar { 
        width: 85%; max-width: 800px; padding: 12px 25px; 
        border-radius: 30px; border: none; outline: none;
        background: #fff url('https://cdn-icons-png.flaticon.com/512/622/622669.png') no-repeat 96% center;
        background-size: 18px;
        font-size: 14px;
        color: #666;
    }

    /* Categories - Lebih bersih sesuai desain baru */
    .categories { 
        display: flex; justify-content: center; gap: 40px; 
        padding: 30px 5%; border-bottom: 1px solid #eee;
    }
    .cat-item { text-align: center; cursor: pointer; transition: 0.3s; color: #000; text-decoration: none; }
    .cat-item:hover { transform: translateY(-3px); }
    .cat-item img { height: 45px; margin-bottom: 10px; display: block; margin-left: auto; margin-right: auto; }
    .cat-item p { font-size: 14px; font-weight: bold; }

    /* Product Grid */
    .product-section { padding: 40px 10%; display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 30px; }
    .card { text-align: center; padding: 10px; border-radius: 10px; }
    .card img { width: 100%; max-width: 200px; height: auto; margin-bottom: 15px; }
    .card h3 { font-size: 16px; margin-bottom: 5px; color: #000; }
    .card p { font-size: 15px; font-weight: bold; color: #000; }

    /* Footer */
    footer { 
        background-color: #000; color: #fff; padding: 50px 8%; 
        display: flex; justify-content: space-between; align-items: flex-end;
    }
    .footer-left h2 { font-size: 24px; margin-bottom: 25px; }
    .contact-info { display: flex; flex-direction: column; gap: 20px; }
    .contact-item { display: flex; align-items: center; gap: 15px; }
    .contact-item i { font-size: 26px; }
    .footer-right { text-align: center; }
    .footer-right p { margin-bottom: 10px; font-weight: bold; }
    .btn-feedback { 
        background: #fff; color: #000; padding: 10px 35px; 
        border-radius: 25px; text-decoration: none; font-weight: bold; font-size: 16px;
    }
</style>
</head>
<body>
    <header>
        <ul class="nav-links">
            <li>Prosedur<br>Penyewaan</li>
            <li>Tips Memilih<br>Kamera</li>
        </ul>
        <div class="brand-wrapper">
            <img src="assets/WhatsApp_Image_2026-03-26_at_19.04.14-removebg-preview 2.png" class="logo-circle" alt="Logo">
            <img src="assets/CAMERA 88.png" class="logo-text" alt="CAMERA 88">
        </div>
        <div class="logout-section">
            <div class="logout-btn">
                <img src="assets/Group 1.png" alt="Logout">
            </div>
        </div>
    </header>

    <div class="search-container">
        <input type="text" class="search-bar" placeholder="pencarian">
    </div>

    <div class="categories">
        <a href="DSLR.php" class="cat-item">
            <img src="assets/Frame.png" alt="DSLR">
            <p>DSLR</p>
        </a>
        <a href="#" class="cat-item">
            <img src="assets/Frame (1).png" alt="Mirrorless">
            <p>Mirrorless</p>
        </a>
        <a href="#" class="cat-item">
            <img src="assets/Frame (2).png" alt="Lens">
            <p>Lens</p>
        </a>
        <a href="#" class="cat-item">
            <img src="assets/Frame (3).png" alt="Drone">
            <p>Drone</p>
        </a>
        <a href="#" class="cat-item">
            <img src="assets/Frame (5).png" alt="Tripod">
            <p>Tripod & Gimbal</p>
        </a>
        <a href="#" class="cat-item">
            <img src="assets/Frame (4).png" alt="Lighting">
            <p>Lighting</p>
        </a>
    </div>
    </div>

    <section class="product-section">
        <?php
        $products = [
            ["name" => "Canon EOS 4000D", "price" => "70.000", "img" => "assets/WhatsApp Image 2026-04-05 at 15.08.34 (3) 1.png"],
            ["name" => "Canon EOS 70D", "price" => "140.000", "img" => "assets/WhatsApp Image 2026-04-05 at 15.08.34 (1) 1.png"],
            ["name" => "Canon EOS 600D", "price" => "60.000", "img" => "assets/image 1.png"],
            ["name" => "Canon EOS 77D", "price" => "130.000", "img" => "assets/WhatsApp Image 2026-04-05 at 15.08.34 1.png"],
        ];

        foreach ($products as $p) {
            echo "
            <div class='card'>
                <img src='{$p['img']}' alt='{$p['name']}'>
                <h3>{$p['name']}</h3>
                <p>Rp {$p['price']} / Hari</p>
            </div>";
        }
        ?>
    </section>

    <footer>
        <div class="footer-left">
            <h2>Media Sosial</h2>
            <div class="contact-info">
                <div class="contact-item">
                    <i class="fab fa-instagram"></i>
                    <span>@Instagram</span>
                </div>
                <div class="contact-item">
                    <i class="fab fa-whatsapp"></i>
                    <span>08888888888</span>
                </div>
            </div>
        </div>
        <div class="footer-right">
            <p>Kritik dan Saran</p>
            <a href="#" class="btn-feedback">Klik Disini</a>
        </div>
    </footer>

</body>
</html>