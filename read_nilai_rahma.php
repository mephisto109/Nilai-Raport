<?php
include 'koneksi_rahma.php';
$dataRahma = mysqli_query($koneksiRahma,
    "SELECT tbl_nilai_rahma.id_nilai, 
                tbl_siswa_rahma.nis, 
                tbl_siswa_rahma.nama,
                tbl_siswa_rahma.id_kelas,
                tbl_nilai_rahma.id_mapel, 
                tbl_mapel_rahma.nama_mapel, 
                tbl_nilai_rahma.nilai_tugas, 
                tbl_nilai_rahma.nilai_uts, 
                tbl_nilai_rahma.nilai_uas,
                tbl_nilai_rahma.deskripsi, 
                tbl_nilai_rahma.semester,
                tbl_nilai_rahma.tahun_ajaran
            FROM 
                tbl_nilai_rahma 
            INNER JOIN 
                tbl_siswa_rahma 
            ON 
                tbl_nilai_rahma.nis = tbl_siswa_rahma.nis 
            INNER JOIN 
                tbl_mapel_rahma 
            ON 
                tbl_nilai_rahma.id_mapel = tbl_mapel_rahma.id_mapel
            ORDER BY 
                nis, semester, tahun_ajaran;

        "
);


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css_tampilan_rahma.css">
    <title>Data Nilai</title>
</head>

<body>
    <center>
        <h2>Data Nilai</h2>
        <table>
            <tr>
                    <th>Nama</th>
                    <th>Nis</th>
                    <th>Semester</th>
                    <th>Tahun Ajaran</th>
                    <th>mata pelajaran</th>
                    <th>nilai akhir</th>
                    <th>deskripsi</th>
                    <th> aksi </th>
                </tr>

            <?php
            while ($dRahma = mysqli_fetch_assoc($dataRahma)) {
                $ratarataRahma = number_format(($dRahma['nilai_tugas'] + $dRahma['nilai_uts'] + $dRahma['nilai_uas']) / 3, 2);
                ?>

                <tr>
                    <td><?php echo $dRahma["nama"]; ?></td>
                    <td><?php echo $dRahma["nis"]; ?></td>
                    <td><?php echo $dRahma["semester"]; ?></td>
                    <td><?php echo $dRahma["tahun_ajaran"]; ?></td>
                    <td><?php echo $dRahma["nama_mapel"]; ?></td>
                    <td style="color: red;"><?php echo $ratarataRahma ?></td>
                    <td><?php echo $dRahma["deskripsi"]; ?></td>
                    <td><a class="buttonKecil" href="edit_nilai_rahma.php?id_nilai=<?php echo $dRahma['id_nilai']; ?>">Edit</a>
                    <a class="buttonKecilH" href="delete_nilai_rahma.php?id_nilai=<?php echo $dRahma['id_nilai']; ?>" onclick="return confirm('Yakin mau dihapus?')">Hapus</a>
            <!--<a style="padding: 7px;
                    background-color:rgb(130, 209, 255);
                    color: white;
                    border: none;
                    border-radius: 5px;
                    cursor: pointer;
                    text-decoration: none;" 
                    href="fpdf/print_nilai_rahma.php?nis=<?php// echo $dRahma['nis']; ?>">Print</a><br></td>
                </tr>-->
                <?php
            }

            ?>

        </table>
        <a href="create_nilai_rahma.php"><input type=submit value="+ Tambah Data"></a><br>
        <a href="read_nilai_persiswa_rahma.php"><input type=submit value="data siswa"></a>
    </center>
</body>

</html>