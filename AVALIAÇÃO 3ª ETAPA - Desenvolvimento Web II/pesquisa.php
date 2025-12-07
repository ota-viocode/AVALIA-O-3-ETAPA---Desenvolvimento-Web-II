<?php
header("Cache-Control: no-cache, no-store, must-revalidate");
session_start();
if (!isset($_SESSION['user_session'])) { header("Location: index.php"); exit; }

require_once 'config/database.php';
require_once 'modelos/usuarios.php';

$userModel = new User($pdo);
$meuId = $_SESSION['user_session']['id'];
$resultados = [];

if (isset($_POST['toggle_follow'])) {
    $userModel->toggleSeguir($meuId, $_POST['target_id']);
}

// Busca
$termo = $_GET['q'] ?? '';
if ($termo) {
    $resultados = $userModel->buscar($termo, $meuId);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Explorar</title>
    <link rel="stylesheet" href="assets/css/estilo.css">
    <script>window.onpageshow = function(e){ if(e.persisted) window.location.reload(); }</script>
</head>
<body class="app-body">
    <nav class="sidebar">
        <div class="brand">SocialNoxu</div>
        <a href="feed.php">🏠 Início</a>
        <a href="pesquisa.php" class="active">🔍 Pesquisar</a>
        <a href="perfil.php">👤 Perfil</a>
        <a href="logout.php" class="logout">🚪 Sair</a>
    </nav>

    <main class="content">
        <div class="search-bar">
            <form method="get">
                <input type="text" name="q" placeholder="Buscar usuários..." value="<?= htmlspecialchars($termo) ?>">
                <button type="submit">Buscar</button>
            </form>
        </div>

        <div class="results-grid">
            <?php if($termo && empty($resultados)): ?>
                <p>Ninguém encontrado.</p>
            <?php endif; ?>

            <?php foreach($resultados as $u): 
                $foto = $u['foto'] ? "assets/uploads/".$u['foto'] : "https://cdn-icons-png.flaticon.com/512/847/847969.png";
                $seguindo = $userModel->jaSegue($meuId, $u['id']);
            ?>
            <div class="user-card">
                <img src="<?= $foto ?>" class="avatar-medium">
                <h3><?= htmlspecialchars($u['nome']) ?></h3>
                <span>@<?= htmlspecialchars($u['username']) ?></span>
                
                <form method="post">
                    <input type="hidden" name="target_id" value="<?= $u['id'] ?>">
                    <button type="submit" name="toggle_follow" class="btn-follow <?= $seguindo ? 'following' : '' ?>">
                        <?= $seguindo ? 'Deixar de Seguir' : 'Seguir' ?>
                    </button>
                </form>
            </div>
            <?php endforeach; ?>
        </div>
    </main>
</body>
</html>