<?php
session_start();

if (!isset($_SESSION['usuarioId'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/src/controller/pedidosController.php';
use Model\PedidosModel;

$pedidoController = new PedidosController();
$meusPedidos = $pedidoController->meusPedidos();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Meus Pedidos - Lave e Leve</title>
    <link rel="stylesheet" href="src/css/styleMeusPedidos.css">
</head>
<body>
    <header class="header">
        <a href="index.php" class="btn-voltar">← Página Inicial</a>
        <h1 class="header-title">🧺 Meus Pedidos</h1>
        <h3 class="header-subtitle">Bem-vindo(a), <?= $_SESSION['usuarioNome']; ?>!</h3>
    </header>

    <main class="meus-pedidos-container">
       <?php
if (!empty($meusPedidos)) {
    foreach ($meusPedidos as $pedido) {
        echo '<div class="pedido-card">';
        echo '<h3 class="pedido-id">Pedido #' . $pedido->getId() . '</h3>';
        echo '<p class="pedido-info"><span class="pedido-label">Entrega:</span> '
            . date('d/m/Y H:i', strtotime($pedido->getDataPedido() . ' ' . $pedido->getHoraEntrega()))
            . '</p>';
        echo '<p class="pedido-info"><span class="pedido-label">Retirada:</span> '
            . date('d/m/Y H:i', strtotime($pedido->getDataDevolucao() . ' ' . $pedido->getHoraRetirada()))
            . '</p>';
        echo '<p class="pedido-info"><span class="pedido-label">Passar roupas:</span> '
            . ($pedido->getPassarRoupas() ? "Sim (+R$10)" : "Não") . '</p>';
        echo '<p class="pedido-info"><span class="pedido-label">Separar cores:</span> '
            . ($pedido->getSepararCores() ? "Sim (+R$20)" : "Não") . '</p>';
        echo '<a href="src/controller/pedidosController.php?action=excluir&id=' . $pedido->getId() . '" '
            . 'onclick="return confirm(\'Tem certeza que deseja excluir o pedido #' . $pedido->getId() . '?\');" '
            . 'class="btn-excluir">❌ Excluir</a>';
        echo '</div>';
    }
} else {
    echo '<p class="nenhum-pedido-msg">Você ainda não tem pedidos agendados.</p>';
}
?>

    </main>
</body>
</html>
