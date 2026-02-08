<?php

session_start();

if (!(isset($_SESSION['admID']))){
    header("location: index.php");
}

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Administrativo - Lava e Leve</title>
    <link rel="stylesheet" href="src/css/stylePaginaAdm.css">
</head>
<body>
    <header class="header">
        <div class="header-content">
            <div class="logo-section">
                <div class="logo">LL</div>
                <div class="brand-text">
                    <h1 class="brand-name">Lava e Leve</h1>
                    <p class="brand-subtitle">Sistema Administrativo</p>
                </div>
            </div>
            
            <div class="user-section">
                <div class="admin-info">
                    <div class="admin-name">Administrador</div>
                    <div class="admin-role">Painel de Controle</div>
                </div>
                <button class="logout-btn" onclick="handleLogout()">
                    Sair
                </button>
            </div>
        </div>
    </header>

    <main class="main-content">
        <div class="page-title">
            <h1>Painel Administrativo</h1>
            <p>Gerencie todos os aspectos do seu negócio em um só lugar</p>
        </div>

        <div class="cards-container">
            <button class="card" onclick="handleViewOrders()">
                <div class="card-icon">📋</div>
                <h3>Veja os Pedidos</h3>
                <p>Visualize e gerencie todos os pedidos recebidos. Acompanhe o status de cada serviço e mantenha seus clientes informados.</p>
            </button>

            <button class="card" onclick="handleRespondComments()">
                <div class="card-icon">💬</div>
                <h3>Responda Comentários</h3>
                <p>Interaja com seus clientes respondendo aos comentários e avaliações. Mantenha um bom relacionamento e melhore sua reputação.</p>
            </button>

            <button class="card" onclick="handleClientList()">
                <div class="card-icon">👥</div>
                <h3>Lista de Clientes</h3>
                <p>Acesse informações completas de todos os seus clientes. Histórico de pedidos, preferências e dados de contato.</p>
            </button>
        </div>
    </main>

    <script src="admin.js"></script>
</body>
</html>