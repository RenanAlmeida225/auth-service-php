<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" and isset($_POST["submit"])) {
    require_once __DIR__ . "/../utils/db.php";
    require_once __DIR__ . "/../controller/authController.php";
    require_once __DIR__ . "/../repository/userRepository.php";

    try {
        $connection = DB::connect();
        $repo = new UserRepository($connection);
        $auth = new authController($repo);

        $auth->login($_POST['email'], $_POST['password']);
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
    <title>Login</title>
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
    <h1 style="text-align: center;">Login</h1>

    <?php if (isset($_GET['success'])): ?>
        <div class="success">
            Registro realizado com sucesso! Faça seu login.
        </div>
    <?php endif; ?>

    <?php if (isset($error)): ?>
        <div class="error">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <form action="login.php" method="post">
        <label for="email">Email:</label>
        <input type="email" name="email" required />

        <label for="password">Senha:</label>
        <input type="password" name="password" required>

        <button type="submit" name="submit">Entrar</button>
    </form>

    <p style="text-align: center;">Não tem conta? <a href="register.php">Registre-se aqui</a></p>
</body>

</html>
