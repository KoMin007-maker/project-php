<?php
include ("../vendor/autoload.php");

use Libs\Database\MySQL;

$mysql = new MySQL();
$db = $mysql->connect();

$result = $db->query("SELECT * FROM levels");
print_r($result->fetchAll());
?>