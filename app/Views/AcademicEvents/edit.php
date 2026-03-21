<?php echo $this->extend('Layouts/main'); ?>
<?php echo $this->section('title'); ?><?php echo $title; ?><?php echo $this->endSection(); ?>
<?php echo $this->section('content'); ?>
<div class="card">
  <div class="card-header pb-0"><h6>Editar evento academico</h6></div>
  <div class="card-body">
    <form action="<?= route_to('academicEvents.update', $event->id); ?>" method="post">
      <?= csrf_field(); ?>
      <?= $this->include('AcademicEvents/_form'); ?>
    </form>
  </div>
</div>
<?php echo $this->endSection(); ?>
