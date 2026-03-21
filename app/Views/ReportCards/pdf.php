<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boletim Escolar - <?= esc($report['student']->name); ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 11px;
            line-height: 1.5;
            color: #2c3e50;
            background-color: #ecf0f1;
        }

        .print-container {
            background-color: #fff;
            margin: 20px auto;
            padding: 0;
            max-width: 210mm;
            box-shadow: 0 0 0 1px #bdc3c7;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            border-bottom: 4px solid #003d82;
            background: linear-gradient(135deg, #f8f9fa 0%, #fff 100%);
        }

        .logo-section {
            flex-shrink: 0;
            width: 90px;
            text-align: center;
        }

        .logo-section img {
            max-width: 100%;
            height: auto;
            max-height: 90px;
        }

        .school-title {
            flex: 1;
            text-align: center;
            padding: 0 20px;
            border-left: 2px solid #e0e0e0;
            border-right: 2px solid #e0e0e0;
        }

        .school-title h1 {
            font-size: 20px;
            font-weight: 700;
            color: #003d82;
            margin-bottom: 8px;
            letter-spacing: 0.5px;
        }

        .school-title .subtitle {
            font-size: 12px;
            color: #7f8c8d;
            margin: 4px 0;
            font-weight: 500;
        }

        .document-badge {
            background-color: #003d82;
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            display: inline-block;
            margin-top: 8px;
            letter-spacing: 1px;
        }

        .emission-date {
            flex-shrink: 0;
            text-align: right;
            font-size: 9px;
            color: #7f8c8d;
            line-height: 1.6;
        }

        .emission-date strong {
            display: block;
            font-size: 10px;
            color: #2c3e50;
            margin-top: 4px;
        }

        .content {
            padding: 25px;
        }

        .student-card {
            background: linear-gradient(135deg, #f8f9fa 0%, #fff 100%);
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 25px;
        }

        .card-title {
            font-size: 13px;
            font-weight: 700;
            color: #003d82;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-bottom: 2px solid #003d82;
            padding-bottom: 8px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .info-item {
            display: flex;
            flex-direction: column;
        }

        .info-label {
            font-size: 9px;
            font-weight: 700;
            color: #003d82;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }

        .info-value {
            font-size: 11px;
            color: #2c3e50;
            font-weight: 500;
            word-break: break-word;
        }

        .summary-boxes {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-bottom: 25px;
        }

        .summary-box {
            background: linear-gradient(135deg, #003d82 0%, #005fa3 100%);
            color: white;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .summary-box.secondary {
            background: linear-gradient(135deg, #7f8c8d 0%, #95a5a6 100%);
        }

        .summary-box.warning {
            background: linear-gradient(135deg, #e67e22 0%, #f39c12 100%);
        }

        .summary-box.danger {
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
        }

        .summary-box-label {
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            opacity: 0.95;
            margin-bottom: 6px;
        }

        .summary-box-value {
            font-size: 18px;
            font-weight: 700;
            line-height: 1.2;
        }

        .section-header {
            font-size: 13px;
            font-weight: 700;
            color: white;
            background-color: #003d82;
            padding: 12px 15px;
            margin: 20px 0 12px 0;
            border-radius: 6px 6px 0 0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .table-wrapper {
            margin-bottom: 20px;
            border-radius: 0 0 6px 6px;
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
        }

        table thead {
            background-color: #003d82;
            color: white;
        }

        table th {
            padding: 12px 8px;
            text-align: center;
            font-weight: 700;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-right: 1px solid #005fa3;
        }

        table th:last-child {
            border-right: none;
        }

        table td {
            padding: 11px 8px;
            border-bottom: 1px solid #e0e0e0;
            text-align: center;
            font-size: 10px;
        }

        table td:first-child {
            text-align: left;
            font-weight: 600;
            color: #003d82;
        }

        table tbody tr:nth-child(odd) {
            background-color: #f8f9fa;
        }

        table tbody tr:hover {
            background-color: #ecf0f1;
        }

        table tbody tr:last-child td {
            border-bottom: none;
        }

        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 8px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .badge-approved {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .badge-failed {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .badge-pending {
            background-color: #fff3cd;
            color: #856404;
            border: 1px solid #ffeeba;
        }

        .observations-box {
            background-color: #f8f9fa;
            border-left: 4px solid #003d82;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }

        .observations-title {
            font-size: 11px;
            font-weight: 700;
            color: #003d82;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .observations-text {
            font-size: 10px;
            line-height: 1.6;
            color: #2c3e50;
        }

        .signatures {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin-top: 40px;
            padding-top: 30px;
            border-top: 2px solid #bdc3c7;
        }

        .signature-line {
            text-align: center;
        }

        .signature-space {
            border-top: 1px solid #2c3e50;
            height: 60px;
            margin-bottom: 8px;
        }

        .signature-name {
            font-size: 9px;
            font-weight: 700;
            color: #2c3e50;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .signature-role {
            font-size: 8px;
            color: #7f8c8d;
            margin-top: 2px;
        }

        .footer {
            background-color: #f8f9fa;
            border-top: 2px solid #e0e0e0;
            padding: 15px 25px;
            text-align: center;
            font-size: 8px;
            color: #7f8c8d;
            line-height: 1.6;
        }

        .footer-text {
            margin: 3px 0;
        }

        .download-info {
            background-color: #e3f2fd;
            border: 1px solid #90caf9;
            padding: 12px 15px;
            border-radius: 6px;
            margin-bottom: 15px;
            font-size: 9px;
            color: #0d47a1;
            text-align: center;
        }

        @media print {
            body {
                background: white;
            }
            .print-container {
                max-width: 100%;
                margin: 0;
                box-shadow: none;
            }
            .download-info {
                display: none;
            }
        }
    </style>
</head>
<body>
<div class="print-container">
        <!-- Header -->
        <div class="header">
            <div class="logo-section">
                <?php if (file_exists($logoPath)): ?>
                    <img src="data:image/png;base64,<?= base64_encode(file_get_contents($logoPath)); ?>" alt="Logo da Escola">
                <?php endif; ?>
            </div>
            <div class="school-title">
                <h1><?= esc($schoolInfo['name'] ?? 'ESCOLA SISTEMA'); ?></h1>
                <div class="subtitle"><strong>CNPJ:</strong> <?= esc($schoolInfo['cnpj'] ?? '00.000.000/0000-00'); ?></div>
                <div class="subtitle"><strong>Telefone:</strong> <?= esc($schoolInfo['phone'] ?? '(XX) XXXX-XXXX'); ?></div>
                <div class="subtitle"><?= esc($schoolInfo['address'] ?? 'Endereço não informado'); ?></div>
                <div class="document-badge">📄 Boletim Escolar</div>
            </div>
            <div class="emission-date">
                <strong>ID:</strong> BOL-<?= str_pad($report['student']->id, 6, '0', STR_PAD_LEFT); ?><br>
                <strong>Emitido em:</strong><br><?= date('d/m/Y'); ?><br><?= date('H:i'); ?>
            </div>
        </div>

        <div class="content">
            <!-- Download Notice -->
            <div class="download-info">
                ℹ️ Para baixar este documento, use Ctrl+S (Windows) ou Cmd+S (Mac) ou clique em "Imprimir" e salve como PDF.
            </div>

            <!-- Student Information Card -->
            <div class="student-card">
                <div class="card-title">📋 Identificação do Aluno</div>
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Nome Completo</div>
                        <div class="info-value"><?= esc($report['student']->name ?? 'N/A'); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Matrícula</div>
                        <div class="info-value"><?= esc($report['student']->registration ?? 'N/A'); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Turma</div>
                        <div class="info-value"><?= esc($report['class']->name ?? 'N/A'); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Ano Letivo</div>
                        <div class="info-value"><?= esc($report['class']->school_year ?? 'N/A'); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Turno</div>
                        <div class="info-value"><?= esc($report['class']->shift ?? 'N/A'); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Período Avaliativo</div>
                        <div class="info-value">Ano Letivo Completo</div>
                    </div>
                </div>
            </div>

            <!-- Summary Statistics -->
            <div class="summary-boxes">
                <div class="summary-box">
                    <div class="summary-box-label">Média Geral</div>
                    <div class="summary-box-value"><?= esc(number_format((float) $report['overall_average'], 1, ',', '.')); ?></div>
                </div>
                <div class="summary-box secondary">
                    <div class="summary-box-label">Frequência</div>
                    <div class="summary-box-value"><?= esc(number_format((float) $report['attendance_percent'], 1, ',', '.')); ?>%</div>
                </div>
                <div class="summary-box warning">
                    <div class="summary-box-label">Disciplinas</div>
                    <div class="summary-box-value"><?= count($report['items'] ?? []); ?></div>
                </div>
                <div class="summary-box <?= ($report['status'] === 'Aprovado') ? '' : 'danger'; ?>">
                    <div class="summary-box-label">Situação</div>
                    <div class="summary-box-value"><?= esc($report['status'] ?? 'Pendente'); ?></div>
                </div>
            </div>

            <!-- Grades Table -->
            <div class="section-header">📊 Desempenho Escolar - Notas por Disciplina</div>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Disciplina</th>
                            <th>1º Bim</th>
                            <th>2º Bim</th>
                            <th>3º Bim</th>
                            <th>4º Bim</th>
                            <th>Média</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($report['items'] as $item): ?>
                            <?php
                            $disciplineAverage = (float) $item['average'];
                            $disciplineStatus = ($disciplineAverage >= 7.0 && ((float) ($item['attendance_percent'] ?? 0) >= 75.0)) ? 'Aprovado' : 'Reprovado';
                            $statusClass = $disciplineStatus === 'Aprovado' ? 'badge-approved' : 'badge-failed';
                            $score1 = $item['scores']['1o Bimestre'] ?? '-';
                            $score2 = $item['scores']['2o Bimestre'] ?? '-';
                            $score3 = $item['scores']['3o Bimestre'] ?? '-';
                            $score4 = $item['scores']['4o Bimestre'] ?? '-';
                            ?>
                            <tr>
                                <td><?= esc($item['discipline']->name ?? 'N/A'); ?></td>
                                <td><?= esc($score1); ?></td>
                                <td><?= esc($score2); ?></td>
                                <td><?= esc($score3); ?></td>
                                <td><?= esc($score4); ?></td>
                                <td><strong><?= esc(number_format($disciplineAverage, 2, ',', '.')); ?></strong></td>
                                <td><span class="badge <?= $statusClass; ?>"><?= $disciplineStatus; ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Attendance Section -->
            <div class="section-header">📅 Frequência Escolar</div>
            <div class="student-card">
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Frequência Geral</div>
                        <div class="info-value">
                            <strong><?= esc(number_format((float) $report['attendance_percent'], 1, ',', '.')); ?>%</strong>
                            <?php
                            $attendanceStatus = ((float) $report['attendance_percent'] >= 75.0) ? 'badge-approved' : 'badge-failed';
                            $attendanceText = ((float) $report['attendance_percent'] >= 75.0) ? 'Dentro da Meta' : 'Abaixo da Meta';
                            ?>
                            <span class="badge <?= $attendanceStatus; ?>" style="margin-left: 8px;"><?= $attendanceText; ?></span>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Meta Mínima de Frequência</div>
                        <div class="info-value"><strong>75%</strong> (obrigatório por lei)</div>
                    </div>
                </div>
            </div>

            <!-- Observations -->
            <div class="observations-box">
                <div class="observations-title">📝 Observações e Recomendações</div>
                <div class="observations-text">
                    <?php
                    $avgStatus = ((float) $report['overall_average'] >= 7.0) ? 'excelente desempenho' : (((float) $report['overall_average'] >= 5.0) ? 'desempenho regular' : 'desempenho abaixo do esperado');
                    $freqStatus = ((float) $report['attendance_percent'] >= 90.0) ? 'presença muito boa' : (((float) $report['attendance_percent'] >= 75.0) ? 'presença adequada' : 'frequência crítica');
                    $status = ((float) $report['overall_average'] >= 7.0 && ((float) $report['attendance_percent'] >= 75.0)) ? 'aluno encontra-se em situação regular' : 'aluno necessita de atenção';
                    ?>
                    <p style="margin-bottom: 8px;">
                        <strong>Desempenho:</strong> O aluno apresenta <?= $avgStatus; ?> com média geral de <?= esc(number_format((float) $report['overall_average'], 2, ',', '.')); ?>.
                    </p>
                    <p style="margin-bottom: 8px;">
                        <strong>Frequência:</strong> Registra <?= $freqStatus; ?> com <?= esc(number_format((float) $report['attendance_percent'], 1, ',', '.')); ?>% de presença, <?= ((float) $report['attendance_percent'] >= 75.0) ? 'cumprindo a meta legal' : 'não cumprindo a meta legal mínima de 75%' ?>.
                    </p>
                    <p>
                        <strong>Conclusão:</strong> O <?= $status; ?> no período letivo. Recomendamos manter contato com a escola para acompanhamento contínuo do desempenho.
                    </p>
                </div>
            </div>

            <!-- Signatures -->
            <div class="signatures">
                <div class="signature-line">
                    <div class="signature-space"></div>
                    <div class="signature-name">Responsável Escolar</div>
                    <div class="signature-role">Direção ou Coordenação</div>
                </div>
                <div class="signature-line">
                    <div class="signature-space"></div>
                    <div class="signature-name">Responsável do Aluno</div>
                    <div class="signature-role">Pai, Mãe ou Responsável</div>
                </div>
            </div>

            <!-- Footer -->
            <div class="footer">
                <div class="footer-text"><strong><?= esc($schoolInfo['name']); ?></strong></div>
                <div class="footer-text">CNPJ: <?= esc($schoolInfo['cnpj']); ?> | Telefone: <?= esc($schoolInfo['phone']); ?></div>
                <div class="footer-text" style="margin-top: 8px; border-top: 1px solid #ccc; padding-top: 8px;">
                    Este documento foi gerado automaticamente em <?= date('d/m/Y \à\s H:i:s'); ?> pelo Sistema Escolar.
                </div>
                <div class="footer-text" style="font-size: 7px; margin-top: 5px;">
                    ✓ Este boletim é documento oficial da instituição de ensino e possui validade comprobatória.
                </div>
            </div>
        </div>
    </div>
</body>
</html>
</body>
</html>
