<?php
 
require_once "..//../classes/professor.php";
 
$professor = new professor();
 
$id = $_GET['id'];
 
$professor->excluir($id);
 
header("Location: listar.php");
exit();