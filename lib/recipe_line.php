<?php 

class RecipeLine {

    private $connection;

    public function __construct($connection) {
        $this->connection = $connection;
    }

    public function selectRecipeLine($recipe_line) {
        $sql = "select * from recipe_line where dish_id = $recipe_line";

        $result = mysqli_query($this->connection, $sql);
        $recipe_line = mysqli_fetch_all($result, MYSQLI_ASSOC);

        foreach ($recipe_line as $recipe) {
            
        }

        return $recipe_line;

    }

    // public function selectIngredient($ingredient_id) {
    //     $sql = "select * from ingredient where id = $ingredient_id";

    //     $result = mysqli_query($this->connection, $sql);
    //     $ingredient = mysqli_fetch_assoc($result);

    //     return $ingredient;
    // }
}
?>