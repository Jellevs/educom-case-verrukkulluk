<?php

require_once("lib/database.php");
require_once("lib/ingredient.php");
require_once("lib/user.php");


/// INIT
$db = new database();
$ingredient = new ingredient($db->getConnection());
$user = new User($db->getConnection());


/// VERWERK 
$data = $ingredient->selectIngredient(1);
$user = $user->selectUser(1);

/// RETURN
var_dump($data);
var_dump($user);