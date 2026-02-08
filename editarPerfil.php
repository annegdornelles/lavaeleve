<?php
session_start();

require_once __DIR__ . '/vendor/autoload.php';
use Model\UsuariosModel;

// Verifica se o usuário está logado
if (!isset($_SESSION['usuarioId'])) {
    header('Location: login.php');
    exit;
}

$usuarioId = $_SESSION['usuarioId'];

$usuario = new UsuariosModel();
$usuario->loadById($usuarioId);

$nome = $usuario->getNome();
$email = $usuario->getEmail();
$telefone = $usuario->getTelefone();
$cpf = $usuario->getCpf();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Editar Perfil</title>
    <link rel="stylesheet" href="src/css/styleLogin.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&family=Open+Sans:wght@300;400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body class="form-page">
    <a class="arrow" href="index.php" aria-current="page">
        <i class="fa-solid fa-arrow-left" style="color: #63E6BE;"></i>
    </a>
    <div class="form-container">
        <h2 class="form-title">Editar Perfil</h2>
        <form class="form-content" action="src/controller/usuariosController.php?action=editar" method="post">
            <?php
            if(isset($_GET['erro'])) {
                echo '<div class="alert alert-danger" role="alert"> Erro ao atualizar o perfil.</div>';
            }
            if(isset($_GET['sucesso'])) {
                echo '<p class="sucesso">Perfil atualizado com sucesso!</p>';
            }
            ?>

            <input type="hidden" name="id" value="<?php echo $usuarioId; ?>">

            <label class="form-label">Nome:</label>
            <input type="text" name="nome" required class="form-input" value="<?php echo htmlspecialchars($nome); ?>"><br>

            <label class="form-label">CPF:</label>
            <input type="text" name="cpf" id="cpf" maxlength="14" required class="form-input" value="<?php echo htmlspecialchars($cpf); ?>"><br>

            <label class="form-label">Telefone:</label>
            <input type="text" name="telefone" id="telefone" maxlength="15" required class="form-input" value="<?php echo htmlspecialchars($telefone); ?>"><br>

            <label class="form-label">Email:</label>
            <input type="email" name="email" required class="form-input" value="<?php echo htmlspecialchars($email); ?>"><br>

            <label class="form-label">Nova Senha (opcional):</label>
            <input type="password" name="senha" class="form-input"><br>

            <button type="submit" class="btn-submit">Salvar Alterações</button>
        </form>
        <a href="index.php" class="btn-cancel">Voltar</a>
    </div>

    <script>
        // Máscara CPF
        const cpfInput = document.getElementById('cpf');
        cpfInput.addEventListener('input', () => {
            let cpf = cpfInput.value.replace(/\D/g, '');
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
