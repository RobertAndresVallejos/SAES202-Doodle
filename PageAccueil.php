<?php
require_once("mod_scripts/header_session.php");
require_once("Connections/conProject.php");
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <title>PageAccueil - planifier des rendez-vous entre plusieurs participants</title>
        <meta charset="UTF-8">
        <!-- Bootstrap CSS -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
        <link rel="stylesheet" href="css/header.css">
    </head>

    <body>
        <div class="container">
            <header class="d-flex flex-wrap justify-content-center py-3 mb-4 border-bottom">
                <h2>Accueil &nbsp; &nbsp;</h2>
                <ul class="nav nav-pills">
                    <li class="nav-item"><a href="Inscription.php" class="nav-link active" aria-current="page">S'inscrire</a></li>
                    <li class="nav-item"><a href="SeConnecter.php" class="nav-link">Se connecter</a></li>
                </ul>
            </header>
        </div>
    </body>
</html>