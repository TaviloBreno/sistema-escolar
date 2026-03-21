<?php echo $this->extend('Layouts/main'); ?>

<?php echo $this->section('title'); ?>
<?php echo $title; ?>
<?php echo $this->endSection(); ?>

<?php
$parentName = (string) $parent->name;
$parentCpf = (string) $parent->getFormattedCpf();
$parentEmail = (string) $parent->email;
$parentPhone = (string) $parent->phone;
$parentProfession = (string) $parent->profession;

$addressStreet = (string) ($address->street ?? '');
$addressNumber = (string) ($address->number ?? '');
$addressCity = (string) ($address->city ?? '');
$addressDistrict = (string) ($address->district ?? '');
$addressPostalCode = (string) ($address->postal_code ?? '');
$addressState = (string) ($address->state ?? '');
$buttonLabel = 'Atualizar';
?>

<?php echo $this->section('content'); ?>
<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-0">
                <h6>Atualizar responsavel</h6>
            </div>
            <div class="card-body">
                <form action="<?= route_to('parents.update', $parent->id); ?>" method="post">
                    <?= csrf_field(); ?>
                    <?php echo $this->include('Parents/_form'); ?>
                </form>
            </div>
        </div>
    </div>
</div>
<?php echo $this->endSection(); ?>

<?php echo $this->section('js'); ?>
<script>
(function() {
    const cpfInput = document.getElementById('cpf');
    const cepInput = document.getElementById('address_postal_code');

    const applyMask = (value, pattern) => {
        const digits = value.replace(/\D/g, '');
        let index = 0;

        return pattern.replace(/#/g, () => digits[index++] || '').replace(/[^\d]$/, '');
    };

    if (cpfInput) {
        cpfInput.addEventListener('input', function() {
            this.value = applyMask(this.value, '###.###.###-##').slice(0, 14);
        });
    }

    if (cepInput) {
        cepInput.addEventListener('input', function() {
            this.value = applyMask(this.value, '#####-###').slice(0, 9);
        });
    }
})();
</script>
<?php echo $this->endSection(); ?>
