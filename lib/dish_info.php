<?php

require_once("user.php");

class DishInfo {

    private mysqli $connection;
    private User $user;

    public function __construct(mysqli $connection, User $user) {
        $this->connection = $connection;
        $this->user = $user;
    }

    public function selectDishInfo(int $dish_id, string $record_type) {
        $sql = "select * from dish_info where dish_id = $dish_id and record_type = '$record_type'";


        $result = mysqli_query($this->connection, $sql);
        $dish_infos = mysqli_fetch_all($result, MYSQLI_ASSOC);
        
        foreach ($dish_infos as $key=>$dish_info) {
            if ($record_type == "O") {
                if ($dish_info["user_id"] != null) {
                    $dish_infos[$key]["user"] = $this->user->selectUser($dish_info["user_id"]);
                }
            }

            if ($record_type == "F") {
                $dish_infos[$key]["user"] = $this->user->selectUser($dish_info["user_id"]);
            }
        }

        return $dish_infos;
    }

    public function addFavorite(int $dish_id, int $user_id) {
        $this->deleteFavorite($dish_id, $user_id);

        $date  = date('Y-m-d');
        $sql = "insert into dish_info (record_type, dish_id, user_id, date) values ('F', $dish_id, $user_id, '$date')";

        mysqli_query($this->connection, $sql);
    }

    public function deleteFavorite(int $dish_id, int $user_id) {
        $sql = "delete from dish_info where record_type = 'F' and dish_id = $dish_id and user_id = $user_id";

        mysqli_query($this->connection, $sql);
    }
}



?>