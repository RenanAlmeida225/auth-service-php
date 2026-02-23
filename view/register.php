<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
    require_once __DIR__ . "/../utils/db.php";
    require_once __DIR__ . "/../controller/authController.php";
    require_once __DIR__ . "/../repository/userRepository.php";

    try {
        $repo = new UserRepository(DB::connect());
        $auth = new authController($repo);

        $auth->register($_POST['username'], $_POST['email'], $_POST['password']);
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>
    <style>
        .error {
            color: red;
            padding: 10px;
            border: 1px solid red;
            margin-bottom: 10px;
        }

        .success {
            color: green;
            padding: 10px;
            border: 1px solid green;
            margin-bottom: 10px;
        }

        form {
            max-width: 300px;
            margin: 20px auto;
        }

        label {
            display: block;
            margin-top: 10px;
        }

        input {
            width: 100%;
            padding: 5px;
            margin-top: 5px;
        }

        button {
            margin-top: 20px;
            padding: 10px;
            width: 100%;
            background: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
        }

        button:hover {
            background: #45a049;
        }
    </style>
</head>

<body>
    <h1 style="text-align: center;">Registro</h1>

    <?php if (isset($error)): ?>
        <div class="error">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <form action="register.php" method="post">
        <label for="username">Usuário:</label>
        <input type="text" name="username" required />

        <label for="email">Email:</label>
        <input type="email" name="email" required />

        <label for="password">Senha (mínimo 8 caracteres):</label>
        <input type="password" name="password" required minlength="8">

        <button type="submit" name="submit">Registrar</button>
    </form>

    <p style="text-align: center;">Já tem conta? <a href="login.php">Faça login aqui</a></p>
</body>

</html>