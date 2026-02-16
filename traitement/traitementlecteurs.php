<?php
 require __DIR__.'/../config/database.php';

  $connection = connecterDB();

  $nom = $_POST['nom'];
  $prenom = $_POST['prenom'];
  $email = $_POST['email'];

  $sqli_lecteurs = "INSERT INTO lecteurs (nom, prenom, email) 
  VALUES ('$nom', '$prenom', '$email')";
  
  $query_lecteurs = mysqli_query($connection, $sqli_lecteurs);

  $lecteur_id = mysqli_insert_id($connection);
    $_SESSION['lecteur_id'] = $lecteur_id;
    $_SESSION['email'] = $email;
    $_SESSION['prenom'] = $prenom;
    $_SESSION['nom'] = $nom;

    header('location:/ma_bibliothèque/index.php');
?>