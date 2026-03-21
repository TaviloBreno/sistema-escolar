<?php echo $this->extend('Layouts/main'); ?>
<?php echo $this->section('title'); ?><?php echo $title; ?><?php echo $this->endSection(); ?>
<?php echo $this->section('content'); ?>
<div class="card">
  <div class="card-header pb-0"><h6>Editar carteirinha</h6></div>
  <div class="card-body">
    <form action="<?= route_to('studentCards.update', $card->id); ?>" method="post">
      <?= csrf_field(); ?>
      <?= $this->include('StudentCards/_form'); ?>
    </form>
  </div>
</div>
<?php echo $this->endSection(); ?>
