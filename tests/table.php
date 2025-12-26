<?php 

include("../vendor/autoload.php");

use Libs\Database\MySQL;
use Libs\Database\UsersTable;

$table = new UsersTable(new MySQL);
$id = $table->insert([
    "name" => "Bob",
    "email" => "Bob@gmail.com",
    "phone" => "09-987654321",
    "address" => "Mandalay",
    "password" => "password",
]);

echo $id;