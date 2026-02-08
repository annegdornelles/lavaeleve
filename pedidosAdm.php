<?php
session_start();

if (!isset($_SESSION['adminId'])) {
    header('Location: loginAdmin.php');
    exit;
}

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/src/controller/pedidosController.php';
use Model\PedidosModel;

$pedidoModel = new PedidosModel();
$pedidos = $pedidoModel->loadAll();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Gerenciar Pedidos - Admin</title>
    <link rel="stylesheet" href="src/css/styleMeusPedidos.css">
</head>
<body>
    <header class="header">
        <a href="index.php" class="btn-voltar">← Página Inicial</a>
        <h1 class="header-title">📋 Gerenciar Pedidos</h1>
        <h3 class="header-subtitle">Bem-vindo(a), <?= $_SESSION['adminNome']; ?>!</h3>
    </header>

    <main class="pedidos-container">
        <?php
        if (!empty($pedidos)) {
            foreach ($pedidos as $pedido) {
                echo '<div class="pedido-card">';
                echo '<h3 class="pedido-id">Pedido #' . $pedido->getId() . '</h3>';
                echo '<p class="pedido-info"><span class="pedido-label">Cliente ID:</span> ' . $pedido->getClienteId() . '</p>';
                echo '<p class="pedido-info"><span class="pedido-label">Entrega:</span> '
                    . date('d/m/Y H:i', strtotime($pedido->getDataPedido() . ' ' . $pedido->getHoraEntrega())) . '</p>';
                echo '<p class="pedido-info"><span class="pedido-label">Retirada:</span> '
                    . date('d/m/Y H:i', strtotime($pedido->getDataDevolucao() . ' ' . $pedido->getHoraRetirada())) . '</p>';
                echo '<p class="pedido-info"><span class="pedido-label">Passar roupas:</span> '
                    . ($pedido->getPassarRoupas() ? "Sim (+R$10)" : "Não") . '</p>';
                echo '<p class="pedido-info"><span class="pedido-label">Separar cores:</span> '
                    . ($pedido->getSepararCores() ? "Sim (+R$20)" : "Não") . '</p>';

                $status = $pedido->getStatus();
                echo '<p class="pedido-status"><span class="pedido-label">Status:</span> ' . ucfirst($status) . '</p>';

                if ($status === 'pendente') {
                    echo '<a href="src/controller/pedidosController.php?action=atualizarStatus&id=' . $pedido->getId() . '&status=aceito" class="btn-aceitar">✔ Aceitar</a>';
                    echo '<a href="src/controller/pedidosController.php?action=atualizarStatus&id=' . $pedido->getId() . '&status=recusado" class="btn-recusar">❌ Recusar</a>';
                } elseif ($status === 'aceito') {
                    echo '<a href="src/controller/pedidosController.php?action=atualizarStatus&id=' . $pedido->getId() . '&status=pronto" class="btn-pronto">✅ Marcar como Pronto</a>';
                }

                echo '</div>';
            }
        } else {
            echo '<p class="nenhum-pedido-msg">Nenhum pedido cadastrado.</p>';
        }
        ?>
    </main>
</body>
</html>
