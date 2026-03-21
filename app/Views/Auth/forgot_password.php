<?= $this->extend(config('Auth')->views['layout']) ?>

<?= $this->section('title') ?>Esqueci a senha<?= $this->endSection() ?>

<?= $this->section('main') ?>
<div class="container d-flex justify-content-center p-5">
    <div class="card col-12 col-md-5 shadow-sm">
        <div class="card-body">
            <h5 class="card-title mb-4">Recuperar acesso</h5>

            <?php if (session('error') !== null): ?>
                <div class="alert alert-danger" role="alert"><?= esc(session('error')) ?></div>
            <?php elseif (session('errors') !== null): ?>
                <div class="alert alert-danger" role="alert">
                    <?php foreach ((array) session('errors') as $error): ?>
                        <?= esc($error) ?><br>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form action="<?= route_to('password.forgot.send') ?>" method="post">
                <?= csrf_field() ?>

                <div class="form-floating mb-3">
                    <input type="email" class="form-control" id="email" name="email" value="<?= old('email') ?>" placeholder="Email" required>
                    <label for="email">Informe seu email</label>
                </div>

                <div class="d-grid col-12 mt-4">
                    <button type="submit" class="btn btn-primary">Enviar link de acesso</button>
                </div>

                <p class="text-center mt-3 mb-0"><a href="<?= url_to('login') ?>">Voltar para login</a></p>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
