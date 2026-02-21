<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cassi Branch | Desenvolvedor Full Stack</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>


<?php
$host = "sql111.infinityfree.com";
$user = "if0_41208707";
$pass = "IpSIpWJWLZr6nO2";
$db   = "if0_41208707_base12345"; // ⚠️ troque pelo nome completo

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}
?>

<body>
  <!-- Header -->
  <header>
    <nav>
      <div class="logo">&lt;Cassi/&gt;</div>
      <div class="nav-links" id="navLinks">
        <a href="#sobre">Sobre</a>
        <a href="#skills">Skills</a>
        <a href="#projetos">Projetos</a>
        <a href="#jornada">Jornada</a>
        <a href="#contato">Contato</a>
      </div>
      <div class="hamburger" id="hamburger">
        <i class="fas fa-bars"></i>
      </div>
    </nav>
  </header>

  <!-- Hero -->
  <section class="hero">
    <div class="hero-content">
      <h1>Olá, eu sou <span>Cassi Branch</span></h1>
      <p>Desenvolvedor Full Stack focado em criar experiências web modernas</p>
      <div class="hero-buttons">
        <a href="#projetos" class="btn primary">Ver Projetos</a>
        <a href="https://api.whatsapp.com/send/?phone=5551995186403&text&type=phone_number&app_absent=0" class="btn secondary">Falar comigo</a>
      </div>
      <div class="socials">
        <a href="https://www.linkedin.com/in/cassiano-ramos-252a19343/" target="_blank"><i class="fab fa-linkedin"></i></a>
        <a href="https://github.com/ramxsprince" target="_blank"><i class="fab fa-github"></i></a>
        <a href="https://instagram.com/ramxs.zip" target="_blank"><i class="fab fa-instagram"></i></a>
      </div>
    </div>
  </section>

  <!-- Sobre -->
  <section id="sobre" class="section">
    <h2 class="section-title">Quem Sou Eu</h2>
    <div class="about-content">
      <p class="lead">Desenvolvedor Full Stack especializado em criar aplicações web modernas, responsivas e seguras. Combino código limpo com práticas profissionais, focando em escalabilidade e performance.</p>
      
      <div class="about-grid">
        <div class="about-item">
          <h4>Especialidades</h4>
          <p>Front-end com HTML, CSS e JavaScript • Back-end robusto em PHP • Bancos de dados com SQL/MariaDB • Design responsivo com Bootstrap</p>
        </div>
        <div class="about-item">
          <h4>Abordagem</h4>
          <p>Sigo boas práticas de desenvolvimento, mantendo código limpo, bem documentado e preparado para manutenção futura. Valorizo performance e experiência do usuário.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Skills -->
  <section id="skills" class="section">
    <h2 class="section-title">Habilidades</h2>
    <div class="skills-grid">
      <div class="skill">
        <p><i class="fab fa-html5"></i> HTML</p>
        <div class="progress"><div class="progress-bar" data-width="100%"></div></div>
        <span class="skill-percent">100%</span>
      </div>
      <div class="skill">
        <p><i class="fab fa-css3-alt"></i> CSS</p>
        <div class="progress"><div class="progress-bar" data-width="100%"></div></div>
        <span class="skill-percent">100%</span>
      </div>
      <div class="skill">
        <p><i class="fab fa-js"></i> JavaScript</p>
        <div class="progress"><div class="progress-bar" data-width="75%"></div></div>
        <span class="skill-percent">75%</span>
      </div>
      <div class="skill">
        <p><i class="fab fa-php"></i> PHP</p>
        <div class="progress"><div class="progress-bar" data-width="100%"></div></div>
        <span class="skill-percent">100%</span>
      </div>
      <div class="skill">
        <p><i class="fab fa-bootstrap"></i> Bootstrap</p>
        <div class="progress"><div class="progress-bar" data-width="100%"></div></div>
        <span class="skill-percent">100%</span>
      </div>
      <div class="skill">
        <p><i class="fab fa-figma"></i> Figma</p>
        <div class="progress"><div class="progress-bar" data-width="100%"></div></div>
        <span class="skill-percent">100%</span>
      </div>
      <div class="skill">
        <p><i class="fas fa-database"></i> SQL</p>
        <div class="progress"><div class="progress-bar" data-width="95%"></div></div>
        <span class="skill-percent">95%</span>
      </div>
      <div class="skill">
        <p><i class="fas fa-server"></i> phpMyAdmin</p>
        <div class="progress"><div class="progress-bar" data-width="100%"></div></div>
        <span class="skill-percent">100%</span>
      </div>
    </div>
  </section>

  <!-- Projetos -->
  <section id="projetos" class="section">
    <h2 class="section-title">Projetos</h2>
    <div class="projects-grid">
      <div class="project-card">
        <div class="project-content">
          <h3>Banco de Usuários</h3>
          <p>Projeto de exemplo com CRUD de usuários e autenticação em PHP/MariaDB.</p>
          <div class="project-tech">
            <span>PHP</span>
            <span>SQL</span>
            <span>CSS</span>
          </div>
          <div class="project-buttons">
            <a href="https://github.com/ramxsprince/BANCO-DE-DADOS-PARA-USUARIOS.git" 
               class="btn primary demo-btn"
               target="_blank" 
               rel="noopener noreferrer">
              <i class="fab fa-github"></i> Código
            </a>
            <a href="banco_usuarios/CRUD/index.php" 
               class="btn secondary demo-btn"
               target="_blank" 
               rel="noopener noreferrer">
              <i class="fas fa-eye"></i> Demo
            </a>
          </div>
        </div>
      </div>
      <div class="project-card">
        <div class="project-content">
          <h3>Barbearia VG Du Corte Barreto Viana</h3>
          <p>Sistema simples de agendamento para barbearia, em PHP e MariaDB.
              Permite cadastro de clientes, serviços, barbeiros e agendamento de horários.
          </p>
          <div class="project-tech">
            <span>PHP</span>
            <span>SQL</span>
            <span>CSS</span>
          </div>
          <div class="project-buttons">
            <a href="https://github.com/ramxsprince/SITE-BARBEARIA-DO-VITOR.git" 
               class="btn primary demo-btn"
               target="_blank" 
               rel="noopener noreferrer">
              <i class="fab fa-github"></i> Código
            </a>
            <a href="barbearia/inicio.php" 
               class="btn secondary demo-btn"
               target="_blank" 
               rel="noopener noreferrer">
              <i class="fas fa-eye"></i> Demo
            </a>
          </div>
        </div>
      </div>
      <!-- Adicione mais projetos aqui -->
    </div>
  </section>

  <!-- Jornada -->
  <section id="jornada" class="section">
    <h2 class="section-title">Minha Jornada</h2>
    <div class="timeline">
      <div class="timeline-item">
        <div class="timeline-dot"></div>
        <div class="timeline-content">
          <h3>2024</h3>
          <p>Primeiro ano — aprendi: HTML, CSS e JavaScript.</p>
        </div>
      </div>

      <div class="timeline-item">
        <div class="timeline-dot"></div>
        <div class="timeline-content">
          <h3>2025</h3>
          <p>Segundo ano — aprendi: PHP, SQL, MariaDB e Figma.</p>
        </div>
      </div>

      <div class="timeline-item">
        <div class="timeline-dot"></div>
        <div class="timeline-content">
          <h3>2026</h3>
          <p>Terceiro ano — foco em linguagens mobile (estudo previsto).</p>
        </div>
      </div>
      <!-- Adicione mais itens da timeline aqui -->
    </div>
  </section>

  <!-- Contato -->
  <section id="contato" class="section">
    <h2 class="section-title">Contato</h2>
    <form action="enviar.php" method="POST" class="contact-form">
      <div class="form-row">
        <input type="text" name="nome" placeholder="Seu nome" required minlength="3">
        <input type="email" name="email" placeholder="Seu email" required>
      </div>
      <textarea name="mensagem" placeholder="Sua mensagem" required minlength="10"></textarea>
      <button class="btn primary" type="submit">Enviar mensagem</button>
    </form>
  </section>

  <!-- WhatsApp -->
  <a class="whatsapp" href="https://wa.me/5551995186403" target="_blank">
    <i class="fab fa-whatsapp"></i>
  </a>

  <script src="script.js"></script>
</body>
</html>
