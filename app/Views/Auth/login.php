<?= $this->extend(config('Auth')->views['layout']) ?>

<?= $this->section('title') ?>Login<?= $this->endSection() ?>

<?= $this->section('main') ?>
<div class="container d-flex justify-content-center p-5">
    <div class="card col-12 col-md-5 shadow-sm">
        <div class="card-body">
            <h5 class="card-title mb-4">Acesso ao Sistema Escolar</h5>

            <?php if (session('error') !== null): ?>
                <div class="alert alert-danger" role="alert"><?= esc(session('error')) ?></div>
            <?php elseif (session('errors') !== null): ?>
                <div class="alert alert-danger" role="alert">
                    <?php foreach ((array) session('errors') as $error): ?>
                        <?= esc($error) ?><br>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if (session('message') !== null): ?>
                <div class="alert alert-success" role="alert"><?= esc(session('message')) ?></div>
            <?php endif; ?>

            <form action="<?= url_to('login') ?>" method="post">
                <?= csrf_field() ?>

                <div class="form-floating mb-3">
                    <input type="email" class="form-control" id="email" name="email" value="<?= old('email') ?>" placeholder="Email" required>
                    <label for="email">Email</label>
                </div>

                <div class="form-floating mb-3">
                    <input type="password" class="form-control" id="password" name="password" placeholder="Senha" required>
                    <label for="password">Senha</label>
                </div>

                <?php if (setting('Auth.sessionConfig')['allowRemembering']): ?>
                    <div class="form-check">
                        <input type="checkbox" name="remember" class="form-check-input" id="remember" <?php if (old('remember')): ?>checked<?php endif; ?>>
                        <label class="form-check-label" for="remember">Lembrar de mim</label>
                    </div>
                <?php endif; ?>

                <div class="d-grid col-12 mt-4">
                    <button type="submit" class="btn btn-primary">Entrar</button>
                </div>

                <p class="text-center mt-3 mb-0">Esqueceu a senha? <a href="<?= route_to('password.forgot') ?>">Recuperar acesso</a></p>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
