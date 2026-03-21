<?php echo $this->extend('Layouts/main'); ?>
<?php echo $this->section('title'); ?><?php echo $title; ?><?php echo $this->endSection(); ?>
<?php echo $this->section('content'); ?>
<div class="row"><div class="col-12"><div class="card mb-4"><div class="card-header pb-0"><h6>Nova disciplina</h6></div><div class="card-body"><form action="<?= route_to('disciplines.store'); ?>" method="post"><?= csrf_field(); ?><?php echo $this->include('Disciplines/_form'); ?></form></div></div></div></div>
<?php echo $this->endSection(); ?>
