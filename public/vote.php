<?php
include('../config/db.php');
$id = $_GET['id'];
mysqli_query($conn, "UPDATE kandidat SET jumlah_suara = jumlah_suara + 1 WHERE id = $id");
header("Location: index.php");
?>