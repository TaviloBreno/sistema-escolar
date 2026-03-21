<?php echo $this->extend('Layouts/main'); ?>
<?php echo $this->section('title'); ?><?php echo $title; ?><?php echo $this->endSection(); ?>
<?php echo $this->section('content'); ?>
<div class="row">
  <div class="col-12">
    <div class="card mb-4">
      <div class="card-header pb-0"><h6>Lancamento de notas</h6></div>
      <div class="card-body">
        <form method="get" action="<?= route_to('grades.index'); ?>" class="row g-3">
          <div class="col-lg-4">
            <label class="form-label" for="class_id">Turma</label>
            <select name="class_id" id="class_id" class="form-control" required>
              <option value="">Selecione</option>
              <?php foreach ($classes as $class): ?>
                <option value="<?= esc($class->id); ?>" <?= (int)$selectedClassId === (int)$class->id ? 'selected' : ''; ?>><?= esc($class->name); ?> (<?= esc($class->school_year); ?>)</option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-lg-4">
            <label class="form-label" for="student_id">Aluno</label>
            <select name="student_id" id="student_id" class="form-control" required>
              <option value="">Selecione</option>
              <?php foreach ($students as $student): ?>
                <option value="<?= esc($student->id); ?>" <?= (int)$selectedStudentId === (int)$student->id ? 'selected' : ''; ?>><?= esc($student->name); ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-lg-2 d-flex align-items-end">
            <button type="submit" class="btn bg-gradient-primary w-100 mb-0">Carregar</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <?php if ((int)$selectedClassId > 0 && (int)$selectedStudentId > 0): ?>
  <div class="col-12">
    <div class="card mb-4">
      <div class="card-header pb-0"><h6>Notas por disciplina</h6></div>
      <div class="card-body">
        <form method="post" action="<?= route_to('grades.save'); ?>">
          <?= csrf_field(); ?>
          <input type="hidden" name="class_id" value="<?= (int)$selectedClassId; ?>">
          <input type="hidden" name="student_id" value="<?= (int)$selectedStudentId; ?>">

          <div class="table-responsive p-0">
            <table class="table align-items-center mb-0">
              <thead>
                <tr>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-3">Disciplina</th>
                  <?php foreach ($terms as $term): ?>
                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2"><?= esc($term); ?></th>
                  <?php endforeach; ?>
                </tr>
              </thead>
              <tbody>
                <?php if (empty($disciplines)): ?>
                  <tr><td colspan="5" class="text-center py-4">Nenhuma disciplina vinculada aos horarios da turma.</td></tr>
                <?php endif; ?>
                <?php foreach ($disciplines as $discipline): ?>
                  <tr>
                    <td><p class="text-sm font-weight-bold mb-0 ms-3"><?= esc($discipline->name); ?></p></td>
                    <?php foreach ($terms as $term): ?>
                      <?php $value = $grades[$discipline->id][$term] ?? ''; ?>
                      <td>
                        <input type="number" step="0.01" min="0" max="10" class="form-control form-control-sm" name="grades[<?= (int)$discipline->id; ?>][<?= esc($term); ?>]" value="<?= esc((string)$value); ?>">
                      </td>
                    <?php endforeach; ?>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>

          <div class="d-flex justify-content-end mt-3">
            <button type="submit" class="btn bg-gradient-primary mb-0">Salvar notas</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  <?php endif; ?>
</div>
<?php echo $this->endSection(); ?>
<?php echo $this->section('js'); ?>
<script>
(function() {
  const classSelect = document.getElementById('class_id');
  const studentSelect = document.getElementById('student_id');

  async function loadStudents(classId) {
    studentSelect.innerHTML = '<option value="">Selecione</option>';
    if (!classId) return;

    const response = await fetch('<?= route_to('grades.studentsByClass'); ?>?class_id=' + encodeURIComponent(classId));
    const data = await response.json();
    (data.items || []).forEach((student) => {
      const option = document.createElement('option');
      option.value = student.id;
      option.textContent = student.name;
      studentSelect.appendChild(option);
    });
  }

  classSelect.addEventListener('change', function() {
    loadStudents(this.value);
  });
})();
</script>
<?php echo $this->endSection(); ?>
