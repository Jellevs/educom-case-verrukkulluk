<?php 

class KitchenType {

    private mysqli $connection;

    public function __construct(mysqli $connection) {
        $this->connection = $connection;
    }

    public function selectKitchenType(int $kitchen_type) {

        $sql = "select * from kitchen_type where id = $kitchen_type";

        $result = mysqli_query($this->connection, $sql);
        $kitchen_type = mysqli_fetch_assoc($result); 

        return $kitchen_type;        
    }
}
?>