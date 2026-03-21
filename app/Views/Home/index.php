<?php echo $this->extend('Layouts/main'); ?>

<?php echo $this->section('title'); ?>
<?php echo $title; ?>
<?php echo $this->endSection(); ?>

<?php echo $this->section('content'); ?>

<div class="row">
    <div class="col-xl-3 col-sm-6 mb-4">
        <div class="card">
            <div class="card-body p-3">
                <p class="text-sm mb-0">Alunos</p>
                <h4 class="mb-0"><?php echo esc((string) ($totalStudents ?? 0)); ?></h4>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6 mb-4">
        <div class="card">
            <div class="card-body p-3">
                <p class="text-sm mb-0">Responsaveis</p>
                <h4 class="mb-0"><?php echo esc((string) ($totalParents ?? 0)); ?></h4>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6 mb-4">
        <div class="card">
            <div class="card-body p-3">
                <p class="text-sm mb-0">Professores</p>
                <h4 class="mb-0"><?php echo esc((string) ($totalTeachers ?? 0)); ?></h4>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6 mb-4">
        <div class="card">
            <div class="card-body p-3">
                <p class="text-sm mb-0">Turmas</p>
                <h4 class="mb-0"><?php echo esc((string) ($totalClasses ?? 0)); ?></h4>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xl-3 col-sm-6 mb-4">
        <div class="card">
            <div class="card-body p-3">
                <p class="text-sm mb-0">Livros</p>
                <h4 class="mb-0"><?php echo esc((string) ($totalBooks ?? 0)); ?></h4>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6 mb-4">
        <div class="card">
            <div class="card-body p-3">
                <p class="text-sm mb-0">Emprestimos em aberto</p>
                <h4 class="mb-0"><?php echo esc((string) ($openLoans ?? 0)); ?></h4>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6 mb-4">
        <div class="card">
            <div class="card-body p-3">
                <p class="text-sm mb-0">Emprestimos atrasados</p>
                <h4 class="mb-0 text-danger"><?php echo esc((string) ($overdueLoans ?? 0)); ?></h4>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6 mb-4">
        <div class="card">
            <div class="card-body p-3">
                <p class="text-sm mb-0">Acessos rapidos</p>
                <a href="<?php echo route_to('students.index'); ?>" class="btn btn-sm btn-outline-primary mb-0"><i class="fas fa-user-graduate me-1"></i>Alunos</a>
                <a href="<?php echo route_to('enrollments.index'); ?>" class="btn btn-sm btn-outline-secondary mb-0"><i class="fas fa-clipboard-check me-1"></i>Matriculas</a>
                <a href="<?php echo route_to('settings.index'); ?>" class="btn btn-sm btn-outline-info mb-0 mt-2"><i class="fas fa-cog me-1"></i>Configuracoes</a>
                <a href="<?php echo url_to('logout'); ?>" class="btn btn-sm btn-outline-danger mb-0 mt-2"><i class="fas fa-sign-out-alt me-1"></i>Sair</a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6 mb-4">
        <div class="card h-100">
            <div class="card-header pb-0">
                <h6 class="mb-0">Proximos eventos</h6>
            </div>
            <div class="card-body pt-3">
                <?php if (empty($nextEvents)): ?>
                    <p class="text-sm text-secondary mb-0">Nenhum evento futuro cadastrado.</p>
                <?php else: ?>
                    <?php foreach ($nextEvents as $event): ?>
                        <div class="d-flex justify-content-between border-bottom py-2">
                            <div>
                                <p class="mb-0 text-sm"><strong><?php echo esc($event->title); ?></strong></p>
                                <p class="mb-0 text-xs text-secondary"><?php echo esc($event->event_type); ?></p>
                            </div>
                            <span class="text-sm"><?php echo esc(date('d/m/Y', strtotime((string) $event->event_date))); ?></span>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-6 mb-4">
        <div class="card h-100">
            <div class="card-header pb-0">
                <h6 class="mb-0">Matriculas recentes</h6>
            </div>
            <div class="card-body pt-3 px-0">
                <div class="table-responsive">
                    <table class="table align-items-center mb-0">
                        <thead>
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-3">Aluno</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Turma</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Data</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($recentEnrollments)): ?>
                                <tr><td colspan="3" class="text-center py-3">Sem matriculas.</td></tr>
                            <?php else: ?>
                                <?php foreach (array_slice($recentEnrollments, 0, 6) as $enrollment): ?>
                                    <tr>
                                        <td><p class="text-sm mb-0 ps-3"><?php echo esc($enrollment->student_name); ?></p></td>
                                        <td><p class="text-sm mb-0"><?php echo esc($enrollment->class_name); ?></p></td>
                                        <td><p class="text-sm mb-0"><?php echo esc(date('d/m/Y', strtotime((string) $enrollment->enrollment_date))); ?></p></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php echo $this->endSection(); ?>
