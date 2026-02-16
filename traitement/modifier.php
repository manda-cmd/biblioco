<?php

 require __DIR__.'/../config/database.php';

  $connection = connecterDB();

  if(isset($_SESSION['email'])) {

    if(isset($_POST['titre'], $_POST['auteur'], $_POST['description'], $_POST['maison_edition'], $_POST['nombre_exemplair'], $_POST['image'], $_POST['id'])) {
      $id = $_POST['id'];
      $titre = $_POST['titre'];
      $auteur = $_POST['auteur']; 
      $description = $_POST['description'];
      $maison_edition = $_POST['maison_edition'];
      $nombre_exemplair = $_POST['nombre_exemplair'];
      $image = $_POST['image'];

      $sqli_livres = "UPDATE livres SET titre = '$titre', auteur = '$auteur', description = '$description', maison_edition = '$maison_edition', nombre_exemplair = '$nombre_exemplair', image = '$image' WHERE id = '$id'";

      $query_livres = mysqli_query($connection, $sqli_livres);

      if($query_livres){
          header('location:/ma_bibliothèque/index.php');
          exit();
      } else {
          echo "erreur de modification";
      }
    }
  }
   
?>
   


   
