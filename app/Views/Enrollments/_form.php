<?php
$errors = session('errors') ?? [];
?>
<div class="row">
  <div class="col-lg-5 mb-3">
    <label class="form-label" for="student_id">Aluno</label>
    <select name="student_id" id="student_id" class="form-control <?= isset($errors['student_id']) ? 'is-invalid' : ''; ?>" required>
      <option value="">Selecione</option>
      <?php foreach ($students as $student): ?>
        <option value="<?= esc($student->id); ?>" <?= old('student_id') == $student->id ? 'selected' : ''; ?>><?= esc($student->name); ?></option>
      <?php endforeach; ?>
    </select>
    <div class="invalid-feedback"><?= esc($errors['student_id'] ?? ''); ?></div>
  </div>
  <div class="col-lg-5 mb-3">
    <label class="form-label" for="school_class_id">Turma</label>
    <select name="school_class_id" id="school_class_id" class="form-control <?= isset($errors['school_class_id']) ? 'is-invalid' : ''; ?>" required>
      <option value="">Selecione</option>
      <?php foreach ($classes as $class): ?>
        <option value="<?= esc($class->id); ?>" <?= old('school_class_id') == $class->id ? 'selected' : ''; ?>><?= esc($class->name); ?> (<?= esc($class->school_year); ?>)</option>
      <?php endforeach; ?>
    </select>
    <div class="invalid-feedback"><?= esc($errors['school_class_id'] ?? ''); ?></div>
  </div>
  <div class="col-lg-2 mb-3">
    <label class="form-label" for="enrollment_date">Data</label>
    <input type="date" name="enrollment_date" id="enrollment_date" class="form-control <?= isset($errors['enrollment_date']) ? 'is-invalid' : ''; ?>" value="<?= esc(old('enrollment_date') ?? date('Y-m-d')); ?>" required>
    <div class="invalid-feedback"><?= esc($errors['enrollment_date'] ?? ''); ?></div>
  </div>
</div>
<div class="d-flex justify-content-end gap-2">
  <a href="<?= route_to('enrollments.index'); ?>" class="btn btn-light">Cancelar</a>
  <button type="submit" class="btn bg-gradient-primary">Salvar</button>
</div>
