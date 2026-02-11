<?php
$nama_lengkap = "Christian Jason Martono";
$nama_panggilan = "Jason";
$agama = "Kristen";
$tempat_lahir = "Semarang";
$tanggal_lahir = 23;
$bulan_lahir = 5;
$tahun_lahir = 2010;
$alamat = "Jl.TANGGUL MAS BARAT XI/C-504";
$hobi = ["Badminton", "Coding", "Bermain Game"];
$skills = [
    "Kerja Sama Tim" => 80,
    "Berkomunikasi" => 80, 
]; 
$gender = "Laki-laki"; 
$riwayat_pendidikan = [ 
    ["SD", "SD Kristen Terang Bangsa", 2016, 2022], 
    ["SMP", "SMP Kristen Terang Bangsa", 2022, 2025], 
    ["SMA", "SMKN 8 Semarang", 2025, 2028] 
];
$kewarganegaraan = "Indonesia";
$no_wa = "089647576200";
$email = "christiaaaanjason@gmail.com";
$umur = date("Y") - $tahun_lahir;
$makanan_favorit = ["Ayam Goreng", "Nasi Padang", "Mie", "Bakso"];
$minuman_favorit = ["A. Teh Manis", "B. Kopi", "C. Susu Cokelat"];
$foto = "IMG_6670.JPG";
$motto = "Setiap hari adalah kesempatan baru";

$tahun_sekarang = date("Y");
$tahun_10 = $tahun_sekarang + 10;
$umur_10 = $umur + 10;
$keinginan_10 = "Hai namaku $nama_panggilan, saat ini tahun $tahun_sekarang, aku adalah $gender yang berumur $umur tahun. 10 tahun lagi di tahun $tahun_10, di umur $umur_10 aku adalah programmer profesional. Aku ingin membuat aplikasi bermanfaat untuk banyak orang. Rencana yang akan aku tempuh adalah belajar terus, ikut kompetisi coding, dan praktik proyek nyata.";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Portfolio | <?php echo $nama_panggilan; ?></title>
    <style>
        :root {
            --bg: #0f1115;
            --card: #1a1d23;
            --accent: #bb86fc;
            --text: #ffffff;
            --dim: #94a3b8;
            --toska: #03dac6;
        }

        body {
            background-color: var(--bg);
            color: var(--text);
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 40px 20px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .card {
            background: var(--card);
            border: 1px solid #2d3139;
            border-radius: 24px;
            padding: 25px;
        }

        
        .header-box { grid-column: span 2; display: flex; align-items: center; gap: 25px; }
        
        .foto-lingkaran { 
            width: 130px; 
            height: 130px; 
            border-radius: 50%; 
            border: 4px solid var(--accent); 
            object-fit: cover; 
    
            object-position: center 20%; 
        }
        
        

        h1 { margin: 0; color: var(--accent); }
        h3 { color: var(--toska); margin-top: 0; border-bottom: 1px solid #333; padding-bottom: 10px; }

        .info-list { list-style: none; padding: 0; margin: 0; }
        .info-list li { margin-bottom: 10px; font-size: 0.9rem; border-bottom: 1px solid #25282e; padding-bottom: 5px; }
        .info-list b { color: var(--accent); display: inline-block; width: 120px; }

        .skill-item { margin-bottom: 15px; }
        .bar-bg { background: #333; height: 10px; border-radius: 10px; margin-top: 5px; }
        .bar-fill { background: linear-gradient(90deg, var(--accent), var(--toska)); height: 100%; border-radius: 10px; }

        table { width: 100%; border-collapse: collapse; }
        td { padding: 12px 8px; border-bottom: 1px solid #2d3139; font-size: 0.85rem; }
        .year { color: var(--toska); font-weight: bold; }

        .full-box { grid-column: span 2; }
        .btn { display: inline-block; background: var(--accent); color: #000; padding: 15px 40px; border-radius: 15px; text-decoration: none; font-weight: bold; margin-top: 20px; transition: 0.3s; }
        .btn:hover { background: var(--toska); transform: scale(1.05); }

        marquee { color: var(--accent); font-weight: bold; font-size: 1.2rem; }

        @media (max-width: 850px) {
            .container { grid-template-columns: 1fr; }
            .header-box, .full-box { grid-column: span 1; }
        }
    </style>
</head>
<body>

<div class="container">
    
    <div class="card header-box">
        <img src="<?php echo $foto; ?>" class="foto-lingkaran">
        <div style="flex:1;">
            <h1><?php echo $nama_lengkap; ?></h1>
            <p style="color:var(--dim);"><?php echo $gender; ?> | <?php echo $kewarganegaraan; ?></p>
            <marquee scrollamount="6">✦ <?php echo $motto; ?> ✦</marquee>
        </div>
    </div>

    <div class="card">
        <h3>👤 Personal Info</h3>
        <ul class="info-list">
            <li><b>Panggilan:</b> <?php echo $nama_panggilan; ?></li>
            <li><b>Agama:</b> <?php echo $agama; ?></li>
            <li><b>TTL:</b> <?php echo "$tempat_lahir, $tanggal_lahir-$bulan_lahir-$tahun_lahir"; ?></li>
            <li><b>Umur:</b> <?php echo $umur; ?> Tahun</li>
            <li><b>Alamat:</b> <?php echo $alamat; ?></li>
            <li><b>WA:</b> <?php echo $no_wa; ?></li>
            <li><b>Email:</b> <span style="font-size:0.75rem;"><?php echo $email; ?></span></li>
        </ul>
    </div>

    <div class="card">
        <h3>⚡ Skills</h3>
        <?php foreach($skills as $s => $p): ?>
        <div class="skill-item">
            <div style="display:flex; justify-content:space-between; font-size:0.8rem;">
                <span><?php echo $s; ?></span><span><?php echo $p; ?>%</span>
            </div>
            <div class="bar-bg"><div class="bar-fill" style="width:<?php echo $p; ?>%"></div></div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="card" style="grid-column: span 2;">
        <h3>🎓 Riwayat Pendidikan</h3>
        <table>
            <?php foreach($riwayat_pendidikan as $e): ?>
            <tr>
                <td class="year"><?php echo $e[2]; ?> - <?php echo $e[3]; ?></td>
                <td><b><?php echo $e[0]; ?></b></td>
                <td><?php echo $e[1]; ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <div class="card">
        <h3>🍕 Favorites</h3>
        <p><b>Hobi:</b><br><span style="color:var(--dim)"><?php echo implode(" • ", $hobi); ?></span></p>
        <p><b>Makanan:</b><br><span style="color:var(--dim)"><?php echo implode(" • ", $makanan_favorit); ?></span></p>
        <p><b>Minuman:</b><br><span style="color:var(--dim)"><?php echo implode(" • ", $minuman_favorit); ?></span></p>
    </div>

    <div class="card full-box" style="text-align: center;">
        <h3>🚀 Vision 2036</h3>
        <p style="color: var(--dim); line-height: 1.8; max-width: 800px; margin: auto; font-style: italic;">
            "<?php echo $keinginan_10; ?>"
        </p>
        <a href="jadwal.php" class="btn">LIHAT JADWAL PELAJARAN & PIKET →</a>
    </div>

</div>

</body>
</html>