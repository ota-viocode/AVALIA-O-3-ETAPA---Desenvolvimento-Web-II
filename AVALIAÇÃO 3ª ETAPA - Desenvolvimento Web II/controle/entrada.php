<?php
// controllers/LoginController.php
require_once 'config/database.php';
require_once 'modelos/usuarios.php';

class LoginController {
    private $userModel;

    public function __construct($pdo) {
        $this->userModel = new User($pdo);
    }

    public function login() {

        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $senha = $_POST['password'];

        if (empty($email) || empty($senha)) {
            return "Preencha todos os campos.";
        }

        $user = $this->userModel->autenticar($email, $senha);

        if ($user) {
            if (session_status() === PHP_SESSION_NONE) session_start();
            $_SESSION['user_session'] = $user;
            header("Location: feed.php");
            exit;
        }
        return "Email ou senha incorretos.";
    }

    public function registrar() {

        $dados = [
            'nome' => trim(strip_tags($_POST['name'] ?? '')),
            'username' => trim(strip_tags($_POST['username'] ?? '')),
            'email' => filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL),
            'senha' => $_POST['password'] ?? '',
            'nascimento' => $_POST['birth'] ?? '',
            'genero' => $_POST['gender'] ?? ''
        ];
        
        $confirmarSenha = $_POST['password_confirm'] ?? '';

        if (empty($dados['nome']) || empty($dados['username']) || empty($dados['email']) || 
            empty($dados['senha']) || empty($dados['nascimento']) || empty($dados['genero'])) {
            return "Todos os campos são obrigatórios.";
        }

        if (!filter_var($dados['email'], FILTER_VALIDATE_EMAIL)) {
            return "O formato do e-mail é inválido.";
        }

        if (!preg_match("/^[a-zA-ZÀ-ÿ\s]+$/", $dados['nome'])) {
            return "O nome deve conter apenas letras e espaços.";
        }

        if (!preg_match("/^[a-zA-Z0-9_]+$/", $dados['username'])) {
            return "O usuário deve conter apenas letras, números e underline (sem espaços).";
        }

        if (strlen($dados['senha']) < 6) {
            return "A senha deve ter no mínimo 6 caracteres.";
        }
        if (!preg_match("/[A-Z]/", $dados['senha'])) {
            return "A senha deve conter pelo menos uma letra maiúscula.";
        }
        if (!preg_match("/[0-9]/", $dados['senha'])) {
            return "A senha deve conter pelo menos um número.";
        }

        if ($dados['senha'] !== $confirmarSenha) {
            return "A senha e a confirmação não conferem.";
        }

        if (!strtotime($dados['nascimento']) || strtotime($dados['nascimento']) > time()) {
            return "Data de nascimento inválida.";
        }

        $generosPermitidos = ['masculino', 'feminino', 'outro'];
        if (!in_array($dados['genero'], $generosPermitidos)) {
            return "Selecione um gênero válido.";
        }

        if ($this->userModel->criar($dados)) {
            header("Location: index.php?msg=criado");
            exit;
        } else {
            return "Este Email ou Nome de Usuário já estão em uso.";
        }
    }

    public function atualizar() {
        $id = $_SESSION['user_session']['id'];

        $nome = trim(strip_tags($_POST['name']));
        $username = trim(strip_tags($_POST['username']));
        $genero = $_POST['gender'];

        if (empty($nome) || empty($username)) return "Nome e Usuário são obrigatórios.";
        if (!preg_match("/^[a-zA-ZÀ-ÿ\s]+$/", $nome)) return "Nome inválido.";
        if (!preg_match("/^[a-zA-Z0-9_]+$/", $username)) return "Username inválido.";

        $this->userModel->atualizarPerfil($id, $nome, $username, $genero);

        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === 0) {
            if ($_FILES['foto']['size'] > 2 * 1024 * 1024) return "Foto muito grande (Máx 2MB).";
            
            $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
            $novoNomeFoto = "perfil_" . $id . "_" . time() . "." . $ext;
            
            if (!is_dir("assets/uploads/")) mkdir("assets/uploads/");

            if (move_uploaded_file($_FILES['foto']['tmp_name'], "assets/uploads/" . $novoNomeFoto)) {
                $this->userModel->salvarNovaFoto($id, $novoNomeFoto);
                $_SESSION['user_session']['foto'] = $novoNomeFoto;
            }
        }
        
        $_SESSION['user_session']['nome'] = $nome;
        $_SESSION['user_session']['username'] = $username;
        
        return "Perfil atualizado com sucesso!";
    }

    public function logout() {
        session_start();
        session_unset();
        session_destroy();
        header("Location: index.php");
        exit;
    }
}
?>