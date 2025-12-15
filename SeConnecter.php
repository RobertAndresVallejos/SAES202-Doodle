<?php
require_once("mod_scripts/header_session.php");
require_once("Connections/conProject.php");
?>
<!DOCTYPE html>
<html lang="fr">
    <head><script src="../assets/js/color-modes.js"></script>
        <title>PageSeConnecter - planifier des rendez-vous entre plusieurs participants</title>
        <meta charset="UTF-8" />
        <meta name="description" content="Description de la page" />
        <link rel="canonical" href="https://getbootstrap.com/docs/5.3/examples/cheatsheet/">
        <!-- Custom styles for this template -->
        <link rel="stylesheet" href="css/bootstrap.min.css">
        <link rel="stylesheet" href="css/cheatsheet.css">
    </head>

    <body>
        <section>

        </section> <article class="my-3" id="overview">
            <div class="bd-heading sticky-xl-top align-self-start mt-5 mb-3 mt-xl-0 mb-xl-2">
                <h3>Connexion</h3>
            </div>
            <div>
                <div class="bd-example-snippet bd-code-snippet"><div class="bd-example m-0 border-0">
                        <form action="SeConnecter_post.php" method="post">
                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">E-mail</label>
                                <input type="email" name="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputPassword1" class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" id="exampleInputPassword1">
                            </div>
                            <button type="submit" href="Site.php" class="btn btn-primary">Se connecter</button>
                        </form>
                    </div>
                </div>
    </body>
</html>