<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
    h1 { font-size: 18px; margin-bottom: 4px; }
    .meta { margin-bottom: 12px; }
    table { width: 100%; border-collapse: collapse; }
    th, td { border: 1px solid #ccc; padding: 6px; text-align: left; }
    th { background: #f3f3f3; }
  </style>
</head>
<body>
  <h1>Relatorio de Frequencias</h1>
  <div class="meta">
    <strong>Aluno:</strong> <?= esc($student->name ?? '-'); ?><br>
    <strong>Turma:</strong> <?= esc($class->name ?? '-'); ?><br>
    <strong>Mes:</strong> <?= esc($month); ?>
  </div>

  <table>
    <thead>
      <tr>
        <th>Data</th>
        <th>Disciplina</th>
        <th>Status</th>
        <th>Observacao</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($attendances)): ?>
        <tr><td colspan="4">Nenhum registro encontrado.</td></tr>
      <?php endif; ?>
      <?php foreach ($attendances as $attendance): ?>
        <tr>
          <td><?= esc($attendance->reference_date); ?></td>
          <td><?= esc($attendance->discipline_name); ?></td>
          <td><?= esc($attendance->status); ?></td>
          <td><?= esc($attendance->notes ?? '-'); ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</body>
</html>
