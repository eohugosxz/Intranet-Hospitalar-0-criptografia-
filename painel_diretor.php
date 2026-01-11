<?php

session_start();

if (!isset($_SESSION['usuario_id']) || $_SESSION['cargo'] !== 'diretor') {

    header("Location: ../login.php");

    exit();

}

$nome = htmlspecialchars($_SESSION['nome']);

?>

<!DOCTYPE html>

<html lang="pt-BR">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>E-Amil | Painel do Diretor</title>

<!-- Bootstrap + FontAwesome + Fonts -->

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Montserrat:wght@500;700&display=swap" rel="stylesheet">

<style>

:root {

  --cor-principal: #d4af37; /* DOURADO */

  --bg: #f5f6fa;

}

* {

  font-family: 'Poppins', sans-serif;

  box-sizing: border-box;

}

body {

  background: var(--bg);

  margin: 0;

  overflow-x: hidden;

}

/* ===== Sidebar ===== */

.sidebar {

  position: fixed;

  top: 0; left: 0;

  width: 250px; height: 100%;

  background: white;

  box-shadow: 2px 0 10px rgba(0,0,0,0.05);

  transition: all 0.3s ease;

  z-index: 1000;

  padding-top: 20px;

  transform: translateX(-100%);

}

.sidebar.show { transform: translateX(0); }

.sidebar h4 {

  font-family: 'Montserrat', sans-serif;

  color: var(--cor-principal);

  text-align: center;

  margin-bottom: 30px;

}

.sidebar a {

  display: flex;

  align-items: center;

  gap: 10px;

  padding: 12px 18px;

  color: #444;

  text-decoration: none;

  font-weight: 500;

  transition: 0.2s;

  border-radius: 10px;

  margin: 5px 15px;

}

.sidebar a:hover {

  background: var(--cor-principal);

  color: white;

}

/* ===== Header ===== */

header {

  background: white;

  padding: 20px 30px;

  display: flex;

  align-items: center;

  justify-content: space-between;

  box-shadow: 0 2px 10px rgba(0,0,0,0.05);

  transition: 0.3s;

}

header.expand { margin-left: 250px; }

header h5 {

  margin: 0;

  font-weight: 600;

  color: #333;

}

/* ===== Botão Menu ===== */

.menu-btn {

  background: var(--cor-principal);

  color: white;

  border: none;

  border-radius: 10px;

  padding: 8px 12px;

  cursor: pointer;

  font-size: 18px;

  transition: 0.3s;

  margin-right: 15px;

}

.menu-btn:hover { opacity: 0.9; }

/* ===== Container ===== */

.container {

  padding: 40px 30px;

  transition: 0.3s;

}

.container.expand { margin-left: 250px; }

/* ===== Cards ===== */

.card-custom {

  background: white;

  border: none;

  border-radius: 15px;

  box-shadow: 0 3px 10px rgba(0,0,0,0.05);

  padding: 25px;

  transition: all 0.2s;

  text-align: center;

  cursor: pointer;

}

.card-custom:hover { transform: translateY(-5px); }

.card-custom i {

  font-size: 32px;

  color: var(--cor-principal);

  margin-bottom: 15px;

}

.card-custom h5 {

  font-weight: 600;

  color: #333;

}

/* ===== Responsividade ===== */

@media (max-width: 992px) {

  header.expand { margin-left: 0; }

  .container.expand { margin-left: 0; }

}

</style>

</head>

<body>

<!-- Sidebar -->

<div class="sidebar" id="sidebar">

  <h4><i class="fa-solid fa-user-tie"></i> Diretor</h4>

  <a href="diretor/gerenciar_membros.php"><i class="fa-solid fa-users-gear"></i> Gerenciar Funcionários</a>

  <a href="diretor/financeiro.php"><i class="fa-solid fa-hand-holding-dollar"></i> Controle Financeiro</a>

  <a href="diretor/visao_geral.php"><i class="fa-solid fa-hospital"></i> Visão Geral</a>
    
  <a href="diretor/carteira_diretor.php"><i class="fa-solid fa-id-badge"></i>Carteira Profissional</a>

  <a href="diretor/assinatura_diretor.php"><i class="fa-solid fa-signature"></i> Assinatura Digital</a>
    
 <a href="amilshop/diretor.php"><i class="fa-solid fa-store"></i>Amil Shop's
</a>
    
 <a href="banco/bba_dashboard.php"><i class="fa-solid fa-piggy-bank"></i>Banco BBA</a>

  <a href="../logout.php" style="color:#dc3545;"><i class="fa-solid fa-right-from-bracket"></i> Sair</a>

</div>

<!-- Header -->

<header id="header">

  <div class="d-flex align-items-center">

    <button class="menu-btn" id="menuToggle"><i class="fa-solid fa-bars"></i></button>

    <h5>Bem-vindo, <strong><?php echo $nome; ?></strong>!</h5>

  </div>

  <span class="text-muted">Painel do Diretor</span>

</header>

<!-- Conteúdo -->

<div class="container" id="main">

  <div class="row g-4">

    <div class="col-md-4">

      <div class="card-custom">

        <i class="fa-solid fa-users-gear"></i>

        <h5>Gerenciar Funcionários</h5>

        <p>Adicione, edite e visualize informações dos colaboradores.</p>

      </div>

    </div>

    <div class="col-md-4">

      <div class="card-custom">

        <i class="fa-solid fa-hand-holding-dollar"></i>

        <h5>Controle Financeiro</h5>

        <p>Gerencie as entradas e saídas de recursos do hospital.</p>

      </div>

    </div>

    <div class="col-md-4">

      <div class="card-custom">

        <i class="fa-solid fa-hospital"></i>

        <h5>Visão Geral</h5>

        <p>Acompanhe estatísticas e relatórios de desempenho do hospital.</p>

      </div>

    </div>

    <div class="col-md-4">

      <div class="card-custom">

        <i class="fa-solid fa-signature"></i>

        <h5>Assinatura Digital</h5>

        <p>Assine digitalmente documentos e autorizações.</p>

      </div>

    </div>

  </div>

</div>

<script>

const sidebar = document.getElementById('sidebar');

const main = document.getElementById('main');

const header = document.getElementById('header');

const menuToggle = document.getElementById('menuToggle');

// Abre e fecha menu

menuToggle.addEventListener('click', () => {

  sidebar.classList.toggle('show');

  main.classList.toggle('expand');

  header.classList.toggle('expand');

});

// Fecha menu ao clicar fora

document.addEventListener('click', (e) => {

  if (

    sidebar.classList.contains('show') &&

    !sidebar.contains(e.target) &&

    !menuToggle.contains(e.target)

  ) {

    sidebar.classList.remove('show');

    main.classList.remove('expand');

    header.classList.remove('expand');

  }

});

</script>

</body>

</html>