<section class="page-heading">
    <span>Relatório</span>
    <h1><a class="back-link" href="/?r=home" aria-label="Voltar para a tela principal">&lt;</a> Funcionários cadastrados</h1>
</section>

<section class="panel">
    <form class="filters" method="get">
        <input type="hidden" name="r" value="relatorio">
        <label>
            Nome
            <input type="text" name="nome" value="<?= htmlspecialchars($nome) ?>" placeholder="Filtrar por nome">
        </label>
        <label>
            Cargo
            <select name="cargo_id">
                <option value="">Todos</option>
                <?php foreach ($cargos as $cargo): ?>
                    <option value="<?= (int) $cargo['id'] ?>" <?= (int) $cargoSelecionado === (int) $cargo['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cargo['nome']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <button type="submit">Filtrar</button>
        <a class="button secondary" href="/?r=relatorio">Limpar</a>
    </form>
</section>

<section class="panel">
    <h2>Resultado</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Telefone</th>
                    <th>Cargo</th>
                    <th>Salário</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($funcionarios as $funcionario): ?>
                    <tr>
                        <td><?= htmlspecialchars($funcionario['nome']) ?></td>
                        <td><?= htmlspecialchars($funcionario['telefone'] ?: '-') ?></td>
                        <td><?= htmlspecialchars($funcionario['cargo_nome']) ?></td>
                        <td>R$ <?= number_format((float) $funcionario['salario'], 2, ',', '.') ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (count($funcionarios) === 0): ?>
                    <tr>
                        <td colspan="4" class="empty">Nenhum funcionário encontrado.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
