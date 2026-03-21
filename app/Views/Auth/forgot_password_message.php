<?= $this->extend(config('Auth')->views['layout']) ?>

<?= $this->section('title') ?>Email enviado<?= $this->endSection() ?>

<?= $this->section('main') ?>
<div class="container d-flex justify-content-center p-5">
    <div class="card col-12 col-md-6 shadow-sm">
        <div class="card-body text-center">
            <h5 class="card-title mb-3">Verifique seu email</h5>
            <p class="mb-0">Se o email informado estiver cadastrado, um link magico foi enviado para acesso.</p>
            <a href="<?= url_to('login') ?>" class="btn btn-primary mt-4">Voltar ao login</a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
