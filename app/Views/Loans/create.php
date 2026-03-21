<?php echo $this->extend('Layouts/main'); ?>
<?php echo $this->section('title'); ?><?php echo $title; ?><?php echo $this->endSection(); ?>
<?php echo $this->section('content'); ?>
<?php $errors = session('errors') ?? []; ?>
<div class="card">
  <div class="card-header pb-0"><h6>Novo emprestimo</h6></div>
  <div class="card-body">
    <form action="<?= route_to('loans.store'); ?>" method="post" class="row g-3">
      <?= csrf_field(); ?>
      <div class="col-md-6">
        <label for="book_id" class="form-label">Livro</label>
        <select name="book_id" id="book_id" class="form-control <?= isset($errors['book_id']) ? 'is-invalid' : ''; ?>" required>
          <option value="">Selecione</option>
          <?php foreach ($books as $book): ?>
            <option value="<?= esc($book->id); ?>" <?= (int) old('book_id') === (int) $book->id ? 'selected' : ''; ?>><?= esc($book->title); ?> (disp: <?= esc($book->available_copies); ?>)</option>
          <?php endforeach; ?>
        </select>
        <div class="invalid-feedback"><?= esc($errors['book_id'] ?? ''); ?></div>
      </div>
      <div class="col-md-6">
        <label for="student_card_id" class="form-label">Carteirinha do aluno</label>
        <select name="student_card_id" id="student_card_id" class="form-control <?= isset($errors['student_card_id']) ? 'is-invalid' : ''; ?>" required>
          <option value="">Selecione</option>
          <?php foreach ($cards as $card): ?>
            <option value="<?= esc($card->id); ?>" <?= (int) old('student_card_id') === (int) $card->id ? 'selected' : ''; ?>><?= esc($card->student_name); ?> - <?= esc($card->code); ?> (<?= esc($card->status); ?>)</option>
          <?php endforeach; ?>
        </select>
        <div class="invalid-feedback"><?= esc($errors['student_card_id'] ?? ''); ?></div>
      </div>
      <div class="col-md-3">
        <label for="loan_date" class="form-label">Data do emprestimo</label>
        <input type="date" name="loan_date" id="loan_date" class="form-control" value="<?= esc(old('loan_date', date('Y-m-d'))); ?>" required>
      </div>
      <div class="col-md-3">
        <label for="due_date" class="form-label">Data de devolucao</label>
        <input type="date" name="due_date" id="due_date" class="form-control" value="<?= esc(old('due_date', date('Y-m-d', strtotime('+7 days')))); ?>" required>
      </div>
      <div class="col-12 d-flex justify-content-end gap-2 mt-4">
        <a href="<?= route_to('loans.index'); ?>" class="btn btn-light">Cancelar</a>
        <button type="submit" class="btn bg-gradient-primary">Registrar emprestimo</button>
      </div>
    </form>
  </div>
</div>
<?php echo $this->endSection(); ?>
