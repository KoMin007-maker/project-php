<?php

include("vendor/autoload.php");
use Helpers\Auth;
$user = Auth::check();
    
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>
    <div class="container" style="max-width: 1000px;">
        <h1 class="my-4">User Profile</h1>

        <?php if($user->photo): ?>
            <img src="_actions/photos/<?= $user->photo ?>" width="300" alt="" class="rounded-circle">
        <?php endif; ?>
        <form action="_actions/upload.php" method="post" enctype="multipart/form-data" class="input-group my-3">
            <input type="file" name="photo" class="form-control">
            <button class="btn btn-secondary">Upload</button>
        </form>

        <table class="table table-bordered table-striped my-2">
            <tr class="text-center">
                <th>id</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
            </tr>
            <tr>
                <td><?= $user->id ?></td>
                <td><?= $user->name ?></td>
                <td><?= $user->email ?></td>
                <td><?= $user->phone ?></td>
                <td><?= $user->address ?></td>
            </tr>    
        </table>
        <a href="_actions/logout.php" class="text-danger">Logout</a>
        <a href="admin.php">Admin</a>
    </div>     
</body>
</html>