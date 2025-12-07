<?php

class Post {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function publicar($userId, $texto) {
        $stmt = $this->pdo->prepare("INSERT INTO posts (usuario_id, conteudo) VALUES (?, ?)");
        return $stmt->execute([$userId, $texto]);
    }

    public function getTimeline($userId) {

        $sql = "SELECT p.id, p.conteudo, p.curtidas, p.data_criacao, u.nome, u.username,
                (SELECT caminho FROM imagens_perfil WHERE usuario_id = u.id ORDER BY id DESC LIMIT 1) as foto
                FROM posts p 
                JOIN usuarios u ON p.usuario_id = u.id 
                WHERE p.usuario_id = ? OR p.usuario_id IN (SELECT seguido_id FROM seguidores WHERE seguidor_id = ?) 
                ORDER BY p.data_criacao DESC";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$userId, $userId]);
        return $stmt->fetchAll();
    }

    public function toggleLike($userId, $postId) {
        $stmt = $this->pdo->prepare("SELECT id FROM curtidas_reais WHERE usuario_id = ? AND post_id = ?");
        $stmt->execute([$userId, $postId]);
        
        if ($stmt->rowCount() > 0) {
            $this->pdo->prepare("DELETE FROM curtidas_reais WHERE usuario_id = ? AND post_id = ?")->execute([$userId, $postId]);
            $this->pdo->prepare("UPDATE posts SET curtidas = GREATEST(curtidas - 1, 0) WHERE id = ?")->execute([$postId]);
        } else {
            $this->pdo->prepare("INSERT INTO curtidas_reais (usuario_id, post_id) VALUES (?, ?)")->execute([$userId, $postId]);
            $this->pdo->prepare("UPDATE posts SET curtidas = curtidas + 1 WHERE id = ?")->execute([$postId]);
        }
    }

    public function checkLike($userId, $postId) {
        $stmt = $this->pdo->prepare("SELECT id FROM curtidas_reais WHERE usuario_id = ? AND post_id = ?");
        $stmt->execute([$userId, $postId]);
        return $stmt->rowCount() > 0;
    }
}
?>