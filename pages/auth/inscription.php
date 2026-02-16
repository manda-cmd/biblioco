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
<div class="container ">

    <form action="./../../traitement/traitementlecteurs.php" method="post" class="d-flex flex-column gap-3 w-50 my-4 non">
        <div class="">
            <input type="text"  name="nom" placeholder="Nom de l'utilisateur" class="form-control" required>
       </div>
        <div>
            <input type="text"  name="prenom" placeholder="Prénom" class="form-control" require>
        </div>
        <div>
            <input type="text"  name="email" placeholder="Email" class="form-control" require>
        </div>
       
        <button class="btn btn-success bg-moi col-3">S'inscrire</button>
    </form>
</div>


<?php require __DIR__.'/../../partie/footer.php'   ?>