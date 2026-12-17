<?php
//// Allereerst zorgen dat de "Autoloader" uit vendor opgenomen wordt:
require_once("./vendor/autoload.php");

/// Twig koppelen:
$loader = new \Twig\Loader\FilesystemLoader("./templates");
/// VOOR PRODUCTIE:
/// $twig = new \Twig\Environment($loader), ["cache" => "./cache/cc"]);

/// VOOR DEVELOPMENT:
$twig = new \Twig\Environment($loader, ["debug" => true ]);
$twig->addExtension(new \Twig\Extension\DebugExtension());

/******************************/

/// Next step, iets met je data doen. Ophalen of zo
require_once("lib/add_groceries.php");
require_once("lib/database.php");
require_once("lib/database.php");
require_once("lib/database.php");
require_once("lib/database.php");

require_once("lib/recipe.php");

$db = new database();
$connection = $db->getConnection();

$user = new User($connection);
$dish_info = new DishInfo($connection, $user);
$ingredient = new Ingredient($connection);
$kitchen_type = new KitchenType($connection);
$recipe_line = new RecipeLine($connection, $ingredient);
$groceries = new Groceries($connection);
$add_groceries = new AddGroceries($recipe_line, $groceries);

$recipe = new Recipe($connection, $recipe_line, $user, $dish_info, $kitchen_type);


/*
URL:
http://localhost/index.php?gerecht_id=4&action=detail
*/

$recipe_id = isset($_GET["recipe_id"]) ? $_GET["recipe_id"] : "";
$action = isset($_GET["action"]) ? $_GET["action"] : "homepage";
$user_id = 1;

$filter = isset($_GET["filter"]) ? $_GET["filter"] : "";


switch($action) {

        case "homepage": {
            $data = $recipe->selectRecipe();
            
            $template = 'homepage.html.twig';
            $title = "homepage";
            break;
        }

        case "detail": {
            $data = $recipe->selectRecipe($recipe_id);
            $template = 'detail.html.twig';
            $title = "detail pagina";
            break;
        }

        case "search": {
            $data = $recipe->selectRecipe(null, null, $filter);
            $template = $twig->load("recipe_cards.html.twig");
            echo $template->render(["data" => $data]);
            exit;
        }

        case "add_favorite": {
            $dish_info->addFavorite($recipe_id, $user_id);
            exit;
        }

        case "delete_favorite": {
            $dish_info->deleteFavorite($recipe_id, $user_id);
            exit;
        }

        case "add_to_list": {
            $add_groceries->addGroceries($recipe_id, $user_id);
            header("Location: index.php?action=detail&recipe_id=$recipe_id");
            exit;
        }

        /// etc

}


/// Onderstaande code schrijf je idealiter in een layout klasse of iets dergelijks
/// Juiste template laden, in dit geval "homepage"
$template = $twig->load($template);


/// En tonen die handel!
echo $template->render(["title" => $title, "data" => $data]);
