<?php echo $this->extend('Layouts/main'); ?>

<?php echo $this->section('title'); ?>
<?php echo $title; ?>
<?php echo $this->endSection(); ?>

<?php echo $this->section('content'); ?>
<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                <h6 class="mb-0">Turmas cadastradas</h6>
                <a href="<?= route_to('classes.create'); ?>" class="btn bg-gradient-primary btn-sm mb-0">Nova turma</a>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
                <div class="table-responsive p-0">
                    <table class="table align-items-center mb-0">
                        <thead>
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Codigo</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Turma</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Ano</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Turno</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Vagas</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Acoes</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($classes)): ?>
                                <tr><td colspan="6" class="text-center py-4">Nenhuma turma cadastrada.</td></tr>
                            <?php
endif; ?>

                            <?php foreach ($classes as $class): ?>
                                <tr>
                                    <td><p class="text-xs font-weight-bold mb-0 ms-3"><?= esc($class->code); ?></p></td>
                                    <td><p class="text-sm font-weight-bold mb-0"><?= esc($class->name); ?></p></td>
                                    <td><p class="text-sm mb-0"><?= esc($class->school_year); ?></p></td>
                                    <td><p class="text-sm mb-0"><?= esc($class->shift); ?></p></td>
                                    <td><p class="text-sm mb-0"><?= esc($class->vacancies); ?></p></td>
                                    <td>
                                        <div class="actions-cell">
                                            <a href="<?= route_to('classes.show', $class->id); ?>" class="btn-action-icon text-info" title="Detalhes"><i class="fas fa-eye"></i></a>
                                            <a href="<?= route_to('classes.edit', $class->id); ?>" class="btn-action-icon text-warning" title="Editar"><i class="fas fa-pen"></i></a>
                                            <form action="<?= route_to('classes.delete', $class->id); ?>" method="post" class="d-inline" onsubmit="return confirm('Deseja realmente excluir esta turma?');">
                                                <?= csrf_field(); ?>
                                                <button type="submit" class="btn-action-icon text-danger" title="Excluir"><i class="fas fa-trash"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php
endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php echo $this->endSection(); ?>
