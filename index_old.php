<?php

require_once("lib/database.php");
require_once("lib/ingredient.php");
require_once("lib/user.php");
require_once("lib/kitchen_type.php");
require_once("lib/recipe_line.php");
require_once("lib/dish_info.php");
require_once("lib/recipe.php");
require_once("lib/groceries.php");
require_once("lib/add_groceries.php");

/// INIT
// Dependency injection toegevoegd
$db = new database();
$ingredient_class = new Ingredient($db->getConnection());
$user_class = new User($db->getConnection());
$kitchen_type_class = new KitchenType($db->getConnection());
$recipe_line_class = new RecipeLine($db->getConnection(), $ingredient_class);
$dish_info_class = new DishInfo($db->getConnection(), $user_class);
$recipe = new Recipe($db->getConnection(), $recipe_line_class, $user_class, $dish_info_class, $kitchen_type_class);
$groceries = new Groceries($db->getConnection());

$recipe = $recipe->selectRecipe(1);

$add_groceries = new AddGroceries($recipe_line_class, $groceries);

$add_groceries = $add_groceries->addGroceries(1, 1);
$groceries = $groceries->selectGroceries(1);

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
var_dump($groceries);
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
