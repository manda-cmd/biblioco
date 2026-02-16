<?php
require   __DIR__.'/../partie/header.php'; 
//  require './../config/database.php';

  $connection = connecterDB();

  $livres_id = $_GET['id'];
 $sqli_livres = "SELECT * FROM livres WHERE id = '$livres_id'";

 if(!isset($_SESSION['email'])) {
    header('location:/ma_bibliothèque/pages/auth/connection.php');
}else{

   
 $query_livres = mysqli_query($connection, $sqli_livres);

    $livres = mysqli_fetch_assoc($query_livres);

}

?>
  
 

 
  <section id="books" class="py-5">
  <div class="container ">
    <h2 class="text-center mb-4 non">Détails du livre</h2>
    <div class="row">
     
        <?php foreach($query_livres as $livres): ?>

         <div class="d-flex gap-4">
           
          <div>
             <img src="<?php echo htmlspecialchars($livres['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($livres['titre']); ?>" style="height: 500px; object-fit; border-radius: 10px;">
          </div>

          <div class="col-md-4 mb-4 ">
            <div class="card h-100 shadow-sm">
              <div>
                <div class="card-body d-flex flex-column">
                <h5 class="card-title"><strong>Titre:<?php echo htmlspecialchars($livres['titre']); ?></h5>
                <p class="card-text text-muted"> <strong>Auteur: <?php echo htmlspecialchars($livres['auteur']); ?></p>
                <p class="card-text text-muted"><strong>Description:<?php echo htmlspecialchars($livres['description']); ?></p>
                 <p class="card-text"><strong>Maison d'édition:</strong> <?php echo $livres['maison_edition']; ?></p><br>
                 <p class="card-text"><strong>Nombre d'exemplaires:</strong> <?php echo $livres['nombre_exemplair']; ?></p><br>
                <div class="mt-auto">
                  <a href="./pages/show.php?id=<?php echo $livres['id']; ?>" class="btn btn-success bg-moi me-2">Lire</a>
  
                  <a href="/ma_bibliothèque/traitement/wishlist_traitement.php?id=<?php echo $livres['id']; ?>" class="btn  btn-outline-success"> <img src="/projet2/images/—Pngtree—favorite vector icon_3722529.png"  width="30"alt="">
                      Ajouter a ma liste </a>
                </div>
              </div>
              </div>
            </div>
          </div>



         </div>

          
        <?php endforeach; ?>
      
    </div>
  </div>
</section>



<!-- require __DIR__ . '/partie/header.php';  -->
<?php require  __DIR__ . '/../partie/footer.php'   ?>