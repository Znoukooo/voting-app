<?php include('../config/db.php'); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Voting Ketua Kelas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2 class="text-center">Pilih Ketua Kelas</h2>
    <div class="row mt-4">
        <?php
        $res = mysqli_query($conn, "SELECT * FROM kandidat");
        while($row = mysqli_fetch_assoc($res)): ?>
        <div class="col-md-4">
            <div class="card p-3 text-center">
                <h4><?php echo $row['nama']; ?></h4>
                <p>Suara: <?php echo $row['jumlah_suara']; ?></p>
                <a href="vote.php?id=<?php echo $row['id']; ?>" class="btn btn-primary">Pilih</a>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</body>
</html>