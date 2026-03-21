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
        <input type="text" name="name" id="name" class="form-control <?= $invalidClass('name'); ?>" value="<?= esc($fieldValue('name', $studentName ?? '')); ?>" required>
        <div class="invalid-feedback"><?= esc($errorText('name')); ?></div>
    </div>
    <div class="col-lg-3 mb-3">
        <label for="birth_date" class="form-label">Data de nascimento</label>
        <input type="date" name="birth_date" id="birth_date" class="form-control <?= $invalidClass('birth_date'); ?>" value="<?= esc($fieldValue('birth_date', $studentBirthDate ?? '')); ?>" required>
        <div class="invalid-feedback"><?= esc($errorText('birth_date')); ?></div>
    </div>
    <div class="col-lg-3 mb-3">
        <label for="gender" class="form-label">Genero</label>
        <select name="gender" id="gender" class="form-control <?= $invalidClass('gender'); ?>" required>
            <?php $selectedGender = $fieldValue('gender', $studentGender ?? ''); ?>
            <option value="">Selecione</option>
            <option value="Feminino" <?= $selectedGender === 'Feminino' ? 'selected' : ''; ?>>Feminino</option>
            <option value="Masculino" <?= $selectedGender === 'Masculino' ? 'selected' : ''; ?>>Masculino</option>
            <option value="Outro" <?= $selectedGender === 'Outro' ? 'selected' : ''; ?>>Outro</option>
        </select>
        <div class="invalid-feedback"><?= esc($errorText('gender')); ?></div>
    </div>
</div>

<div class="row">
    <div class="col-lg-4 mb-3">
        <label for="enrollment" class="form-label">Matricula</label>
        <input type="text" name="enrollment" id="enrollment" class="form-control <?= $invalidClass('enrollment'); ?>" value="<?= esc($fieldValue('enrollment', $studentEnrollment ?? '')); ?>" required>
        <div class="invalid-feedback"><?= esc($errorText('enrollment')); ?></div>
    </div>
    <div class="col-lg-4 mb-3">
        <label for="email" class="form-label">E-mail</label>
        <input type="email" name="email" id="email" class="form-control <?= $invalidClass('email'); ?>" value="<?= esc($fieldValue('email', $studentEmail ?? '')); ?>">
        <div class="invalid-feedback"><?= esc($errorText('email')); ?></div>
    </div>
</div>

<hr>
<h6 class="mb-3">Responsavel</h6>

<div class="row">
    <div class="col-lg-5 mb-3">
        <label for="parent_search" class="form-label">Buscar responsavel (nome, codigo ou CPF)</label>
        <input type="text" id="parent_search" class="form-control" placeholder="Digite ao menos 2 caracteres">
    </div>
    <div class="col-lg-7 mb-3">
        <label for="parent_id" class="form-label">Responsavel selecionado</label>
        <input type="hidden" name="parent_id" id="parent_id" value="<?= esc($fieldValue('parent_id', (string) ($parentId ?? ''))); ?>">
        <input type="text" id="parent_label" class="form-control <?= $invalidClass('parent_id'); ?>" value="<?= esc($fieldValue('parent_label', $parentLabel ?? '')); ?>" readonly>
        <div class="invalid-feedback d-block"><?= esc($errorText('parent_id')); ?></div>
    </div>
</div>

<div id="parent_search_results" class="list-group mb-3"></div>

<div class="d-flex justify-content-end gap-2">
    <a href="<?= route_to('students.index'); ?>" class="btn btn-light">Cancelar</a>
    <button type="submit" class="btn bg-gradient-primary"><?= esc($buttonLabel ?? 'Salvar'); ?></button>
</div>
