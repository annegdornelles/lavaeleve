<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="src/css/styleLogin.css">
     <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&family=Open+Sans:wght@300;400&display=swap" rel="stylesheet">
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.0/css/all.min.css" integrity="sha512-9xKTRVabjVeZmc+GUW8GgSmcREDunMM+Dt/GrzchfN8tkwHizc5RP4Ok/MXFFy5rIjJjzhndFScTceq5e6GvVQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body class="form-page">
     <a class="arrow" href="index.php" aria-current="page">
        <i class="fa-solid fa-arrow-left" style="color: #63E6BE;"></i>
    </a>
    <div class="form-container">
        <h2 class="form-title">Login</h2>
        <form class="form-content" action="src/controller/usuariosController.php?action=login" method="post">
            <?php
            if(isset($_GET['erro'])) {
                echo '<div class="alert alert-danger" role="alert"> Você precisa fazer o cadastro!</div>';
            }
            if(isset($_GET['msg'])) {
                echo '<p class="sucesso">'.$_SESSION['msg'].'</p>';
                unset($_SESSION['msg']);

            }
            ?>

            <label class="form-label">Email:</label>
            <input type="email" name="email" required class="form-input"><br>

            <label class="form-label">Senha:</label>
            <input type="password" name="senha" required class="form-input"><br>

            <button type="submit" class="btn-submit">Entrar</button>
        </form>
        <a href="cadastrar.php" class="btn-cancel">Criar Conta</a>
    </div>
</body>
</html>
