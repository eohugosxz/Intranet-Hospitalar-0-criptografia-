<?php

error_reporting(E_ALL);

ini_set('display_errors', 1);

session_start();

require_once '../../conexao.php'; // Certifique-se de que este caminho está correto

// --- Variável para armazenar a mensagem de erro (se houver) ---

$erro_db = null;

// Proteção de acesso

if (!isset($_SESSION['usuario_id']) || $_SESSION['cargo'] !== 'enfermeiro') {

    header("Location: ../../index.php");

    exit();

}

// Buscar exames (SADT) com dados do paciente e médico solicitante

$sql = "

    SELECT s.*, 

           p.nome AS paciente_nome,

           u.nome AS medico_nome

    FROM sadt s

    LEFT JOIN pacientes p ON s.paciente_id = p.id

    LEFT JOIN usuarios u ON s.medico_solicitante_id = u.id

    ORDER BY s.criado_em DESC

";

$exames = [];

// --- TENTATIVA DE EXECUÇÃO DA CONSULTA COM TRATAMENTO DE ERRO ---

try {

    $stmt = $pdo->query($sql);

    $exames = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $stmt = null; // Fecha o statement para liberar recursos

} catch (PDOException $e) {

    // Se a conexão estiver OK, mas a consulta falhar (Erro 500 provável)

    $erro_db = "Falha na consulta SQL. Erro: " . $e->getMessage();

    // Em produção, você registraria isso em um log, mas aqui exibimos para depuração.

    // O script não irá parar, mas a tabela estará vazia e exibirá a mensagem de erro.

}

?>

<!DOCTYPE html>

<html lang="pt-BR">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>E-Amil | SADT</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Montserrat:wght@500;700&display=swap" rel="stylesheet">

<style>

body {

    background: #f5f6fa;

    font-family: 'Poppins', sans-serif;

}

.card-custom {

    background: white;

    border-radius: 15px;

    box-shadow: 0 4px 10px rgba(0,0,0,0.1);

    padding: 25px;

}

h3 {

    font-family: 'Montserrat', sans-serif;

    color: #198754; /* verde */

}

.btn-verde {

    background: #198754;

    color: white;

    font-weight: 600;

    border-radius: 8px;

    transition: 0.3s;

}

.btn-verde:hover { background: #157347; }

.table th {

    color: #198754;

}

.status {

    font-weight: 600;

    text-transform: capitalize;

}

.status.pendente { color: #ffc107; }

.status.disponivel { color: #198754; }

.status.aguardando { color: #0d6efd; }

</style>

</head>

<body>

<div class="container mt-5 mb-5">

    <a href="../painel_enfermeiro.php" class="text-decoration-none mb-3 d-inline-block">

        <i class="fa-solid fa-arrow-left"></i> Voltar

    </a>

    <div class="card-custom">

        <h3><i class="fa-solid fa-vials"></i> Exames Solicitados</h3>

        <p class="text-muted mb-4">Visualize todos os exames solicitados pelos médicos e seus respectivos status.</p>

        <?php if ($erro_db): ?>

            <div class="alert alert-danger" role="alert">

                <strong>Erro de Banco de Dados:</strong> <?= htmlspecialchars($erro_db) ?>

            </div>

        <?php endif; ?>

        <div class="table-responsive">

            <table class="table align-middle">

                <thead>

                    <tr>

                        <th>#</th>

                        <th>Paciente</th>

                        <th>Médico Solicitante</th>

                        <th>Tipo de Exame</th>

                        <th>Status</th>

                        <th>Resultado</th>

                        <th>Ações</th>

                    </tr>

                </thead>

                <tbody>

                    <?php if (count($exames) > 0): ?>

                        <?php foreach ($exames as $ex): ?>

                            <tr>

                                <td><?= htmlspecialchars($ex['id']) ?></td>

                                <td><?= htmlspecialchars($ex['paciente_nome'] ?? 'Desconhecido') ?></td>

                                <td><?= htmlspecialchars($ex['medico_nome'] ?? 'N/A') ?></td>

                                <td><?= htmlspecialchars($ex['tipo_exame']) ?></td>

                                <td class="status <?= strtolower($ex['status']) ?>">

                                    <?= htmlspecialchars($ex['status']) ?>

                                </td>

                                <td>

                                    <?php if (!empty($ex['resultado'])): ?>

                                        <span class="text-success"><i class="fa-solid fa-check-circle"></i> Disponível</span>

                                    <?php else: ?>

                                        <span class="text-muted"><i class="fa-regular fa-clock"></i> Aguardando</span>

                                    <?php endif; ?>

                                </td>

                                <td>

                                    <?php if (!empty($ex['resultado'])): ?>

                                        <a href="ver_exame.php?id=<?= $ex['id'] ?>" class="btn btn-verde btn-sm">

                                            <i class="fa-solid fa-eye"></i> Visualizar

                                        </a>

                                    <?php else: ?>

                                        <button class="btn btn-secondary btn-sm" disabled>

                                            <i class="fa-solid fa-hourglass-half"></i> Indisponível

                                        </button>

                                    <?php endif; ?>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>

                            <td colspan="7" class="text-center text-muted">Nenhum exame solicitado encontrado.

                                <?php if ($erro_db): ?>

                                    Verifique os detalhes do erro acima.

                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>

</html>

