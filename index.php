<?php
session_start();

if (isset($_SESSION['adminId'])){
    header("location: paginaAdm.php");
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lave e Leve Lavanderia</title>
    <link rel="stylesheet" href="src/css/styleIndex.css">
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.0/css/all.min.css" integrity="sha512-9xKTRVabjVeZmc+GUW8GgSmcREDunMM+Dt/GrzchfN8tkwHizc5RP4Ok/MXFFy5rIjJjzhndFScTceq5e6GvVQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="logo">
                <h1>🧺 Lave e leve! 👕</h1>
                <?php if (isset($_SESSION['usuarioNome'])): ?>
                    <h3>👋 Bem-vindo(a), <?php echo htmlspecialchars($_SESSION['usuarioNome']); ?>!</h3>
                <?php endif; ?>
            </div>
            <nav class="nav">
                <ul class="nav-list">
                    <?php if (isset($_SESSION['usuarioId'])): ?>
                         <li><a href="editarPerfil.php" class="nav-link"><i class="fa-regular fa-user" style="color: #025e70;"></i></a></li>
                          <li><a href="src/controller/usuariosController.php?action=logout" class="nav-link">🚪 Logout</a></li>
                    <?php else: ?>
                        <li><a href="login.php" class="nav-link">👤 Login/Cadastro</a></li>
                    <?php endif; ?>
                    <li><a href="comentarios.php" class="nav-link">💬</a></li>
                    <li><a href="meusPedidos.php" class="nav-link">🔐 Meus Pedidos</a></li>
                    <li><a href="pedidos.php" class="nav-link btn-services">🧽 Quero utilizar os serviços</a></li>
                    
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <section class="hero">
            <div class="container">
                <div class="hero-content">
                    <h2>🌊 Sua roupa limpa e perfumada 🌸</h2>
                    <p>A melhor lavanderia da região com tecnologia avançada e cuidado especial com suas peças</p>
                    <div class="hero-icons">
                        <span class="icon">👔</span>
                        <span class="icon">👗</span>
                        <span class="icon">👖</span>
                        <span class="icon">🧦</span>
                        <span class="icon">🧥</span>
                    </div>
                    <a href="pedidos.php" class="btn-primary">🚀 Começar agora</a>
                </div>
                <div class="hero-image">
                    <div class="washing-machine">
                        <span class="machine-icon">🔄</span>
                        <p>Máquinas modernas</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="servicos" class="services">
            <div class="container">
                <h2>🧴 Nossos Serviços</h2>
                <div class="services-grid">
                    <div class="service-card">
                        <span class="service-icon">🫧</span>
                        <h3>Lavagem Completa</h3>
                        <p>Lavagem, secagem e dobra das suas roupas com produtos de qualidade premium</p>
                    </div>
                    <div class="service-card">
                        <span class="service-icon">💬</span>
                        <h3>Comentários dos Clientes</h3>
                        <p>Veja os comentários de outros clientes e descubra por que somos a lavanderia preferida da região!</p>
                    </div>
                    <div class="service-card">
                        <span class="service-icon">✨</span>
                        <h3>Passadoria</h3>
                        <p>Suas roupas impecáveis e prontas para usar com acabamento profissional</p>
                    </div>
                    <div class="service-card">
                        <span class="service-icon">🧥</span>
                        <h3>Roupas Especiais</h3>
                        <p>Cuidado especializado para peças delicadas e tecidos que requerem atenção especial</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="sobre" class="about">
            <div class="container">
                <div class="about-content">
                    <div class="about-text">
                        <h2>🏆 Por que escolher a Lave e Leve?</h2>
                        <ul class="benefits-list">
                            <li>⚡ <strong>Serviço expresso</strong> em até 24h</li>
                            <li>🌱 <strong>Produtos ecológicos</strong> que cuidam do meio ambiente</li>
                            <li>👥 <strong>Equipe especializada</strong> com mais de 10 anos de experiência</li>
                            <li>💳 <strong>Pagamento facilitado</strong> - cartão, pix ou dinheiro</li>
                        </ul>
                    </div>
                    <div class="about-machines">
                        <div class="machine-display">
                            <span class="big-machine">🏭</span>
                            <p>Tecnologia de ponta</p>
                            <div class="small-icons">
                                <span>🔧</span>
                                <span>⚙️</span>
                                <span>🛠️</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="contact">
            <div class="container">
                <h2>📞 Entre em Contato</h2>
                <div class="contact-info">
                    <div class="contact-item">
                        <span class="contact-icon">📱</span>
                        <p>(11) 99999-9999</p>
                    </div>
                    <div class="contact-item">
                        <span class="contact-icon">📧</span>
                        <p>contato@lavaeleve.com.br</p>
                    </div>
                    <div class="contact-item">
                        <span class="contact-icon">📍</span>
                        <p>Rua das flores, 123 - Centro</p>
                    </div>
                    <div class="contact-item">
                        <span class="contact-icon">🕐</span>
                        <p>Segunda a Sábado: 7h às 19h</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>🧺 Lave e leve!</h3>
                    <p>Por onde você vai eu vou lavando!</p>
                    <p>A lavanderia que cuida das suas roupas com carinho e profissionalismo.</p>
                </div>
                <div class="footer-section">
                    <h4>Links Úteis</h4>
                    <ul>
                        <li><a href="#servicos">Serviços</a></li>
                        <li><a href="#sobre">Sobre nós</a></li>
                        <?php if (isset($_SESSION['usuarioId'])): ?>
                            <li><a href="src/controller/usuariosController.php?action=logout">🚪 Logout</a></li>
                        <?php else: ?>
                            <li><a href="login.php">Área do Cliente</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Redes Sociais</h4>
                    <div class="social-icons">
                        <span>📘</span>
                        <span>📷</span>
                        <span>🐦</span>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 Lave e Leve Lavanderia. Todos os direitos reservados. By Anne 💧</p>
            </div>
        </div>
    </footer>

    <script>
        // Scroll suave para os links âncora
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Efeito de hover nos ícones do hero
        const heroIcons = document.querySelectorAll('.hero-icons .icon');
        heroIcons.forEach(icon => {
            icon.addEventListener('mouseenter', function() {
                this.style.transform = 'scale(1.2) rotate(10deg)';
            });
            icon.addEventListener('mouseleave', function() {
                this.style.transform = 'scale(1) rotate(0deg)';
            });
        });
    </script>
</body>
</html>
