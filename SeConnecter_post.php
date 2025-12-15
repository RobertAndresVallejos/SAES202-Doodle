<?php
require_once("mod_scripts/header_session.php");
require_once("Connections/conProject.php");
?>
<?php
//Posted values
foreach(filter_input_array(INPUT_POST) as $k=>$v) { $$k=htmlentities($v); }//prend les valleurs des champs inputs
$password_hache = sha1($password);//le mdp est déjà crypté avec sha1 dans le formulaire connexion
if (($email=="") || ($password=="")) header("location:SeDeconnecter.php");
?>
<?php
// New Connection MariaDB
$db = new mysqli($hostname_conProject,$username_conProject,$password_conProject,$database_conProject);//connection à la base de donnée, MariaDB
$sql = "SELECT * FROM user WHERE email='".$email."'".";";//code sql pour interroger la table user
//echo "\n<br>"."sql=".$sql;
$res = $db->query($sql);//executer le sql
$row = $res->fetch_assoc();//rècuperent des inforamations de la 1ere ligne + stock dans un tableau
//echo "\n<br>".$row["password"];
//echo "\n<br>".$password_hache;
/* Donne le nombre de résultat */
$nbrows = $res->num_rows;
if ($nbrows == 1) {//il faut que le nbr de ligne = 1 pour vérifier un compte utilisateur
    if ($row["password"] == $password_hache){
        $_SESSION["blOk"] = TRUE;
        $_SESSION["id"] = $row["id"];
        $_SESSION["cle"] = sha1($_SESSION["id"]).sha1(date('m/d/Y h:i:s a', time()));
        $_SESSION["PrenomNom"] = $row["firstname"]." ".strtoupper($row["name"]);
        $_SESSION["firstname"] = $row["firstname"];
        $_SESSION["name"] = $row["name"];
        $_SESSION["email"] = $row["email"];
        $_SESSION["login"] = $row["login"];
        //echo "\n<br>"."location0:Compte.php";
        header("location:Compte.php");
    } else {
        //echo "\n<br>"."location1:SeDeconnecter.php";
        header("location:SeDeconnecter.php");
    }
} else {
    //echo "\n<br>"."location2:SeDeconnecter.php";
    header("location:SeDeconnecter.php");
}
?>