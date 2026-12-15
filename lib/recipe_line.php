<?php 

include_once ("ingredient.php");

class RecipeLine {

    private mysqli $connection;
    private Ingredient $ingredient;
    
    public function __construct(mysqli $connection, Ingredient $ingredient) {
        $this->connection = $connection;
        $this->ingredient = $ingredient;
    }

    public function selectRecipeLine(int $dish_id) {
        $sql = "select * from recipe_line where dish_id = $dish_id";

        $result = mysqli_query($this->connection, $sql);
        $recipe_lines = mysqli_fetch_all($result, MYSQLI_ASSOC);
        
        foreach ($recipe_lines as $key => $recipe_line) {
            $recipe_lines[$key]["ingredient"] = $this->ingredient->selectIngredient($recipe_line["ingredient_id"]);
        }

        return $recipe_lines;
        
    }
}
?>