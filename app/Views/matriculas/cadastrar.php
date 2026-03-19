<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3>Realizar Matrícula</h3>
            </div>
            <div class="card-body">
                <?php if (isset($erro)): ?>
                    <div class="alert alert-danger"><?= $erro ?></div>
                <?php endif; ?>

                <form action="/matriculas/cadastrar" method="POST">
                    <div class="mb-3">
                        <label for="id_aluno" class="form-label">Selecionar Aluno</label>
                        <select class="form-select" id="id_aluno" name="id_aluno" required>
                            <option value="">Escolha um aluno...</option>
                            <?php foreach ($alunos as $aluno): ?>
                                <option value="<?= $aluno['id'] ?>"><?= htmlspecialchars($aluno['nome']) ?> (<?= $aluno['cpf'] ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="id_turma" class="form-label">Selecionar Turma</label>
                        <select class="form-select" id="id_turma" name="id_turma" required>
                            <option value="">Escolha uma turma...</option>
                            <?php foreach ($turmas as $turma): ?>
                                <option value="<?= $turma['id'] ?>" <?= $turma['vagas'] <= 0 ? 'disabled' : '' ?>>
                                    <?= htmlspecialchars($turma['descricao']) ?> - <?= $turma['ano'] ?> (Vagas: <?= $turma['vagas'] ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="data_matricula" class="form-label">Data da Matrícula</label>
                        <input type="date" class="form-control" id="data_matricula" name="data_matricula" required value="<?= date('Y-m-d') ?>">
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-success">Matricular</button>
                        <a href="/matriculas" class="btn btn-secondary">Voltar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
