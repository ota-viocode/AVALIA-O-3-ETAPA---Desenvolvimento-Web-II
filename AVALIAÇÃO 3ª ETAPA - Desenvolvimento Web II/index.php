<?php
require_once 'controle/entrada.php';
$msg = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $auth = new LoginController($pdo);
    $msg = $auth->login();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Entrar - SocialNoxu</title>
    <link rel="stylesheet" href="assets/css/estilo.css">
</head>
<body class="bg-auth">
    <div class="auth-card">
        <h1 class="logo-text">SocialNoxu</h1>
        <h2>Login</h2>
        <?php if($msg): ?><div class="alert error"><?= $msg ?></div><?php endif; ?>
        <?php if(isset($_GET['msg']) && $_GET['msg']=='criado'): ?><div class="alert success">Conta criada! Faça login.</div><?php endif; ?>
        
        <form method="post">
            <div class="input-group">
                <input type="email" name="email" placeholder="Seu E-mail" required>
            </div>
            <div class="input-group">
                <input type="password" name="password" placeholder="Sua Senha" required>
            </div>
            <button type="submit" class="btn-primary">Acessar</button>
        </form>
        <p class="footer-text">Não tem conta? <a href="cadastro.php">Crie agora</a></p>
    </div>
</body>
</html>