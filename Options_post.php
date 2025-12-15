<?php
require_once("mod_scripts/header_session.php");
//if (is_null($_SESSION["id"]) == 1){ header("location:SeConnecter.php"); }
require_once("Connections/conProject.php");
?>
<?php
//Posted values
foreach(filter_input_array(INPUT_POST) as $k=>$v) { $$k=htmlentities($v); }//prend les valleurs des champs inputs
//$password_hache = sha1($password);//le mdp est déjà crypté avec sha1 dans le formulaire connexion
//if (($_SESSION["email"]=="") || ($_SESSION["password"]=="")) header("location:SeDeconnecter.php");
?>
<?php
// New Connection MariaDB
$db = new mysqli($hostname_conProject,$username_conProject,$password_conProject,$database_conProject);
$sql = "INSERT INTO `option` (`poll`, `start`, `end`)";
$sql = $sql." VALUES (";
$sql = $sql."'".$poll."',";
$sql = $sql."'".$startD." ".$startT."',";
$sql = $sql."'".$endD." ".$endT."'";
$sql = $sql.");";
//echo "\n<br>sql=".$sql."\n<br>";
if ($db->query($sql) === TRUE) {
  //echo "New record created successfully";
  $boolOk = TRUE;
  $_SESSION["nbOptions"]=$_SESSION["nbOptions"]+1;
  $nOp = $_SESSION["nbOptions"];
  $_SESSION["start".$nOp]=$startD." ".$startT;
  $_SESSION["end1".$nOp]=$endD." ".$endT;
} else {
  //echo "Error: "."<br>".$db->error;
  $boolOk = FALSE;
}
//revenir sur page Compte.php pour compléter les Options
header("location:Compte.php?cle=".$poll);
?>