<?php

 require __DIR__.'/../config/database.php';

  $connection = connecterDB();

  $titre = $_POST['titre'];
  $auteur = $_POST['auteur'];
  $description = $_POST['description'];
  $maison_edition = $_POST['maison_edition'];
  $nombre_exemplair = $_POST['nombre_exemplair'];
  $image = $_POST['image'];

  if(!isset($_SESSION['email'])) {
    header('location:/ma_bibliothèque/pages/auth/connection.php');
}else{

$sqli_livres = "INSERT INTO livres (titre, auteur, description, maison_edition, nombre_exemplair, image) 
  VALUES ('$titre', '$auteur', '$description', '$maison_edition', '$nombre_exemplair', '$image')";
  
  $query_livres = mysqli_query($connection, $sqli_livres);
}

   

// var_dump($livres);
if(!isset($_SESSION['email'])) {
    header('location:/ma_bibliothèque/pages/auth/connection.php');
}else{

   header('location:/ma_bibliothèque/index.php');
}

?>
