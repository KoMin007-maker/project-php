<?php

include("vendor/autoload.php");

use Libs\Database\MySQL;
use Libs\Database\UsersTable;
use Faker\Factory as Faker;

$faker = Faker::create();
$table = new UsersTable(new MySQL);

echo "Data Sending Started..<br>";
$default_password = password_hash("password", PASSWORD_DEFAULT);
for($i=0; $i<2; $i++){
    $table->insert([
        "name"=>$faker->name(),
        "email"=>$faker->email(),
        "phone"=>$faker->phoneNumber(),
        "address"=>$faker->address(),
        "password"=> $default_password
    ]);
}
echo "Data sending done.";
?>