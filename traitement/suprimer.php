<?php       

 require __DIR__.'/../config/database.php';

  $connection = connecterDB();

  // var_dump($_SESSION);
  $email = $_SESSION['email'];
  $lecteur_id = $_POST['lecteur_id'];
  $livres_id = $_POST['livre_id'];

  $date_emprun = date('Y-m-d');
  $date_retour = date('Y-m-d', strtotime('+7 days'));



 $sql_liste="DELETE  FROM liste_lecture  WHERE id_livre = '$livres_id' AND id_lecteur = '$lecteur_id'";

 $sql_result = mysqli_query($connection, $sql_liste);



 header('location:/ma_bibliothèque/pages/wishlist.php');    
  
?>