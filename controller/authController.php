<?php
require_once __DIR__ . "/../repository/userRepository.php";
require_once __DIR__ . "/../model/user.php";

class authController
{
    private UserRepository $repo;

    public function __construct(UserRepository $repo)
    {
        $this->repo = $repo;
    }

    public function register($username, $email, $password)
    {
        if (empty($username) || empty($email) || empty($password)) {
            throw new Exception("Todos os campos são obrigatórios");
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Email inválido");
        }

        if (strlen($password) < 8) {
            throw new Exception("A senha deve ter no mínimo 8 caracteres");
        }

        $existingUser = $this->repo->findByEmail($email);
        if ($existingUser) {
            throw new Exception("Este email já está registrado");
        }

        $user = new User(null, $username, $email, password_hash($password, PASSWORD_DEFAULT));

        $this->repo->save($user);

        header("Location: login.php?success=1");
        exit();
    }

    public function login($email, $password)
    {
        if (empty($email) || empty($password)) {
            throw new Exception("Email e senha obrigatórios");
        }

        $user = $this->repo->findByEmail($email);

        if (!$user) {
            throw new Exception("Usuário não encontrado");
        }

        if (!password_verify($password, $user->getPassword())) {
            throw new Exception("Senha incorreta");
        }


        $_SESSION["user_id"] = $user->getId();
        $_SESSION["user_email"] = $user->getEmail();
        $_SESSION["user_username"] = $user->getUsername();

        header("Location: dashboard.php");
        exit();
    }

    public function logout()
    {
        session_unset();
        session_destroy();
        header("Location: login.php");
        exit();
    }

    public function isLoggedIn()
    {
        return isset($_SESSION["user_id"]);
    }
}
