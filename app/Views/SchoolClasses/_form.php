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
    <div class="col-lg-5 mb-3">
        <label for="name" class="form-label">Nome da turma</label>
        <input type="text" name="name" id="name" class="form-control <?= $invalidClass('name'); ?>" value="<?= esc($fieldValue('name', $className ?? '')); ?>" required>
        <div class="invalid-feedback"><?= esc($errorText('name')); ?></div>
    </div>
    <div class="col-lg-2 mb-3">
        <label for="school_year" class="form-label">Ano letivo</label>
        <input type="text" name="school_year" id="school_year" class="form-control <?= $invalidClass('school_year'); ?>" value="<?= esc($fieldValue('school_year', $classSchoolYear ?? '')); ?>" maxlength="4" required>
        <div class="invalid-feedback"><?= esc($errorText('school_year')); ?></div>
    </div>
    <div class="col-lg-3 mb-3">
        <label for="shift" class="form-label">Turno</label>
        <?php $selectedShift = $fieldValue('shift', $classShift ?? ''); ?>
        <select name="shift" id="shift" class="form-control <?= $invalidClass('shift'); ?>" required>
            <option value="">Selecione</option>
            <option value="Manha" <?= $selectedShift === 'Manha' ? 'selected' : ''; ?>>Manha</option>
            <option value="Tarde" <?= $selectedShift === 'Tarde' ? 'selected' : ''; ?>>Tarde</option>
            <option value="Noite" <?= $selectedShift === 'Noite' ? 'selected' : ''; ?>>Noite</option>
            <option value="Integral" <?= $selectedShift === 'Integral' ? 'selected' : ''; ?>>Integral</option>
        </select>
        <div class="invalid-feedback"><?= esc($errorText('shift')); ?></div>
    </div>
    <div class="col-lg-2 mb-3">
        <label for="vacancies" class="form-label">Vagas</label>
        <input type="number" name="vacancies" id="vacancies" class="form-control <?= $invalidClass('vacancies'); ?>" value="<?= esc($fieldValue('vacancies', $classVacancies ?? '')); ?>" min="1" max="200" required>
        <div class="invalid-feedback"><?= esc($errorText('vacancies')); ?></div>
    </div>
</div>

<div class="d-flex justify-content-end gap-2">
    <a href="<?= route_to('classes.index'); ?>" class="btn btn-light">Cancelar</a>
    <button type="submit" class="btn bg-gradient-primary"><?= esc($buttonLabel ?? 'Salvar'); ?></button>
</div>
