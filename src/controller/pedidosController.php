<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../vendor/autoload.php';
use Model\PedidosModel;
use Model\RoupasModel;

class PedidosController {

    public function criar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: ../../pedidos.php");
            exit;
        }

        if (!isset($_SESSION['usuarioId'])) {
            header("Location: ../../login.php");
            exit;
        }

        $clienteId = $_SESSION['usuarioId'];
        $admId = 1;
        $separarCores = isset($_POST['separarCores']);
        $passarRoupas = isset($_POST['passarRoupas']);

        $dataEntregaRaw = $_POST['dataEntrega'] ?? '';
        $horaEntregaRaw = $_POST['horaEntrega'] ?? '';
        $dataRetiradaRaw = $_POST['dataRetirada'] ?? '';
        $horaRetiradaRaw = $_POST['horaRetirada'] ?? '';

        if (empty($dataEntregaRaw) || empty($horaEntregaRaw) || empty($dataRetiradaRaw) || empty($horaRetiradaRaw)) {
            $_SESSION['msg'] = "Por favor, preencha datas e horários corretamente!";
            header("Location: ../../pedidos.php");
            exit;
        }

        $dataPedido    = date('Y-m-d', strtotime("$dataEntregaRaw $horaEntregaRaw"));
        $horaEntrega   = date('H:i:s', strtotime("$dataEntregaRaw $horaEntregaRaw"));
        $dataDevolucao = date('Y-m-d', strtotime("$dataRetiradaRaw $horaRetiradaRaw"));
        $horaRetirada  = date('H:i:s', strtotime("$dataRetiradaRaw $horaRetiradaRaw"));

        $pedidoDateTime  = date('Y-m-d H:i:s', strtotime("$dataPedido $horaEntrega"));
        $devolucaoDateTime = date('Y-m-d H:i:s', strtotime("$dataDevolucao $horaRetirada"));
        $dataAtual = date('Y-m-d H:i:s');

        if ($pedidoDateTime < $dataAtual || $devolucaoDateTime < $dataAtual) {
            $_SESSION['msg'] = "Datas não podem ser anteriores à atual!";
            header("Location: ../../pedidos.php");
            exit;
        }

        if (strtotime($devolucaoDateTime) <= strtotime($pedidoDateTime)) {
            $_SESSION['msg'] = "Deve ter no mínimo uma hora entre entrega e retirada!";
            header("Location: ../../pedidos.php");
            exit;
        }

        $pedido = new PedidosModel();
        $pedido->setClienteId($clienteId)
               ->setAdmId($admId)
               ->setSepararCores($separarCores)
               ->setPassarRoupas($passarRoupas)
               ->setDataPedido($dataPedido)
               ->setHoraEntrega($horaEntrega)
               ->setDataDevolucao($dataDevolucao)
               ->setHoraRetirada($horaRetirada)
               ->setStatus('pendente'); // Status padrão

        try {
            $pedido->save();
        } catch (\Exception $e) {
            $_SESSION['msg'] = "Erro ao salvar pedido: " . $e->getMessage();
            header("Location: ../../pedidos.php");
            exit;
        }

        $pedidoId = $pedido->getId();

        // Salvar roupas extras
        if ($separarCores && !empty($_POST['roupas']) && is_array($_POST['roupas'])) {
            foreach ($_POST['roupas'] as $r) {
                $cor = trim($r['cor'] ?? '');
                $tecido = trim($r['tecido'] ?? '');
                if ($cor !== '' || $tecido !== '') {
                    $roupa = new RoupasModel();
                    $roupa->setCor($cor);
                    $roupa->setTecido($tecido);
                    $roupa->setPedidosId($pedidoId);
                    $roupa->save();
                }
            }
        }

        header("Location: ../../meusPedidos.php");
        exit;
    }

    public function meusPedidos() {
        if (!isset($_SESSION['usuarioId'])) return [];

        $clienteId = $_SESSION['usuarioId'];
        $pedidoModel = new PedidosModel();
        $todosPedidos = $pedidoModel->loadAll();

        return array_filter($todosPedidos, function($p) use ($clienteId) {
            return $p->getClienteId() == $clienteId;
        });
    }

    public function excluir() {
        if (!isset($_GET['id'])) {
            header("Location: ../../meusPedidos.php");
            exit;
        }

        $pedidoId = $_GET['id'];
        $pedido = new PedidosModel();
        $pedido->setId($pedidoId);

        try {
            $pedido->delete();
            $_SESSION['msg'] = "Pedido #$pedidoId excluído com sucesso!";
        } catch (\Exception $e) {
            $_SESSION['msg'] = "Erro ao excluir pedido: " . $e->getMessage();
        }

        header("Location: ../../meusPedidos.php");
        exit;
    }

    public function atualizarStatus() {
        if (!isset($_GET['id']) || !isset($_GET['status'])) {
            header("Location: ../../pedidosAdm.php");
            exit;
        }

        $pedidoId = (int) $_GET['id'];
        $novoStatus = $_GET['status'];

        $pedido = new PedidosModel();
        $pedido->loadById($pedidoId);
        $pedido->setStatus($novoStatus);

        try {
            $pedido->save();
            $_SESSION['msg'] = "Status do pedido #$pedidoId atualizado para $novoStatus!";
        } catch (\Exception $e) {
            $_SESSION['msg'] = "Erro ao atualizar status: " . $e->getMessage();
        }

        header("Location: ../../pedidosAdm.php");
        exit;
    }
}

$controller = new PedidosController();
$action = $_GET['action'] ?? '';

if ($action === 'criar') {
    $controller->criar();
} elseif ($action === 'excluir') {
    $controller->excluir();
} elseif ($action === 'atualizarStatus') {
    $controller->atualizarStatus();
}
