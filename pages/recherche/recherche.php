<?php
require __DIR__.'/../../partie/header.php'; 
//  require './../../config/database.php';

  $connection = connecterDB();

//   $livres_id = $_GET['id'];

    if(isset($_GET['search']) && ($_GET['search'] != "")) {
      $search = $_GET['search'];
        $sqli_livres = "SELECT * FROM livres WHERE titre LIKE '%$search%' OR auteur LIKE '%$search%'";
        $resultat = mysqli_query($connection, $sqli_livres);   
        $query_livres = mysqli_fetch_all($resultat, 1); 
    }

 ?>






 <style>
 .container{
  margin-top: 4rem;

    
}
</style> 
 
<section id="books" class="py-5">
  <div class="container ">
    <h2 class="text-center mb-4 non">resultat de recherce</h2>
    <div class="row">
     
        <?php foreach($query_livres as $livres): ?>
          <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm card h-100 shadow-sm ">
              <img src="<?php echo htmlspecialchars($livres['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($livres['titre']); ?>" style="height: 250px; object-fit: cover;">
              <div class="card-body d-flex flex-column">
                <h5 class="card-title"><strong>Titre:<?php echo htmlspecialchars($livres['titre']); ?></h5>
                <p class="card-text text-muted"> <strong>Auteur: <?php echo htmlspecialchars($livres['auteur']); ?></p>
                <p class="card-text text-muted"><strong>Description:<?php echo htmlspecialchars($livres['description']); ?></p>
                 <p class="card-text"><strong>Maison d'édition:</strong> <?php echo $livres['maison_edition']; ?></p><br>
        <p class="card-text"><strong>Nombre d'exemplaires:</strong> <?php echo $livres['nombre_exemplair']; ?></p><br>
                <div class="mt-auto">

                  <a href="/ma_bibliothèque/traitement/wishlist_traitement.php?id=<?php echo $livres['id']; ?>" class=" btn-outline-success"> 
                      Ajouter a ma liste </a>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      
    </div>
  </div>
</section>



<?php require __DIR__.'/../../partie/footer.php'   ?>