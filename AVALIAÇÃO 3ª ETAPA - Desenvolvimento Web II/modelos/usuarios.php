<?php

class User {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function criar($dados) {
        if ($this->existeEmail($dados['email']) || $this->existeUser($dados['username'])) {
            return false;
        }

        $sql = "INSERT INTO usuarios (nome, username, email, senha, data_nascimento, genero) 
                VALUES (:nome, :user, :email, :pass, :nasc, :gen)";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':nome' => $dados['nome'],
            ':user' => $dados['username'],
            ':email' => $dados['email'],
            ':pass' => password_hash($dados['senha'], PASSWORD_DEFAULT),
            ':nasc' => $dados['nascimento'],
            ':gen' => $dados['genero']
        ]);
        return true;
    }

    public function autenticar($email, $senha) {
        $sql = "SELECT u.*, 
                (SELECT caminho FROM imagens_perfil WHERE usuario_id = u.id ORDER BY id DESC LIMIT 1) as foto 
                FROM usuarios u WHERE email = :email";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        if ($user && password_verify($senha, $user['senha'])) {
            return $user;
        }
        return false;
    }

    public function salvarNovaFoto($idUsuario, $caminho) {
        $sql = "INSERT INTO imagens_perfil (usuario_id, caminho) VALUES (?, ?)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$idUsuario, $caminho]);
    }

    public function atualizarPerfil($id, $nome, $username, $genero) {
        $sql = "UPDATE usuarios SET nome = :n, username = :u, genero = :g WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([':n' => $nome, ':u' => $username, ':g' => $genero, ':id' => $id]);
    }

    public function getById($id) {
        $sql = "SELECT u.id, u.nome, u.username, u.email, u.genero,
                (SELECT caminho FROM imagens_perfil WHERE usuario_id = u.id ORDER BY id DESC LIMIT 1) as foto
                FROM usuarios u WHERE u.id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function buscar($termo, $idExcluido) {
        $sql = "SELECT u.id, u.nome, u.username, 
                (SELECT caminho FROM imagens_perfil WHERE usuario_id = u.id ORDER BY id DESC LIMIT 1) as foto
                FROM usuarios u 
                WHERE (u.nome LIKE ? OR u.username LIKE ?) AND u.id != ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(["%$termo%", "%$termo%", $idExcluido]);
        return $stmt->fetchAll();
    }

    private function existeEmail($email) {
        $stmt = $this->pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->rowCount() > 0;
    }
    private function existeUser($user) {
        $stmt = $this->pdo->prepare("SELECT id FROM usuarios WHERE username = ?");
        $stmt->execute([$user]);
        return $stmt->rowCount() > 0;
    }

    public function toggleSeguir($seguidor, $seguido) {
        if ($this->jaSegue($seguidor, $seguido)) {
            $stmt = $this->pdo->prepare("DELETE FROM seguidores WHERE seguidor_id = ? AND seguido_id = ?");
        } else {
            $stmt = $this->pdo->prepare("INSERT INTO seguidores (seguidor_id, seguido_id) VALUES (?, ?)");
        }
        return $stmt->execute([$seguidor, $seguido]);
    }

    public function jaSegue($seguidor, $seguido) {
        $stmt = $this->pdo->prepare("SELECT id FROM seguidores WHERE seguidor_id = ? AND seguido_id = ?");
        $stmt->execute([$seguidor, $seguido]);
        return $stmt->rowCount() > 0;
    }
}
?>