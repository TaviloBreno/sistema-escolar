<?php
$errors = session('errors') ?? [];
$fieldValue = static function (string $name, string $default = ''): string {
    $oldValue = old($name);
    return $oldValue !== null ? (string) $oldValue : $default;
};
$invalidClass = static function (string $field) use ($errors): string {
    return isset($errors[$field]) ? 'is-invalid' : '';
};
$errorText = static function (string $field) use ($errors): string {
    return $errors[$field] ?? '';
};
?>
<div class="row">
  <div class="col-lg-8 mb-3">
    <label for="name" class="form-label">Nome da disciplina</label>
    <input type="text" name="name" id="name" class="form-control <?= $invalidClass('name'); ?>" value="<?= esc($fieldValue('name', $disciplineName ?? '')); ?>" required>
    <div class="invalid-feedback"><?= esc($errorText('name')); ?></div>
  </div>
  <div class="col-lg-4 mb-3">
    <label for="workload" class="form-label">Carga horaria (h)</label>
    <input type="number" name="workload" id="workload" class="form-control <?= $invalidClass('workload'); ?>" value="<?= esc($fieldValue('workload', $disciplineWorkload ?? '')); ?>" min="1" required>
    <div class="invalid-feedback"><?= esc($errorText('workload')); ?></div>
  </div>
</div>
<div class="d-flex justify-content-end gap-2">
  <a href="<?= route_to('disciplines.index'); ?>" class="btn btn-light">Cancelar</a>
  <button type="submit" class="btn bg-gradient-primary"><?= esc($buttonLabel ?? 'Salvar'); ?></button>
</div>
