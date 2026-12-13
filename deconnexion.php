<?php

session_start();

//Déconnexion
session_destroy();

header("Location:index.php");
exit;
?>