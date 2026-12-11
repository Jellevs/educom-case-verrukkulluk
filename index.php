<?php

require_once("lib/database.php");
require_once("lib/ingredient.php");
require_once("lib/user.php");
require_once("lib/kitchen_type.php");
require_once("lib/recipe_line.php");


/// INIT
$db = new database();
$ingredient = new Ingredient($db->getConnection());
$user = new User($db->getConnection());
$kitchen_type = new KitchenType($db->getConnection());
$recipe_line = new RecipeLine($db->getConnection());


/// VERWERK 
$data = $ingredient->selectIngredient(1);
$user = $user->selectUser(1);
$kitchen_type = $kitchen_type->selectKitchenType(1);
$recipe_line = $recipe_line->selectRecipeLine(1);


/// RETURN
// var_dump($data);
// var_dump($user);
// var_dump($kitchen_type);
var_dump($recipe_line);