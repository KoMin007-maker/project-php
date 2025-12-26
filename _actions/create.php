<?php

include("../vendor/autoload.php");

use Libs\Database\MySQL;
use Libs\Database\UsersTable;
use Helpers\Http;

$table = new UsersTable(new MySQL);
$default_password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$table->insert([
    "name" => $_POST['name'],
    "email" => $_POST['email'],
    "phone" => $_POST['phone'],
    "address" => $_POST['address'],
    "password" => $default_password,
]);

HTTP::redirect("index.php", "register=success");

?>