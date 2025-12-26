<?php 

include("../vendor/autoload.php");

use Libs\Database\MySQL;
use Libs\Database\UsersTable;
use Helpers\Http;

$id = $_GET['id'];

$table = new UsersTable(new MySQL);
$table->unsuspend($id);

Http::redirect("/admin.php");

?>