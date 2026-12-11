<?php

class User {

    private mysqli $connection;

    public function __construct(mysqli $connection) {
        $this->connection = $connection;
    }


    public function selectUser(int $user_id) {
        $sql = "select * from user where id = $user_id";

        $result = mysqli_query($this->connection, $sql);
        $user = mysqli_fetch_array($result, MYSQLI_ASSOC);
        return $user;
    }
}
?>