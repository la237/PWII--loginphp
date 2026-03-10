<?php

class usuario{

        private $id;    
        private $nome;
        private $senha;
        private $pdo;


    public function conecta(){      

        $dns      = "mysql:dbname=etimusuario;host=localhost";
        $userName = "root";
        $userPass = "";

        try{
            $this -> pdo = new PDO($dns, $userName, $userPass);
            return true;
        } catch(\Trowable $th){
            return false;

        }

    }

    public function inserirUsuario($nome, $email, $senha){
        // passo 1-  criar uma var sql
        $sql = "INSERT INTO  usuario Set nome = $n, email = $e, senha = $s"; //$e e um apelido para a variale e como ela privada para niguem ver colocamos o apelido

        //passo 2 - passar essa consulta para o medo prepare do PDO:
        $stmt = $this->pdo->prepare($sql);

        //passo 3 - Para cada apelido, criar um bindValue:
        $stmt->bindValue(":e", $email);
        $stmt->bindValue(":n", $nome);
        $stmt->bindValue(":s", $senha);

        //passo 4 - Executar o comando e retornar Verdadeito ou Falso
        return $stmt->execute();



    }
}