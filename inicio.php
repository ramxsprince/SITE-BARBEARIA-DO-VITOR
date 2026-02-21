<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VG Du Corte - Barbearia Premium | Viamão/RS 💈</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- HEADER (padronizado com agendamento.php) -->
    <header class="header">
        <nav class="navbar">
            <div class="logo">
                <h2><i class="fas fa-cut"></i> VG Du Corte</h2>
            </div>
            <ul class="nav-menu">
                <li><a href="inicio.php" class="nav-link">Início</a></li>
                <li><a href="inicio.php#cortes" class="nav-link">Cortes</a></li>
                <li><a href="inicio.php#barbeiros" class="nav-link">Barbeiros</a></li>
                <li><a href="agendamento.php" class="nav-link">Agendar</a></li>
            </ul>
            <div class="hamburger">
                <span></span><span></span><span></span>
            </div>
        </nav>
    </header>

  <!-- HERO COM LOGO LATERAL -->
<section id="inicio" class="hero">
    <div class="hero-content">
        <h1 class="hero-title">Barreto Viana 100 Viamão/RS </h1>
        <p class="hero-subtitle">Cortes clássicos e modernos com navalha afiada</p>
        <div class="hero-buttons">
            <a href="agendamento.php" class="btn btn-primary">Agendar Agora <i class="fas fa-calendar"></i></a>
            <a href="https://wa.me/5551994826782" class="btn btn-whatsapp">WhatsApp <i class="fab fa-whatsapp"></i></a>
        </div>
    </div>
    
    <!-- LOGO LATERAL PREENCHENDO ESPAÇO -->
    <div class="hero-logo-lateral">
        <img src="img/LOGO.jpeg" alt="VG Du Corte - Logo Premium" class="logo-lateral">
    </div>
</section>

    </div>
</section>

    </section>

    <!-- CORTES -->
    <section id="cortes" class="section">
        <h2 class="section-title">Nossos Cortes <i class="fas fa-scissors"></i></h2>
        <div class="cortes-grid">
            <div class="card" data-servico="Corte Clássico" data-preco="30">
                <img src="img/natural.jpeg" alt="Corte Natural + Sobrancelha">
                <div class="card-content">
                    <h3><i class="fas fa-cut"></i> Corte Natural</h3>
                    <p class="price">R$ 30</p>
                    
                </div>
            </div>
            <div class="card" data-servico="Corte + Pigmentação" data-preco="45">
                <img src="img/pigmentado.jpeg" alt="Corte + Pigmentação">
                <div class="card-content">
                    <h3><i class="fas fa-palette"></i> Corte + Pigmentação</h3>
                    <p class="price">R$ 45</p>
                    
                </div>
            </div>
            <div class="card" data-servico="Luzes" data-preco="90">
                <img src="img/LUZES-NOVAS.jpeg" alt="Luzes">
                <div class="card-content">
                    <h3><i class="fas fa-magic"></i> Corte + Luzes</h3>
                    <p class="price">R$ 90</p>
                    
                </div>
            </div>
            <div class="card" data-servico="Platinado Premium" data-preco="130">
                <img src="img/platinado.jpeg" alt="Platinado">
                <div class="card-content">
                    <h3><i class="fas fa-crown"></i> Corte + Platinado</h3>
                    <p class="price">R$ 130</p>
                    
                </div>
            </div>
        </div>
    </section>

    <!-- BARBEIROS -->
    <section id="barbeiros" class="section">
        <h2 class="section-title">Nossos Mestres <i class="fas fa-user-tie"></i></h2>
        <div class="barbeiros-grid">
            <div class="card-barbeiro" data-whatsapp="5551990154158" data-nome="Brayan">
                <img src="img/BRAYAN.jpeg" alt="Brayan">
                <h3>Brayan</h3>
                <p>Sócio e Barbeiro 💈</p>
                <div class="estrelas">⭐⭐⭐⭐⭐</div>
                <a href="https://wa.me/5551990154158" class="btn-whatsapp-sm">WhatsApp</a>
            </div>
            <div class="card-barbeiro" data-whatsapp="5551994826782" data-nome="Vitor">
                <img src="img/vg.jpg" alt="Vitor">
                <h3>Vitor Gruszczynski</h3>
                <p>Dono e Barbeiro 💈</p>
                <div class="estrelas">⭐⭐⭐⭐⭐</div>
                <a href="https://wa.me/5551994826782" class="btn-whatsapp-sm">WhatsApp</a>
            </div>
        </div>
    </section>


    <!-- FOOTER -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-left">
                <div class="horarios">
                    <div>
                        📅 Segunda a Sábado: 08:00 às 22:00<br>
                    </div>
                </div>
            </div>

            <div class="footer-center">
                <p>Programado por <strong>Cassi Branch</strong> <i class="fas fa-code"></i></p>
            </div>

            <div class="footer-right">
                <div class="contato">
                    <div>
                        📍 Barreto Viana 100, Viamão/RS
                    </div>
                </div>
    </footer>

    <!-- WHATSAPP FLOAT -->
    <a href="https://wa.me/5551994826782?text=Olá VG Du Corte! Vim pelo site 💈" class="whatsapp-float">
        <i class="fab fa-whatsapp"></i>
    </a>

    <script src="script.js"></script>
</body>
</html>
