<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Usuário</title>
    <link rel="stylesheet" href="src/css/styleLogin.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&family=Open+Sans:wght@300;400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.0/css/all.min.css" integrity="sha512-9xKTRVabjVeZmc+GUW8GgSmcREDunMM+Dt/GrzchfN8tkwHizc5RP4Ok/MXFFy5rIjJjzhndFScTceq5e6GvVQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body class="form-page">
    <a class="arrow" href="index.php" aria-current="page">
        <i class="fa-solid fa-arrow-left" style="color: #63E6BE;"></i>
    </a>
    <div class="form-container">
        <h2 class="form-title">Cadastrar Usuário</h2>
        <form class="form-content" action="src/controller/usuariosController.php?action=cadastrar" method="post">
            <?php
            if(isset($_GET['erro'])) {
                echo '<div class="alert alert-danger" role="alert"> Erro de cadastro.</div>';
            }
            if(isset($_SESSION['msg'])) {
                echo '<p class="sucesso">'.$_SESSION['msg'].'</p>';
                unset($_SESSION['msg']);
            }
            ?>

            <label class="form-label">Nome:</label>
            <input type="text" name="nome" required class="form-input"><br>

            <label class="form-label">CPF:</label>
            <input type="text" name="cpf" id="cpf" maxlength="14" required class="form-input"><br>

            <label class="form-label">Telefone:</label>
            <input type="text" name="telefone" id="telefone" maxlength="15" required class="form-input"><br>

            <label class="form-label">Email:</label>
            <input type="email" name="email" required class="form-input"><br>

            <label class="form-label">Senha:</label>
            <input type="password" name="senha" required class="form-input"><br>

            <button type="submit" class="btn-submit">Cadastrar</button>
        </form>
        <a href="login.php" class="btn-cancel">Ir para Login</a>
    </div>

    <script>
        // Máscara CPF
        const cpfInput = document.getElementById('cpf');
        cpfInput.addEventListener('input', () => {
            let cpf = cpfInput.value.replace(/\D/g, ''); // remove tudo que não for número
            if (cpf.length > 3 && cpf.length <= 6) {
                cpf = cpf.replace(/(\d{3})(\d+)/, "$1.$2");
            } else if (cpf.length > 6 && cpf.length <= 9) {
                cpf = cpf.replace(/(\d{3})(\d{3})(\d+)/, "$1.$2.$3");
            } else if (cpf.length > 9) {
                cpf = cpf.replace(/(\d{3})(\d{3})(\d{3})(\d{1,2})/, "$1.$2.$3-$4");
            }
            cpfInput.value = cpf;
        });

        // Máscara Telefone
        const telInput = document.getElementById('telefone');
        telInput.addEventListener('input', () => {
            let tel = telInput.value.replace(/\D/g, '');
            if (tel.length <= 10) {
                tel = tel.replace(/(\d{2})(\d{4})(\d{0,4})/, "($1) $2-$3");
            } else {
                tel = tel.replace(/(\d{2})(\d{5})(\d{0,4})/, "($1) $2-$3");
            }
            telInput.value = tel;
        });
    </script>
</body>
</html>