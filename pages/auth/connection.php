<?php
require __DIR__ . '/../../partie/header.php'; 
//  require './../../config/database.php';

  $connection = connecterDB();

 ?>

 <style>




 .container{
    
 margin-top: 8rem;

 }
form{
    margin-left: 15rem;
    
}

</style> 

<div class="container">
<form action="./../../traitement/connect.php" method="post" class="d-flex flex-column gap-3 w-50 my-4">
   
    <div>
        <input type="text"  name="email" placeholder="Email" class="form-control">
    </div>
   
    <button class="btn btn-success bg-moi col-3"> Connexion</button>
       <p>  Vous n'avez pas de compte ?<a href="inscription.php">S'inscrire</a></p>
</form>
</div>
    

<?php require __DIR__ . '/../../partie/footer.php'   ?>