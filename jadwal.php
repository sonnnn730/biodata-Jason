<?php
$nama_saya = "Jason";

$jadwal = [
    "Senin" => ["BNG","BNG","INF","INF","KKA","KKA","GIM","GIM","GIM,","GIM"],
    "Selasa" => ["MTK","MTK","SNM","SNM","IPAS","IPAS","IPAS","IPAS","BIN","BIN"],
    "Rabu" => ["PABP","PABP","PABP","POR","POR","POR","BJW","BJW","SJR","SJR"],
    "Kamis" => ["BNG","BNG","PGD","PGD","PGD","PGD","PGD","PGD","PGD","PGD"],
    "Jumat" => ["IPAS","IPAS","MTK","MTK","PPS","PPS","BIN","BIN","-","-"]
];

$piket = [
    "Senin" => ["Fanezza","Cahaya","Aca","Azka","Rama","Nafi'u","Ridwan"],
    "Selasa" => ["Love","Dipa","Angel","Galuh","Teo","Syaarif","Zidni"],
    "Rabu" => ["Ines","Nashwa","Oliv","Kirey","Martha","Khoiru","Reizo"],
    "Kamis" => ["Jihan","Valen","Jason","Tata","Bunga","Qais","Gavian"],
    "Jumat" => ["Alin","Ihsan","Virda","Windy","Nove","Ubay","Kael","Leon"]
];
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Jadwal Pelajaran</title>
    <style>
        body {
            background-color: #121212;
            color: #ffffff;
            font-family: Arial, sans-serif;
            padding: 20px;
        }
        .kotak {
            background-color: #1e1e1e;
            border: 1px solid #333;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            max-width: 1100px;
            margin-left: auto;
            margin-right: auto;
        }
        h1, h3 {
            color: #bb86fc;
            text-align: center;
        }
        .tabel-scroll {
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            min-width: 900px;
        }
        th {
            border-bottom: 2px solid #333;
            color: #bb86fc;
            padding: 10px;
            font-size: 12px;
        }
        td {
            border-bottom: 1px solid #333;
            padding: 10px;
            text-align: center;
            font-size: 13px;
        }
        .hari { color: #03dac6; font-weight: bold; }
        .piket-box {
            background: #252525;
            padding: 10px;
            margin-bottom: 8px;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
        }
        .me {
            background-color: #bb86fc;
            color: #121212;
            padding: 2px 8px;
            border-radius: 4px;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <h1>JADWAL PELAJARAN & JADWAL PIKET</h1>

    <div class="kotak">
        <h3>📅 JADWAL PELAJARAN</h3>
        <div class="tabel-scroll">
            <table>
                <thead>
                    <tr>
                        <th>HARI</th>
                        <?php for($i=1; $i<=10; $i++) echo "<th>JAM $i</th>"; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($jadwal as $hari => $mapel): ?>
                    <tr>
                        <td class="hari"><?php echo $hari; ?></td>
                        <?php foreach($mapel as $m): ?>
                            <td><?php echo $m; ?></td>
                        <?php endforeach; ?>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="kotak">
        <h3>🧹 JADWAL PIKET</h3>
        <?php foreach($piket as $hari => $orang): ?>
        <div class="piket-box">
            <span style="color: #bb86fc; font-weight: bold;"><?php echo $hari; ?></span>
            <span>
                <?php 
                foreach($orang as $o) {
                    if($o == $nama_saya) {
                        echo "<span class='me'>$o</span> ";
                    } else {
                        echo "$o ";
                    }
                }
                ?>
            </span>
        </div>
        <?php endforeach; ?>
    </div>

    <p style="text-align: center;"><a href="index.php" style="color: #888; text-decoration: none;">Kembali</a></p>

</body>
</html>