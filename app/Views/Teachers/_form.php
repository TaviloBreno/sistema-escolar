<?php
$errors = session('errors') ?? [];

$fieldValue = static function (string $name, string $default = ''): string {
    $oldValue = old($name);

    if ($oldValue !== null) {
        return (string) $oldValue;
    }

    return $default;
};

$invalidClass = static function (string $field) use ($errors): string {
    return isset($errors[$field]) ? 'is-invalid' : '';
};

$errorText = static function (string $field) use ($errors): string {
    return $errors[$field] ?? '';
};
?>

<div class="row">
    <div class="col-lg-6 mb-3">
        <label for="name" class="form-label">Nome completo</label>
        <input type="text" name="name" id="name" class="form-control <?= $invalidClass('name'); ?>" value="<?= esc($fieldValue('name', $teacherName ?? '')); ?>" required>
        <div class="invalid-feedback"><?= esc($errorText('name')); ?></div>
    </div>
    <div class="col-lg-3 mb-3">
        <label for="cpf" class="form-label">CPF</label>
        <input type="text" name="cpf" id="cpf" class="form-control <?= $invalidClass('cpf'); ?>" value="<?= esc($fieldValue('cpf', $teacherCpf ?? '')); ?>" maxlength="14" placeholder="000.000.000-00" required>
        <div class="invalid-feedback"><?= esc($errorText('cpf')); ?></div>
    </div>
    <div class="col-lg-3 mb-3">
        <label for="phone" class="form-label">Telefone</label>
        <input type="text" name="phone" id="phone" class="form-control <?= $invalidClass('phone'); ?>" value="<?= esc($fieldValue('phone', $teacherPhone ?? '')); ?>" maxlength="20">
        <div class="invalid-feedback"><?= esc($errorText('phone')); ?></div>
    </div>
</div>

<div class="row">
    <div class="col-lg-5 mb-3">
        <label for="email" class="form-label">E-mail</label>
        <input type="email" name="email" id="email" class="form-control <?= $invalidClass('email'); ?>" value="<?= esc($fieldValue('email', $teacherEmail ?? '')); ?>" required>
        <div class="invalid-feedback"><?= esc($errorText('email')); ?></div>
    </div>
    <div class="col-lg-5 mb-3">
        <label for="specialty" class="form-label">Especialidade</label>
        <input type="text" name="specialty" id="specialty" class="form-control <?= $invalidClass('specialty'); ?>" value="<?= esc($fieldValue('specialty', $teacherSpecialty ?? '')); ?>">
        <div class="invalid-feedback"><?= esc($errorText('specialty')); ?></div>
    </div>
</div>

<div class="d-flex justify-content-end gap-2">
    <a href="<?= route_to('teachers.index'); ?>" class="btn btn-light">Cancelar</a>
    <button type="submit" class="btn bg-gradient-primary"><?= esc($buttonLabel ?? 'Salvar'); ?></button>
</div>
