<?php

include("../vendor/autoload.php");

use Helpers\Auth;
use Helpers\Http;
use Libs\Database\MySQL;
use Libs\Database\UsersTable;
use Faker\Factory as Faker;

Auth::check();


$db = new MySQL();
$db->connect();

$table = new UsersTable();
$table->insert();

$faker = Faker::create();
echo $faker->name();
?>