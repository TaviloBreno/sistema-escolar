<?php echo $this->extend('Layouts/main'); ?>
<?php echo $this->section('title'); ?><?php echo $title; ?><?php echo $this->endSection(); ?>
<?php echo $this->section('content'); ?>
<div class="card">
  <div class="card-header pb-0 d-flex justify-content-between align-items-center">
    <h6 class="mb-0">Emprestimos de livros</h6>
    <a href="<?= route_to('loans.create'); ?>" class="btn bg-gradient-primary btn-sm mb-0">Novo emprestimo</a>
  </div>
  <div class="card-body px-0 pt-0 pb-2">
    <div class="table-responsive p-0">
      <table class="table align-items-center mb-0">
        <thead>
          <tr>
            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-3">Codigo</th>
            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Livro</th>
            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Aluno</th>
            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Vencimento</th>
            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Multa</th>
            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Status</th>
            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Acoes</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($loans)): ?>
            <tr><td colspan="7" class="text-center py-4">Nenhum emprestimo registrado.</td></tr>
          <?php endif; ?>
          <?php foreach ($loans as $loan): ?>
          <tr>
            <td><p class="text-sm mb-0 ms-3"><?= esc($loan->code); ?></p></td>
            <td><p class="text-sm mb-0"><?= esc($loan->book_title); ?></p></td>
            <td><p class="text-sm mb-0"><?= esc($loan->student_name); ?></p></td>
            <td><p class="text-sm mb-0"><?= esc(date('d/m/Y', strtotime((string) $loan->due_date))); ?></p></td>
            <td><p class="text-sm mb-0">R$ <?= esc(number_format((float) $loan->fine_amount, 2, ',', '.')); ?></p></td>
            <td><span class="badge bg-gradient-<?= in_array($loan->status, ['Aberto'], true) ? 'warning' : 'success'; ?>"><?= esc($loan->status); ?></span></td>
            <td>
              <?php if ($loan->status === 'Aberto'): ?>
                <form action="<?= route_to('loans.returnBook', $loan->id); ?>" method="post" class="d-inline">
                  <?= csrf_field(); ?>
                  <button type="submit" class="btn btn-link text-primary text-xs mb-0"><i class="fas fa-undo me-1"></i>Registrar devolucao</button>
                </form>
              <?php endif; ?>
              <?php if ($loan->status === 'Devolvido' && (float) $loan->fine_amount > 0 && empty($loan->fine_paid_at)): ?>
                <form action="<?= route_to('loans.payFine', $loan->id); ?>" method="post" class="d-inline">
                  <?= csrf_field(); ?>
                  <button type="submit" class="btn btn-link text-danger text-xs mb-0"><i class="fas fa-money-bill-wave me-1"></i>Marcar multa paga</button>
                </form>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php echo $this->endSection(); ?>
