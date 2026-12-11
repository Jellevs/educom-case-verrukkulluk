<?php

require_once("lib/database.php");
require_once("lib/ingredient.php");
require_once("lib/user.php");
require_once("lib/kitchen_type.php");
require_once("lib/recipe_line.php");
require_once("lib/dish_info.php");


/// INIT
$db = new database();
$ingredient_class = new Ingredient($db->getConnection());
$user_class = new User($db->getConnection());
$kitchen_type_class = new KitchenType($db->getConnection());
$recipe_line_class = new RecipeLine($db->getConnection());
$dish_info_class = new DishInfo($db->getConnection());


/// VERWERK 
$data = $ingredient_class->selectIngredient(1);
$user = $user_class->selectUser(1);
$kitchen_type = $kitchen_type_class->selectKitchenType(1);
$recipe_line = $recipe_line_class->selectRecipeLine(1);

$dish_info_class->addFavorite(1, 4);
$dish_info = $dish_info_class->selectDishInfo(1, "F");

/// RETURN
// var_dump($data);
// var_dump($user);
// var_dump($kitchen_type);
// var_dump($recipe_line);
var_dump($dish_info);