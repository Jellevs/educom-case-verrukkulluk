<?php

class Groceries {
    private mysqli $connection;

    public function __construct(mysqli $connection) {
        $this->connection = $connection;
    }

    public function selectGroceries($user_id) {
        $sql = "select * from groceries where user_id = $user_id";

        $result = mysqli_query($this->connection, $sql);
        $groceries = mysqli_fetch_all($result, MYSQLI_ASSOC);

        return $groceries;
    }

    public function addGrocery(int $ingredient_id, int $user_id, int $amount) {
        $sql = "insert into groceries (user_id, ingredient_id, amount) values ($user_id, $ingredient_id, $amount)";

        mysqli_query($this->connection, $sql);
    }

    public function updateGrocery(int $grocery_id, int $amount) {
        $sql = "update groceries set amount = amount + $amount where id = $grocery_id";
        
        mysqli_query($this->connection, $sql);
    }
}

?>