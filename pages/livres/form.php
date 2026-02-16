<?php

 require __DIR__.'/../../partie/header.php'; 
//  require './../../config/database.php';

  $connection = connecterDB();


?>
  <style>



  .container{
    
 margin-top: 8rem;
  }

 </style> 
<div class="container">
<form action="./../../traitement/insertion.php" method="post" accept-charset="UTF-8"  enctype="multipart/form-data" class="  d-flex flex-column gap-3 w-50 my-4">
    <div>
        <input type="text"  name="titre" placeholder="Titre du livre" class="form-control">
   </div>
    <div>
        <input type="text"  name="auteur" placeholder="Auteur du livre" class="form-control">
    </div>
    <div>
        <input type="text"  name="description" placeholder="Description du livre" class="form-control">
    </div>
    <div>
        <input type="text"  name="maison_edition" placeholder="Maison d'édition du livre" class="form-control">
    </div>
    <div>
        <input type="number"  name="nombre_exemplair" placeholder="Nombre d'exemplaires disponibles" class="form-control">
    </div>
    <div>
        <input type="text"  name="image" placeholder="URL de l'image" class="form-control">
    </div>
    
    <button class="btn btn-success bg-moi col-3">Créer un livre</button>
</form>



</div>



<?php require __DIR__.'/../../partie/footer.php'   ?>
