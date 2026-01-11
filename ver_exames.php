<?php

session_start();

require_once '../../conexao.php';

// Proteção

if (!isset($_SESSION['usuario_id']) || strtolower($_SESSION['cargo']) !== 'medico') {

    header("Location: ../../index.php");

    exit();

}

// Verifica se o ID do paciente foi passado

if (!isset($_GET['paciente_id']) || empty($_GET['paciente_id'])) {

    header("Location: exames.php");

    exit();

}

$paciente_id = $_GET['paciente_id'];

// 1. Busca dados do paciente

$stmt = $pdo->prepare("SELECT id, nome, cpf FROM pacientes WHERE id = ?");

$stmt->execute([$paciente_id]);

$paciente = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$paciente) {

    die("Paciente não encontrado. ID buscado: " . htmlspecialchars($paciente_id));

}

// 2. Busca histórico de exames SADT (incluindo o resultado)

$stmtExames = $pdo->prepare("

    SELECT 

        s.id, 

        s.tipo_exame, 

        s.status, 

        s.criado_em,

        s.resultado, -- CAMPO SADT.RESULTADO

        u_medico.nome AS medico_solicitante,

        u_biomedico.nome AS biomedico_responsavel

    FROM sadt s

    LEFT JOIN usuarios u_medico ON s.medico_solicitante_id = u_medico.id

    LEFT JOIN usuarios u_biomedico ON s.biomedico_responsavel_id = u_biomedico.id

    WHERE s.paciente_id = ?

    ORDER BY s.criado_em DESC

");

$stmtExames->execute([$paciente_id]);

$exames = $stmtExames->fetchAll(PDO::FETCH_ASSOC);

// Mapeamento de Status para Cores e Ícones

function formatarStatus($status) {

    // 💡 CORREÇÃO: Usa trim() e strtolower() para padronizar o valor.

    $status = strtolower(trim($status)); 

    $classes = [

        // STATUS CORRIGIDO PARA 'PENDENTE'

        'pendente' => ['text' => 'Pendente', 'class' => 'status-solicitado', 'icon' => 'ri-time-line'],

        'em andamento' => ['text' => 'Em Andamento', 'class' => 'status-andamento', 'icon' => 'ri-loader-4-line'],

        'concluído' => ['text' => 'Concluído', 'class' => 'status-concluido', 'icon' => 'ri-check-double-line'], 

        'cancelado' => ['text' => 'Cancelado', 'class' => 'status-cancelado', 'icon' => 'ri-close-circle-line'],

    ];

    return $classes[$status] ?? ['text' => $status, 'class' => 'status-desconhecido', 'icon' => 'ri-question-line'];

}

?>

<!DOCTYPE html>

<html lang="pt-BR">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>E-Amil | Exames de <?= htmlspecialchars($paciente['nome']) ?></title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@700&display=swap" rel="stylesheet">

<style>

    /* Variáveis de Cores Vinho */

    :root {

        --cor-vinho: #720026;

        --cor-vinho-claro: #A52A2A;

        --cor-fundo: #fbfbfd;

        --cor-sombra: rgba(114, 0, 38, 0.1);

    }

    body {

        font-family: 'Poppins', sans-serif;

        background-color: var(--cor-fundo);

        padding: 40px 20px;

    }

    .container-custom {

        background-color: #ffffff;

        padding: 40px;

        border-radius: 20px;

        box-shadow: 0 10px 30px var(--cor-sombra);

        width: 100%;

        max-width: 1200px;

        margin: 0 auto;

        animation: fadeIn 0.8s ease-out;

    }

    h1 {

        font-family: 'Montserrat', sans-serif;

        color: var(--cor-vinho);

        margin-bottom: 30px;

        font-size: 2.2rem;

        font-weight: 700;

        border-bottom: 3px solid var(--cor-vinho-claro);

        padding-bottom: 10px;

    }

    .paciente-info-box {

        background: #f8f0f0;

        border-left: 6px solid var(--cor-vinho);

        padding: 20px;

        border-radius: 10px;

        margin-bottom: 30px;

        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);

    }

    /* Tabela e Status */

    .table-exames thead {

        background-color: var(--cor-vinho);

        color: white;

    }

    

    .table-exames th, .table-exames td {

        vertical-align: middle;

        text-align: center;

    }

    .status-badge {

        display: inline-block;

        padding: 5px 10px;

        border-radius: 15px;

        font-weight: 600;

        font-size: 0.9em;

    }

    

    .status-solicitado { background: #fff3cd; color: #856404; }

    .status-andamento { background: #e0f7fa; color: #00796b; }

    .status-concluido { background: #d4edda; color: #155724; } 

    .status-cancelado { background: #f8d7da; color: #721c24; }

    /* Botões de Ação */

    .btn-acao {

        border-radius: 6px;

        padding: 8px 12px;

        font-size: 0.9em;

        transition: transform 0.2s;

    }

    .btn-acao:hover {

        transform: translateY(-1px);

    }

    .btn-ver-resultado { background: #28a745; color: white; border: none; } 

    .btn-ver-resultado:hover { background: #1e7e34; }

    .btn-info-anexo { background: #17a2b8; color: white; border: none; } 

    .btn-info-anexo:hover { background: #138496; }

    .btn-status-pendente { background: #ffc107; color: #343a40; border: none; } 

    .btn-status-pendente:hover { background: #e0a800; }

    /* Modal Vinho */

    .modal-header-vinho {

        background-color: var(--cor-vinho);

        color: white;

        border-radius: calc(0.5rem - 1px) calc(0.5rem - 1px) 0 0;

    }

    .resultado-text-box {

        white-space: pre-wrap;

        font-family: 'Poppins', monospace;

        background: #f4f4f4;

        padding: 15px;

        border-radius: 8px;

        border-left: 5px solid var(--cor-vinho-claro);

        overflow-y: auto;

        max-height: 400px;

        color: var(--cor-texto);

    }

</style>

</head>

<body>

<div class="container-custom">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <a href="exames.php" class="btn btn-voltar text-decoration-none" style="color: var(--cor-vinho-claro); font-weight: 600;">

            <i class="ri-arrow-left-line"></i> Voltar à Lista de Pacientes

        </a>

        <a href="solicitar_exame.php?paciente_id=<?= urlencode($paciente['id']) ?>" class="btn btn-solicitar-novo" style="background: var(--cor-vinho); color: white;">

            <i class="ri-add-circle-line"></i> Solicitar Novo Exame

        </a>

    </div>

    <h1><i class="ri-microscope-line"></i> Histórico SADT</h1>

    <h2 class="h5 text-muted">Exames de: <strong class="text-dark"><?= htmlspecialchars($paciente['nome']) ?></strong></h2>

    <div class="paciente-info-box row">

        <div class="col-md-6"><strong>CPF:</strong> <?= htmlspecialchars($paciente['cpf']) ?></div>

        <div class="col-md-6"><strong>ID Paciente:</strong> <?= htmlspecialchars($paciente['id']) ?></div>

    </div>

    

    <?php if (count($exames) > 0): ?>

        <div class="table-responsive">

            <table class="table table-striped table-hover table-exames">

                <thead>

                    <tr>

                        <th><i class="ri-dossier-line"></i> Tipo de Exame</th>

                        <th><i class="ri-calendar-line"></i> Data Solicitação</th>

                        <th><i class="ri-user-star-line"></i> Médico Solicitante</th>

                        <th><i class="ri-flask-line"></i> Biomédico Resp.</th>

                        <th><i class="ri-flag-line"></i> Status</th>

                        <th><i class="ri-file-text-line"></i> Ação</th>

                    </tr>

                </thead>

                <tbody>

                    <?php foreach ($exames as $e): 

                        // Limpa o status e torna minúsculo

                        $status_limpo = strtolower(trim($e['status'])); 

                        

                        // Determina as propriedades do exame

                        $status_info = formatarStatus($e['status']);

                        

                        // 💡 CORREÇÃO APLICADA: Compara com 'concluído' (com acento)

                        $is_concluido = ($status_limpo === 'concluído'); 

                        // STATUS CORRIGIDO PARA 'PENDENTE'

                        $is_pendente = in_array($status_limpo, ['pendente', 'em andamento']);

                        $has_resultado = $is_concluido && !empty($e['resultado']);

                        $button_text = "";

                        $button_class = "btn-acao";

                        $content_to_display = ""; 

                        $modal_title_prefix = "";

                    ?>

                        <tr>

                            <td class="text-start ps-3"><strong><?= htmlspecialchars($e['tipo_exame']) ?></strong></td>

                            <td><?= date('d/m/Y H:i', strtotime($e['criado_em'])) ?></td>

                            <td><?= htmlspecialchars($e['medico_solicitante'] ?? 'N/A') ?></td>

                            <td><?= htmlspecialchars($e['biomedico_responsavel'] ?? 'Aguardando') ?></td>

                            <td>

                                <span class="status-badge <?= $status_info['class'] ?>">

                                    <i class="<?= $status_info['icon'] ?>"></i> <?= $status_info['text'] ?>

                                </span>

                            </td>

                            <td>

                                <?php

                                    // 1. Exame Cancelado (Sem botão)

                                    if ($status_limpo === 'cancelado') {

                                        echo "<span class='text-danger'><i class='ri-close-circle-line'></i> Cancelado</span>";

                                        continue;

                                    }

                                    // 2. Concluído COM Resultado no campo (Prioridade Máxima)

                                    if ($has_resultado) {

                                        $button_text = "Ver Resultado";

                                        $button_class .= " btn-ver-resultado";

                                        // 🎯 Pega o resultado diretamente da coluna 'resultado'

                                        $content_to_display = $e['resultado']; 

                                        $modal_title_prefix = "Resultado Final";

                                    } 

                                    // 3. Concluído SEM Resultado no campo

                                    elseif ($is_concluido) {

                                        $button_text = "Ver Anexo (Concluído)";

                                        $button_class .= " btn-info-anexo";

                                        $content_to_display = "O exame está **Concluído**, mas o laudo em texto não foi preenchido. É provável que o resultado seja um arquivo anexo (PDF/Imagem).";

                                        $modal_title_prefix = "Laudo Anexado";

                                    } 

                                    // 4. Pendente (Solicitado ou Em Andamento)

                                    elseif ($is_pendente) {

                                        $button_text = "Ver Status";

                                        $button_class .= " btn-status-pendente";

                                        $content_to_display = "O exame está com status: **" . $status_info['text'] . "**, solicitado em " . date('d/m/Y H:i', strtotime($e['criado_em'])) . ".<br><br>O resultado final ainda não foi liberado e está **pendente** na área SADT.";

                                        $modal_title_prefix = "Status Pendente";

                                    } else {

                                        // 5. Fallback para status inesperado

                                        $button_text = "Status Desconhecido";

                                        $button_class .= " btn-secondary";

                                        $content_to_display = "Status do exame: **" . $status_info['text'] . "**. Valor no DB: '" . htmlspecialchars($e['status']) . "'. O sistema não conseguiu processar o status. Verifique o valor na base de dados.";

                                        $modal_title_prefix = "Erro de Status";

                                    }

                                ?>

                                

                                <button 

                                    type="button" 

                                    class="btn btn-sm <?= $button_class ?>" 

                                    data-bs-toggle="modal" 

                                    data-bs-target="#resultadoModal"

                                    data-tipo-exame="<?= htmlspecialchars($e['tipo_exame']) ?>"

                                    data-resultado="<?= htmlspecialchars($content_to_display) ?>" 

                                    data-title-prefix="<?= htmlspecialchars($modal_title_prefix) ?>"

                                >

                                    <i class="ri-eye-line"></i> <?= $button_text ?>

                                </button>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php else: ?>

        <div class="alert alert-info text-center mt-4">

            <i class="ri-information-line"></i> Não há exames SADT registrados para este paciente.

        </div>

    <?php endif; ?>

</div>

<div class="modal fade" id="resultadoModal" tabindex="-1" aria-labelledby="resultadoModalLabel" aria-hidden="true">

  <div class="modal-dialog modal-lg modal-dialog-scrollable">

    <div class="modal-content">

      <div class="modal-header modal-header-vinho">

        <h5 class="modal-title" id="resultadoModalLabel"><i class="ri-file-text-line"></i> </h5>

        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>

      </div>

      <div class="modal-body">

        <p class="mb-3"><strong>Exame:</strong> <span id="modal-tipo-exame"></span></p>

        <hr>

        <div id="modal-resultado-content" class="resultado-text-box">

            </div>

      </div>

      <div class="modal-footer">

        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>

        <button type="button" class="btn btn-primary" onclick="window.print()" style="background: var(--cor-vinho-claro); border: none;"><i class="ri-printer-line"></i> Imprimir Laudo</button>

      </div>

    </div>

  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

    // JavaScript para manipular o Modal e injetar o resultado ou status

    document.addEventListener('DOMContentLoaded', function () {

        const resultadoModal = document.getElementById('resultadoModal');

        

        if (resultadoModal) {

            resultadoModal.addEventListener('show.bs.modal', function (event) {

                const button = event.relatedTarget; 

                

                // Extrai as informações dos atributos data-*

                const tipoExame = button.getAttribute('data-tipo-exame');

                const resultado = button.getAttribute('data-resultado');

                const titlePrefix = button.getAttribute('data-title-prefix');

                // Atualiza o conteúdo do modal

                const modalTitle = resultadoModal.querySelector('#resultadoModalLabel');

                const modalTipoExame = resultadoModal.querySelector('#modal-tipo-exame');

                const modalBody = resultadoModal.querySelector('#modal-resultado-content');

                // Define o título do modal dinamicamente

                modalTitle.innerHTML = `<i class="ri-file-text-line"></i> ${titlePrefix}`;

                

                // Define o tipo do exame

                modalTipoExame.textContent = tipoExame;

                

                // Limpa e insere o conteúdo (sadt.resultado ou Status/Mensagem)

                modalBody.innerHTML = resultado;

            });

        }

    });

</script>

</body>

</html>

