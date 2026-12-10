<?php

require_once("lib/database.php");
require_once("lib/ingredient.php");

/// INIT
$db = new database();
$ingredient = new ingredient($db->getConnection());


/// VERWERK 
$data = $ingredient->selectIngredient(1);

/// RETURN
var_dump($data);