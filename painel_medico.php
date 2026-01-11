<?php

session_start();

// 1. Inclui o arquivo de conexão com o PDO. Assume-se que 'conexao.php' define a variável $pdo.

require_once '../conexao.php'; 

if (!isset($_SESSION['usuario_id']) || $_SESSION['cargo'] !== 'medico') {

    header("Location: ../index.php");

    exit();

}

$usuario_id = $_SESSION['usuario_id'];

$nome = htmlspecialchars($_SESSION['nome']);

$cargo = htmlspecialchars($_SESSION['cargo']); 

// 🎯 BUSCA DO REGISTRO PROFISSIONAL (CRM)

// Busca o dado real na coluna 'registro_profissional'

$sql_crm = "SELECT registro_profissional FROM usuarios WHERE id = :id AND ativo = 1";

$stmt_crm = $pdo->prepare($sql_crm);

$stmt_crm->bindParam(':id', $usuario_id);

$stmt_crm->execute();

$user_data = $stmt_crm->fetch(PDO::FETCH_ASSOC);

// Define a variável $crm com o dado real do BD, ou 'Não Informado' se não encontrar

$crm = $user_data ? htmlspecialchars($user_data['registro_profissional']) : 'Não Informado';

?>

<!DOCTYPE html>

<html lang="pt-BR">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Painel do Médico | E-Amil</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&family=Montserrat:wght@600;700&display=swap" rel="stylesheet">

<style>

/* Variáveis de Cor (Tema Vinho/Marsala Clássico) */

:root {

  --main-color: #900C3F; /* Marsala/Vinho Profundo (cor primária) */

  --dark-color: #720D32; /* Vinho Escuro (Para fundo da Sidebar - menos roxo) */

  --highlight-color: #ffffff; /* Destaque BRANCO PURO */

  --cinza-bg: #f7f8fc;

}

body {

  font-family: 'Poppins', sans-serif;

  background: var(--cinza-bg);

  margin: 0;

  padding: 0;

  overflow-x: hidden;

}

/* 🩺 Sidebar */

.sidebar {

  position: fixed;

  top: 0;

  left: 0;

  width: 280px;

  height: 100%;

  background: var(--dark-color); /* Fundo Vinho Escuro (Corrigido) */

  color: white;

  padding-top: 20px;

  transition: all 0.4s cubic-bezier(0.68, -0.55, 0.27, 1.55);

  z-index: 1100;

  box-shadow: 4px 0 15px rgba(0,0,0,0.3);

}

/* **ESTILO PARA INFORMAÇÕES DO MÉDICO** */

.doctor-info {

  text-align: center;

  margin-bottom: 40px; 

  padding: 0 20px;

  border-bottom: 1px solid rgba(255, 255, 255, 0.1);

  padding-bottom: 20px;

}

.doctor-info h5 {

    font-family: 'Montserrat', sans-serif;

    font-weight: 600;

    font-size: 1.1rem; 

    color: var(--highlight-color); 

    margin-bottom: 5px;

}

.doctor-info p {

    font-size: 0.85rem; 

    margin: 0;

    color: rgba(255, 255, 255, 0.7); 

}

.sidebar a {

  display: flex;

  align-items: center;

  color: white;

  padding: 15px 30px; 

  text-decoration: none;

  font-weight: 400;

  transition: all 0.3s ease;

  border-left: 5px solid transparent; 

}

.sidebar a i {

  margin-right: 15px;

  font-size: 1.3rem;

}

.sidebar a:hover,

.sidebar a.active { 

  background: var(--main-color); /* Vinho Profundo no hover */

  border-left: 5px solid var(--highlight-color); /* Destaque da borda em BRANCO */

  color: white;

}

/* 🖼️ Conteúdo Principal */

.content {

  margin-left: 280px; 

  padding: 40px;

  transition: margin-left 0.4s ease;

}

header {

  display: flex;

  justify-content: space-between;

  align-items: center;

  margin-bottom: 40px;

  border-bottom: 2px solid #eee;

  padding-bottom: 15px;

}

header h2 {

  font-family: 'Montserrat', sans-serif;

  font-weight: 700;

  color: var(--main-color); /* Cor do título principal no Vinho */

  animation: slideInRight 0.7s ease-out;

}

.menu-btn {

  font-size: 2rem; 

  color: var(--main-color); /* Cor do botão mobile no Vinho */

  background: none;

  border: none;

  transition: transform 0.3s ease;

  padding: 5px;

}

.menu-btn:hover {

    transform: rotate(90deg);

}

/* 💳 Cards */

@keyframes fadeInUp {

    from { opacity: 0; transform: translateY(20px); }

    to { opacity: 1; transform: translateY(0); }

}

.row.g-4 > div {

    animation: fadeInUp 0.5s ease-out backwards; 

}

/* Delay para cada card */

.row.g-4 > div:nth-child(1) { animation-delay: 0.1s; }

.row.g-4 > div:nth-child(2) { animation-delay: 0.2s; }

.row.g-4 > div:nth-child(3) { animation-delay: 0.3s; }

.row.g-4 > div:nth-child(4) { animation-delay: 0.4s; } 

.row.g-4 > div:nth-child(5) { animation-delay: 0.5s; }

.row.g-4 > div:nth-child(6) { animation-delay: 0.6s; }

.card-custom {

  border: 1px solid #e0e0e0; 

  border-radius: 18px; 

  box-shadow: 0 5px 20px rgba(0,0,0,0.1);

  transition: transform 0.3s ease, box-shadow 0.3s ease, background 0.3s ease;

  background: white;

  cursor: pointer;

  height: 100%;

}

.card-custom:hover {

  transform: translateY(-8px);

  box-shadow: 0 12px 30px rgba(144, 12, 63, 0.2); 

  background: #fffafa; 

}

.card-custom i {

  font-size: 2.5rem; 

  color: var(--main-color); /* Ícones dos cards em Vinho */

  transition: color 0.3s ease;

}

.card-custom:hover i {

  color: var(--dark-color); 

}

.card-custom h5 {

    font-weight: 600;

    color: #333;

}

.card-custom p {

    color: #666;

    font-size: 0.9rem;

}

/* 📱 Responsivo */

@media (max-width: 992px) {

  .sidebar {

    left: -280px; 

    width: 280px;

  }

  .sidebar.active {

    left: 0;

  }

  .menu-btn {

    display: block;

    position: fixed;

    top: 20px;

    left: 20px; 

    z-index: 1200;

  }

  .content {

    margin-left: 0;

    padding: 20px;

  }

  header {

      justify-content: flex-end; 

  }

  header h2 {

      text-align: right;

      font-size: 1.5rem;

  }

  .menu-btn.active { 

      color: white; 

  }

}

</style>

</head>

<body>

<div class="sidebar" id="sidebar">

  <div class="doctor-info">

    <h5>Dr(a). <?= $nome; ?></h5>

    <p><?= $crm; ?></p> <p><?= $cargo; ?></p>

  </div>

  <a href="medico/ficha_atendimento.php"><i class="fa-solid fa-hand-holding-medical"></i> Ficha de Atendimento</a>

  <a href="medico/prontuario.php"><i class="fa-solid fa-laptop-medical"></i> Prontuário Eletrônico</a>

  <a href="medico/receita.php"><i class="fa-solid fa-file-prescription"></i> Emitir Receituário</a>

  <a href="medico/atestados.php"><i class="fa-solid fa-stamp"></i> Atestados</a>

  <a href="medico/exames.php"><i class="fa-solid fa-x-ray"></i> Pedidos e Resultados</a>

   <a href="medico/assinatura_medico.php"><i class="fa-solid fa-signature"></i> Assinatura Digital</a>

  <a href="medico/carteira_medica.php"><i class="fa-solid fa-id-card"></i> CRM / Credenciais</a>

  <div style="margin-top: 50px;"></div> <a href="../logout.php"><i class="fa-solid fa-arrow-right-from-bracket"></i> Sair do Sistema</a>

</div>

<div class="overlay" id="overlay"></div>

<div class="content">

  <header>

    <button class="menu-btn" id="menu-btn"><i class="fa-solid fa-bars"></i></button>

    <h2>Bem-vindo(a), Dr(a). <?= $nome; ?> 👋</h2>

  </header>

  <p class="text-muted mb-5">Selecione uma das opções principais abaixo para começar seu trabalho ou use o menu lateral.</p>

  <div class="row g-4">

    <div class="col-lg-4 col-md-6 col-sm-12">

      <div class="card card-custom p-4 text-center">

        <i class="fa-solid fa-hand-holding-medical mb-3"></i>

        <h5>Ficha de Atendimento</h5>

        <p>Inicie ou continue o registro de uma consulta.</p>

      </div>

    </div>

    <div class="col-lg-4 col-md-6 col-sm-12">

      <div class="card card-custom p-4 text-center">

        <i class="fa-solid fa-laptop-medical mb-3"></i>

        <h5>Prontuário Eletrônico</h5>

        <p>Acesse o histórico completo de um paciente.</p>

      </div>

    </div>

    <div class="col-lg-4 col-md-6 col-sm-12">

      <div class="card card-custom p-4 text-center">

        <i class="fa-solid fa-file-prescription mb-3"></i>

        <h5>Emitir Receituário</h5>

        <p>Prescreva medicamentos e gere receitas digitais.</p>

      </div>

    </div>

    <div class="col-lg-4 col-md-6 col-sm-12">

      <div class="card card-custom p-4 text-center">

        <i class="fa-solid fa-stamp mb-3"></i>

        <h5>Atestados / Laudos</h5>

        <p>Crie e assine atestados ou laudos médicos.</p>

      </div>

    </div>

    <div class="col-lg-4 col-md-6 col-sm-12">

      <div class="card card-custom p-4 text-center">

        <i class="fa-solid fa-x-ray mb-3"></i>

        <h5>Exames e Imagens</h5>

        <p>Solicite novos exames e visualize resultados.</p>

      </div>

    </div>

    <div class="col-lg-4 col-md-6 col-sm-12">

      <div class="card card-custom p-4 text-center">

        <i class="fa-solid fa-signature mb-3"></i>

        <h5>Assinatura Digital</h5>

        <p>Gerencie e renove suas credenciais de assinatura.</p>

      </div>

    </div>

  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

const sidebar = document.getElementById("sidebar");

const btn = document.getElementById("menu-btn");

const overlay = document.getElementById("overlay");

// Função para abrir/fechar a sidebar

const toggleSidebar = () => {

  const isActive = sidebar.classList.toggle("active");

  overlay.classList.toggle("active");

  // Altera o ícone do botão

  btn.innerHTML = isActive 

    ? '<i class="fa-solid fa-xmark"></i>' // Ícone X quando aberto

    : '<i class="fa-solid fa-bars"></i>'; // Ícone Menu quando fechado

  // Adiciona a classe 'active' ao botão quando a sidebar está aberta para mudar a cor em mobile

  if (window.innerWidth <= 992) {

      btn.classList.toggle("active", isActive);

  }

};

btn.addEventListener("click", toggleSidebar);

overlay.addEventListener("click", toggleSidebar);

</script>

</body>

</html>

