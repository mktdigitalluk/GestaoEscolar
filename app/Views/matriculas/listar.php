<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Matrículas por Turma</h2>
    <a href="/matriculas/cadastrar" class="btn btn-primary">Realizar Nova Matrícula</a>
</div>

<?php if (isset($_GET['sucesso'])): ?>
    <div class="alert alert-success">Matrícula realizada com sucesso!</div>
<?php endif; ?>

<div class="list-group">
    <?php foreach ($turmas as $turma): ?>
        <a href="/relatorio?id_turma=<?= $turma['id'] ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
            <?= htmlspecialchars($turma['descricao']) ?> - <?= $turma['ano'] ?>
            <span class="badge bg-primary rounded-pill">Vagas: <?= $turma['vagas'] ?></span>
        </a>
    <?php endforeach; ?>
    <?php if (empty($turmas)): ?>
        <p class="text-center mt-3">Nenhuma turma disponível para matrículas.</p>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
