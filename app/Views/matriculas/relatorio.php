<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="no-print">
    <h2>Relatório de Chamadas</h2>
    <form action="/relatorio" method="GET" class="row g-3 mb-4">
        <div class="col-md-8">
            <select name="id_turma" class="form-select" required>
                <option value="">Selecione uma Turma para o Relatório...</option>
                <?php foreach ($turmas as $turma): ?>
                    <option value="<?= $turma['id'] ?>" <?= (isset($idTurma) && $idTurma == $turma['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($turma['descricao']) ?> - <?= $turma['ano'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4">
            <button type="submit" class="btn btn-primary w-100">Gerar Relatório</button>
        </div>
    </form>
</div>

<?php if ($turmaSelecionada): ?>
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Lista de Chamada: <?= htmlspecialchars($turmaSelecionada['descricao']) ?> (<?= $turmaSelecionada['ano'] ?>)</h3>
            <button onclick="window.print()" class="btn btn-secondary no-print">Imprimir Relatório</button>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th style="width: 50%;">Nome do Aluno</th>
                        <th style="width: 25%;">Data de Nascimento</th>
                        <th style="width: 25%;">Chamada</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($alunos as $aluno): ?>
                        <tr>
                            <td><?= htmlspecialchars($aluno['nome']) ?></td>
                            <td><?= date('d/m/Y', strtotime($aluno['data_nascimento'])) ?></td>
                            <td></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($alunos)): ?>
                        <tr><td colspan="3" class="text-center">Nenhum aluno matriculado nesta turma.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php elseif (isset($idTurma)): ?>
    <div class="alert alert-warning">Turma não encontrada.</div>
<?php endif; ?>

<?php include __DIR__ . '/../layout/footer.php'; ?>
