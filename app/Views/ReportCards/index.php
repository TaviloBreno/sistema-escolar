<?php echo $this->extend('Layouts/main'); ?>
<?php echo $this->section('title'); ?><?php echo $title; ?><?php echo $this->endSection(); ?>
<?php echo $this->section('content'); ?>
<div class="card mb-4">
  <div class="card-header pb-0"><h6>Filtro do boletim</h6></div>
  <div class="card-body">
    <form method="get" action="<?= route_to('reportCards.index'); ?>" class="row g-3 align-items-end">
      <div class="col-md-4">
        <label for="class_id" class="form-label">Turma</label>
        <select name="class_id" id="class_id" class="form-control" required>
          <option value="">Selecione</option>
          <?php foreach ($classes as $class): ?>
            <option value="<?= esc($class->id); ?>" <?= (int) $selectedClassId === (int) $class->id ? 'selected' : ''; ?>><?= esc($class->name); ?> (<?= esc($class->school_year); ?>)</option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-4">
        <label for="student_id" class="form-label">Aluno</label>
        <select name="student_id" id="student_id" class="form-control" required>
          <option value="">Selecione</option>
          <?php foreach ($students as $student): ?>
            <option value="<?= esc($student->id); ?>" <?= (int) $selectedStudentId === (int) $student->id ? 'selected' : ''; ?>><?= esc($student->name); ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-4 d-flex gap-2">
        <button type="submit" class="btn bg-gradient-primary mb-0">Exibir boletim</button>
      </div>
      <input type="hidden" id="classIdPdf" value="<?= esc($selectedClassId); ?>">
      <input type="hidden" id="studentIdPdf" value="<?= esc($selectedStudentId); ?>"
    </form>
  </div>
</div>

<?php if (! empty($report)): ?>
<div class="card">
  <div class="card-header pb-0 d-flex justify-content-between align-items-center">
    <div>
      <h6 class="mb-1">Boletim de <?= esc($report['student']->name); ?></h6>
      <p class="text-sm mb-0">Turma: <?= esc($report['class']->name); ?> | Media geral: <strong><?= esc(number_format((float) $report['overall_average'], 2, ',', '.')); ?></strong> | Frequencia: <strong><?= esc(number_format((float) $report['attendance_percent'], 2, ',', '.')); ?>%</strong> | Situacao: <strong><?= esc($report['status']); ?></strong></p>
    </div>
    <button type="button" class="btn btn-sm bg-gradient-success mb-0" onclick="gerarPDF()">
      <i class="fas fa-file-pdf"></i> Gerar PDF
    </button>
  </div>
  <div class="card-body px-0 pt-0 pb-2">
    <div class="table-responsive p-0">
      <table class="table align-items-center mb-0">
        <thead>
          <tr>
            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-3">Disciplina</th>
            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">1o Bim</th>
            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">2o Bim</th>
            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">3o Bim</th>
            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">4o Bim</th>
            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Media</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($report['items'] as $item): ?>
            <tr>
              <td><p class="text-sm mb-0 ms-3"><?= esc($item['discipline']->name); ?></p></td>
              <td><p class="text-sm mb-0"><?= esc($item['scores']['1o Bimestre'] ?? '-'); ?></p></td>
              <td><p class="text-sm mb-0"><?= esc($item['scores']['2o Bimestre'] ?? '-'); ?></p></td>
              <td><p class="text-sm mb-0"><?= esc($item['scores']['3o Bimestre'] ?? '-'); ?></p></td>
              <td><p class="text-sm mb-0"><?= esc($item['scores']['4o Bimestre'] ?? '-'); ?></p></td>
              <td><p class="text-sm mb-0"><strong><?= esc(number_format((float) $item['average'], 2, ',', '.')); ?></strong></p></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php endif; ?>

<script>
(() => {
  const classSelect = document.getElementById('class_id');
  const studentSelect = document.getElementById('student_id');

  if (!classSelect || !studentSelect) {
    return;
  }

  classSelect.addEventListener('change', async (event) => {
    const classId = event.target.value;
    studentSelect.innerHTML = '<option value="">Selecione</option>';

    if (!classId) {
      return;
    }

    const url = new URL('<?= route_to('reportCards.studentsByClass'); ?>', window.location.origin);
    url.searchParams.set('class_id', classId);

    const response = await fetch(url.toString(), { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
    const data = await response.json();

    (data.items || []).forEach((item) => {
      const option = document.createElement('option');
      option.value = item.id;
      option.textContent = item.name;
      studentSelect.appendChild(option);
    });
  });
})();

function gerarPDF() {
  const classId = document.getElementById('classIdPdf').value;
  const studentId = document.getElementById('studentIdPdf').value;

  if (!classId || !studentId) {
    alert('Selecione uma turma e um aluno para gerar o PDF');
    return;
  }

  const url = new URL('<?= route_to('reportCards.pdf'); ?>', window.location.origin);
  url.searchParams.set('class_id', classId);
  url.searchParams.set('student_id', studentId);

  window.open(url.toString(), '_blank');
}
</script>
<?php echo $this->endSection(); ?>
