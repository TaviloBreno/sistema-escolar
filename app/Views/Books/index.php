<?php echo $this->extend('Layouts/main'); ?>
<?php echo $this->section('title'); ?><?php echo $title; ?><?php echo $this->endSection(); ?>
<?php echo $this->section('content'); ?>
<div class="card">
  <div class="card-header pb-0 d-flex justify-content-between align-items-center">
    <h6 class="mb-0">Acervo de livros</h6>
    <a href="<?= route_to('books.create'); ?>" class="btn bg-gradient-primary btn-sm mb-0">Novo livro</a>
  </div>
  <div class="card-body px-0 pt-0 pb-2">
    <div class="table-responsive p-0">
      <table class="table align-items-center mb-0">
        <thead>
          <tr>
            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-3">Codigo</th>
            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Titulo</th>
            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Autor</th>
            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Disponiveis</th>
            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Acoes</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($books)): ?>
            <tr><td colspan="5" class="text-center py-4">Nenhum livro cadastrado.</td></tr>
          <?php
endif; ?>
          <?php foreach ($books as $book): ?>
          <tr>
            <td><p class="text-sm mb-0 ms-3"><?= esc($book->code); ?></p></td>
            <td><p class="text-sm mb-0"><?= esc($book->title); ?></p></td>
            <td><p class="text-sm mb-0"><?= esc($book->author); ?></p></td>
            <td><p class="text-sm mb-0"><?= esc($book->available_copies); ?>/<?= esc($book->total_copies); ?></p></td>
            <td>
              <div class="actions-cell">
                <a href="<?= route_to('books.edit', $book->id); ?>" class="btn-action-icon text-warning" title="Editar"><i class="fas fa-pen"></i></a>
                <form action="<?= route_to('books.delete', $book->id); ?>" method="post" class="d-inline">
                  <?= csrf_field(); ?>
                  <button type="submit" class="btn-action-icon text-danger" title="Excluir" onclick="return confirm('Excluir este livro?');"><i class="fas fa-trash"></i></button>
                </form>
              </div>
            </td>
          </tr>
          <?php
endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php echo $this->endSection(); ?>
