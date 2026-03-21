<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Boletim Escolar</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            font-size: 11px;
            line-height: 1.4;
            color: #333;
        }

        .container {
            width: 100%;
            padding: 20px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            border-bottom: 3px solid #003366;
            padding-bottom: 15px;
        }

        .logo {
            width: 80px;
        }

        .logo img {
            max-width: 100%;
            height: auto;
        }

        .school-info {
            flex: 1;
            text-align: center;
            margin: 0 20px;
        }

        .school-info h1 {
            font-size: 18px;
            color: #003366;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .school-info p {
            font-size: 10px;
            margin: 2px 0;
            color: #555;
        }

        .document-title {
            text-align: center;
            font-size: 14px;
            font-weight: bold;
            color: #003366;
            margin-top: 10px;
        }

        .student-section {
            margin-top: 20px;
            margin-bottom: 20px;
        }

        .student-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 15px;
            padding: 12px;
            background-color: #f5f5f5;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .info-row {
            display: flex;
        }

        .info-label {
            font-weight: bold;
            color: #003366;
            width: 120px;
            min-width: 120px;
        }

        .info-value {
            flex: 1;
            color: #333;
            word-break: break-word;
        }

        .summary-stats {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr 1fr;
            gap: 10px;
            margin-bottom: 20px;
        }

        .stat-box {
            padding: 10px;
            background-color: #f0f4f8;
            border: 1px solid #003366;
            border-radius: 4px;
            text-align: center;
        }

        .stat-label {
            font-size: 9px;
            font-weight: bold;
            color: #555;
            text-transform: uppercase;
        }

        .stat-value {
            font-size: 16px;
            font-weight: bold;
            color: #003366;
            margin-top: 5px;
        }

        .grades-section {
            margin-top: 20px;
        }

        .section-title {
            font-size: 13px;
            font-weight: bold;
            color: #fff;
            background-color: #003366;
            padding: 8px 10px;
            margin-bottom: 10px;
            border-radius: 4px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table thead {
            background-color: #003366;
            color: #fff;
        }

        table th {
            padding: 10px 8px;
            text-align: center;
            font-weight: bold;
            font-size: 10px;
            border: 1px solid #003366;
        }

        table td {
            padding: 10px 8px;
            border: 1px solid #ddd;
            text-align: center;
        }

        table td:first-child {
            text-align: left;
        }

        table tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        table tbody tr:hover {
            background-color: #f0f4f8;
        }

        .attendance-section {
            margin-top: 20px;
        }

        .status-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-weight: bold;
            font-size: 9px;
            text-transform: uppercase;
        }

        .status-approved {
            background-color: #dff0d8;
            color: #3c763d;
            border: 1px solid #4caf50;
        }

        .status-pending {
            background-color: #fcf8e3;
            color: #8a6d3b;
            border: 1px solid #ffc107;
        }

        .status-failed {
            background-color: #f2dede;
            color: #a94442;
            border: 1px solid #f5c6cb;
        }

        .footer {
            margin-top: 30px;
            text-align: center;
            border-top: 2px solid #ddd;
            padding-top: 15px;
            font-size: 9px;
            color: #999;
        }

        .signature-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-top: 30px;
        }

        .signature {
            text-align: center;
            padding-top: 50px;
            border-top: 1px solid #333;
        }

        .signature-name {
            font-size: 9px;
            margin-top: 5px;
        }

        .page-break {
            page-break-after: always;
        }

        @media print {
            body {
                background: white;
            }
            .container {
                padding: 0;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="logo">
                <?php if (file_exists($logoPath)): ?>
                    <img src="data:image/png;base64,<?= base64_encode(file_get_contents($logoPath)); ?>" alt="Logo da Escola">
                <?php endif; ?>
            </div>
            <div class="school-info">
                <h1><?= esc($schoolInfo['name'] ?? 'ESCOLA SISTEMA'); ?></h1>
                <p><strong>CNPJ:</strong> <?= esc($schoolInfo['cnpj'] ?? '00.000.000/0000-00'); ?></p>
                <p><strong>Telefone:</strong> <?= esc($schoolInfo['phone'] ?? '(XX) XXXX-XXXX'); ?></p>
                <p><?= esc($schoolInfo['address'] ?? 'Endereço não informado'); ?></p>
                <div class="document-title">BOLETIM ESCOLAR</div>
            </div>
        </div>

        <!-- Student Information -->
        <div class="student-section">
            <div class="student-info">
                <div class="info-row">
                    <div class="info-label">Aluno(a):</div>
                    <div class="info-value"><?= esc($report['student']->name ?? 'N/A'); ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Matrícula:</div>
                    <div class="info-value"><?= esc($report['student']->registration ?? 'N/A'); ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Turma:</div>
                    <div class="info-value"><?= esc($report['class']->name ?? 'N/A'); ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Ano Letivo:</div>
                    <div class="info-value"><?= esc($report['class']->school_year ?? 'N/A'); ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Turno:</div>
                    <div class="info-value"><?= esc($report['class']->shift ?? 'N/A'); ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Data de Emissão:</div>
                    <div class="info-value"><?= date('d/m/Y à\s H:i'); ?></div>
                </div>
            </div>
        </div>

        <!-- Summary Statistics -->
        <div class="summary-stats">
            <div class="stat-box">
                <div class="stat-label">Média Geral</div>
                <div class="stat-value"><?= esc(number_format((float) $report['overall_average'], 2, ',', '.')); ?></div>
            </div>
            <div class="stat-box">
                <div class="stat-label">Frequência</div>
                <div class="stat-value"><?= esc(number_format((float) $report['attendance_percent'], 2, ',', '.')); ?>%</div>
            </div>
            <div class="stat-box">
                <div class="stat-label">Disciplinas</div>
                <div class="stat-value"><?= count($report['items'] ?? []); ?></div>
            </div>
            <div class="stat-box">
                <div class="stat-label">Situação</div>
                <div class="stat-value" style="font-size: 14px;">
                    <?php
                    $statusClass = match ($report['status'] ?? 'Pendente') {
                        'Aprovado' => 'status-approved',
                        'Reprovado' => 'status-failed',
                        default => 'status-pending',
                    };
                    ?>
                    <span class="status-badge <?= $statusClass; ?>">
                        <?= esc($report['status'] ?? 'Pendente'); ?>
                    </span>
                </div>
            </div>
        </div>

        <!-- Grades Table -->
        <div class="grades-section">
            <div class="section-title">DESEMPENHO ESCOLAR - NOTAS</div>
            <table>
                <thead>
                    <tr>
                        <th>Disciplina</th>
                        <th>1º Bimestre</th>
                        <th>2º Bimestre</th>
                        <th>3º Bimestre</th>
                        <th>4º Bimestre</th>
                        <th>Média</th>
                        <th>Situação</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($report['items'] as $item): ?>
                        <tr>
                            <td><?= esc($item['discipline']->name ?? 'N/A'); ?></td>
                            <td><?= esc($item['scores']['1o Bimestre'] ?? '-'); ?></td>
                            <td><?= esc($item['scores']['2o Bimestre'] ?? '-'); ?></td>
                            <td><?= esc($item['scores']['3o Bimestre'] ?? '-'); ?></td>
                            <td><?= esc($item['scores']['4o Bimestre'] ?? '-'); ?></td>
                            <td><strong><?= esc(number_format((float) $item['average'], 2, ',', '.')); ?></strong></td>
                            <td>
                                <?php
                                $disciplineStatus = ((float) $item['average'] >= 7.0 && ((float) ($item['attendance_percent'] ?? 0) >= 75.0)) ? 'Aprovado' : 'Reprovado';
                                $statusClass = $disciplineStatus === 'Aprovado' ? 'status-approved' : 'status-failed';
                                ?>
                                <span class="status-badge <?= $statusClass; ?>">
                                    <?= $disciplineStatus; ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Attendance Info -->
        <div class="attendance-section">
            <div class="section-title">FREQUÊNCIA</div>
            <div class="student-info">
                <div class="info-row">
                    <div class="info-label">Frequência Geral:</div>
                    <div class="info-value">
                        <strong><?= esc(number_format((float) $report['attendance_percent'], 2, ',', '.')); ?>%</strong>
                        <?php $attendanceStatus = ((float) $report['attendance_percent'] >= 75.0) ? 'status-approved' : 'status-failed'; ?>
                        <span class="status-badge <?= $attendanceStatus; ?>" style="margin-left: 10px;">
                            <?= ((float) $report['attendance_percent'] >= 75.0) ? 'Dentro da Meta' : 'Abaixo da Meta'; ?>
                        </span>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-label">Observações:</div>
                    <div class="info-value">
                        <?php
                        $avgStatus = ((float) $report['overall_average'] >= 7.0) ? 'Aluno com bom desempenho' : 'Aluno com desempenho abaixo do esperado';
                        $freqStatus = ((float) $report['attendance_percent'] >= 90.0) ? 'Presença regular' : (((float) $report['attendance_percent'] >= 75.0) ? 'Presença adequada' : 'Frequência comprometida');
                        echo $avgStatus . '. ' . $freqStatus . '.';
                        ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Signature Section -->
        <div class="signature-section">
            <div class="signature">
                <div class="signature-name">Responsável da Escola</div>
            </div>
            <div class="signature">
                <div class="signature-name">Responsável do Aluno</div>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>Este documento foi gerado automaticamente pelo Sistema Escolar em <?= date('d/m/Y \à\s H:i:s'); ?></p>
            <p>Este boletim é documento oficial da instituição de ensino.</p>
        </div>
    </div>
</body>
</html>
