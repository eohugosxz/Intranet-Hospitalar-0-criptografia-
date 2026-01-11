<?php

session_start();

require_once '../../conexao.php';

// Proteção

if (!isset($_SESSION['usuario_id']) || $_SESSION['cargo'] !== 'medico') {

    header("Location: ../../index.php");

    exit();

}

$profissional_id = $_SESSION['usuario_id'];

// Buscar atestados emitidos

$stmt = $pdo->prepare("

    SELECT a.*, p.nome AS paciente_nome, p.cpf, p.telefone, p.data_nascimento

    FROM atestados a

    JOIN pacientes p ON a.paciente_id = p.id

    WHERE a.profissional_id = :id

    ORDER BY a.criado_em DESC

");

$stmt->execute([':id' => $profissional_id]);

$atestados = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>

<html lang="pt-BR">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>E-Amil | Meus Atestados</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>

/* Cores e Fontes - Tema Vinho/Bordô Luxuoso */

:root {

    --cor-vinho: #8B0000; /* Vinho Profundo */

    --cor-secundaria: #A52A2A; /* Marrom-avermelhado para destaque */

    --cor-clara: #ffffff;

    --cor-fundo: #f0f0f5;

    --cor-sombra: rgba(139, 0, 0, 0.25);

    --fonte-titulo: 'Playfair Display', serif;

    --fonte-corpo: 'Poppins', sans-serif;

}

body {

    background: var(--cor-fundo);

    font-family: var(--fonte-corpo);

    transition: background-color 0.5s;

}

.container {

    animation: fadeIn 1s ease-out;

}

@keyframes fadeIn {

    from { opacity: 0; transform: translateY(20px); }

    to { opacity: 1; transform: translateY(0); }

}

.card-custom {

    background: var(--cor-clara);

    border-radius: 25px;

    box-shadow: 0 15px 40px var(--cor-sombra);

    padding: 35px;

    border: none;

    transition: all 0.4s ease;

    overflow: hidden; /* Para não vazar a sombra do hover */

}

.card-custom:hover {

    box-shadow: 0 20px 50px rgba(139, 0, 0, 0.4);

    transform: translateY(-3px);

}

h3 {

    font-family: var(--fonte-titulo);

    color: var(--cor-vinho);

    font-weight: 700;

    border-bottom: 2px solid var(--cor-secundaria);

    padding-bottom: 10px;

    margin-bottom: 25px;

}

/* Estilo do Botão Principal - Novo Atestado */

.btn-vinho {

    background: var(--cor-vinho);

    color: white;

    font-weight: 700;

    border-radius: 12px;

    transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);

    border: 1px solid var(--cor-vinho);

    box-shadow: 0 4px 10px rgba(0,0,0,0.1);

}

.btn-vinho:hover { 

    background: var(--cor-secundaria);

    border-color: var(--cor-secundaria);

    transform: scale(1.05);

    box-shadow: 0 8px 15px var(--cor-sombra);

    color: white;

}

/* Estilo da Tabela */

.table {

    border-radius: 15px;

    overflow: hidden; /* Garante que os cantos da tabela fiquem arredondados dentro do card */

    border: 1px solid #e0e0e0;

}

.table th {

    color: var(--cor-clara);

    background-color: var(--cor-vinho);

    font-weight: 600;

    text-transform: uppercase;

    letter-spacing: 0.5px;

    cursor: pointer;

    transition: background-color 0.3s;

}

.table th:hover {

    background-color: var(--cor-secundaria);

}

.table td {

    vertical-align: middle;

    padding: 15px 10px;

    transition: background-color 0.3s;

}

.table-striped > tbody > tr:nth-of-type(odd) > * {

    background-color: #fcf8f8; /* Listras mais claras */

}

.table tbody tr:hover {

    background-color: #ffeaea; /* Destaque ao passar o mouse na linha */

    box-shadow: inset 5px 0 0 var(--cor-vinho); /* Borda lateral de destaque */

}

.badge-vinho {

    background-color: var(--cor-secundaria);

    color: white;

    padding: 0.6em 1em;

    border-radius: 8px;

    font-weight: 600;

    box-shadow: 0 2px 5px rgba(0,0,0,0.1);

    animation: pulse 1.5s infinite alternate;

}

@keyframes pulse {

    from { opacity: 0.9; }

    to { opacity: 1; }

}

/* Campo de Pesquisa Elegante */

.form-control-search {

    border-radius: 10px;

    border: 2px solid #ddd;

    padding: 0.8rem 1rem;

    box-shadow: inset 0 1px 3px rgba(0,0,0,0.05);

}

.form-control-search:focus {

    border-color: var(--cor-secundaria);

    box-shadow: 0 0 0 0.25rem rgba(139, 0, 0, 0.3);

}

/* Botão de Visualizar na Tabela */

.btn-sm-visualizar {

    background: none;

    color: var(--cor-vinho);

    border: 1px solid var(--cor-vinho);

    border-radius: 8px;

    padding: 5px 10px;

    font-weight: 600;

    transition: all 0.3s;

}

.btn-sm-visualizar:hover {

    background: var(--cor-vinho);

    color: white;

    box-shadow: 0 4px 8px var(--cor-sombra);

}

/* Paginação - Estilizada */

.page-link-vinho {

    color: var(--cor-vinho);

    border-color: #ccc;

    margin: 0 5px;

    border-radius: 8px !important;

    transition: all 0.3s;

}

.page-link-vinho:hover {

    background-color: #fbe6e6; /* Cor de fundo suave no hover */

    color: var(--cor-vinho);

    border-color: var(--cor-vinho);

}

.page-item.active .page-link-vinho {

    background-color: var(--cor-vinho);

    border-color: var(--cor-secundaria);

    color: white;

    font-weight: 700;

    box-shadow: 0 4px 10px var(--cor-sombra);

}

/* Ícone de Voltar */

.link-voltar {

    color: var(--cor-secundaria);

    font-weight: 600;

    transition: color 0.3s;

}

.link-voltar:hover {

    color: var(--cor-vinho);

    text-decoration: underline;

}

</style>

</head>

<body>

<div class="container mt-5 mb-5">

    <a href="../painel_medico.php" class="link-voltar mb-4 d-inline-block">

        <i class="fa-solid fa-arrow-left-long me-2"></i> Voltar ao Painel

    </a>

    <div class="card-custom">

        <h3 class="d-flex align-items-center"><i class="fa-solid fa-file-signature me-3"></i> Meus Atestados Emitidos</h3>

        <p class="text-muted mb-4"><i class="fa-solid fa-chart-line me-2"></i> Dashboard de gerenciamento dos documentos médicos que você emitiu.</p>

        

        <div class="row mb-4 align-items-center">

            <div class="col-md-4 mb-3 mb-md-0">

                <a href="novo_atestado.php" class="btn btn-vinho w-100">

                    <i class="fa-solid fa-plus-circle me-2"></i> Emitir Novo Atestado

                </a>

            </div>

            <div class="col-md-8">

                <div class="input-group">

                    <span class="input-group-text bg-white border-end-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>

                    <input type="text" id="campoBusca" class="form-control form-control-search border-start-0" placeholder="Buscar por Paciente, CPF ou Diagnóstico..." onkeyup="filtrarTabela()">

                </div>

            </div>

        </div>

        

        <div class="table-responsive">

            <table class="table align-middle table-striped" id="tabelaAtestados">

                <thead>

                    <tr>

                        <th><i class="fa-solid fa-hashtag me-1"></i> ID</th>

                        <th onclick="ordenarTabela(1)" style="cursor: pointer;"><i class="fa-solid fa-user-tag me-1"></i> Paciente <i class="fa-solid fa-sort"></i></th>

                        <th><i class="fa-solid fa-id-card me-1"></i> CPF</th>

                        <th onclick="ordenarTabela(3)" style="cursor: pointer;"><i class="fa-solid fa-calendar-times me-1"></i> Dias <i class="fa-solid fa-sort"></i></th>

                        <th><i class="fa-solid fa-briefcase-medical me-1"></i> Diagnóstico</th>

                        <th><i class="fa-solid fa-clock me-1"></i> Emitido em</th>

                        <th><i class="fa-solid fa-cogs me-1"></i> Ação</th>

                    </tr>

                </thead>

                <tbody>

                    <?php if (count($atestados) > 0): ?>

                        <?php foreach ($atestados as $a): ?>

                            <tr>

                                <td><span class="text-muted"><?= htmlspecialchars(substr($a['id'], 0, 6)) ?>...</span></td>

                                <td><?= htmlspecialchars($a['paciente_nome']) ?></td>

                                <td><?= htmlspecialchars($a['cpf']) ?></td>

                                <td><span class="badge badge-vinho"><?= htmlspecialchars($a['dias_afastamento']) ?> dias</span></td>

                                <td><?= htmlspecialchars($a['diagnostico']) ?></td>

                                <td><?= date('d/m/Y H:i', strtotime($a['criado_em'])) ?></td>

                                <td>

                                    <a href="visualizar_atestado.php?id=<?= $a['id'] ?>" class="btn btn-sm btn-sm-visualizar">

                                        <i class="fa-solid fa-eye me-1"></i> Ver

                                    </a>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>

                            <td colspan="7" class="text-center text-muted py-5">

                                <i class="fa-solid fa-exclamation-triangle fa-3x mb-3 d-block mx-auto text-warning"></i>

                                **Atenção:** Nenhum atestado encontrado. Comece a emitir agora!

                            </td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

        

        <nav aria-label="Paginação de Atestados">

            <ul class="pagination justify-content-center mt-4" id="paginacao">

                </ul>

        </nav>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

    // -----------------------------------------------------------

    // JS para Paginação, Busca e Ordenação (Front-end)

    // -----------------------------------------------------------

    const tabela = document.getElementById('tabelaAtestados');

    const corpoTabela = tabela.querySelector('tbody');

    // Cria uma cópia imutável das linhas originais da tabela

    const linhasOriginais = Array.from(corpoTabela.querySelectorAll('tr'));

    const itensPorPagina = 10; // Defina quantos itens por página deseja

    let paginaAtual = 1;

    let ordenacaoAtual = { coluna: -1, direcao: 'asc' };

    

    function exibirPagina(pagina, linhasArray) {

        corpoTabela.innerHTML = ''; 

        const inicio = (pagina - 1) * itensPorPagina;

        const fim = inicio + itensPorPagina;

        const linhasPagina = linhasArray.slice(inicio, fim);

        

        if (linhasPagina.length === 0 && linhasArray.length > 0) {

             // Se chegou a uma página vazia (raro, mas evita erro)

             pagina = Math.max(1, pagina - 1);

             paginaAtual = pagina;

             exibirPagina(pagina, linhasArray);

             return;

        } else if (linhasPagina.length === 0 && linhasArray.length === 0) {

             // Se não houver resultados após o filtro/busca

            corpoTabela.innerHTML = `

                <tr>

                    <td colspan="7" class="text-center text-muted py-4">

                        <i class="fa-solid fa-search-minus fa-3x mb-3 d-block mx-auto text-danger"></i>

                        Nenhum atestado corresponde ao critério de busca.

                    </td>

                </tr>

            `;

            document.getElementById('paginacao').innerHTML = '';

            return;

        }

        

        // Animação de entrada das novas linhas

        linhasPagina.forEach((linha, index) => {

            corpoTabela.appendChild(linha);

            linha.style.opacity = 0;

            linha.style.animation = `slideIn 0.3s ease-out ${index * 0.05}s forwards`;

        });

        

        renderizarPaginacao(linhasArray.length);

    }

    

    // CSS Keyframes para animação das linhas

    const style = document.createElement('style');

    style.innerHTML = `

        @keyframes slideIn {

            from { opacity: 0; transform: translateX(-10px); }

            to { opacity: 1; transform: translateX(0); }

        }

    `;

    document.head.appendChild(style);

    

    function renderizarPaginacao(totalItens) {

        const totalPaginas = Math.ceil(totalItens / itensPorPagina);

        const ulPaginacao = document.getElementById('paginacao');

        ulPaginacao.innerHTML = '';

        

        if (totalPaginas <= 1) return;

        

        // Botão "Anterior"

        let liPrev = document.createElement('li');

        liPrev.className = `page-item ${paginaAtual === 1 ? 'disabled' : ''}`;

        liPrev.innerHTML = `<a class="page-link page-link-vinho" href="#" onclick="mudarPagina(${paginaAtual - 1}); return false;"><i class="fa-solid fa-chevron-left"></i></a>`;

        ulPaginacao.appendChild(liPrev);

        

        // Botões Numéricos (Limita para não poluir demais)

        const maxBotoes = 5;

        let startPage = Math.max(1, paginaAtual - Math.floor(maxBotoes / 2));

        let endPage = Math.min(totalPaginas, startPage + maxBotoes - 1);

        

        if (endPage - startPage + 1 < maxBotoes) {

            startPage = Math.max(1, endPage - maxBotoes + 1);

        }

        

        for (let i = startPage; i <= endPage; i++) {

            const li = document.createElement('li');

            li.className = `page-item ${i === paginaAtual ? 'active' : ''}`;

            li.innerHTML = `

                <a class="page-link page-link-vinho" href="#" onclick="mudarPagina(${i}); return false;">${i}</a>

            `;

            ulPaginacao.appendChild(li);

        }

        

        // Botão "Próximo"

        let liNext = document.createElement('li');

        liNext.className = `page-item ${paginaAtual === totalPaginas ? 'disabled' : ''}`;

        liNext.innerHTML = `<a class="page-link page-link-vinho" href="#" onclick="mudarPagina(${paginaAtual + 1}); return false;"><i class="fa-solid fa-chevron-right"></i></a>`;

        ulPaginacao.appendChild(liNext);

    }

    

    function mudarPagina(novaPagina) {

        const totalItens = linhasAtualmenteFiltradas.length;

        const totalPaginas = Math.ceil(totalItens / itensPorPagina);

        if (novaPagina >= 1 && novaPagina <= totalPaginas) {

            paginaAtual = novaPagina;

            exibirPagina(paginaAtual, linhasAtualmenteFiltradas);

        }

    }

    

    let linhasAtualmenteFiltradas = [];

    

    function filtrarTabela() {

        const termo = document.getElementById('campoBusca').value.toLowerCase();

        

        // 1. Filtrar com base no termo de busca

        let linhasFiltradas = linhasOriginais.filter(linha => {

            const textoLinha = Array.from(linha.cells).map(cell => cell.textContent.toLowerCase()).join(' ');

            return textoLinha.includes(termo);

        });

        

        // 2. Aplicar a ordenação

        if (ordenacaoAtual.coluna !== -1) {

            linhasFiltradas.sort((a, b) => {

                const aText = a.cells[ordenacaoAtual.coluna].textContent.trim();

                const bText = b.cells[ordenacaoAtual.coluna].textContent.trim();

                

                // Colunas numéricas (Dias: 3)

                if (ordenacaoAtual.coluna === 3) {

                    const aNum = parseInt(aText);

                    const bNum = parseInt(bText);

                    return ordenacaoAtual.direcao === 'asc' ? aNum - bNum : bNum - aNum;

                }

                

                // Colunas de texto (Paciente: 1, Diagnóstico: 4, etc.)

                return ordenacaoAtual.direcao === 'asc' ? aText.localeCompare(bText) : bText.localeCompare(aText);

            });

        }

        

        linhasAtualmenteFiltradas = linhasFiltradas;

        paginaAtual = 1;

        exibirPagina(paginaAtual, linhasAtualmenteFiltradas);

    }

    

    function ordenarTabela(colunaIndex) {

        if (ordenacaoAtual.coluna === colunaIndex) {

            ordenacaoAtual.direcao = ordenacaoAtual.direcao === 'asc' ? 'desc' : 'asc';

        } else {

            ordenacaoAtual.coluna = colunaIndex;

            ordenacaoAtual.direcao = 'asc'; 

        }

        

        // Atualiza os ícones de ordenação

        tabela.querySelectorAll('th i.fa-sort, th i.fa-sort-up, th i.fa-sort-down').forEach(icon => {

            if (icon.parentElement.onclick) { // Só reseta os que são clicáveis

                icon.className = 'fa-solid fa-sort';

            }

        });

        

        const th = tabela.querySelector(`th:nth-child(${colunaIndex + 1})`);

        if (th) {

            const sortIcon = th.querySelector('i.fa-sort');

            if (sortIcon) {

                sortIcon.className = ordenacaoAtual.direcao === 'asc' ? 'fa-solid fa-sort-up' : 'fa-solid fa-sort-down';

            }

        }

        

        filtrarTabela();

    }

    

    // Inicializa a tabela ao carregar a página: Ordena por Paciente (coluna 1)

    document.addEventListener('DOMContentLoaded', () => {

        ordenarTabela(1);

    });

</script>

</body>

</html>

