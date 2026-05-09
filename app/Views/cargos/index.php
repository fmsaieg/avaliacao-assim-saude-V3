<?php
$cargo = $selecionado ?? ['id' => '', 'nome' => '', 'salario' => ''];
$voltarPesquisa = $pesquisou ? '/?r=cargos&nome=' . urlencode($termo) : '/?r=cargos';
$linkNovoCargo = $pesquisou ? $voltarPesquisa . '&acao=novo' : '/?r=cargos&acao=novo';
?>

<section class="page-heading">
    <span>Cadastro</span>
    <h1><a class="back-link" href="/?r=cadastro" aria-label="Voltar para escolha de cadastro">&lt;</a> Cargos</h1>
</section>

<section class="panel">
    <form class="filters cargo-search" method="get">
        <input type="hidden" name="r" value="cargos">
        <label>
            Pesquisar por nome do cargo
            <input type="text" name="nome" maxlength="30" value="<?= htmlspecialchars($termo) ?>" placeholder="Digite o nome do cargo">
        </label>
        <button type="submit">Pesquisar</button>
        <a class="button secondary" href="<?= htmlspecialchars($linkNovoCargo) ?>">Novo Cargo</a>
    </form>
</section>

<?php if ($pesquisou): ?>
<section class="<?= $mostrarFormulario ? 'grid-two' : '' ?>">
    <div class="panel">
        <h2>Resultado da pesquisa</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Salário</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cargos as $item): ?>
                        <tr class="<?= (int) ($cargo['id'] ?? 0) === (int) $item['id'] ? 'selected' : '' ?>" data-href="/?r=cargos&id=<?= (int) $item['id'] ?>&nome=<?= urlencode($termo) ?>">
                            <td><?= htmlspecialchars($item['nome']) ?></td>
                            <td>R$ <?= number_format((float) $item['salario'], 2, ',', '.') ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (count($cargos) === 0): ?>
                        <tr>
                            <td colspan="2" class="empty">Nenhum cargo encontrado.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php if ($mostrarFormulario): ?>
    <div class="panel form-panel">
        <div class="panel-title">
            <h2><?= !empty($cargo['id']) ? 'Alterar cargo' : 'Novo cargo' ?></h2>
            <a class="close-panel" href="<?= htmlspecialchars($voltarPesquisa) ?>" aria-label="Fechar formulário">X</a>
        </div>
        <form class="form" method="post" action="/?r=cargos/salvar" novalidate>
            <input type="hidden" name="id" value="<?= htmlspecialchars((string) $cargo['id']) ?>">
            <label>
                Nome *
                <input type="text" name="nome" required maxlength="30" placeholder="Digite o nome do cargo" value="<?= htmlspecialchars((string) $cargo['nome']) ?>">
            </label>
            <label>
                Salário *
                <input type="text" name="salario" required maxlength="13" inputmode="numeric" data-salary placeholder="Ex.: R$ 3.500,00" value="<?= htmlspecialchars($cargo['salario'] !== '' ? 'R$ ' . number_format((float) $cargo['salario'], 2, ',', '.') : '') ?>">
            </label>
            <div class="form-actions">
                <button type="submit">Salvar</button>
            </div>
        </form>

        <?php if (!empty($cargo['id'])): ?>
            <form class="delete-form" method="post" action="/?r=cargos/excluir" data-confirm="Confirma a exclusão deste cargo?">
                <input type="hidden" name="id" value="<?= (int) $cargo['id'] ?>">
                <button class="danger" type="submit">Excluir</button>
            </form>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</section>
<?php endif; ?>

<?php if ($mostrarFormulario && !$pesquisou): ?>
<section class="single-form">
    <div class="panel form-panel">
        <div class="panel-title">
            <h2>Novo cargo</h2>
            <a class="close-panel" href="/?r=cargos" aria-label="Fechar formulário">X</a>
        </div>
        <form class="form" method="post" action="/?r=cargos/salvar" novalidate>
            <input type="hidden" name="id" value="">
            <label>
                Nome *
                <input type="text" name="nome" required maxlength="30" placeholder="Digite o nome do cargo" value="">
            </label>
            <label>
                Salário *
                <input type="text" name="salario" required maxlength="13" inputmode="numeric" data-salary placeholder="Ex.: R$ 3.500,00" value="">
            </label>
            <div class="form-actions">
                <button type="submit">Salvar</button>
            </div>
        </form>
    </div>
</section>
<?php endif; ?>
