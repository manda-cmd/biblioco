<?php

 require __DIR__.'/../partie/header.php'; 
//  require './../../config/database.php';

  $connection = connecterDB();

  if(isset($_GET['id'])) {
      $id = $_GET['id'];
      $sql = "SELECT * FROM livres WHERE id = '$id'";
      $result = mysqli_query($connection, $sql);
      $livre = mysqli_fetch_assoc($result);
  }

//   echo '<pre>';
//   var_dump($_POST);
//   echo '</pre>';

?>
  <style>



  .container{
    
 margin-top: 8rem;
  }

 </style> 
<div class="container">
<form action="/ma_bibliothèque/traitement/modifier.php" method="post" accept-charset="UTF-8"  enctype="multipart/form-data" class="  d-flex flex-column gap-3 w-50 my-4">
    <div>
        <input type="hidden"  name="id" value="<?php echo $livre['id']; ?>" class="form-control">
   </div>
    <div>
        <input type="text"  name="titre" value="<?php echo $livre['titre']; ?>" class="form-control">
   </div>
    <div>
        <input type="text"  name="auteur" value="<?php echo $livre['auteur']; ?>" class="form-control">
    </div>
    <div>
        <input type="text"  name="description" value="<?php echo $livre['description']; ?>" class="form-control">
    </div>
    <div>
        <input type="text"  name="maison_edition" value="<?php echo $livre['maison_edition']; ?>"  class="form-control">
    </div>
    <div>
        <input type="number"  name="nombre_exemplair" value="<?php echo $livre['nombre_exemplair']; ?>"  class="form-control">
    </div>
    <div>
        <input type="text"  name="image" value="<?php echo $livre['image']; ?>" class="form-control">
    </div>
    
    <button class="btn btn-success bg-moi col-3">Modifier le livre</button>
</form>



</div>



<?php require __DIR__.'/../partie/footer.php'   ?>
