<?php echo $this->extend('Layouts/main'); ?>
<?php echo $this->section('title'); ?><?php echo $title; ?><?php echo $this->endSection(); ?>
<?php $errors = session('errors') ?? []; ?>
<?php echo $this->section('content'); ?>
<div class="row">
  <div class="col-lg-4">
    <div class="card mb-4">
      <div class="card-header pb-0"><h6>Novo horario - <?= esc($class->name); ?></h6></div>
      <div class="card-body">
        <form action="<?= route_to('classSchedules.store', $class->id); ?>" method="post">
          <?= csrf_field(); ?>
          <div class="mb-3">
            <label class="form-label" for="discipline_id">Disciplina</label>
            <select name="discipline_id" id="discipline_id" class="form-control <?= isset($errors['discipline_id']) ? 'is-invalid' : ''; ?>" required>
              <option value="">Selecione</option>
              <?php foreach ($disciplines as $discipline): ?>
                <option value="<?= esc($discipline->id); ?>" <?= old('discipline_id') == $discipline->id ? 'selected' : ''; ?>><?= esc($discipline->name); ?></option>
              <?php
endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label" for="teacher_id">Professor</label>
            <select name="teacher_id" id="teacher_id" class="form-control <?= isset($errors['teacher_id']) ? 'is-invalid' : ''; ?>" required>
              <option value="">Selecione</option>
              <?php foreach ($teachers as $teacher): ?>
                <option value="<?= esc($teacher->id); ?>" <?= old('teacher_id') == $teacher->id ? 'selected' : ''; ?>><?= esc($teacher->name); ?></option>
              <?php
endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label" for="weekday">Dia da semana</label>
            <select name="weekday" id="weekday" class="form-control <?= isset($errors['weekday']) ? 'is-invalid' : ''; ?>" required>
              <option value="">Selecione</option>
              <?php foreach (['Segunda', 'Terca', 'Quarta', 'Quinta', 'Sexta', 'Sabado'] as $day): ?>
                <option value="<?= $day; ?>" <?= old('weekday') === $day ? 'selected' : ''; ?>><?= $day; ?></option>
              <?php
endforeach; ?>
            </select>
          </div>
          <div class="row">
            <div class="col-6 mb-3">
              <label class="form-label" for="starts_at">Inicio</label>
              <input type="time" name="starts_at" id="starts_at" class="form-control <?= isset($errors['starts_at']) ? 'is-invalid' : ''; ?>" value="<?= esc(old('starts_at') ?? ''); ?>" required>
            </div>
            <div class="col-6 mb-3">
              <label class="form-label" for="ends_at">Fim</label>
              <input type="time" name="ends_at" id="ends_at" class="form-control <?= isset($errors['ends_at']) ? 'is-invalid' : ''; ?>" value="<?= esc(old('ends_at') ?? ''); ?>" required>
            </div>
          </div>
          <?php if (!empty($errors)): ?>
            <div class="alert alert-danger text-white py-2"><?= esc(reset($errors)); ?></div>
          <?php
endif; ?>
          <div class="d-flex justify-content-between">
            <a href="<?= route_to('classes.show', $class->id); ?>" class="btn btn-light mb-0">Voltar</a>
            <button type="submit" class="btn bg-gradient-primary mb-0">Salvar horario</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  <div class="col-lg-8">
    <div class="card mb-4">
      <div class="card-header pb-0"><h6>Horarios cadastrados</h6></div>
      <div class="card-body px-0 pt-0 pb-2">
        <div class="table-responsive p-0">
          <table class="table align-items-center mb-0">
            <thead>
              <tr>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-3">Dia</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Horario</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Disciplina</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Professor</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Acao</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($schedules)): ?>
                <tr><td colspan="5" class="text-center py-4">Nenhum horario cadastrado.</td></tr>
              <?php
endif; ?>
              <?php foreach ($schedules as $schedule): ?>
                <tr>
                  <td><p class="text-sm mb-0 ms-3"><?= esc($schedule->weekday); ?></p></td>
                  <td><p class="text-sm mb-0"><?= esc(substr($schedule->starts_at, 0, 5)); ?> - <?= esc(substr($schedule->ends_at, 0, 5)); ?></p></td>
                  <td><p class="text-sm mb-0"><?= esc($schedule->discipline_name); ?></p></td>
                  <td><p class="text-sm mb-0"><?= esc($schedule->teacher_name); ?></p></td>
                  <td>
                    <div class="actions-cell">
                      <form action="<?= route_to('classSchedules.delete', $schedule->id); ?>" method="post" class="d-inline" onsubmit="return confirm('Deseja realmente excluir este horario?');">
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
