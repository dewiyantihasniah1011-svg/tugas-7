<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Output Pendaftaran</title>
    <style>
        body { font-family: sans-serif; }
        .output-wrapper {
            border: 1px solid #000;
            padding: 10px 25px;
            max-width: 600px;
            background-color: #f9f9f9;
        }
        table { width: 100%; }
        td:first-child { width: 150px; font-weight: bold; }
    </style>
</head>
<body>

    <?php
    // Memeriksa apakah form sudah disubmit
    if (isset($_POST['submit'])) {

        // 1. Ambil semua data dari form.
        // Gunakan htmlspecialchars() untuk mengamankan output
        $nama = htmlspecialchars($_POST['nama_lengkap']);
        $tempat = htmlspecialchars($_POST['tempat_lahir']);
        
        // Gabungkan data tanggal
        $tgl = htmlspecialchars($_POST['tgl']);
        $bln = htmlspecialchars($_POST['bln']);
        $thn = htmlspecialchars($_POST['thn']);
        $tanggal_lahir = "$tgl-$bln-$thn";

        $alamat = htmlspecialchars($_POST['alamat_rumah']);
        
        // Cek jenis kelamin (radio button)
        $jk = isset($_POST['jenis_kelamin']) ? htmlspecialchars($_POST['jenis_kelamin']) : 'Tidak diisi';
        
        $sekolah = htmlspecialchars($_POST['asal_sekolah']);
        $uan = htmlspecialchars($_POST['nilai_uan']);

        // 2. Tampilkan output sesuai format
        echo "<div class='output-wrapper'>";
        
        echo "<h3>Terimakasih <strong>" . $nama . "</strong> sudah mengisi form pendaftaran.</h3>";
        echo "<hr>";
        echo "<p>Data Anda yang telah tersimpan:</p>";
        
        echo "<table>";
        echo "<tr><td>Nama Lengkap</td><td>: " . $nama . "</td></tr>";
        echo "<tr><td>Tempat Lahir</td><td>: " . $tempat . "</td></tr>";
        echo "<tr><td>Tanggal Lahir</td><td>: " . $tanggal_lahir . "</td></tr>";
        echo "<tr><td>Alamat Rumah</td><td>: " . $alamat . "</td></tr>";
        echo "<tr><td>Jenis Kelamin</td><td>: " . $jk . "</td></tr>";
        echo "<tr><td>Asal Sekolah</td><td>: " . $sekolah . "</td></tr>";
        echo "<tr><td>Nilai UAN</td><td>: " . $uan . "</td></tr>";
        echo "</table>";

        echo "</div>";

    } else {
        echo "<p>Form belum disubmit.</p>";
    }
    ?>
</body>
</html>