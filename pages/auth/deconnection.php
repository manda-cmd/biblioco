<?php 


require __DIR__.'/../../partie/header.php'; 
//  require './../../config/database.php';


 session_destroy();
header('location:/ma_bibliothèque/index.php'); 
exit();
?>