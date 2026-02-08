<?php
session_start();
ob_start();

// Limpa sessão antiga
$_SESSION = [];
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params['path'], $params['domain'],
        $params['secure'], $params['httponly']
    );
}
session_destroy();


require_once __DIR__ . '/../../vendor/autoload.php';

use Model\AdminModel;
use Model\PedidosModel;
use Model\AvaliacoesModel;
use Model\UsuariosModel;

class AdminController {

    public function login() {
        if ($_POST) {
            $email = $_POST['email'] ?? '';
            $senha = $_POST['senha'] ?? '';

            $adminModel = new AdminModel();
            $admins = $adminModel->loadAll();

            foreach ($admins as $admin) {
                if ($admin->getEmail() === $email && $admin->getSenha() === $senha) {
                    $_SESSION['adminId'] = $admin->getId();
                    $_SESSION['adminNome'] = $admin->getNome();
                    header('Location: ../../paginaAdm.php');
                    exit;
                }
            }

            header('Location: ../../loginAdm.php?erro=1');
            exit;
        }

        header('Location: ../../loginAdm.php');
        exit;
    }

    public function logout() {
        session_start();
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
        header('Location: ../../loginAdm.php');
        exit;
    }

    public function alterarPedido() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $pedidoId = $_POST['pedidoId'] ?? null;
            $status = $_POST['status'] ?? null;

            if ($pedidoId && $status) {
                $pedido = new PedidosModel();
                $pedido->loadById($pedidoId);
                $pedido->setStatus($status);
                $pedido->save();

                header('Location: ../../pedidosAdm.php?sucesso=1');
                exit;
            }
        }
        header('Location: ../../pedidosAdm.php?erro=1');
        exit;
    }

    public function responderComentario() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $comentarioId = $_POST['comentarioId'] ?? null;
            $resposta = $_POST['resposta'] ?? '';

            if ($comentarioId && $resposta) {
                $avaliacao = new AvaliacoesModel();
                $avaliacao->loadById($comentarioId);

                $avaliacao->setComentario($avaliacao->getComentario() . "\n\n📌 Resposta do administrador: " . $resposta);
                $avaliacao->save();

                header('Location: ../../adm/comentariosAdm.php?sucesso=1');
                exit;
            }
        }
        header('Location: ../../adm/comentariosAdm.php?erro=1');
        exit;
    }

    public function listarClientes() {
        $usuario = new UsuariosModel();
        return $usuario->loadAll();
    }
}

$controller = new AdminController();

$action = $_GET['action'] ?? null;

switch ($action) {
    case 'login':
        $controller->login();
        break;
    case 'logout':
        $controller->logout();
        break;
    case 'alterarPedido':
        $controller->alterarPedido();
        break;
    case 'responderComentario':
        $controller->responderComentario();
        break;
    case 'listarClientes':
        $clientes = $controller->listarClientes();
        foreach ($clientes as $c) {
            echo "👤 " . $c->getNome() . " - 📧 " . $c->getEmail() . "<br>";
        }
        break;
    default:
        header('Location: ../../loginAdm.php');
        exit;
}
