<?php

require_once("lib/database.php");
require_once("lib/ingredient.php");
require_once("lib/user.php");
require_once("lib/kitchen_type.php");
require_once("lib/recipe_line.php");
require_once("lib/dish_info.php");
require_once("lib/recipe.php");

/// INIT
$db = new database();
$ingredient_class = new Ingredient($db->getConnection());
$user_class = new User($db->getConnection());
$kitchen_type_class = new KitchenType($db->getConnection());
$recipe_line_class = new RecipeLine($db->getConnection());
$dish_info_class = new DishInfo($db->getConnection());
$recipe = new Recipe($db->getConnection());


$recipe = $recipe->selectRecipe();
// $recipe_user = $recipe->selectUser(1);
// $recipe_line = $recipe->selectRecipeLine(1);
// $recipe_price = $recipe->calcPrice(1);
// $recipe_cal = $recipe->calcCalories(1);
// $recipe_rating = $recipe->selectRating(1);
// $recipe_steps = $recipe->selectSteps(1);
// $recipe_remarks = $recipe->selectRemarks(1);
// $recipe_kitchen = $recipe->selectKitchen(1);
// $recipe_type = $recipe->selectType(4);
// $recipe_favorite = $recipe->determineFavorite(1, 1);


// var_dump($recipe_user);
// echo "<br> ----- <br>";
// var_dump($recipe_line);
// echo "<br> recipe price: $recipe_price <br>";
// echo "recipe calories: $recipe_cal <br>";
// echo "recipe rating: $recipe_rating <br>";
// var_dump($recipe_steps);
// echo "<br>";
// var_dump($recipe_remarks);
// var_dump($recipe_kitchen);
// var_dump($recipe_type);
// var_dump($recipe_favorite);
