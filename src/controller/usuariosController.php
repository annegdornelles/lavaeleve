<?php
session_start();

require_once __DIR__ . '/../../vendor/autoload.php';
use Model\UsuariosModel;

class UsuariosController {

    public function cadastrar() {
        if ($_POST) {
            $nome = $_POST['nome'];
            $email = $_POST['email'];
            $senha = $_POST['senha'];
            $telefone = $_POST['telefone'];
            $cpf = $_POST['cpf'];

            $usuario = new UsuariosModel();

            $usuariosExistentes = $usuario->loadAll();
            foreach ($usuariosExistentes as $u) {
                if ($u->getEmail() === $email) {
                    header('Location: ../../cadastro.php?erro=1');
                    exit;
                }
            }

            // Cadastro
            $usuario->setNome($nome);
            $usuario->setEmail($email);
            $usuario->setSenha($senha);
            $usuario->setTelefone($telefone);
            $usuario->setCpf($cpf);
            $usuario->save();

            header('Location: ../../login.php');
            exit;
        }
    }

    public function login() {
        if ($_POST) {
            $email = $_POST['email'];
            $senha = $_POST['senha'];

            $usuario = new UsuariosModel();
            $usuarios = $usuario->loadAll();

            foreach ($usuarios as $u) {
                //var_dump("Login ok!", $u->getEmail(), $u->getSenha(), $email, $senha);
                if ($u->getEmail() === $email && $u->getSenha() === $senha) {
                    $_SESSION['usuarioId'] = $u->getId();
                    $_SESSION['usuarioNome'] = $u->getNome();
                    header('Location: ../../index.php');
                    exit;
                }
            }

            header('Location: ../../login.php?erro=1');
            exit;
        }
    }

    public function logout() {
        session_destroy();
        header('Location: ../../login.php');
        exit;
    }

   public function editar() {
    if ($_POST) {
        $id = $_POST['id'];
        $nome = $_POST['nome'];
        $email = $_POST['email'];
        $senha = $_POST['senha'];
        $cpf = $_POST['cpf'];
        $telefone = $_POST['telefone'];

        $usuario = new UsuariosModel();
        $usuario->loadById($id);

        $usuario->setNome($nome);
        $usuario->setEmail($email);
        $usuario->setCpf($cpf);
        $usuario->setTelefone($telefone);

        if (!empty($senha)) {
            $usuario->setSenha($senha); 
        }

        $usuario->save();

        header('Location: ../../editarPerfil.php?sucesso=1');
        exit;
    }

    header('Location: ../../editarPerfil.php?erro=1');
    exit;
}

}


$controller = new UsuariosController();

if (isset($_GET['action'])) {
    $action = $_GET['action'];
    if ($action === 'cadastrar') {
        $controller->cadastrar();
    } elseif ($action === 'login') {
        $controller->login();
    } elseif ($action === 'logout') {
        $controller->logout();
    } elseif ($action === 'editar') {
        $controller->editar();
    } else {
        header('Location: ../../login.php');
        exit;
    }
} else {
    $controller->login();
}
