<?php echo $this->extend('Layouts/main'); ?>

<?php echo $this->section('title'); ?>
<?php echo $title; ?>
<?php echo $this->endSection(); ?>

<?php
$teacherName = (string) $teacher->name;
$teacherCpf = (string) $teacher->getFormattedCpf();
$teacherPhone = (string) $teacher->phone;
$teacherEmail = (string) $teacher->email;
$teacherSpecialty = (string) $teacher->specialty;
$buttonLabel = 'Atualizar';
?>

<?php echo $this->section('content'); ?>
<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-0">
                <h6>Editar professor</h6>
            </div>
            <div class="card-body">
                <form action="<?= route_to('teachers.update', $teacher->id); ?>" method="post">
                    <?= csrf_field(); ?>
                    <?php echo $this->include('Teachers/_form'); ?>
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
})();
</script>
<?php echo $this->endSection(); ?>
