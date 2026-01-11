<?php

require_once '../../conexao.php';

session_start();

// Proteção

if (!isset($_SESSION['usuario_id']) || strtolower($_SESSION['cargo']) !== 'medico') {

    header("Location: ../../index.php");

    exit();

}

// Busca todos os pacientes cadastrados

$stmt = $pdo->prepare("SELECT id, nome, cpf, data_nascimento, telefone FROM pacientes ORDER BY nome ASC");

$stmt->execute();

$pacientes = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>

<html lang="pt-BR">

<head>

<meta charset="UTF-8">

<title>E-Amil | Solicitação de Exames</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@700&display=swap" rel="stylesheet">

<style>

    /* Variáveis de Cores Vinho */

    :root {

        --cor-vinho: #720026; /* Vinho principal escuro */

        --cor-vinho-claro: #A52A2A; /* Marrom-vinho para detalhes */

        --cor-fundo: #fbfbfd;

        --cor-texto: #333;

        --cor-sombra: rgba(114, 0, 38, 0.1);

    }

    /* Base */

    body {

        font-family: 'Poppins', sans-serif;

        background-color: var(--cor-fundo);

        display: flex;

        justify-content: center;

        padding: 40px 20px;

    }

    /* Contêiner Principal */

    .container-custom {

        background-color: #ffffff;

        padding: 40px;

        border-radius: 15px;

        box-shadow: 0 10px 30px var(--cor-sombra);

        width: 100%;

        max-width: 1100px;

        animation: fadeIn 0.8s ease-out;

    }

    /* Cabeçalho */

    h1 {

        font-family: 'Montserrat', sans-serif;

        color: var(--cor-vinho);

        text-align: center;

        margin-bottom: 30px;

        font-size: 2.2rem;

        font-weight: 700;

        position: relative;

        padding-bottom: 10px;

    }

    

    h1::after {

        content: '';

        position: absolute;

        bottom: 0;

        left: 50%;

        transform: translateX(-50%);

        width: 120px;

        height: 4px;

        background-color: var(--cor-vinho-claro);

        border-radius: 2px;

    }

    h1 i {

        margin-right: 10px;

        color: var(--cor-vinho-claro);

        animation: heartbeat 2s infinite;

    }

    /* Tabela */

    .table-responsive {

        margin-top: 20px;

    }

    

    .table {

        border-radius: 10px;

        overflow: hidden;

        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);

    }

    .table thead {

        background-color: var(--cor-vinho);

        color: white;

        font-weight: 600;

    }

    

    .table th {

        padding: 15px 10px;

        vertical-align: middle;

        text-transform: uppercase;

        font-size: 0.9em;

    }

    .table tbody tr:hover {

        background-color: #fcf4f5; /* Vinho muito claro no hover */

        transform: scale(1.005);

        transition: background 0.3s, transform 0.3s;

    }

    

    .table tbody tr td {

        vertical-align: middle;

        padding: 12px 10px;

    }

    /* Botões de Ação */

    .btn-acao {

        background-color: #f1f1f1;

        color: var(--cor-vinho-claro);

        border: 1px solid #ddd;

        padding: 8px 15px;

        border-radius: 8px;

        font-size: 14px;

        transition: 0.3s ease, transform 0.1s;

        white-space: nowrap;

        margin-right: 5px;

        display: inline-flex;

        align-items: center;

    }

    

    .btn-acao:hover {

        background-color: var(--cor-vinho-claro);

        color: white;

        transform: translateY(-2px);

    }

    

    .btn-acao i {

        margin-right: 5px;

    }

    /* Cores Específicas para Botões de Exames */

    .btn-ver-exames {

        background-color: #e6f7ff; /* Azul claro */

        color: #007bff;

        border-color: #b3e0ff;

    }

    .btn-ver-exames:hover {

        background-color: #007bff;

        color: white;

    }

    

    .btn-solicitar {

        background-color: #fff0e6; /* Laranja claro */

        color: #ff6a00;

        border-color: #ffd8b3;

    }

    .btn-solicitar:hover {

        background-color: #ff6a00;

        color: white;

    }

    /* Barra de Pesquisa */

    .search-box {

        display: flex;

        gap: 15px;

        margin-bottom: 30px;

        align-items: center;

    }

    .search-box input {

        width: 100%;

        padding: 12px 15px;

        border-radius: 10px;

        border: 1px solid #ddd;

        font-size: 16px;

        transition: border-color 0.3s, box-shadow 0.3s;

    }

    .search-box input:focus {

        border-color: var(--cor-vinho-claro);

        box-shadow: 0 0 0 3px rgba(165, 42, 42, 0.1);

        outline: none;

    }

    

    .search-box button {

        background-color: var(--cor-vinho);

        color: white;

        border: none;

        padding: 12px 20px;

        border-radius: 10px;

        cursor: pointer;

        transition: 0.3s ease, transform 0.1s;

        white-space: nowrap;

        display: flex;

        align-items: center;

        font-weight: 600;

    }

    .search-box button i {

        margin-right: 8px;

    }

    .search-box button:hover {

        background-color: var(--cor-vinho-claro);

        transform: translateY(-2px);

    }

    /* Responsividade */

    @media (max-width: 768px) {

        body {

            padding: 10px;

        }

        .container-custom {

            padding: 20px 15px;

            border-radius: 10px;

        }

        h1 {

            font-size: 1.8rem;

            margin-bottom: 20px;

        }

        .search-box {

            flex-direction: column;

            gap: 10px;

        }

        .search-box input, .search-box button {

            width: 100%;

        }

        .table th, .table td {

            font-size: 0.85em;

            padding: 10px 5px;

        }

        .btn-acao {

            padding: 6px 10px;

            font-size: 12px;

            margin-right: 0;

            margin-bottom: 5px;

        }

        td:last-child { /* Coluna de ações */

            display: flex;

            flex-direction: column;

            align-items: center;

        }

    }

    /* Animações */

    @keyframes fadeIn {

        from { opacity: 0; transform: translateY(20px); }

        to { opacity: 1; transform: translateY(0); }

    }

    @keyframes heartbeat {

        0% { transform: scale(1); }

        50% { transform: scale(1.03); }

        100% { transform: scale(1); }

    }

</style>

</head>

<body>

<div class="container-custom">

    <h1><i class="ri-microscope-fill"></i> Central de Solicitação de Exames</h1>

    <div class="search-box">

        <input type="text" id="search" placeholder="Pesquisar paciente pelo nome ou CPF..." aria-label="Pesquisar paciente">

        <button type="button" class="d-none d-sm-flex"><i class="ri-search-line"></i> Filtrar</button>

    </div>

    <?php if (count($pacientes) > 0): ?>

        <div class="table-responsive">

            <table class="table align-middle text-center">

                <thead>

                    <tr>

                        <th><i class="ri-user-line"></i> Paciente</th>

                        <th><i class="ri-contacts-line"></i> CPF</th>

                        <th><i class="ri-cake-line"></i> Data de Nascimento</th>

                        <th><i class="ri-tools-line"></i> Ações</th>

                    </tr>

                </thead>

                <tbody id="pacienteTable">

                    <?php foreach ($pacientes as $p): ?>

                        <tr>

                            <td class="text-start ps-3"><?= htmlspecialchars($p['nome']) ?></td>

                            <td><?= htmlspecialchars($p['cpf']) ?></td>

                            <td><?= date('d/m/Y', strtotime($p['data_nascimento'])) ?></td>

                            <td>

                                <a href="novo_exame.php?paciente_id=<?= urlencode($p['id']) ?>" class="btn-acao btn-solicitar">

                                    <i class="ri-add-line"></i> Solicitar

                                </a>

                                <a href="ver_exames.php?paciente_id=<?= urlencode($p['id']) ?>" class="btn-acao btn-ver-exames">

                                    <i class="ri-eye-line"></i> Ver Exames

                                </a>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php else: ?>

        <div class="alert alert-secondary text-center mt-4">

            <i class="ri-emotion-sad-line"></i> Nenhum paciente cadastrado encontrado.

        </div>

    <?php endif; ?>

</div>

<script>

// Função de pesquisa dinâmica (busca em nome e CPF)

document.getElementById('search').addEventListener('keyup', function() {

    let filtro = this.value.toLowerCase();

    let linhas = document.querySelectorAll('#pacienteTable tr');

    linhas.forEach(linha => {

        // Assume que a célula 0 é Nome e a célula 1 é CPF

        let nome = linha.cells[0].textContent.toLowerCase();

        let cpf = linha.cells[1].textContent.toLowerCase();

        

        // Verifica se o filtro está no nome OU no CPF

        linha.style.display = (nome.includes(filtro) || cpf.includes(filtro)) ? '' : 'none';

    });

});

</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>

