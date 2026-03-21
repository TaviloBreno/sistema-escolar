<?php echo $this->extend('Layouts/main'); ?>

<?php echo $this->section('title'); ?>
<?php echo $title; ?>
<?php echo $this->endSection(); ?>

<?php echo $this->section('content'); ?>
<div class="row">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                <h6 class="mb-0">Dados do responsavel</h6>
                <div>
                    <a href="<?= route_to('parents.edit', $parent->id); ?>" class="btn btn-sm btn-outline-warning mb-0">Editar</a>
                    <a href="<?= route_to('parents.index'); ?>" class="btn btn-sm btn-outline-secondary mb-0">Voltar</a>
                </div>
            </div>
            <div class="card-body">
                <p class="mb-1"><strong>Codigo:</strong> <?= esc($parent->code); ?></p>
                <p class="mb-1"><strong>Nome:</strong> <?= esc($parent->name); ?></p>
                <p class="mb-1"><strong>CPF:</strong> <?= esc($parent->getFormattedCpf()); ?></p>
                <p class="mb-1"><strong>E-mail:</strong> <?= esc($parent->email); ?></p>
                <p class="mb-1"><strong>Telefone:</strong> <?= esc($parent->phone ?: '-'); ?></p>
                <p class="mb-0"><strong>Profissao:</strong> <?= esc($parent->profession ?: '-'); ?></p>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header pb-0">
                <h6 class="mb-0">Endereco</h6>
            </div>
            <div class="card-body">
                <?php if ($address): ?>
                    <p class="mb-1"><strong>Rua:</strong> <?= esc($address->street); ?></p>
                    <p class="mb-1"><strong>Numero:</strong> <?= esc($address->number ?: '-'); ?></p>
                    <p class="mb-1"><strong>Bairro:</strong> <?= esc($address->district); ?></p>
                    <p class="mb-1"><strong>Cidade:</strong> <?= esc($address->city); ?></p>
                    <p class="mb-1"><strong>UF:</strong> <?= esc($address->state); ?></p>
                    <p class="mb-0"><strong>CEP:</strong> <?= esc($address->postal_code); ?></p>
                <?php else: ?>
                    <p class="mb-0">Endereco nao encontrado.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php echo $this->endSection(); ?>
