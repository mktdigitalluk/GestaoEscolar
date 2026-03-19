<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Alunos Cadastrados</h2>
    <a href="/alunos/cadastrar" class="btn btn-primary">Cadastrar Novo Aluno</a>
</div>

<?php if (isset($_GET['sucesso'])): ?>
    <div class="alert alert-success">Aluno cadastrado com sucesso!</div>
<?php endif; ?>

<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Data de Nascimento</th>
            <th>CPF</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($alunos as $aluno): ?>
            <tr>
                <td><?= $aluno['id'] ?></td>
                <td><?= htmlspecialchars($aluno['nome']) ?></td>
                <td><?= date('d/m/Y', strtotime($aluno['data_nascimento'])) ?></td>
                <td><?= htmlspecialchars($aluno['cpf']) ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($alunos)): ?>
            <tr><td colspan="4" class="text-center">Nenhum aluno cadastrado.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<?php include __DIR__ . '/../layout/footer.php'; ?>
