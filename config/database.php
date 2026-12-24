<?php
    function connect_db(){
        $host = "localhost";
        $user = "root";
        $pass = "";
        $port = "3309";
        $db_name = "inventory_db_12_1";
        $conn = mysqli_connect($host, $user, $pass, $db_name, $port);
        $conn->set_charset("utf8mb4");
        return $conn;
    }

    // $connection = connect_db();
    // if($connection){
    //     echo "Connect db successfull";
    // }

?>