<?php
$errors = session('errors') ?? [];
$card = $card ?? null;
?>
<div class="row">
  <div class="col-md-6 mb-3">
    <label for="student_id" class="form-label">Aluno</label>
    <?php $selectedStudent = old('student_id', $card->student_id ?? ''); ?>
    <select name="student_id" id="student_id" class="form-control <?= isset($errors['student_id']) ? 'is-invalid' : ''; ?>" required>
      <option value="">Selecione</option>
      <?php foreach ($students as $student): ?>
        <option value="<?= esc($student->id); ?>" <?= (int) $selectedStudent === (int) $student->id ? 'selected' : ''; ?>><?= esc($student->name); ?></option>
      <?php endforeach; ?>
    </select>
    <div class="invalid-feedback"><?= esc($errors['student_id'] ?? ''); ?></div>
  </div>
  <div class="col-md-2 mb-3">
    <label for="issue_date" class="form-label">Emissao</label>
    <input type="date" name="issue_date" id="issue_date" class="form-control" value="<?= esc(old('issue_date', $card->issue_date ?? date('Y-m-d'))); ?>" required>
  </div>
  <div class="col-md-2 mb-3">
    <label for="expires_at" class="form-label">Validade</label>
    <input type="date" name="expires_at" id="expires_at" class="form-control" value="<?= esc(old('expires_at', $card->expires_at ?? date('Y-m-d', strtotime('+1 year')))); ?>" required>
  </div>
  <div class="col-md-2 mb-3">
    <label for="status" class="form-label">Status</label>
    <?php $selectedStatus = old('status', $card->status ?? 'Ativa'); ?>
    <select name="status" id="status" class="form-control" required>
      <?php foreach (['Ativa', 'Expirada', 'Bloqueada'] as $status): ?>
        <option value="<?= esc($status); ?>" <?= $selectedStatus === $status ? 'selected' : ''; ?>><?= esc($status); ?></option>
      <?php endforeach; ?>
    </select>
  </div>
</div>
<div class="d-flex justify-content-end gap-2">
  <a href="<?= route_to('studentCards.index'); ?>" class="btn btn-light">Cancelar</a>
  <button type="submit" class="btn bg-gradient-primary"><?= esc($buttonLabel ?? 'Salvar'); ?></button>
</div>
