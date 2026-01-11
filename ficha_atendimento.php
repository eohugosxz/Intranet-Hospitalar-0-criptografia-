<?php

    

// Adicionar ao topo de ficha_atendimento.php

ini_set('display_errors', 1);

ini_set('display_startup_errors', 1);

error_reporting(E_ALL);

session_start();

require_once '../../conexao.php';

// Verifica login e cargo

if (!isset($_SESSION['usuario_id']) || $_SESSION['cargo'] !== 'medico') {

    header("Location: ../../index.php");

    exit();

}

$mensagem = "";

// -------------------------

// CADASTRAR PACIENTE

// -------------------------

if (isset($_POST['acao']) && $_POST['acao'] === "cadastrar_paciente") {

    

    // Coleta e sanitiza os dados de entrada

    $nome = trim($_POST['nome'] ?? '');

    $data_nascimento = $_POST['data_nascimento'] ?? null;

    $cpf = trim($_POST['cpf'] ?? '');

    $endereco = trim($_POST['endereco'] ?? '');

    $telefone = trim($_POST['telefone'] ?? '');

    // Verifica campos obrigatórios no back-end

    if (empty($nome) || empty($data_nascimento)) {

        $mensagem = "<div class='alert alert-danger'>❌ Erro: Nome e Data de Nascimento são obrigatórios.</div>";

    } else {

        try {

            $sql = "INSERT INTO pacientes (nome, data_nascimento, cpf, endereco, telefone)

                    VALUES (:nome, :data_nascimento, :cpf, :endereco, :telefone)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([

                ':nome' => $nome,

                ':data_nascimento' => $data_nascimento,

                ':cpf' => $cpf,

                ':endereco' => $endereco,

                ':telefone' => $telefone

            ]);

            $mensagem = "<div class='alert alert-success'>✅ Paciente cadastrado com sucesso!</div>";

            

        } catch (PDOException $e) {

            $mensagem = "<div class='alert alert-danger'>❌ Erro ao cadastrar paciente. Detalhes: " . htmlspecialchars($e->getMessage()) . "</div>";

        }

    }

}

// -------------------------

// LISTAR PACIENTES COM FILTRO E ORDENAÇÃO

// -------------------------

$searchTerm = $_GET['search'] ?? '';

$sql = "SELECT * FROM pacientes";

$params = [];

if (!empty($searchTerm)) {

    // Busca por nome ou CPF

    $sql .= " WHERE nome LIKE :search OR cpf LIKE :search";

    $params[':search'] = '%' . $searchTerm . '%';

}

// Ordenação Alfabética por Nome

$sql .= " ORDER BY nome ASC"; 

$stmt = $pdo->prepare($sql);

$stmt->execute($params);

$pacientes = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>

<html lang="pt-BR">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>E-Amil | Atendimentos</title>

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

    body {

        background-color: var(--cor-fundo);

        font-family: 'Poppins', sans-serif;

        color: var(--cor-texto);

    }

    .container {

        padding-top: 40px;

        padding-bottom: 40px;

    }

    .card-custom {

        background: white;

        padding: 30px;

        border-radius: 20px;

        box-shadow: 0 10px 30px var(--cor-sombra);

        animation: fadeIn 0.6s ease-out;

    }

    h3 {

        color: var(--cor-vinho);

        font-family: 'Montserrat', sans-serif;

        font-weight: 700;

        margin-bottom: 25px;

        font-size: 1.8rem;

    }

    

    h3 i {

        color: var(--cor-vinho-claro);

    }

    h5 {

        font-family: 'Montserrat', sans-serif;

        color: var(--cor-vinho-claro);

        margin-bottom: 15px;

        font-weight: 600;

        border-bottom: 1px solid #eee;

        padding-bottom: 5px;

    }

    .btn-vinho {

        background: var(--cor-vinho);

        color: white;

        font-weight: 600;

        border-radius: 10px;

        transition: 0.3s ease, transform 0.1s;

        box-shadow: 0 4px 10px rgba(114, 0, 38, 0.3);

        padding: 10px 20px;

    }

    .btn-vinho:hover { 

        background: var(--cor-vinho-claro); 

        color: white;

        box-shadow: 0 6px 15px rgba(165, 42, 42, 0.4);

    }

    

    .btn-vinho:active {

        transform: scale(0.98);

    }

    /* Estilo da Tabela */

    .table thead {

        background: var(--cor-vinho);

        color: white;

    }

    .table thead th {

        border-bottom: none;

    }

    .table tbody tr {

        transition: background-color 0.3s;

    }

    .table tbody tr:hover {

        background-color: #fffafa; /* Fundo levemente vinho claro */

    }

    /* Estilo do Modal */

    .modal-content {

        border-radius: 15px;

        animation: slideInUp 0.5s ease-out;

    }

    .modal-header {

        background-color: var(--cor-vinho);

        color: white;

        border-radius: 15px 15px 0 0;

        border-bottom: none;

    }

    .modal-header .btn-close {

        filter: invert(1);

    }

    .modal-title {

        font-family: 'Montserrat', sans-serif;

        font-weight: 700;

    }

    .modal-footer .btn-secondary {

        border-radius: 8px;

    }

    .modal-footer .btn-vinho {

        margin-left: 10px;

    }

    /* Input de Pesquisa */

    .search-box {

        position: relative;

        margin-bottom: 25px;

    }

    .search-box i {

        position: absolute;

        left: 15px;

        top: 50%;

        transform: translateY(-50%);

        color: var(--cor-vinho-claro);

        pointer-events: none;

    }

    .search-box .form-control {

        padding-left: 40px;

        border-radius: 10px;

        transition: border-color 0.3s;

    }

    .search-box .form-control:focus {

        border-color: var(--cor-vinho-claro);

        box-shadow: 0 0 0 0.25rem rgba(165, 42, 42, 0.25);

    }

    

    /* Animações */

    @keyframes fadeIn {

        from { opacity: 0; transform: translateY(10px); }

        to { opacity: 1; transform: translateY(0); }

    }

    @keyframes slideInUp {

        from { opacity: 0; transform: translateY(50px); }

        to { opacity: 1; transform: translateY(0); }

    }

    

    /* Responsividade */

    @media (max-width: 576px) {

        .d-flex.justify-content-between {

            flex-direction: column;

            align-items: flex-start !important;

        }

        .d-flex.justify-content-between .btn {

            width: 100%;

            margin-top: 15px;

        }

    }

</style>

</head>

<body>

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3><i class="ri-heart-pulse-fill"></i> Atendimentos Médicos</h3>

        <button class="btn btn-vinho" data-bs-toggle="modal" data-bs-target="#modalPaciente">

            <i class="ri-user-add-line"></i> Cadastrar Paciente

        </button>

    </div>

    <?php if ($mensagem): ?>

        <?= $mensagem ?>

    <?php endif; ?>

    <div class="card-custom">

        <h5><i class="ri-group-line"></i> Pacientes Registrados</h5>

        

        <form method="GET" class="search-box">

            <i class="ri-search-line"></i>

            <input type="text" name="search" class="form-control" placeholder="Pesquisar por Nome ou CPF..." value="<?= htmlspecialchars($searchTerm) ?>">

        </form>

        <?php if (count($pacientes) === 0): ?>

            <p class="mt-3 text-muted">Nenhum paciente <?= !empty($searchTerm) ? 'encontrado' : 'cadastrado' ?>.</p>

        <?php else: ?>

        <div class="table-responsive mt-3">

            <table class="table align-middle table-hover">

                <thead>

                    <tr>

                        <th><i class="ri-id-card-line me-1"></i> Nome</th>

                        <th><i class="ri-fingerprint-line me-1"></i> CPF</th>

                        <th><i class="ri-phone-line me-1"></i> Telefone</th>

                        <th><i class="ri-cake-2-line me-1"></i> Nascimento</th>

                        <th><i class="ri-flask-line me-1"></i> Ação</th>

                    </tr>

                </thead>

                <tbody>

                    <?php foreach ($pacientes as $p): ?>

                    <tr>

                        <td><?= htmlspecialchars($p['nome']) ?></td>

                        <td><?= htmlspecialchars($p['cpf']) ?></td>

                        <td><?= htmlspecialchars($p['telefone']) ?></td>

                        <td><?= date("d/m/Y", strtotime($p['data_nascimento'])) ?></td>

                        <td>

                            <a href="nova_ficha.php?paciente_id=<?= $p['id'] ?>" class="btn btn-success btn-sm btn-vinho">

                                <i class="ri-file-list-3-line"></i> Atender

                            </a>

                        </td>

                    </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

        <?php endif; ?>

    </div>

    <div class="text-center mt-4">

        <a href="../painel_medico.php" class="text-decoration-none text-muted">

            <i class="ri-arrow-left-line"></i> Voltar ao Dashboard

        </a>

    </div>

</div>

<div class="modal fade" id="modalPaciente" tabindex="-1" aria-labelledby="modalPacienteLabel" aria-hidden="true">

  <div class="modal-dialog modal-dialog-centered">

    <div class="modal-content">

      <form method="POST">

        <input type="hidden" name="acao" value="cadastrar_paciente">

        <div class="modal-header">

          <h5 class="modal-title" id="modalPacienteLabel"><i class="ri-user-add-line"></i> Novo Paciente</h5>

          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>

        </div>

        <div class="modal-body">

            <div class="mb-3">

                <label><i class="ri-user-line"></i> Nome</label>

                <input type="text" name="nome" class="form-control" required>

            </div>

            <div class="mb-3">

                <label><i class="ri-cake-2-line"></i> Data de Nascimento</label>

                <input type="date" name="data_nascimento" class="form-control" required>

            </div>

            <div class="mb-3">

                <label><i class="ri-fingerprint-line"></i> CPF</label>

                <input type="text" name="cpf" class="form-control">

            </div>

            <div class="mb-3">

                <label><i class="ri-map-pin-line"></i> Endereço</label>

                <input type="text" name="endereco" class="form-control">

            </div>

            <div class="mb-3">

                <label><i class="ri-phone-line"></i> Telefone</label>

                <input type="text" name="telefone" class="form-control">

            </div>

        </div>

        <div class="modal-footer">

          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>

          <button type="submit" class="btn btn-vinho"><i class="ri-save-line"></i> Salvar</button>

        </div>

      </form>

    </div>

  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>

