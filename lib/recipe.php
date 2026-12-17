<?php

include_once("user.php");
include_once("recipe_line.php");
include_once("dish_info.php");
include_once("kitchen_type.php");

class Recipe {
    private mysqli $connection;
    private RecipeLine $recipe_line;
    private User $user;
    private DishInfo $dish_info;
    private KitchenType $kitchen_type;

    public function __construct(
            mysqli $connection, 
            RecipeLine $recipe_line, 
            User $user, 
            DishInfo $dish_info,
            KitchenType $kitchen_type,
            ) {
        $this->connection = $connection;
        $this->recipe_line = $recipe_line;
        $this->user = $user;
        $this->dish_info = $dish_info;
        $this->kitchen_type = $kitchen_type;
    }

    public function selectRecipe(int $dish_id = null, int $user_id = null, string $filter = "") {
        $sql = "select * from dish";

        if ($filter && $dish_id == null) {
            $sql.= " where title like '%$filter%'";
        }

        if ($dish_id && $filter == null) {
            $sql .= " where id = $dish_id";
        }

        if ($dish_id && $filter) {
            $sql .= " where id = $dish_id and title like '%$filter%'";
        }

        $result = mysqli_query($this->connection, $sql);
        $dishes = mysqli_fetch_all($result, MYSQLI_ASSOC);

        foreach ($dishes as $key=>$dish) {
            $dishes[$key]["author"] =$this->selectUser($dish["user_id"]);
            $dishes[$key]["recipe_line"] = $this->selectRecipeLine($dish["id"]);
            $dishes[$key]["calories"] = $this->calcCalories($dish["id"]);
            $dishes[$key]["price"] = $this->calcPrice($dish["id"]);
            $dishes[$key]["rating"] = $this->selectRating($dish["id"]);
            $dishes[$key]["steps"] = $this->selectSteps($dish["id"]);
            $dishes[$key]["remarks"] = $this->selectRemarks($dish["id"]);
            $dishes[$key]["kitchen"] = $this->selectKitchen($dish["kitchen_id"]);
            $dishes[$key]["type"] = $this->selectType($dish["type_id"]);

            if ($user_id != null) {
                $dishes[$key]["favorite"] = $this->determineFavorite($dish["id"], $user_id);
            }
         }
        
        return $dishes;
    }

    public function selectUser(int $user_id){
        $user = $this->user->selectUser($user_id);
        return $user;
    }

    public function selectRecipeLine(int $dish_id) {
        $recipe_line = $this->recipe_line->selectRecipeLine($dish_id);
        return $recipe_line;
    }

    public function calcCalories(int $dish_id) {
        $recipe_line = $this->selectRecipeLine($dish_id);

        $total_cal = 0;
        foreach ($recipe_line as $line) {
            $ingr_cal = $line["ingredient"]["calories"];
            $ingr_amount = $line["amount"];
            $ingr_pkg = $line["ingredient"]["packaging"];

            $cal_per_unit = $ingr_cal / $ingr_pkg;

            $calories = $ingr_amount * $cal_per_unit;
            
            $total_cal += $calories;
        }

        return $total_cal;

    }

    public function calcPrice(int $dish_id) {
        $recipe_line = $this->selectRecipeLine($dish_id);

        $total_price = 0;
        foreach ($recipe_line as $line) {
            $ingr_amount = $line["amount"];
            $ingr_price = $line["ingredient"]["price"];
            $pkg_amount = $line["ingredient"]["packaging"];

            $amount_of_pkg_needed = ceil($ingr_amount / $pkg_amount);
            $price = $ingr_price * $amount_of_pkg_needed;

            $total_price += $price;
        }

        return $total_price;
    }

    public function selectRating(int $dish_id) {
        $dish_info = $this->dish_info->selectDishInfo($dish_id, "W");

        $total = 0;
        $votes = 0;
        foreach ($dish_info as $key=>$rating_line) {
            $total += $dish_info[$key]["number"];
            $votes += 1;
        }

        if ($votes > 0) {
            $avg_rating = $total / $votes;
        } else {
            $avg_rating = 0;
        }

        return $avg_rating;
    }

    public function selectSteps(int $dish_id) {
        $dish_info = $this->dish_info->selectDishInfo($dish_id, "B");

        $steps = [];

        foreach ($dish_info as $key=>$steps_line) {
            $steps[$key] = $steps_line["text"];
        }

        return $steps;
    }

    public function selectRemarks(int $dish_id) {
        $dish_info = $this->dish_info->selectDishInfo($dish_id, "O");

        $remarks = [];

        foreach ($dish_info as $key=>$remarks_line) {
            $remarks[$key]["text"] = $remarks_line["text"];
            $remarks[$key]["user"] = $remarks_line["user"] ?? null;
        }

        return $remarks;
    }

    public function selectKitchen(int $kitchen_type) {
        $kitchen = $this->kitchen_type->selectKitchenType($kitchen_type);
        return $kitchen;  
    }

    public function selectType(int $kitchen_type) {
        $type = $this->kitchen_type->selectKitchenType($kitchen_type);
        return $type;  
    }

    public function determineFavorite(int $dish_id, int $user_id) {
        $dish_info = $this->dish_info->selectDishInfo($dish_id, "F");

        foreach ($dish_info as $info) {
            if ($info["user_id"] == $user_id) {
                return true;
            } 
        }

        return false;

    }



}

?>