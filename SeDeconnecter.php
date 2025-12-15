<?php
require_once("mod_scripts/header_session.php");
?>
<?php
session_destroy();
$_SESSION = [];
header("location:index.php");