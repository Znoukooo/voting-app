<?php include('../config/db.php'); ?>
<!DOCTYPE html>
<html>
<head>
    <title>E-Voting Ketua Kelas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h2 class="text-center mb-4">Pemilihan Ketua Kelas</h2>
        <div class="row">
            <?php
            $query = mysqli_query($conn, "SELECT * FROM kandidat");
            while($data = mysqli_fetch_array($query)):
            ?>
            <div class="col-md-4">
                <div class="card mb-4 shadow-sm">
                    <div class="card-body text-center">
                        <h5><?php echo $data['nama']; ?></h5>
                        <form action="../vote.php" method="POST">
                            <input type="hidden" name="id_kandidat" value="<?php echo $data['id']; ?>">
                            <button type="submit" class="btn btn-primary">Pilih Sekarang</button>
                        </form>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <div class="text-center mt-3">
            <a href="../result.php">Lihat Hasil Sementara</a>
        </div>
    </div>
</body>
</html>