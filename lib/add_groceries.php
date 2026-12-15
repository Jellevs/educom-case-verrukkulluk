<?php

include_once("recipe_line.php");
include_once("groceries.php");


class AddGroceries {
    private RecipeLine $recipe_line;
    private Groceries $groceries;

    // even dependency injection oefenen
    public function __construct(RecipeLine $recipe_line, Groceries $groceries) {
        $this->recipe_line = $recipe_line;
        $this->groceries = $groceries;
    }

    public function addGroceries($dish_id, $user_id) {
        $recipe_line = $this->recipe_line->selectRecipeLine($dish_id);

        foreach ($recipe_line as $line) {
            $grocery_id = $this->ingredientOnList($line["ingredient_id"], $user_id);
            if ($grocery_id) {
                $this->groceries->updateGrocery($grocery_id, $line["amount"]);
            } else {
                $this->groceries->addGrocery($line["ingredient_id"], $user_id, $line["amount"]);
            }
        }
    }

    private function ingredientOnList($ingredient_id, $user_id) {
        $groceries = $this->groceries->selectGroceries($user_id);

        foreach ($groceries as $grocery) {
            if ($grocery["ingredient_id"] == $ingredient_id) {
                return $grocery["id"];
            }
        }

        return false;
    }

}


?>