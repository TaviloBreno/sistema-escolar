<?php
$errors = session('errors') ?? [];
$book = $book ?? null;
?>
<div class="row">
  <div class="col-md-6 mb-3">
    <label for="title" class="form-label">Titulo</label>
    <input type="text" name="title" id="title" class="form-control <?= isset($errors['title']) ? 'is-invalid' : ''; ?>" value="<?= esc(old('title', $book->title ?? '')); ?>" required>
    <div class="invalid-feedback"><?= esc($errors['title'] ?? ''); ?></div>
  </div>
  <div class="col-md-6 mb-3">
    <label for="author" class="form-label">Autor</label>
    <input type="text" name="author" id="author" class="form-control <?= isset($errors['author']) ? 'is-invalid' : ''; ?>" value="<?= esc(old('author', $book->author ?? '')); ?>" required>
    <div class="invalid-feedback"><?= esc($errors['author'] ?? ''); ?></div>
  </div>
  <div class="col-md-4 mb-3">
    <label for="publisher" class="form-label">Editora</label>
    <input type="text" name="publisher" id="publisher" class="form-control" value="<?= esc(old('publisher', $book->publisher ?? '')); ?>">
  </div>
  <div class="col-md-4 mb-3">
    <label for="isbn" class="form-label">ISBN</label>
    <input type="text" name="isbn" id="isbn" class="form-control" value="<?= esc(old('isbn', $book->isbn ?? '')); ?>">
  </div>
  <div class="col-md-4 mb-3">
    <label for="publication_year" class="form-label">Ano</label>
    <input type="number" name="publication_year" id="publication_year" class="form-control" value="<?= esc(old('publication_year', $book->publication_year ?? '')); ?>">
  </div>
  <div class="col-md-3 mb-3">
    <label for="total_copies" class="form-label">Total de exemplares</label>
    <input type="number" name="total_copies" id="total_copies" class="form-control" value="<?= esc(old('total_copies', $book->total_copies ?? 1)); ?>" required>
  </div>
  <div class="col-md-3 mb-3">
    <label for="available_copies" class="form-label">Exemplares disponiveis</label>
    <input type="number" name="available_copies" id="available_copies" class="form-control" value="<?= esc(old('available_copies', $book->available_copies ?? 1)); ?>" required>
  </div>
</div>
<div class="d-flex justify-content-end gap-2">
  <a href="<?= route_to('books.index'); ?>" class="btn btn-light">Cancelar</a>
  <button type="submit" class="btn bg-gradient-primary"><?= esc($buttonLabel ?? 'Salvar'); ?></button>
</div>
