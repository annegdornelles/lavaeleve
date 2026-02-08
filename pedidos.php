<?php
session_start();
if (!isset($_SESSION['usuarioId'])) {
    header('Location: login.php'); 
    exit;
}
$hoje = date('Y-m-d'); // para impedir datas passadas
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Agendar Pedido - Lave e Leve</title>
    <link rel="stylesheet" href="src/css/styleServicos.css">
</head>
<body>
    <header>
        <a href="index.php" class="btn-voltar">← Página Inicial</a>
        <h1>🧺 Lave e Leve - Agendamento</h1>
        <h3>Bem-vindo(a), <?php echo $_SESSION['usuarioNome']; ?>!</h3>
        <?php
        if(isset($_SESSION['msg'])){
            echo "<p class='msg'>{$_SESSION['msg']}</p>";
            unset($_SESSION['msg']);
        }
        ?>
    </header>

    <main class="agendamento-container">
        <div class="calendar-area">
            <h2>📅 Escolha as datas</h2>
            
            <form id="formAgendamento" method="POST" action="src/controller/pedidosController.php?action=criar">
                <label for="dataPedido">📥 Data e hora da entrega das roupas:</label><br>
                <input type="date" id="dataPedido" name="dataEntrega" required min="<?php echo $hoje; ?>">
                <input type="time" id="horaEntrega" name="horaEntrega" required><br><br>

                <label for="dataDevolucao">📤 Data e hora da retirada das roupas:</label><br>
                <input type="date" id="dataDevolucao" name="dataRetirada" required min="<?php echo $hoje; ?>">
                <input type="time" id="horaRetirada" name="horaRetirada" required><br><br>

                <label>
                    <input type="checkbox" name="passarRoupas" id="passarRoupas" value="1"> ✨ Passar roupas (+R$10)
                </label><br>
                <label>
                    <input type="checkbox" name="separarCores" id="separarCores" value="1"> 🎨 Separar cores (+R$20)
                </label><br><br>

                <div id="roupasExtras" style="display:none; margin-bottom:15px;">
                    <h3>Descreva as roupas para separar cores:</h3>
                    <div id="roupaLista"></div>
                    <button type="button" id="addRoupa">➕ Adicionar roupa</button>
                </div>

                <button type="submit">✅ Confirmar Agendamento</button>
            </form>
        </div>

        <div class="info-area">
            <h2>ℹ️ Informações</h2>
            <p>Selecione o dia e o horário que deseja entregar suas roupas.</p>
            <p>Depois, escolha também o dia e o horário de retirada.</p>
            <p>Escolha serviços extras se desejar. O preço será atualizado no pedido.</p>
        </div>
    </main>

    <script>
        const separarCoresCheckbox = document.getElementById('separarCores');
        const roupasExtras = document.getElementById('roupasExtras');
        const addRoupaBtn = document.getElementById('addRoupa');
        const roupaLista = document.getElementById('roupaLista');
        let count = 0;

        separarCoresCheckbox.addEventListener('change', function() {
            roupasExtras.style.display = this.checked ? 'block' : 'none';
            document.querySelectorAll('#roupasExtras input').forEach(input => {
                input.required = this.checked;
            });
            if (this.checked && roupaLista.children.length === 0) {
                addRoupa();
            }
        });

        function addRoupa() {
            const div = document.createElement('div');
            div.classList.add('roupa-item');
            div.innerHTML = `
                <input type="text" name="roupas[${count}][cor]" placeholder="Cor" required>
                <input type="text" name="roupas[${count}][tecido]" placeholder="Tecido" required>
                <button type="button" class="removeRoupa">❌</button>
            `;
            roupaLista.appendChild(div);

            div.querySelector('.removeRoupa').addEventListener('click', function() {
                roupaLista.removeChild(div);
            });

            count++;
        }

        addRoupaBtn.addEventListener('click', addRoupa);
    </script>
</body>
</html>
