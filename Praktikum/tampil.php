<?php
include "koneksi.php";

// Mengambil data mahasiswa
$query_mahasiswa = "SELECT * FROM mahasiswa ORDER BY nim ASC";
$result_mahasiswa = mysqli_query($koneksi, $query_mahasiswa);

// Mengambil data mata kuliah
$query_matakuliah = "SELECT * FROM matakuliah ORDER BY semester ASC";
$result_matakuliah = mysqli_query($koneksi, $query_matakuliah);

// Menghitung total SKS
$query_sks = "SELECT SUM(sks) AS total_sks FROM matakuliah";
$result_sks = mysqli_query($koneksi, $query_sks);
$data_sks = mysqli_fetch_assoc($result_sks);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Data Mahasiswa</title>

    <style>
        table {
            border-collapse: collapse;
            width: 80%;
        }

        th, td {
            border: 1px solid #333;
            padding: 6px;
        }

        th {
            background: #ddd;
        }
    </style>
</head>

<body>

    <h2>Daftar Mahasiswa</h2>

    <table>
        <tr>
            <th>No</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Jurusan</th>
            <th>Angkatan</th>
        </tr>

        <?php
        $no = 1;

        while ($row = mysqli_fetch_assoc($result_mahasiswa)) {
        ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo htmlspecialchars($row["nim"]); ?></td>
                <td><?php echo htmlspecialchars($row["nama"]); ?></td>
                <td><?php echo htmlspecialchars($row["jurusan"]); ?></td>
                <td><?php echo htmlspecialchars($row["angkatan"]); ?></td>
            </tr>
        <?php
        }
        ?>
    </table>

    <p>
        Total: <?php echo mysqli_num_rows($result_mahasiswa); ?> mahasiswa
    </p>


    <h2>Daftar Mata Kuliah</h2>

    <table>
        <tr>
            <th>No</th>
            <th>Kode MK</th>
            <th>Nama Matakuliah</th>
            <th>SKS</th>
            <th>Semester</th>
            <th>Jenis</th>
            <th>Dosen Pengampu</th>
        </tr>

        <?php
        $no = 1;

        while ($row = mysqli_fetch_assoc($result_matakuliah)) {
        ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo htmlspecialchars($row["kode_mk"]); ?></td>
                <td><?php echo htmlspecialchars($row["nama_mk"]); ?></td>
                <td><?php echo htmlspecialchars($row["sks"]); ?></td>
                <td><?php echo htmlspecialchars($row["semester"]); ?></td>
                <td><?php echo htmlspecialchars($row["jenis"]); ?></td>
                <td><?php echo htmlspecialchars($row["dosen_pengampu"]); ?></td>
            </tr>
        <?php
        }
        ?>

    </table>

    <p>
        Total Seluruh SKS:
        <?php echo $data_sks["total_sks"] ?? 0; ?> SKS
    </p>

</body>
</html>
