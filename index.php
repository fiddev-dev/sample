<?php
$koneksi = mysqli_connect("localhost", "root", "", "sample");
$id = "";
$batal = "";

if (isset($_GET['op'])) {
    $op = $_GET['op'];
} else {
    $op = "";
}

if ($op === "delete") {
    $id = $_GET['id'];
    $sql5 = "DELETE FROM data WHERE id='$id'";
    $q5 = mysqli_query($koneksi, $sql5);
}

if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $no = $_POST['no'];
    $date = $_POST['date'];
    $folder = "images/";
    $foto = $_FILES["foto"]["name"];
    $trmp_name = $_FILES["foto"]["tmp_name"];
    move_uploaded_file($trmp_name, $folder . $foto);

    if ($op === "edit") {
        $id = $_GET['id'];
        $sql4 = "UPDATE data SET nama='$nama',no='$no',date='$date',foto='$foto' WHERE id='$id'";
        $q4 = mysqli_query($koneksi, $sql4);
        if ($q4) {
            echo "data berhasil di edit";
        }
    } else {
        $sql = "INSERT INTO data VALUES ('$id','$nama','$no','$date','$foto')";
        $q1 = mysqli_query($koneksi, $sql);
        if ($q1) {
            echo "data terkirim";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        form {
            display: grid;
        }

        .btn {
            width: 100px;
            background-color: forestgreen;
            border-radius: 30px;
            text-align: center;
            color: white;
            border: 1px black solid;
            text-decoration: none;

        }
    </style>
</head>

<body>
    <form action="" method="post" enctype="multipart/form-data">
        <?php
        if ($op === "edit") {
            $id = $_GET['id'];
            $sql3 = "SELECT * FROM data WHERE id='$id'";
            $q3 = mysqli_query($koneksi, $sql3);
            $r1 = mysqli_fetch_array($q3);
            $id = $r1['id'];
            $nama = $r1['nama'];
            $no = $r1['no'];
            $date = $r1['date'];
            $foto = $r1['foto'];
        }
        ?>
        <label for="nama">nama</label>
        <input type="nama" name="nama" value="<?php echo @$nama; ?>">
        <label for="no">no</label>
        <input type="number" name="no" value="<?php echo @$no; ?>">
        <label for="date">date</label>
        <input type="date" name="date" value="<?php echo @$date; ?>">
        <label for="foto">foto</label>
        <input type="file" name="foto" value=" <?php echo @$foto; ?> ">
        <button type=" submit" name="submit" class="btn">submit</button>
        <?php echo $batal ?>
    </form>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>no</th>
                <th>nama</th>
                <th>date</th>
                <th>foto</th>
                <th>setting</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql2 = "SELECT * FROM data ORDER BY id DESC";
            $q2 = mysqli_query($koneksi, $sql2);
            $urut = 1;
            while ($r1 = mysqli_fetch_array($q2)) {
                $id = $r1['id'];
                $nama = $r1['nama'];
                $no = $r1['no'];
                $date = $r1['date'];
                $foto = $r1['foto'];


            ?>
                <tr>
                    <td><?php echo $urut++ ?></td>
                    <td><?php echo $no ?></td>
                    <td><?php echo $nama ?></td>
                    <td><?php echo $date ?></td>
                    <td><img src="images/<?php echo $foto ?>" alt="" width="100px"></td>
                    <td><a href="index.php?op=edit&id=<?php echo $id; ?>"><button class="btn">edit</button></a>
                        <a href="index.php?op=delete&id=<?php echo $id; ?>" onclick="return confirm('yakin ingin hapus')"><button class="btn">hapus</button></a>
                    </td>


                </tr>
            <?php } ?>
        </tbody>
    </table>
</body>

</html>