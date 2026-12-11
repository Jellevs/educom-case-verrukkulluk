<?php

class Ingredient {

    private mysqli $connection;

    public function __construct(mysqli $connection) {
        $this->connection = $connection;
    }
  
    public function selectIngredient(int $ingredient_id) {

        $sql = "select * from ingredient where id = $ingredient_id";
        
        $result = mysqli_query($this->connection, $sql);
        $ingredient = mysqli_fetch_array($result, MYSQLI_ASSOC);

        return($ingredient);

    }


}
