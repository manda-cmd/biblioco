<?php
 require __DIR__ . '/../config/database.php';

  $connection = connecterDB();

  $email = $_POST['email'];

  $sqli_lecteurs = "SELECT * FROM  lecteurs WHERE email = '$email'";
  
  $resultat = mysqli_query($connection, $sqli_lecteurs);

  $utilisateurs = mysqli_fetch_assoc($resultat);

  if($utilisateurs && $utilisateurs['email'] === $email) {
    $_SESSION['lecteur_id'] = $utilisateurs['id'];
    $_SESSION['email'] = $utilisateurs['email'];
    $_SESSION['prenom'] = $utilisateurs['prenom'];
    $_SESSION['nom'] = $utilisateurs['nom'];
    
     header('location:./../index.php');
  } 
  else{
        header('location:./../pages/auth/connection.php ');
    }

   