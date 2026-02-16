<?php
 require __DIR__ . '/partie/header.php'; 
//  require './config/database.php';

  $connection = connecterDB();
  $sqli_livres = "SELECT * FROM livres";

  $query_livres = mysqli_query($connection, $sqli_livres);

  $livres=mysqli_fetch_assoc($query_livres);

// var_dump($livres);

// if (!isset($_SESSION['email'])) {
//     header('location:./pages/auth/connection.php');
// }

?>


<h3 class="fw-bold text-red non marquee" style ="text-color: white;">
  
<?php 
if(isset($_SESSION['prenom']))
    echo "<span> Heureux de te revoir " . $_SESSION['prenom'] . "</span>"; ?>  
    
</h3>
<div class="d-flex gap-2 my-4">

    <form action="./pages/recherche/recherche.php"  accept-charset="UTF-8" method="get" class="d-flex gap-2 w-100">
 <input type="search" name="search" id="search" placeholder=" Rechercher un livre par titre ou auteur" class="form-control">
    <button class="btn btn-success col-3 gap-2"> <img src="/projet2/images/search-alt-2-svgrepo-com.png"  width="30" alt=""> rechercher</button>
    </form>
   
</div>
<div class="meslivres">
  <section class="hero-section text-center py-5" style="background: linear-gradient(135deg, #f3e9f2, #fffaf6); min-height: 60vh; display: flex; align-items: center;">
  <div class="container d-flex flex-column flex-md-row justify-content-center align-items-center gap-4">
    <div class=""  style="border-radius: 10px;"> 
      
    <h1 id="typewriter" class="display-4 fw-bold text-red mb-3"></h1>
    <p class="lead mb-4">Découvrez des milliers de livres, créez votre liste de lecture et plongez dans des histoires inoubliables.</p>
    <div class="d-flex justify-content-center gap-3">
      <a href="./pages/auth/inscription.php" class="btn btn-success btn-lg"><i class="fas fa-user-plus me-2"></i>S'inscrire</a>
      <a href="#books" class="btn btn-outline-success btn-lg"><i class="fas fa-book me-2"></i>Explorer</a>
    </div>
    </div>
    <div>
      <img src="images/Girl Reading a Book on Bean Bag - Unlimited Download_ cleanpng (1).com_.png" width="500" alt="">
    </div>
  </div>
</section>

<div class="guide-section py-5 bg-light">
  <div class="container">
    <h3 class="text-center mb-4">Guide d'utilisation</h3>
    <div class="row">
      <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm hover-card bg-info text-white">
          <div class="card-body text-center">
            <h5 class="card-title">Ajouter un livre</h5>
            <p class="card-text">Contribuez à enrichir notre bibliothèque en ajoutant vos livres préférés.</p>
            <a href="./pages/livres/form.php" class="btn btn-light">Ajouter</a>
          </div>
        </div>
      </div>
      <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm hover-card bg-info text-white">
          <div class="card-body text-center">
            <h5 class="card-title">S'inscrire</h5>
            <p class="card-text">Créez votre compte pour accéder à toutes les fonctionnalités.</p>
            <a href="./pages/auth/inscription.php" class="btn btn-light">S'inscrire</a>
          </div>
        </div>
      </div>
      <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm hover-card bg-info text-white">
          <div class="card-body text-center">
            <h5 class="card-title">Se connecter</h5>
            <p class="card-text">Connectez-vous pour gérer votre liste de lecture.</p>
            <a href="./pages/auth/connection.php" class="btn btn-light">Se connecter</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
  </div>







  
<section id="books" class="py-5">
  <div class="container">
    <h2 class="text-center mb-4">Nos livres</h2>
    <div class="row">
     
        <?php foreach($query_livres as $livres): ?>
          <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm animate-on-scroll">
              <img src="<?php echo htmlspecialchars($livres['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($livres['titre']); ?>" style="height: 250px; object-fit: cover;">
              <div class="card-body d-flex flex-column">
                <h5 class="card-title"><?php echo htmlspecialchars($livres['titre']); ?></h5>
                <p class="card-text text-muted">Par <?php echo htmlspecialchars($livres['auteur']); ?></p>
                <div class="mt-auto">
                  <a href="./pages/show.php?id=<?php echo $livres['id']; ?>" class="btn btn-success me-2">Détails</a>
                  <a href="/ma_bibliothèque/traitement/wishlist_traitement.php?id=<?php echo $livres['id']; ?>" class="btn btn-outline-success">Ajouter à la liste</a>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      
    </div>
  </div>
</section>


<?php require __DIR__ . '/partie/footer.php'; ?>

