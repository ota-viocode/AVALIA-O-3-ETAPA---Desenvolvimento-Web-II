<?php

header("Cache-Control: no-cache, no-store, must-revalidate");
header("Expires: 0");

session_start();
if (!isset($_SESSION['user_session'])) { header("Location: index.php"); exit; }

require_once 'controle/postagens.php';
require_once 'modelos/usuarios.php';

$timeline = new TimelineController($pdo);
$userModel = new User($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['content'])) $timeline->postar();
    if (isset($_POST['like_post'])) $timeline->interagir();
}

$posts = $timeline->getPosts();
$me = $userModel->getById($_SESSION['user_session']['id']);
$fotoPerfil = $me['foto'] ? "assets/uploads/".$me['foto'] : "https://cdn-icons-png.flaticon.com/512/847/847969.png";

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Timeline</title>
    <link rel="stylesheet" href="assets/css/estilo.css">
    <script>
        window.onpageshow = function(event) { if (event.persisted) window.location.reload(); };
    </script>
</head>
<body class="app-body">
    
    <nav class="sidebar">
        <div class="brand">SocialNoxu</div>
        <a href="feed.php" class="active">🏠 Início</a>
        <a href="pesquisa.php">🔍 Pesquisar</a>
        <a href="perfil.php">👤 Perfil</a>
        <a href="logout.php" class="logout">🚪 Sair</a>
    </nav>

    <main class="content">
        
        <div class="post-box">
            <div class="user-head">
                <img src="<?= $fotoPerfil ?>" alt="Eu" class="avatar-small">
                <span>Olá, <strong><?= explode(' ', $me['nome'])[0] ?></strong></span>
            </div>
            <form method="post">
                <textarea name="content" placeholder="O que está acontecendo?" required></textarea>
                <div class="actions-right">
                    <button type="submit" class="btn-accent">Publicar</button>
                </div>
            </form>
        </div>

        <div class="stream">
            <?php if(empty($posts)): ?>
                <div class="empty-state">Nenhum post ainda. Siga alguém!</div>
            <?php else: ?>
                <?php foreach($posts as $p): 
                    $fotoAutor = $p['foto'] ? "assets/uploads/".$p['foto'] : "https://cdn-icons-png.flaticon.com/512/847/847969.png";
                    $curtiu = $timeline->verificarLike($p['id']);
                ?>
                <div class="post-card">
                    <div class="post-header">
                        <img src="<?= $fotoAutor ?>" class="avatar-small">
                        <div>
                            <strong><?= htmlspecialchars($p['nome']) ?></strong>
                            <span class="username">@<?= htmlspecialchars($p['username']) ?></span>
                            <span class="date"><?= date('d/m H:i', strtotime($p['data_criacao'])) ?></span>
                        </div>
                    </div>
                    <div class="post-body">
                        <?= nl2br(htmlspecialchars($p['conteudo'])) ?>
                    </div>
                    <form method="post" class="post-footer">
                        <button type="submit" name="like_post" value="<?= $p['id'] ?>" class="btn-like <?= $curtiu ? 'liked' : '' ?>">
                            <?= $curtiu ? '💜' : '♡' ?> <?= $p['curtidas'] ?>
                        </button>
                    </form>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>

</body>
</html>