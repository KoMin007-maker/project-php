<?php

include("../vendor/autoload.php");

use Libs\Database\MySQL;
use Libs\Database\UsersTable;
use Helpers\Http;

$id = $_GET['id'];
$role = $_GET['role'];

$table = new UsersTable(new MySQL);
$table->changeRole($id, $role);

Http::redirect("/admin.php");
?>