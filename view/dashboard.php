<?php
session_start();
require_once __DIR__ . "/../utils/db.php";
require_once __DIR__ . "/../controller/authController.php";
require_once __DIR__ . "/../repository/userRepository.php";

$repo = new UserRepository(DB::connect());
$auth = new authController($repo);


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['logout'])) {
    $auth->logout();
}


if (!$auth->isLoggedIn()) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .logout {
            float: right;
            background: #f44336;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 3px;
        }

        .logout:hover {
            background: #d32f2f;
        }

        .welcome {
            font-size: 24px;
            margin-bottom: 20px;
        }

        .info {
            background: #f5f5f5;
            padding: 15px;
            border-radius: 3px;
        }
    </style>
</head>

<body>
    <div class="container">
        <form method="post" class="logout">
            <button type="submit" name="logout">Sair</button>
        </form>
        <h1 class="welcome">Bem-vindo, <?php echo htmlspecialchars($_SESSION['user_username']); ?>!</h1>

        <div class="info">
            <p><strong>Email:</strong> <?php echo htmlspecialchars($_SESSION['user_email']); ?></p>
            <p><strong>ID do usuário:</strong> <?php echo $_SESSION['user_id']; ?></p>
        </div>
    </div>



</body>

</html>