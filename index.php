<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <title>index</title>
</head>
<body>
    <?php if(isset($_GET['incorrect'])): ?>
        <div class="alert alert-warning">
            Incorrect email or password
        </div>
    <?php endif ?>  
    
    <?php if(isset($_GET['register'])): ?>
        <div class="alert alert-info">
            Account created
        </div>
    <?php endif ?>

    <?php if(isset($_GET['suspended'])): ?>
        <div class="alert alert-danger">
            Account Suspended
        </div>
    <?php endif ?>    

    <div class="container text-center" style="max-width:600px;">
        <h1 class="my-4">Login</h1>
        <form action="_actions/login.php" method="POST">
            <input type="email" class="form-control mb-2" name="email" placeholder="Email" required>
            <input type="password" class="form-control mb-2" name="password" placeholder="Password" required>
            <button class="btn btn-primary w-100">Login</button>
            <a href="register.php">Register</a>
        </form>    
    </div>
</body>
</html>