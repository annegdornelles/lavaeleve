<?php
session_start();

require_once __DIR__ . '/../../vendor/autoload.php';
use Model\AvaliacoesModel;

class AvaliacoesController {

    // Criar avaliação
    public function criar() {
        if (!isset($_SESSION['usuarioId'])) {
            header("Location: ../../login.php");
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $assunto = $_POST['assunto'] ?? '';
            $nota = $_POST['nota'] ?? '';
            $comentario = $_POST['comentario'] ?? '';

            if (empty($assunto) || empty($nota) || empty($comentario)) {
                $_SESSION['msg'] = "Preencha todos os campos!";
                header("Location: ../../comentarios.php");
                exit;
            }

            $avaliacao = new AvaliacoesModel();
            $avaliacao->setClientesId($_SESSION['usuarioId'])
                      ->setAssunto($assunto)
                      ->setNota($nota)
                      ->setComentario($comentario);

            try {
                $avaliacao->save();
                $_SESSION['msg'] = "Comentário enviado com sucesso!";
            } catch (\Exception $e) {
                $_SESSION['msg'] = "Erro ao enviar comentário: " . $e->getMessage();
            }

            header("Location: ../../comentarios.php");
            exit;
        }
    }

    // Excluir avaliação
    public function excluir() {
        if (!isset($_SESSION['usuarioId'])) {
            header("Location: ../../login.php");
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? '';

            if (empty($id)) {
                $_SESSION['msg'] = "Comentário inválido!";
                header("Location: ../../comentarios.php");
                exit;
            }

            $avaliacao = new AvaliacoesModel();
            $avaliacao->loadById($id);

            if ($avaliacao->getClientesId() != $_SESSION['usuarioId']) {
                $_SESSION['msg'] = "Você só pode excluir seus próprios comentários!";
                header("Location: ../../comentarios.php");
                exit;
            }

            try {
                $avaliacao->delete($id);
                $_SESSION['msg'] = "Comentário excluído com sucesso!";
            } catch (\Exception $e) {
                $_SESSION['msg'] = "Erro ao excluir comentário: " . $e->getMessage();
            }

            header("Location: ../../comentarios.php");
            exit;
        }
    }
}

// Instancia o controller e chama a ação
$controller = new AvaliacoesController();

$action = $_GET['action'] ?? '';
if ($action === 'criar') {
    $controller->criar();
} elseif ($action === 'excluir') {
    $controller->excluir();
} else {
    header("Location: ../../comentarios.php");
    exit;
}
