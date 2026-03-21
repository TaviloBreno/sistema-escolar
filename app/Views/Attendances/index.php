<?php echo $this->extend('Layouts/main'); ?>
<?php echo $this->section('title'); ?><?php echo $title; ?><?php echo $this->endSection(); ?>
<?php echo $this->section('content'); ?>
<div class="row">
  <div class="col-12">
    <div class="card mb-4">
      <div class="card-header pb-0"><h6>Geracao de frequencias</h6></div>
      <div class="card-body">
        <form action="<?= route_to('attendances.generate'); ?>" method="post" id="attendanceGenerateForm" class="row g-3">
          <?= csrf_field(); ?>
          <div class="col-lg-4">
            <label class="form-label" for="class_id">Turma</label>
            <select name="class_id" id="class_id" class="form-control" required>
              <option value="">Selecione</option>
              <?php foreach ($classes as $class): ?>
                <option value="<?= esc($class->id); ?>" <?=(int)$selectedClassId === (int)$class->id ? 'selected' : ''; ?>><?= esc($class->name); ?> (<?= esc($class->school_year); ?>)</option>
              <?php
endforeach; ?>
            </select>
          </div>
          <div class="col-lg-4">
            <label class="form-label" for="student_id">Aluno</label>
            <select name="student_id" id="student_id" class="form-control" required>
              <option value="">Selecione</option>
              <?php foreach ($students as $student): ?>
                <option value="<?= esc($student->id); ?>" <?=(int)$selectedStudentId === (int)$student->id ? 'selected' : ''; ?>><?= esc($student->name); ?></option>
              <?php
endforeach; ?>
            </select>
          </div>
          <div class="col-lg-2">
            <label class="form-label" for="month">Mes</label>
            <input type="month" name="month" id="month" class="form-control" value="<?= esc($month); ?>" required>
          </div>
          <div class="col-lg-2 d-flex align-items-end">
            <button type="submit" class="btn bg-gradient-primary w-100 mb-0">Gerar frequencias</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="col-12">
    <div class="card mb-4">
      <div class="card-header pb-0 d-flex justify-content-between align-items-center">
        <h6 class="mb-0">Registros de frequencia</h6>
        <?php if ((int)$selectedClassId > 0 && (int)$selectedStudentId > 0): ?>
          <a class="btn btn-sm btn-outline-primary mb-0" href="<?= route_to('attendances.pdf'); ?>?class_id=<?=(int)$selectedClassId; ?>&student_id=<?=(int)$selectedStudentId; ?>&month=<?= esc($month); ?>" target="_blank">PDF</a>
        <?php
endif; ?>
      </div>
      <div class="card-body px-0 pt-0 pb-2">
        <div class="table-responsive p-0">
          <table class="table align-items-center mb-0">
            <thead>
              <tr>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-3">Data</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Disciplina</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Status</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Observacao</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Salvar</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($attendances)): ?>
                <tr><td colspan="5" class="text-center py-4">Nenhuma frequencia para os filtros informados.</td></tr>
              <?php
endif; ?>
              <?php foreach ($attendances as $attendance): ?>
                <tr>
                  <td><p class="text-sm mb-0 ms-3"><?= esc($attendance->reference_date); ?></p></td>
                  <td><p class="text-sm mb-0"><?= esc($attendance->discipline_name); ?></p></td>
                  <td>
                    <form action="<?= route_to('attendances.update', $attendance->id); ?>" method="post" class="d-flex gap-2 align-items-center">
                      <?= csrf_field(); ?>
                      <select name="status" class="form-control form-control-sm">
                        <option value="Presente" <?= $attendance->status === 'Presente' ? 'selected' : ''; ?>>Presente</option>
                        <option value="Falta" <?= $attendance->status === 'Falta' ? 'selected' : ''; ?>>Falta</option>
                      </select>
                  </td>
                  <td>
                      <input type="text" name="notes" class="form-control form-control-sm" value="<?= esc($attendance->notes ?? ''); ?>">
                  </td>
                  <td>
                      <button type="submit" class="btn-action-icon text-success" title="Atualizar"><i class="fas fa-check"></i></button>
                    </form>
                  </td>
                </tr>
              <?php
endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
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

    const response = await fetch('<?= route_to('attendances.studentsByClass'); ?>?class_id=' + encodeURIComponent(classId));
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
