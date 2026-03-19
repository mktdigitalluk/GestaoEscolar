<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Turmas Disponíveis</h2>
    <a href="/turmas/cadastrar" class="btn btn-primary">Cadastrar Nova Turma</a>
</div>

<?php if (isset($_GET['sucesso'])): ?>
    <div class="alert alert-success">Turma cadastrada com sucesso!</div>
<?php endif; ?>

<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Descrição</th>
            <th>Ano</th>
            <th>Vagas Disponíveis</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($turmas as $turma): ?>
            <tr>
                <td><?= $turma['id'] ?></td>
                <td><?= htmlspecialchars($turma['descricao']) ?></td>
                <td><?= $turma['ano'] ?></td>
                <td><?= $turma['vagas'] ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($turmas)): ?>
            <tr><td colspan="4" class="text-center">Nenhuma turma cadastrada.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<?php include __DIR__ . '/../layout/footer.php'; ?>
