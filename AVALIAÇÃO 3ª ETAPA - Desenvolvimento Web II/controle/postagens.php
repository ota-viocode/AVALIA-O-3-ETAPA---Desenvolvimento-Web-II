<?php
// controle/postagens.php
require_once 'config/database.php';
require_once 'modelos/postagens.php';

class TimelineController {
    private $postModel;

    public function __construct($pdo) {
        $this->postModel = new Post($pdo);
    }

    public function postar() {
        if (!isset($_SESSION['user_session'])) header("Location: index.php");
        
        $conteudo = trim(strip_tags($_POST['content']));
        if (!empty($conteudo)) {
            $this->postModel->publicar($_SESSION['user_session']['id'], $conteudo);
        }
        header("Location: feed.php");
        exit;
    }

    public function interagir() {
        if (isset($_POST['like_post'])) {
            $this->postModel->toggleLike($_SESSION['user_session']['id'], $_POST['like_post']);
        }
        header("Location: feed.php");
        exit;
    }

    public function getPosts() {
        if (!isset($_SESSION['user_session'])) return [];
        return $this->postModel->getTimeline($_SESSION['user_session']['id']);
    }
    
    public function verificarLike($postId) {
        return $this->postModel->checkLike($_SESSION['user_session']['id'], $postId);
    }
}
?>