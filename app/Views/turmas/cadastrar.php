<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3>Cadastrar Turma</h3>
            </div>
            <div class="card-body">
                <?php if (isset($erro)): ?>
                    <div class="alert alert-danger"><?= $erro ?></div>
                <?php endif; ?>

                <form action="/turmas/cadastrar" method="POST">
                    <div class="mb-3">
                        <label for="descricao" class="form-label">Descrição da Turma</label>
                        <input type="text" class="form-control" id="descricao" name="descricao" required placeholder="Ex: 1º Ano A">
                    </div>
                    <div class="mb-3">
                        <label for="ano" class="form-label">Ano Letivo</label>
                        <input type="number" class="form-control" id="ano" name="ano" min="2000" required value="<?= date('Y') ?>">
                    </div>
                    <div class="mb-3">
                        <label for="vagas" class="form-label">Quantidade de Vagas</label>
                        <input type="number" class="form-control" id="vagas" name="vagas" min="0" required>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-success">Cadastrar</button>
                        <a href="/turmas" class="btn btn-secondary">Voltar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
