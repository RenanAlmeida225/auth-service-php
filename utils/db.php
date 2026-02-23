<?php

class DB
{
    public static function connect(): PDO
    {
        try {
            return new PDO(
                "mysql:host=localhost;dbname=estagio_php;charset=utf8",
                "root",
                "Senha@1922",
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
                ]
            );
        } catch (PDOException $th) {
            die("Connection error: " . $th->getMessage());
        }
    }
}
