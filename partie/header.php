<?php 

// require './../../partie/header.php'; 
 require __DIR__.'/../config/database.php';
// session_start(); 
// var_dump($_SESSION)?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Bibliothèque</title>
	<link rel="stylesheet" href="/ma_bibliothèque/bootstrap/css/bootstrap.css">
	
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
	<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
   <link rel="stylesheet" href="/ma_bibliothèque/asset/css/style.css?v=1.8">
</head>
<body>
	

	<div class="moi">
        <nav class="navbar navbar-expand-lg navbar-light bg-light fixed-top shadow-sm">
        <div class="container-fluid">
          <a class="navbar-brand d-flex align-items-center" href="../index.html">
            <img src="/ma_bibliothèque/images/logo.svg" alt="Biblioco Logo" width="40" height="40" class="me-2">
            <span class="fw-bold text-red">Biblioco</span>
          </a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
              <li class="nav-item"><a class="nav-link active" aria-current="page" href="/ma_bibliothèque/index.php"><i class="fas fa-home"></i> Accueil</a></li>
              <li class="nav-item"><a class="nav-link" href="/ma_bibliothèque/pages/livres/form.php"><i class="fas fa-plus"></i> Ajouter un livre</a></li>
              <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                  <i class="fas fa-book"></i> Catégories
                </a>
                <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                  <li><a class="dropdown-item" href="#">Romans</a></li>
                  <li><a class="dropdown-item" href="#">Développement personnel</a></li>
                  <li><a class="dropdown-item" href="#">Jeunesse</a></li>
                  <li><a class="dropdown-item" href="#">Science & Histoire</a></li>
                </ul>
              </li>
            </ul>
            <ul class="navbar-nav">
			  <?php if(!isset($_SESSION['email'])): ?>
              <li class="nav-item"><a class="nav-link" href="/ma_bibliothèque/pages/auth/connection.php"><i class="fas fa-sign-in-alt"></i> Se connecter</a></li>
              <li class="nav-item"><a class="nav-link btn btn-primary text-white ms-2" href="/ma_bibliothèque/pages/auth/inscription.php"><i class="fas fa-user-plus"></i> S'inscrire</a></li>
			  <?php else: ?>
              <li class="nav-item"><a class="nav-link" href="/ma_bibliothèque/pages/whislist.php"><i class="fas fa-heart"></i> Ma liste</a></li>
              <li class="nav-item"><a class="nav-link" href="/ma_bibliothèque/pages/auth/deconnection.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a></li>
			  <?php endif; ?>
            </ul>
          </div>
        </div>
      </nav>
	</div>

