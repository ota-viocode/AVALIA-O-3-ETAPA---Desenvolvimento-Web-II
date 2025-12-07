<?php
require_once 'controle/entrada.php';

$erro = "";

$old = [
    'name' => '', 
    'username' => '', 
    'email' => '', 
    'birth' => '', 
    'gender' => '',
    'password' => '', 
    'password_confirm' => '' 
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old = $_POST;
    
    $auth = new LoginController($pdo);
    $erro = $auth->registrar();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastro - SocialDark</title>
    <link rel="stylesheet" href="assets/css/estilo.css">
</head>
<body class="bg-auth">
    <div class="auth-card">
        <h1 class="logo-text">SocialDark</h1>
        <h2>Criar Conta</h2>
        
        <?php if($erro): ?>
            <div class="alert error"><?= $erro ?></div>
        <?php endif; ?>
        
        <form method="post">
            <input type="text" name="name" placeholder="Nome Completo" value="<?= htmlspecialchars($old['name']) ?>" required>
            <input type="text" name="username" placeholder="Usuário (sem espaços)" value="<?= htmlspecialchars($old['username']) ?>" required>
            <input type="email" name="email" placeholder="E-mail" value="<?= htmlspecialchars($old['email']) ?>" required>
            
            <div class="row">
                <input type="password" name="password" placeholder="Senha (Min 6, Maiúscula, Número)" value="<?= htmlspecialchars($old['password']) ?>" required>
                <input type="password" name="password_confirm" placeholder="Confirmar Senha" value="<?= htmlspecialchars($old['password_confirm']) ?>" required>
            </div>
            
            <div class="row">
                <input type="date" name="birth" value="<?= $old['birth'] ?>" required>
                <select name="gender" required>
                    <option value="">Gênero</option>
                    <option value="masculino" <?= ($old['gender']=='masculino')?'selected':'' ?>>Masculino</option>
                    <option value="feminino" <?= ($old['gender']=='feminino')?'selected':'' ?>>Feminino</option>
                    <option value="outro" <?= ($old['gender']=='outro')?'selected':'' ?>>Outro</option>
                </select>
            </div>

            <button type="submit" class="btn-primary">Registrar</button>
        </form>
        <p class="footer-text"><a href="index.php">Voltar ao Login</a></p>
    </div>
</body>
</html>