<?php
require_once __DIR__ . "/../model/user.php";

class UserRepository
{
    private PDO $connection;

    public function __construct(PDO $connection)
    {
        $this->connection = $connection;
    }

    public function save(User $user)
    {
        try {
            $query = "INSERT INTO users (username, email, password) VALUES (:username, :email, :password)";
            $stmt = $this->connection->prepare($query);

            return $stmt->execute([
                ":username" => $user->getUsername(),
                ":email" => $user->getEmail(),
                ":password" => $user->getPassword(),
            ]);
        } catch (PDOException $th) {
            echo "Erro no save: " . $th->getMessage();
            return false;
        }
    }

    public function findByEmail(string $email): ?User
    {
        try {
            $query = "SELECT id, username, email, password FROM users WHERE email = :email";
            $stmt = $this->connection->prepare($query);

            $stmt->execute([":email" => $email]);

            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$row) {
                return null;
            }

            return new User(
                $row["id"],
                $row["username"],
                $row["email"],
                $row["password"]
            );
        } catch (PDOException $th) {
            echo "Erro no findByEmail: " . $th->getMessage();
            return null;
        }
    }
}
