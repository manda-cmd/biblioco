<?php

require __DIR__.'/../partie/header.php';
// require './../config/database.php';

$connection = connecterDB();

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM livres WHERE id = '$id'";
    $result = mysqli_query($connection, $sql);
    if($result) {
        header('location:/ma_bibliothèque/pages/wishlist.php');
    } else {
        echo "Erreur lors de la suppression";
    }
} else {
    echo "ID non fourni";
}

require __DIR__.'/../partie/footer.php';
?>