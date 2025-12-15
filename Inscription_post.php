<?php
require_once("mod_scripts/header_session.php");
require_once("Connections/conProject.php");
?>
<?php
//Posted values
foreach(filter_input_array(INPUT_POST) as $k=>$v) { $$k=htmlentities($v); }//prend les valleurs des champs inputs
$password_hache = sha1($password);//crypte le mdp avec sha1
if (($login=="") || ($email=="") || ($password=="") || ($name=="") || ($firstname=="")) header("location:SeDeconnecter.php");
?>
<?php
// New Connection MariaDB
$db = new mysqli($hostname_conProject,$username_conProject,$password_conProject,$database_conProject);//connection à la base de donnée, MariaDB
$sql = "SELECT * FROM user WHERE email='".$email."'"." OR login='".$login."'".";" ;//code sql pour interroger la table user, si email et login existe deja
//echo "\n<br>"."sql=".$sql;
$res = $db->query($sql);//executer le sql
$row = $res->fetch_assoc();//rècuperent des inforamations de la 1ere ligne + stock dans un tableau
/* Donne le nombre de résultat */
$nbrows = $res->num_rows;//donne le numero de ligne res
//echo "\n<br>"."nbrows=".$nbrows;
if ($nbrows == 0) {//il faut que le nbr de ligne = 0 pour ajouter un nouvel utilisateur
    $sql = "INSERT INTO `user` (`login`, `name`, `firstname`, `email`, `password`)";
    $sql = $sql." VALUES (";
    $sql = $sql."'".$login."',";
    $sql = $sql."'".$name."',";
    $sql = $sql."'".$firstname."',";
    $sql = $sql."'".$email."',";
    $sql = $sql."'".$password_hache."'";
    $sql = $sql.");";
    //echo "\n<br>"."sql=".$sql;
    $_SESSION["blOk"] = ($db->query($sql));
    $_SESSION["firstname"] = $firstname;
    $_SESSION["name"] = $name;
    $_SESSION["email"] = $email;
    $_SESSION["login"] = $login;
    header("location:Compte.php");
} else {
    header("location:Inscription.php");
}