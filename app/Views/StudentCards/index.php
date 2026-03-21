<?php echo $this->extend('Layouts/main'); ?>
<?php echo $this->section('title'); ?><?php echo $title; ?><?php echo $this->endSection(); ?>
<?php echo $this->section('content'); ?>
<div class="card">
  <div class="card-header pb-0 d-flex justify-content-between align-items-center">
    <h6 class="mb-0">Carteirinhas de estudante</h6>
    <a href="<?= route_to('studentCards.create'); ?>" class="btn bg-gradient-primary btn-sm mb-0">Nova carteirinha</a>
  </div>
  <div class="card-body px-0 pt-0 pb-2">
    <div class="table-responsive p-0">
      <table class="table align-items-center mb-0">
        <thead>
          <tr>
            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-3">Codigo</th>
            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Aluno</th>
            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Validade</th>
            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Status</th>
            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Acoes</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($cards)): ?>
            <tr><td colspan="5" class="text-center py-4">Nenhuma carteirinha cadastrada.</td></tr>
          <?php
endif; ?>
          <?php foreach ($cards as $card): ?>
          <tr>
            <td><p class="text-sm mb-0 ms-3"><?= esc($card->code); ?></p></td>
            <td><p class="text-sm mb-0"><?= esc($card->student_name); ?></p></td>
            <td><p class="text-sm mb-0"><?= esc(date('d/m/Y', strtotime((string)$card->expires_at))); ?></p></td>
            <td><span class="badge bg-gradient-<?= $card->status === 'Ativa' ? 'success' : 'secondary'; ?>"><?= esc($card->status); ?></span></td>
            <td>
              <div class="actions-cell">
                <a href="<?= route_to('studentCards.edit', $card->id); ?>" class="btn-action-icon text-warning" title="Editar"><i class="fas fa-pen"></i></a>
                <form action="<?= route_to('studentCards.delete', $card->id); ?>" method="post" class="d-inline">
                  <?= csrf_field(); ?>
                  <button type="submit" class="btn-action-icon text-danger" title="Excluir" onclick="return confirm('Excluir esta carteirinha?');"><i class="fas fa-trash"></i></button>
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
