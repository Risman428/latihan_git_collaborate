<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pecahan Uang Rupiah</title>
    <style>
        body {
            margin: 0;
            background-color: #000;
            overflow: hidden;
            font-family: Arial, sans-serif;
        }
        .cloud {
            position: relative;
            width: 100%;
            height: 100vh;
            overflow: hidden;
        }
        .drop {
            position: absolute;
            top: 0;
            color: #00ff00;
            font-weight: bold;
            animation: fall linear forwards;
            font-size: 50px;
        }
        @keyframes fall {
            0% {
                transform: translateY(0);
                opacity: 1;
            }
            100% {
                transform: translateY(100vh);
                opacity: 0;
            }
        }
        .container {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: rgba(255, 255, 255, 0.9);
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.5);
            width: 400px;
            text-align: center;
            z-index: 10;
        }
        h1 {
            color: #333;
            margin-bottom: 20px;
        }
        form {
            margin-bottom: 20px;
        }
        input[type="number"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }
        button {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background-color: #45a049;
        }
        .result {
            margin-top: 20px;
            text-align: left;
        }
        .result table {
            width: 100%;
            border-collapse: collapse;
        }
        .result th, .result td {
            padding: 8px;
            border: 1px solid #ddd;
            text-align: left;
        }
        .result th {
            background-color: #f2f2f2;
        }
        .sisa {
            font-weight: bold;
            color: #e74c3c;
        }
    </style>
</head>
<body>
    <div class="cloud"></div>
    <div class="container">
        <h1>Pecahan Uang Rupiah</h1>
        <form method="post">
            <input type="number" name="uang" placeholder="Masukkan jumlah uang (Rp)" required min="0">
            <br>
            <button type="submit">Hitung Pecahan</button>
        </form>

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $uang = intval($_POST['uang']);
            if ($uang < 0) {
                echo "<p style='color: red;'>Jumlah uang harus positif!</p>";
            } else {
                // Denominasi Rupiah
                $denominasi = [
                    100000 => "Rp 100.000",
                    50000 => "Rp 50.000",
                    20000 => "Rp 20.000",
                    10000 => "Rp 10.000",
                    5000 => "Rp 5.000",
                    2000 => "Rp 2.000",
                    1000 => "Rp 1.000",
                    500 => "Rp 500",
                    200 => "Rp 200",
                    100 => "Rp 100"
                ];

                $pecahan = [];
                $sisa = $uang;

                foreach ($denominasi as $nilai => $label) {
                    $jumlah = floor($sisa / $nilai);
                    $pecahan[$label] = $jumlah;
                    $sisa -= $jumlah * $nilai;
                }

                echo "<div class='result'>";
                echo "<h2>Hasil Pecahan:</h2>";
                echo "<table>";
                echo "<tr><th>Denominasi</th><th>Jumlah</th></tr>";
                foreach ($pecahan as $label => $jumlah) {
                    if ($jumlah > 0) {
                        echo "<tr><td>$label</td><td>$jumlah lembar</td></tr>";
                    }
                }
                echo "</table>";
                if ($sisa > 0) {
                    echo "<p class='sisa'>Sisa: Rp " . number_format($sisa, 0, ',', '.') . "</p>";
                } else {
                    echo "<p>Sisa: Rp 0</p>";
                }
                echo "</div>";
            }
        }
        ?>
    </div>

    <script>
        const cloud = document.querySelector('.cloud');
        const characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz!@#$%^&*()';

        function createDrop() {
            const drop = document.createElement('div');
            drop.classList.add('drop');
            drop.textContent = characters[Math.floor(Math.random() * characters.length)];
            drop.style.left = Math.random() * 100 + '%';
            drop.style.animationDuration = Math.random() * 2 + 1 + 's'; // Durasi antara 1-3 detik
            cloud.appendChild(drop);

            setTimeout(() => {
                drop.remove();
            }, 3000); // Hapus setelah animasi selesai
        }

        setInterval(createDrop, 100); // Buat tetesan baru setiap 100ms
    </script>
</body>
</html>
