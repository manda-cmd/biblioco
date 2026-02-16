<?php       
// require './../partie/header.php'; 
 require __DIR__.'/../config/database.php';

  $connection = connecterDB();

//   var_dump($_SESSION);
  $email = $_SESSION['email'];
  $lecteur_id = $_SESSION['lecteur_id'];
  $livres_id = $_GET['id'];

  $date_emprun = date('Y-m-d');
  $date_retour = date('Y-m-d', strtotime('+7 days'));


 if(!isset($_SESSION['email'])) {
   header('location:./../pages/auth/connection.php');
  }else{
  
 $sqli_livres = "INSERT INTO liste_lecture (id_livre, id_lecteur, date_emprun, date_retour) VALUES ('$livres_id', '$lecteur_id', '$date_emprun','$date_retour')";
  
 $query_livres = mysqli_query($connection, $sqli_livres);
   
}

 if(!isset($_SESSION['email'])) {
   header('location:./../pages/auth/connection.php');
  }else{
  header('location:/ma_bibliothèque/pages/whislist.php');    
}
  
?>
