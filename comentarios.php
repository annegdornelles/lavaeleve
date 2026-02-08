<?php
session_start();

if (!isset($_SESSION['usuarioId'])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . '/vendor/autoload.php';
use Model\AvaliacoesModel;
use Model\UsuariosModel;

$filtroAssunto = $_GET['assunto'] ?? '';

$avaliacoesModel = new AvaliacoesModel();
$avaliacoes = $avaliacoesModel->loadAll();

if (!empty($filtroAssunto)) {
    $avaliacoes = array_filter($avaliacoes, function($a) use ($filtroAssunto) {
        return $a->getAssunto() === $filtroAssunto;
    });
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Comentários - Lave e Leve</title>
    <link rel="stylesheet" href="src/css/styleAvaliacoes.css">
</head>
<body>
    <header>
        <a href="index.php" class="btn-voltar">← Página Inicial</a>
        <h1>🧺 Lave e Leve - Comentários</h1>
        <h3>Bem-vindo(a), <?= htmlspecialchars($_SESSION['usuarioNome']); ?>!</h3>
    </header>

    <main class="comentarios-container">

        <!-- FILTRO -->
        <section class="filtro-comentarios">
            <form method="GET" action="">
                <label for="assunto">Filtrar por assunto:</label>
                <select name="assunto" id="assunto" onchange="this.form.submit()">
                    <option value="">Todos</option>
                    <option value="Atendimento" <?= $filtroAssunto === 'Atendimento' ? 'selected' : ''; ?>>Atendimento</option>
                    <option value="Pontualidade" <?= $filtroAssunto === 'Pontualidade' ? 'selected' : ''; ?>>Pontualidade</option>
                    <option value="Lavagem" <?= $filtroAssunto === 'Lavagem' ? 'selected' : ''; ?>>Qualidade da lavagem</option>
                    <option value="Serviços Extras" <?= $filtroAssunto === 'Serviços Extras' ? 'selected' : ''; ?>>Serviços extras</option>
                    <option value="Preço" <?= $filtroAssunto === 'Preço' ? 'selected' : ''; ?>>Preço</option>
                    <option value="Geral" <?= $filtroAssunto === 'Geral' ? 'selected' : ''; ?>>Geral</option>
                    <option value="Outro" <?= $filtroAssunto === 'Outro' ? 'selected' : ''; ?>>Outro</option>
                </select>
            </form>
        </section>

        <section class="lista-comentarios">
            <h2>📋 Comentários de Clientes</h2>
            <?php
if (!empty($avaliacoes)) {
    foreach ($avaliacoes as $avaliacao) {
        $usuario = new UsuariosModel();
        $usuario->loadById($avaliacao->getClientesId());
        $nomeCliente = $usuario->getNome();

        echo '<div class="comentario-card">';
        echo '<p><strong>👤 Cliente:</strong> ' . htmlspecialchars($nomeCliente) . '</p>';
        echo '<p><strong>📌 Assunto:</strong> ' . htmlspecialchars($avaliacao->getAssunto()) . '</p>';
        echo '<p><strong>⭐ Nota:</strong> ' . htmlspecialchars($avaliacao->getNota()) . '/5</p>';
        echo '<p><strong>💬 Comentário:</strong> ' . nl2br(htmlspecialchars($avaliacao->getComentario())) . '</p>';

        // Botão de excluir apenas se for o próprio cliente
        if ($avaliacao->getClientesId() == $_SESSION['usuarioId']) {
            echo '<form method="POST" action="src/controller/avaliacoesController.php?action=excluir" 
                      onsubmit="return confirm(\'Tem certeza que deseja excluir este comentário?\');">';
            echo '<input type="hidden" name="id" value="' . $avaliacao->getId() . '">';
            echo '<button type="submit" class="btn-excluir">❌ Excluir</button>';
            echo '</form>';
        }

        echo '</div>';
    }
} else {
    echo '<p>Nenhum comentário encontrado para este assunto.</p>';
}
?>

        </section>

        <section class="form-comentario">
            <h2>✍️ Deixe seu comentário</h2>
            <form method="POST" action="src/controller/avaliacoesController.php?action=criar">
                <label for="assunto">📌 Assunto:</label>
                <select id="assunto" name="assunto" required>
                    <option value="Atendimento">Atendimento</option>
                    <option value="Pontualidade">Pontualidade</option>
                    <option value="Lavagem">Qualidade da lavagem</option>
                    <option value="Serviços Extras">Serviços extras</option>
                    <option value="Preço">Preço</option>
                    <option value="Geral">Geral</option>
                    <option value="Outro">Outro</option>
                </select><br><br>

                <label for="nota">⭐ Nota (1 a 5):</label>
                <input type="number" id="nota" name="nota" min="1" max="5" required><br><br>

                <label for="comentario">💬 Comentário:</label><br>
                <textarea id="comentario" name="comentario" rows="4" required></textarea><br><br>

                <button type="submit">✅ Enviar Comentário</button>
            </form>
        </section>

    </main>
</body>
</html>
