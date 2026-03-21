<?php echo $this->extend('Layouts/main'); ?>
<?php echo $this->section('title'); ?><?php echo $title; ?><?php echo $this->endSection(); ?>
<?php
$className = (string) $class->name;
$classSchoolYear = (string) $class->school_year;
$classShift = (string) $class->shift;
$classVacancies = (string) $class->vacancies;
$buttonLabel = 'Atualizar';
?>
<?php echo $this->section('content'); ?>
<div class="row"><div class="col-12"><div class="card mb-4"><div class="card-header pb-0"><h6>Editar turma</h6></div><div class="card-body">
<form action="<?= route_to('classes.update', $class->id); ?>" method="post">
<?= csrf_field(); ?>
<?php echo $this->include('SchoolClasses/_form'); ?>
</form>
</div></div></div></div>
<?php echo $this->endSection(); ?>
