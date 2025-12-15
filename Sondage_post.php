<?php
require_once("mod_scripts/header_session.php");
//if (is_null($_SESSION["id"]) == 1){ header("location:SeConnecter.php"); }
require_once("Connections/conProject.php");
?>
<?php
//Posted values
foreach(filter_input_array(INPUT_POST) as $k=>$v) { $$k=htmlentities($v); }//prend les valleurs des champs inputs
//$password_hache = sha1($password);//le mdp est déjà crypté avec sha1 dans le formulaire connexion
if (($_SESSION["email"]=="") || ($_SESSION["password"]=="")) header("location:SeDeconnecter.php");
?>
<?php
// New Connection MariaDB
$db = new mysqli($hostname_conProject,$username_conProject,$password_conProject,$database_conProject);
$sql = "INSERT INTO `poll` (`id`, `title`, `description`, `location`, `owner`)";
$sql = $sql." VALUES (";
$sql = $sql."'".$id."',";
$sql = $sql."'".$title."',";
$sql = $sql."'".$description."',";
$sql = $sql."'".$location."',";
$sql = $sql."'".$owner."'";
$sql = $sql.");";
//echo "\n<br>sql=".$sql."\n<br>";
if ($db->query($sql) === TRUE) {
  //echo "New record created successfully";
  $boolOk = TRUE;
  $_SESSION["cle"]=$id;
  $_SESSION["title"]=$title;
  $_SESSION["description"]=$description;
  $_SESSION["location"]=$location;
  $_SESSION["owner"]=$owner;
  $_SESSION["nbOptions"]=0;
} else {
  //echo "Error: "."<br>".$db->error;
  $boolOk = FALSE;
}
//revenir sur page Compte.php pour compléter les Options
header("location:Compte.php?cle=".$id);
?>