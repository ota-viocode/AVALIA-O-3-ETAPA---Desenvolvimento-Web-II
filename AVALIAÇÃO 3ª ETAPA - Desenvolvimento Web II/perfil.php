<?php
header("Cache-Control: no-cache, no-store, must-revalidate");
session_start();
if (!isset($_SESSION['user_session'])) { header("Location: index.php"); exit; }

require_once 'controle/entrada.php';
require_once 'modelos/usuarios.php';

$userModel = new User($pdo);
$msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $auth = new LoginController($pdo);
    $msg = $auth->atualizar();
}

$me = $userModel->getById($_SESSION['user_session']['id']);
$foto = $me['foto'] ? "assets/uploads/".$me['foto'] : "https://cdn-icons-png.flaticon.com/512/847/847969.png";
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Meu Perfil</title>
    <link rel="stylesheet" href="assets/css/estilo.css">
</head>
<body class="app-body">
    <nav class="sidebar">
        <div class="brand">SocialNoxu</div>
        <a href="feed.php">🏠 Início</a>
        <a href="pesquisa.php">🔍 Pesquisar</a>
        <a href="perfil.php" class="active">👤 Perfil</a>
        <a href="logout.php" class="logout">🚪 Sair</a>
    </nav>

    <main class="content">
        <div class="profile-card" style="background:var(--bg-card); padding:2rem; border-radius:10px; border:1px solid var(--border);">
            <div class="profile-header">
                <img src="<?= $foto ?>" class="avatar-large">
                <h2><?= htmlspecialchars($me['nome']) ?></h2>
                <p>@<?= htmlspecialchars($me['username']) ?></p>
            </div>
            
            <?php if($msg): ?><div class="alert success"><?= $msg ?></div><?php endif; ?>

            <form method="post" enctype="multipart/form-data" class="edit-form">
                <label>Foto de Perfil</label>
                <input type="file" name="foto" accept="image/*">
                
                <label>Nome</label>
                <input type="text" name="name" value="<?= htmlspecialchars($me['nome']) ?>" required>
                
                <label>Username</label>
                <input type="text" name="username" value="<?= htmlspecialchars($me['username']) ?>" required>
                
                <label>Gênero</label>
                <select name="gender">
                    <option value="masculino" <?= ($me['genero']=='masculino')?'selected':'' ?>>Masculino</option>
                    <option value="feminino" <?= ($me['genero']=='feminino')?'selected':'' ?>>Feminino</option>
                    <option value="outro" <?= ($me['genero']=='outro')?'selected':'' ?>>Outro</option>
                </select>

                <div class="disabled-info">
                    Email: <?= $me['email'] ?> (Não alterável)
                </div>

                <button type="submit" class="btn-accent" style="width:100%; margin-top:20px;">Salvar Alterações</button>
            </form>
        </div>
    </main>
</body>
</html>