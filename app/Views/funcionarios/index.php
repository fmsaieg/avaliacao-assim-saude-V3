<?php
$funcionario = $selecionado ?? [
    'id' => '',
    'nome' => '',
    'data_nascimento' => '',
    'cep' => '',
    'logradouro' => '',
    'numero' => '',
    'complemento' => '',
    'bairro' => '',
    'municipio' => '',
    'uf' => '',
    'cpf' => '',
    'email' => '',
    'telefone' => '',
    'cargo_id' => '',
];
$voltarPesquisa = $pesquisou ? '/?r=funcionarios&termo=' . urlencode($termo) : '/?r=funcionarios';
$linkNovoFuncionario = $pesquisou ? $voltarPesquisa . '&acao=novo' : '/?r=funcionarios&acao=novo';
$camposInvalidos = $camposInvalidos ?? [];
$classeCampo = fn (string $campo): string => in_array($campo, $camposInvalidos, true) ? ' class="field-invalid"' : '';
$linkRetornoFormulario = !empty($funcionario['id'])
    ? '/?r=funcionarios&id=' . (int) $funcionario['id'] . ($pesquisou ? '&termo=' . urlencode($termo) : '')
    : $linkNovoFuncionario;
?>

<section class="page-heading">
    <span>Cadastro</span>
    <h1><a class="back-link" href="/?r=cadastro" aria-label="Voltar para escolha de cadastro">&lt;</a> Funcionários</h1>
</section>

<section class="panel">
    <form class="filters funcionario-search" method="get">
        <input type="hidden" name="r" value="funcionarios">
        <label>
            Pesquisar por nome ou CPF
            <input type="text" name="termo" value="<?= htmlspecialchars($termo) ?>" placeholder="Digite o nome ou CPF do funcionário">
        </label>
        <button type="submit">Pesquisar</button>
        <a class="button secondary" href="<?= htmlspecialchars($linkNovoFuncionario) ?>">Novo funcionário</a>
    </form>
</section>

<?php if ($pesquisou): ?>
<section class="<?= $mostrarFormulario ? 'grid-two wide-form' : '' ?>">
    <div class="panel">
        <h2>Resultado da pesquisa</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>CPF</th>
                        <th>Cargo</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($funcionarios as $item): ?>
                        <tr class="<?= (int) ($funcionario['id'] ?? 0) === (int) $item['id'] ? 'selected' : '' ?>" data-href="/?r=funcionarios&id=<?= (int) $item['id'] ?>&termo=<?= urlencode($termo) ?>">
                            <td><?= htmlspecialchars($item['nome']) ?></td>
                            <td><?= htmlspecialchars(\App\Core\Formatter::cpf($item['cpf'])) ?></td>
                            <td><?= htmlspecialchars($item['cargo_nome']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (count($funcionarios) === 0): ?>
                        <tr>
                            <td colspan="3" class="empty">Nenhum funcionário encontrado.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php if ($mostrarFormulario): ?>
    <div class="panel form-panel">
        <div class="panel-title">
            <h2><?= !empty($funcionario['id']) ? 'Alterar funcionário' : 'Novo funcionário' ?></h2>
            <a class="close-panel" href="<?= htmlspecialchars($voltarPesquisa) ?>" aria-label="Fechar formulário">X</a>
        </div>
        <form class="form" method="post" action="/?r=funcionarios/salvar" novalidate>
            <input type="hidden" name="id" value="<?= htmlspecialchars((string) $funcionario['id']) ?>">
            <input type="hidden" name="return_to" value="<?= htmlspecialchars($linkRetornoFormulario) ?>">

            <div class="form-grid">
                <label>
                    Nome *
                    <input<?= $classeCampo('nome') ?> type="text" name="nome" required maxlength="160" placeholder="Digite o nome completo" value="<?= htmlspecialchars((string) $funcionario['nome']) ?>">
                </label>
                <label>
                    Data nascimento *
                    <input<?= $classeCampo('data_nascimento') ?> type="date" name="data_nascimento" required value="<?= htmlspecialchars((string) $funcionario['data_nascimento']) ?>">
                </label>
                <label>
                    CPF *
                    <input<?= $classeCampo('cpf') ?> type="text" name="cpf" required maxlength="14" data-cpf placeholder="000.000.000-00" value="<?= htmlspecialchars((string) $funcionario['cpf']) ?>">
                </label>
                <label>
                    E-mail
                    <input type="email" name="email" maxlength="160" placeholder="nome@email.com" value="<?= htmlspecialchars((string) $funcionario['email']) ?>">
                </label>
                <label>
                    Telefone
                    <input type="text" name="telefone" maxlength="20" data-phone placeholder="(00) 00000-0000" value="<?= htmlspecialchars((string) $funcionario['telefone']) ?>">
                </label>
                <label>
                    Cargo *
                    <select<?= $classeCampo('cargo_id') ?> name="cargo_id" required>
                        <option value="">Selecione</option>
                        <?php foreach ($cargos as $cargo): ?>
                            <option value="<?= (int) $cargo['id'] ?>" <?= (int) $funcionario['cargo_id'] === (int) $cargo['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cargo['nome']) ?> - R$ <?= number_format((float) $cargo['salario'], 2, ',', '.') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>
                    CEP
                    <input type="text" name="cep" maxlength="9" data-cep placeholder="00000-000" value="<?= htmlspecialchars((string) $funcionario['cep']) ?>">
                </label>
                <label>
                    Logradouro
                    <input type="text" name="logradouro" maxlength="160" placeholder="Rua, avenida, travessa..." value="<?= htmlspecialchars((string) $funcionario['logradouro']) ?>">
                </label>
                <label>
                    Número
                    <input type="text" name="numero" maxlength="20" placeholder="Ex.: 120" value="<?= htmlspecialchars((string) $funcionario['numero']) ?>">
                </label>
                <label>
                    Complemento
                    <input type="text" name="complemento" maxlength="120" placeholder="Apartamento, bloco, sala..." value="<?= htmlspecialchars((string) $funcionario['complemento']) ?>">
                </label>
                <label>
                    Bairro
                    <input type="text" name="bairro" maxlength="100" placeholder="Digite o bairro" value="<?= htmlspecialchars((string) $funcionario['bairro']) ?>">
                </label>
                <label>
                    Município
                    <input type="text" name="municipio" maxlength="100" placeholder="Digite o município" value="<?= htmlspecialchars((string) $funcionario['municipio']) ?>">
                </label>
                <label>
                    UF
                    <input type="text" name="uf" maxlength="2" placeholder="RJ" value="<?= htmlspecialchars((string) $funcionario['uf']) ?>">
                </label>
            </div>

            <div class="form-actions">
                <button type="submit">Salvar</button>
            </div>
        </form>

        <?php if (!empty($funcionario['id'])): ?>
            <form class="delete-form" method="post" action="/?r=funcionarios/excluir" data-confirm="Confirma a exclusão deste funcionário?">
                <input type="hidden" name="id" value="<?= (int) $funcionario['id'] ?>">
                <button class="danger" type="submit">Excluir</button>
            </form>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</section>
<?php endif; ?>

<?php if ($mostrarFormulario && !$pesquisou): ?>
<section class="single-form funcionario-form">
    <div class="panel form-panel">
        <div class="panel-title">
            <h2>Novo funcionário</h2>
            <a class="close-panel" href="/?r=funcionarios" aria-label="Fechar formulário">X</a>
        </div>
        <form class="form" method="post" action="/?r=funcionarios/salvar" novalidate>
            <input type="hidden" name="id" value="">
            <input type="hidden" name="return_to" value="<?= htmlspecialchars($linkRetornoFormulario) ?>">

            <div class="form-grid">
                <label>
                    Nome *
                    <input<?= $classeCampo('nome') ?> type="text" name="nome" required maxlength="160" placeholder="Digite o nome completo" value="">
                </label>
                <label>
                    Data nascimento *
                    <input<?= $classeCampo('data_nascimento') ?> type="date" name="data_nascimento" required value="">
                </label>
                <label>
                    CPF *
                    <input<?= $classeCampo('cpf') ?> type="text" name="cpf" required maxlength="14" data-cpf placeholder="000.000.000-00" value="">
                </label>
                <label>
                    E-mail
                    <input type="email" name="email" maxlength="160" placeholder="nome@email.com" value="">
                </label>
                <label>
                    Telefone
                    <input type="text" name="telefone" maxlength="20" data-phone placeholder="(00) 00000-0000" value="">
                </label>
                <label>
                    Cargo *
                    <select<?= $classeCampo('cargo_id') ?> name="cargo_id" required>
                        <option value="">Selecione</option>
                        <?php foreach ($cargos as $cargo): ?>
                            <option value="<?= (int) $cargo['id'] ?>">
                                <?= htmlspecialchars($cargo['nome']) ?> - R$ <?= number_format((float) $cargo['salario'], 2, ',', '.') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>
                    CEP
                    <input type="text" name="cep" maxlength="9" data-cep placeholder="00000-000" value="">
                </label>
                <label>
                    Logradouro
                    <input type="text" name="logradouro" maxlength="160" placeholder="Rua, avenida, travessa..." value="">
                </label>
                <label>
                    Número
                    <input type="text" name="numero" maxlength="20" placeholder="Ex.: 120" value="">
                </label>
                <label>
                    Complemento
                    <input type="text" name="complemento" maxlength="120" placeholder="Apartamento, bloco, sala..." value="">
                </label>
                <label>
                    Bairro
                    <input type="text" name="bairro" maxlength="100" placeholder="Digite o bairro" value="">
                </label>
                <label>
                    Município
                    <input type="text" name="municipio" maxlength="100" placeholder="Digite o município" value="">
                </label>
                <label>
                    UF
                    <input type="text" name="uf" maxlength="2" placeholder="RJ" value="">
                </label>
            </div>

            <div class="form-actions">
                <button type="submit">Salvar</button>
            </div>
        </form>
    </div>
</section>
<?php endif; ?>
