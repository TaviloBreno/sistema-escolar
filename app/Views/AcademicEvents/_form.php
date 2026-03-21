<?php
$errors = session('errors') ?? [];
$event = $event ?? null;
?>
<div class="row">
  <div class="col-md-6 mb-3">
    <label for="title" class="form-label">Titulo</label>
    <input type="text" name="title" id="title" class="form-control <?= isset($errors['title']) ? 'is-invalid' : ''; ?>" value="<?= esc(old('title', $event->title ?? '')); ?>" required>
    <div class="invalid-feedback"><?= esc($errors['title'] ?? ''); ?></div>
  </div>
  <div class="col-md-3 mb-3">
    <label for="event_date" class="form-label">Data</label>
    <input type="date" name="event_date" id="event_date" class="form-control <?= isset($errors['event_date']) ? 'is-invalid' : ''; ?>" value="<?= esc(old('event_date', $event->event_date ?? '')); ?>" required>
    <div class="invalid-feedback"><?= esc($errors['event_date'] ?? ''); ?></div>
  </div>
  <div class="col-md-3 mb-3">
    <label for="event_type" class="form-label">Tipo</label>
    <?php $selectedType = old('event_type', $event->event_type ?? 'Geral'); ?>
    <select name="event_type" id="event_type" class="form-control <?= isset($errors['event_type']) ? 'is-invalid' : ''; ?>" required>
      <?php foreach (['Geral', 'Prova', 'Feriado', 'Reuniao', 'Atividade'] as $type): ?>
        <option value="<?= esc($type); ?>" <?= $selectedType === $type ? 'selected' : ''; ?>><?= esc($type); ?></option>
      <?php endforeach; ?>
    </select>
    <div class="invalid-feedback"><?= esc($errors['event_type'] ?? ''); ?></div>
  </div>
  <div class="col-12 mb-3">
    <label for="description" class="form-label">Descricao</label>
    <textarea name="description" id="description" class="form-control <?= isset($errors['description']) ? 'is-invalid' : ''; ?>" rows="4"><?= esc(old('description', $event->description ?? '')); ?></textarea>
    <div class="invalid-feedback"><?= esc($errors['description'] ?? ''); ?></div>
  </div>
</div>
<div class="d-flex justify-content-end gap-2">
  <a href="<?= route_to('academicEvents.index'); ?>" class="btn btn-light">Cancelar</a>
  <button type="submit" class="btn bg-gradient-primary"><?= esc($buttonLabel ?? 'Salvar'); ?></button>
</div>
