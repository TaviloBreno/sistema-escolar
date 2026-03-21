<?php echo $this->extend('Layouts/main'); ?>
<?php echo $this->section('title'); ?><?php echo $title; ?><?php echo $this->endSection(); ?>
<?php echo $this->section('content'); ?>
<div class="row">
  <div class="col-lg-4">
    <div class="card mb-4">
      <div class="card-header pb-0"><h6>Dados da turma</h6></div>
      <div class="card-body">
        <p class="mb-1"><strong>Codigo:</strong> <?= esc($class->code); ?></p>
        <p class="mb-1"><strong>Nome:</strong> <?= esc($class->name); ?></p>
        <p class="mb-1"><strong>Ano letivo:</strong> <?= esc($class->school_year); ?></p>
        <p class="mb-1"><strong>Turno:</strong> <?= esc($class->shift); ?></p>
        <p class="mb-0"><strong>Vagas:</strong> <?= esc($class->vacancies); ?></p>
      </div>
      <div class="card-footer pt-0">
        <a href="<?= route_to('classSchedules.index', $class->id); ?>" class="btn btn-sm bg-gradient-primary mb-0">Gerenciar horarios</a>
      </div>
    </div>
  </div>
  <div class="col-lg-8">
    <div class="card mb-4">
      <div class="card-header pb-0 d-flex justify-content-between align-items-center">
        <h6 class="mb-0">Horarios da turma</h6>
        <a href="<?= route_to('classSchedules.index', $class->id); ?>" class="btn btn-sm btn-outline-primary mb-0">Adicionar horario</a>
      </div>
      <div class="card-body px-0 pt-0 pb-2">
        <div class="table-responsive p-0">
          <table class="table align-items-center mb-0">
            <thead>
              <tr>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-3">Dia</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Horario</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Disciplina</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Professor</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($schedules)): ?>
                <tr><td colspan="4" class="text-center py-4">Nenhum horario cadastrado.</td></tr>
              <?php endif; ?>
              <?php foreach ($schedules as $schedule): ?>
                <tr>
                  <td><p class="text-sm mb-0 ms-3"><?= esc($schedule->weekday); ?></p></td>
                  <td><p class="text-sm mb-0"><?= esc(substr($schedule->starts_at, 0, 5)); ?> - <?= esc(substr($schedule->ends_at, 0, 5)); ?></p></td>
                  <td><p class="text-sm mb-0"><?= esc($schedule->discipline_name); ?></p></td>
                  <td><p class="text-sm mb-0"><?= esc($schedule->teacher_name); ?></p></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <div class="card mb-4">
      <div class="card-header pb-0">
        <h6 class="mb-0">Alunos da turma</h6>
      </div>
      <div class="card-body px-0 pt-0 pb-2">
        <div class="table-responsive p-0">
          <table class="table align-items-center mb-0">
            <thead>
              <tr>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-3">Codigo</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Nome</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Matricula</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Status</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($students)): ?>
                <tr><td colspan="4" class="text-center py-4">Nenhum aluno matriculado nesta turma.</td></tr>
              <?php endif; ?>
              <?php foreach ($students as $student): ?>
                <tr>
                  <td><p class="text-sm mb-0 ms-3"><?= esc($student->code); ?></p></td>
                  <td><p class="text-sm mb-0"><?= esc($student->name); ?></p></td>
                  <td><p class="text-sm mb-0"><?= esc($student->enrollment); ?></p></td>
                  <td><span class="badge bg-gradient-success">Ativo</span></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<?php echo $this->endSection(); ?>
