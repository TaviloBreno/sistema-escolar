<?php echo $this->extend('Layouts/main'); ?>
<?php echo $this->section('title'); ?><?php echo $title; ?><?php echo $this->endSection(); ?>
<?php echo $this->section('content'); ?>
<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-0">
                <h6 class="mb-0">Configuracoes da Escola</h6>
            </div>
            <div class="card-body">
                <p class="mb-2">Esta area concentra configuracoes gerais do sistema escolar.</p>
                <ul class="mb-0">
                    <li>Dados institucionais da escola</li>
                    <li>Padroes academicos (ano letivo, turnos e periodos)</li>
                    <li>Notificacoes e comunicacoes</li>
                </ul>
            </div>
        </div>
    </div>
</div>
<?php echo $this->endSection(); ?>
