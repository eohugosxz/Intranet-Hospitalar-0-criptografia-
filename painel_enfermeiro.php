<?php

session_start();

if (!isset($_SESSION['usuario_id']) || $_SESSION['cargo'] !== 'enfermeiro') {

    header("Location: ../index.php");

    exit();

}

$nome = htmlspecialchars($_SESSION['nome']);

// Adicionando o campo de registro, assumindo que está na sessão

$registro = htmlspecialchars($_SESSION['registro_profissional'] ?? 'N/A');

?>

<!DOCTYPE html>

<html lang="pt-BR">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Painel do Enfermeiro | E-Amil</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Montserrat:wght@500;700&display=swap" rel="stylesheet">

<style>

:root {

  --cor-vinho: #720026; /* Vinho Escuro */

  --cor-vinho-claro: #A52A2A; /* Vinho Claro (Hover/Destaque) */

  --bg: #f7f8fc;

}

body { font-family:'Poppins',sans-serif; background:var(--bg); margin:0; overflow-x:hidden; }

/* Sidebar */

.sidebar { position:fixed; top:0; left:0; width:250px; height:100%; background:var(--cor-vinho); color:white; padding-top:20px; transition:.3s; z-index:1100; }

.sidebar h4 { text-align:center; font-family:'Montserrat',sans-serif; font-weight:700; margin-bottom:30px; }

/* Informação do Usuário na Sidebar */

.sidebar-user-info {

    border: 1px solid var(--cor-vinho-claro);

    padding: 10px;

    margin: 0 15px 20px 15px;

    border-radius: 6px;

    font-size: 0.9rem;

    background: rgba(255, 255, 255, 0.1);

}

.sidebar-user-info p {

    margin: 0;

    line-height: 1.4;

}

.sidebar-user-info strong {

    font-weight: 600;

}

.sidebar a { display:flex; align-items:center; color:white; padding:12px 20px; text-decoration:none; border-left:3px solid transparent; transition:.3s; }

.sidebar a i { margin-right:10px; font-size:1.2rem; }

.sidebar a:hover { background:rgba(255,255,255,0.15); border-left:3px solid var(--cor-vinho-claro); }

/* Overlay */

.overlay { position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.4); opacity:0; visibility:hidden; transition:.3s; z-index:1000; }

.overlay.active { opacity:1; visibility:visible; }

/* Conteúdo */

.content { margin-left:250px; padding:40px; transition:.3s; }

.menu-btn { display:none; font-size:1.8rem; color:var(--cor-vinho); background:none; border:none; transition:.3s; }

.card-custom { border:none; border-radius:15px; box-shadow:0 3px 15px rgba(0,0,0,0.08); background:white; transition:.2s; }

.card-custom:hover { transform:translateY(-5px); box-shadow:0 6px 20px rgba(0,0,0,0.12); }

.card-custom i { font-size:2rem; color:var(--cor-vinho); }

/* Responsivo */

@media (max-width:992px){ .sidebar{left:-250px;} .sidebar.active{left:0;} .menu-btn{display:block;} .content{margin-left:0;padding:20px;} }

</style>

</head>

<body>

<div class="sidebar" id="sidebar">

  <h4><i class="fa-solid fa-user-nurse"></i> Enfermeiro</h4>

    

  <div class="sidebar-user-info">

      <p><i class="fa-solid fa-user-tag me-1"></i> Nome: <strong><?= $nome; ?></strong></p>

      <p><i class="fa-solid fa-id-card me-1"></i> Registro: <strong><?= $registro; ?></strong></p>

  </div>

  <a href="enfermeiro/admin_medicamento.php"><i class="fa-solid fa-syringe"></i> Administração de Medicamentos</a>

  <a href="enfermeiro/enfermeiro_sadt.php"><i class="fa-solid fa-file-medical"></i> SADT</a>

    

  <a href="enfermeiro/vacinas.php"><i class="fa-solid fa-syringe"></i> Vacinas</a>

 <a href="enfermeiro/validar_receita.php"><i class="fa-solid fa-prescription"></i> Validar Receituário</a>

    

  <a href="enfermeiro/assinatura_enfermeiro.php"><i class="fa-solid fa-signature"></i> Assinatura Digital</a>

  <a href="enfermeiro/carteira_enf.php"><i class="fa-solid fa-id-card"></i> Carteira Profissional</a>

  <a href="../logout.php"><i class="fa-solid fa-right-from-bracket"></i> Sair</a>

</div>

<div class="overlay" id="overlay"></div>

<div class="content">

  <header>

    <button class="menu-btn" id="menu-btn"><i class="fa-solid fa-bars"></i></button>

    <h2>Bem-vindo, Enf. <?= $nome; ?> 👋</h2>

  </header>

  <div class="row g-4">

    <div class="col-md-4"><div class="card card-custom p-4 text-center"><i class="fa-solid fa-syringe mb-3"></i><h5>Administração</h5><p>Registrar administração de medicamentos.</p></div></div>

    <div class="col-md-4"><div class="card card-custom p-4 text-center"><i class="fa-solid fa-file-medical mb-3"></i><h5>SADT</h5><p>Emitir solicitações de exame e procedimentos.</p></div></div>

    <div class="col-md-4"><div class="card card-custom p-4 text-center"><i class="fa-solid fa-prescription mb-3"></i><h5>Receituário</h5><p>Validar prescrições feitas pelos médicos.</p></div></div>

      

    <div class="col-md-4">

  <div class="card card-custom p-4 text-center">

    <i class="fa-solid fa-syringe mb-3"></i>

    <h5>Vacinas</h5>

    <p>Consultar e atualizar a carteirinha vacinal dos pacientes.</p>

  </div>

</div>

  </div>

</div>

<script>

const sidebar=document.getElementById("sidebar");

const btn=document.getElementById("menu-btn");

const overlay=document.getElementById("overlay");

btn.addEventListener("click",()=>{sidebar.classList.toggle("active");overlay.classList.toggle("active");

btn.innerHTML=sidebar.classList.contains("active")?'<i class="fa-solid fa-xmark"></i>':'<i class="fa-solid fa-bars"></i>';});

overlay.addEventListener("click",()=>{sidebar.classList.remove("active");overlay.classList.remove("active");btn.innerHTML='<i class="fa-solid fa-bars"></i>';});

</script>

</body>

</html>

