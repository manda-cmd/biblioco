<?php       
require __DIR__.'/../partie/header.php'; 
//  require './../config/database.php';

  $connection = connecterDB();
$email = $_SESSION['email'];
//  var_dump($_SESSION);
  $lecteur_id = $_SESSION['lecteur_id'];
  // $livres_id = $_GET['id'];


  
 
 $sql_liste="SELECT * FROM livres INNER JOIN liste_lecture ON livres.id = liste_lecture.id_livre WHERE liste_lecture.id_lecteur = '$lecteur_id'";

 $sql_result = mysqli_query($connection, $sql_liste);
 $liste_livres = mysqli_fetch_all($sql_result, MYSQLI_ASSOC);






?>


 <style>
 .container{
margin-top: 3rem;
 }


h3{
  margin-top: 1%;
}

</style> 




 

  <section id="books" class="py-5">
  <div class="container">
    <h2 class="text-center mb-4">Ma liste de lecture</h2>
    <div class="row">
     
        <?php foreach($liste_livres as $livres): ?>
          <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
              <img src="<?php echo htmlspecialchars($livres['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($livres['titre']); ?>" style="height: 250px; object-fit: cover;">
              <div class="card-body d-flex flex-column">
                <h5 class="card-title"><?php echo htmlspecialchars($livres['titre']); ?></h5>
                <p class="card-text text-muted">Par <?php echo htmlspecialchars($livres['auteur']); ?></p>
                <p class="card-text text-muted">Par <?php echo htmlspecialchars($livres['description']); ?></p>
                <p class="card-text"><strong>Date d'emprunt:</strong> <?php echo $livres['date_emprun']; ?></p><br>
                  <p class="card-text"><strong>Date de retour:</strong> <?php echo $livres['date_retour']; ?></p><br>
                <div class="mt-auto">
                  <a href="/ma_bibliothèque/pages/show.php?id=<?php echo $livres['id']; ?>" class="btn btn-success me-2">Détails</a>
                  <a href="/ma_bibliothèque/pages/modifier_livres.php?id=<?php echo $livres['id']; ?>" class="btn btn-outline-info">Modifier</a>
                  <a href="/ma_bibliothèque/pages/supprimer_livre.php?id=<?php echo $livres['id']; ?>" class="btn btn-outline-danger">Supprimer</a>
                  <div class="">
                  
                  </div>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      
    </div>
  </div>
</section>
<?php require __DIR__.'/../partie/footer.php'   ?>