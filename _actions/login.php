<?php

    include("../vendor/autoload.php");

    use Libs\Database\MySQL;
    use Libs\Database\UsersTable;
    use Helpers\Http;

    $email = $_POST['email'];
    $password = $_POST['password'];
    
    $table = new UsersTable(new MySQL);
    $user = $table->find($email);

    if(password_verify($password,$user->password)){
        if($user->suspended) {
            Http::redirect("/index.php", "suspended=account");
        }
        session_start();
        $_SESSION['user'] = $user;
        Http::redirect("profile.php");
    } else {
        Http::redirect("index.php", "incorrect=login");
    }
?>