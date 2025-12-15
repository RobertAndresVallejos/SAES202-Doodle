<?php
require_once("mod_scripts/header_session.php");
require_once("Connections/conProject.php");
?>
<?php
// Code PHP pour afficher la valeur de cle
$cle = $_GET['cle'];
//if ($cle != "") $_SESSION["cle"] = $cle;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <title>PageCompte - planifier des rendez-vous entre plusieurs participants</title>
    <meta charset="UTF-8">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
    <link rel="stylesheet" href="css/header.css">

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/2.2.4/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.7/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

</head>

<body>
    <div class="container">
        <header class="d-flex flex-wrap justify-content-center py-3 mb-4 border-bottom">
            <h2>Compte &nbsp; &nbsp; </h2>
            <ul class="nav nav-pills">
                <li class="nav-item"><a href="SeDeconnecter.php" class="nav-link active" aria-current="page">Se déconnecter</a></li>
            </ul>
        </header>
    </div>

<?php if ($cle != "") { ?>
    <?php
    // New Connection MariaDB
    $db = new mysqli($hostname_conProject,$username_conProject,$password_conProject,$database_conProject);//connection à la base de donnée, MariaDB
    $sql = "SELECT * FROM poll WHERE id='".$cle."'".";";//code sql pour interroger la table sondages
    //echo "\n<br>"."sql=".$sql;
    $res = $db->query($sql);//executer le sql
    $row = $res->fetch_assoc();//rècuperent des inforamations de la 1ere ligne + stock dans un tableau
    /* Donne le nombre de résultat */
    $nbrows = $res->num_rows;
    if ($nbrows == 1) {//il faut que le nbr de ligne = 1 pour vérifier un sondage
        $_SESSION["title"] = $row["title"];
        $_SESSION["location"] = $row["location"];
        $_SESSION["description"] = $row["description"];
        $_SESSION["owner"] = $row["owner"];
    }
    ?>        
    <div class="container" width="100%">
        <section>
            <div class="bd-heading align-self-start mt-5 mb-3 mt-xl-0 mb-xl-2">
                    <h3>Sondage <?php echo "de ".$_SESSION["PrenomNom"]; ?></h3>
            </div>
            <div class="bd-example-snippet bd-code-snippet"><div class="bd-example m-0 border-0">
                    <p>Les informations du sondage :</p>
                    <?php
                        echo 'Titre : ' .$_SESSION["title"].'<br>';
                        echo 'Location : ' .$_SESSION["location"].'<br>';
                        echo 'Description : ' .$_SESSION["description"].'<br>';
                        echo 'Owner : ' .$_SESSION["owner"].'<br>';
                        echo 'Lien de création des options : <a href="Compte.php?cle='.$cle.'">cliquez ici</a><br>';
                    ?>
            </div></div>
        </section>
    </div>
    <?php
    // New Connection MariaDB
    $db = new mysqli($hostname_conProject,$username_conProject,$password_conProject,$database_conProject);//connection à la base de donnée, MariaDB
    $sql = "SELECT * FROM option WHERE poll='".$cle."'"." ORDER BY start;";//code sql pour interroger la table option de sondage
    //echo "\n<br>"."sql=".$sql;
    $res = $db->query($sql);//executer le sql
    $row = $res->fetch_assoc();//rècuperent des inforamations de la 1ere ligne + stock dans un tableau
    /* Donne le nombre de résultat */
    $nbrows = $res->num_rows;
    ?> 
    <?php if ($nbrows >= 0) {//s'il le nbr de ligne >= 0 afficher chaque option de sondage  ?>
        <?php for ($numOption=1 ; $numOption<=$nbrows ; $numOption++) { ?>
        <div class="container" width="100%">
            <section>
                <div class="bd-heading align-self-start mt-5 mb-3 mt-xl-0 mb-xl-2">
                        <h3>Option <?php echo $numOption; ?></h3>
                </div>
                <div class="bd-example-snippet bd-code-snippet"><div class="bd-example m-0 border-0">
                        <?php
                            echo 'Start : ' .$row["start"].'<br>';
                            echo 'End : ' .$row["end"].'<br>';
                        ?>
                </div></div>
            </section>
        </div>
        <?php
            $row = $res->fetch_assoc();
            }
        ?>
    <?php } ?>

<?php } else { ?>
    <div class="container" width="100%">
        <section>
            <div class="bd-heading align-self-start mt-5 mb-3 mt-xl-0 mb-xl-2">
                    <h3>Sondage</h3>
            </div>
            <div class="bd-example-snippet bd-code-snippet"><div class="bd-example m-0 border-0">
                    <form action="Sondage_post.php" method="post" />
                        <div class="mb-3">
                            <label for="exampleInputTitle1" class="form-label">Titre</label>
                            <input type="title" name="title" class="form-control" id="exampleInputTitle1">
                        </div>
                        <div class="mb-3">
                            <label for="exampleInputLocation1" class="form-label">Lieu</label>
                            <input type="location" name="location" class="form-control" id="exampleInputLocation1">
                        </div>
                        <div class="mb-3">
                            <label for="exampleInputDescription1" class="form-label">Description</label>
                            <input type="description" name="description" class="form-control" id="exampleInputDescription1">
                        </div>
                        <div class="mb-3">
                            <input type="hidden" name="owner" class="form-control" id="exampleId1" value="<?php echo $_SESSION["id"]; ?>">
                            <input type="hidden" name="id" class="form-control" id="exampleId1" value="<?php echo sha1(date('m/d/Y h:i:s a', time())); ?>">
                        </div>
                        <button type="submit" class="btn btn-primary">Créer Sondage</button>
                    </form>
            </div></div>
        </section>
    </div>
<?php }; ?>

<?php
$nbOptions = 1;
$numOption = 0;
?>
<?php for ($numOption=1 ; $numOption<=$nbOptions ; $numOption++) { ?>
    <div class="container" width="100%">
        <section>
            <div class="bd-heading align-self-start mt-5 mb-3 mt-xl-0 mb-xl-2">
                    <h3>Ajouter option</h3>
            </div>
            <div class="bd-example-snippet bd-code-snippet"><div class="bd-example m-0 border-0">
                    <form action="Options_post.php" method="post" />
                        <div class="mb-3 w-50">
                            <label for="startD" class="form-label">Start date</label>
                            <input type="date" name="startD" class="form-control" id="startD">
                            <label for="startT" class="form-label">Start time</label>
                            <input type="time" name="startT" class="form-control" id="startT">
                        </div>
                        <div class="mb-3 w-50">
                            <label for="endD" class="form-label">End date</label>
                            <input type="date" name="endD" class="form-control" id="endD">
                            <label for="endT" class="form-label">End time</label>
                            <input type="time" name="endT" class="form-control" id="endT">
                        </div>
                        <div class="mb-3 w-50">
                            <input type="hidden" name="poll" class="form-control" id="poll" value="<?php echo $cle; ?>">
                        </div>
                        <button type="submit" class="btn btn-primary">Ajouter Option</button>
                    </form>
            </div></div>
        </section>
    </div>

<?php }; ?>

</body>
</html>