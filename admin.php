<?php

include("vendor/autoload.php");
use Libs\Database\MySQL;
use Libs\Database\UsersTable;
use Helpers\Auth;

$auth = Auth::check();

$table = new UsersTable(new MySQL);
$users = $table->all();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <script src="js/bootstrap.bundle.min.js"></script>
    <title>Admin Page</title>
</head>
<body>
    <nav class="navbar bg-primary navbar-dark navbar-expand">
        <div class="container">
            <a href="" class="navbar-brand">Admin</a>
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a href="profile.php" class="nav-link"><?= $auth->name ?></a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="container mt-4">
        <table class="table table-bordered table-striped">
            <tr>
                <th>Id</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Role</th>
                <th></th>
            </tr>
        <?php foreach($users as $user): ?>
                <tr>
                    <td><?= $user->id ?></td>
                    <td><?= $user->name ?></td>
                    <td><?= $user->email ?></td>
                    <td><?= $user->phone ?></td>
                    <td>
                        <?php if($user->role_id == 3): ?>
                            <span class="badge rounded-pill bg-success">
                                <?= $user->level ?>
                            </span>
                        <?php elseif($user->role_id ==2): ?>
                            <span class="bg-warning badge rounded-pill">
                                <?= $user->level ?>
                            </span>  
                        <?php else: ?>
                            <span class="badge rounded-pill bg-info">
                                <?= $user->level ?>
                            </span>      
                        <?php endif ?>    
                    </td>
                    <td>
                        <div class="btn-group dropdown">
                            
                            <a href="" class="btn btn-sm btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">Role</a>
                            <div class="dropdown-menu">
                                <a href="_actions/role.php?id=<?= $user->id ?>&role=1" class="dropdown-item">User</a>
                                <a href="_actions/role.php?id=<?= $user->id ?>&role=2" class="dropdown-item">Manager</a>
                                <a href="_actions/role.php?id=<?= $user->id ?>&role=3" class="dropdown-item">Admin</a>
                            </div>
                            <?php if($user->suspended): ?>
                                <a href="_actions/unsuspend.php?id=<?= $user->id ?>" class="btn btn-sm btn-warning">Ban</a>
                            <?php else: ?>
                                <a href="_actions/suspend.php?id=<?= $user->id ?>" class="btn btn-sm btn-outline-warning">Ban</a>    
                            <?php endif ?>    
                            <a href="_actions/delete.php?id=<?= $user->id ?>" class="btn btn-sm btn-outline-danger ms-1">Delete</a>
                            
                        </div>
                    </td>
                </tr>
        <?php endforeach ?>    
        </table>
    </div>
</body>
</html>