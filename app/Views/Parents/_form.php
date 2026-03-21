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
    <div class="col-lg-8 mb-3">
        <label for="name" class="form-label">Nome completo</label>
        <input type="text" name="name" id="name" class="form-control <?= $invalidClass('name'); ?>" value="<?= esc($fieldValue('name', $parentName ?? '')); ?>" required>
        <div class="invalid-feedback"><?= esc($errorText('name')); ?></div>
    </div>
    <div class="col-lg-4 mb-3">
        <label for="cpf" class="form-label">CPF</label>
        <input type="text" name="cpf" id="cpf" class="form-control <?= $invalidClass('cpf'); ?>" value="<?= esc($fieldValue('cpf', $parentCpf ?? '')); ?>" placeholder="000.000.000-00" maxlength="14" required>
        <div class="invalid-feedback"><?= esc($errorText('cpf')); ?></div>
    </div>
</div>

<div class="row">
    <div class="col-lg-5 mb-3">
        <label for="email" class="form-label">E-mail</label>
        <input type="email" name="email" id="email" class="form-control <?= $invalidClass('email'); ?>" value="<?= esc($fieldValue('email', $parentEmail ?? '')); ?>" required>
        <div class="invalid-feedback"><?= esc($errorText('email')); ?></div>
    </div>
    <div class="col-lg-3 mb-3">
        <label for="phone" class="form-label">Telefone</label>
        <input type="text" name="phone" id="phone" class="form-control <?= $invalidClass('phone'); ?>" value="<?= esc($fieldValue('phone', $parentPhone ?? '')); ?>" maxlength="20">
        <div class="invalid-feedback"><?= esc($errorText('phone')); ?></div>
    </div>
    <div class="col-lg-4 mb-3">
        <label for="profession" class="form-label">Profissao</label>
        <input type="text" name="profession" id="profession" class="form-control <?= $invalidClass('profession'); ?>" value="<?= esc($fieldValue('profession', $parentProfession ?? '')); ?>">
        <div class="invalid-feedback"><?= esc($errorText('profession')); ?></div>
    </div>
</div>

<hr>
<h6 class="mb-3">Endereco</h6>

<div class="row">
    <div class="col-lg-6 mb-3">
        <label for="address_street" class="form-label">Rua</label>
        <input type="text" name="address_street" id="address_street" class="form-control <?= $invalidClass('address_street'); ?>" value="<?= esc($fieldValue('address_street', $addressStreet ?? '')); ?>" required>
        <div class="invalid-feedback"><?= esc($errorText('address_street')); ?></div>
    </div>
    <div class="col-lg-2 mb-3">
        <label for="address_number" class="form-label">Numero</label>
        <input type="text" name="address_number" id="address_number" class="form-control <?= $invalidClass('address_number'); ?>" value="<?= esc($fieldValue('address_number', $addressNumber ?? '')); ?>">
        <div class="invalid-feedback"><?= esc($errorText('address_number')); ?></div>
    </div>
    <div class="col-lg-4 mb-3">
        <label for="address_district" class="form-label">Bairro</label>
        <input type="text" name="address_district" id="address_district" class="form-control <?= $invalidClass('address_district'); ?>" value="<?= esc($fieldValue('address_district', $addressDistrict ?? '')); ?>" required>
        <div class="invalid-feedback"><?= esc($errorText('address_district')); ?></div>
    </div>
</div>

<div class="row">
    <div class="col-lg-5 mb-3">
        <label for="address_city" class="form-label">Cidade</label>
        <input type="text" name="address_city" id="address_city" class="form-control <?= $invalidClass('address_city'); ?>" value="<?= esc($fieldValue('address_city', $addressCity ?? '')); ?>" required>
        <div class="invalid-feedback"><?= esc($errorText('address_city')); ?></div>
    </div>
    <div class="col-lg-2 mb-3">
        <label for="address_state" class="form-label">UF</label>
        <input type="text" name="address_state" id="address_state" class="form-control <?= $invalidClass('address_state'); ?>" value="<?= esc($fieldValue('address_state', $addressState ?? '')); ?>" maxlength="2" required>
        <div class="invalid-feedback"><?= esc($errorText('address_state')); ?></div>
    </div>
    <div class="col-lg-3 mb-3">
        <label for="address_postal_code" class="form-label">CEP</label>
        <input type="text" name="address_postal_code" id="address_postal_code" class="form-control <?= $invalidClass('address_postal_code'); ?>" value="<?= esc($fieldValue('address_postal_code', $addressPostalCode ?? '')); ?>" placeholder="00000-000" maxlength="9" required>
        <div class="invalid-feedback"><?= esc($errorText('address_postal_code')); ?></div>
    </div>
</div>

<div class="d-flex justify-content-end gap-2">
    <a href="<?= route_to('parents.index'); ?>" class="btn btn-light">Cancelar</a>
    <button type="submit" class="btn bg-gradient-primary"><?= esc($buttonLabel ?? 'Salvar'); ?></button>
</div>
