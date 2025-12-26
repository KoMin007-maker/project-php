<?php

include("../vendor/autoload.php");

use Libs\Database\MySQL;
use Libs\Database\UsersTable;

$table = new UsersTable(new MySQL);
$user = $table->find("bo@gmail.com","password");

if($user){
    print_r($user);
} else {
    echo "User not found";
}