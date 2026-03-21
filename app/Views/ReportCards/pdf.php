<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boletim Escolar - <?= esc($report['student']->name); ?></title>
    <style>
        @page {
            size: A4;
            margin: 1cm;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 10pt;
            line-height: 1.4;
            color: #222222;
            background-color: #f4f6f9;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .print-container {
            background-color: #fff;
            margin: 20px auto;
            max-width: 210mm;
            min-height: 297mm;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            padding: 15mm;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 3px solid #1D3557;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }

        .logo-section {
            flex-shrink: 0;
            width: 80px;
            text-align: center;
        }

        .logo-section img {
            max-width: 100%;
            height: auto;
            max-height: 80px;
        }

        .school-title {
            flex: 1;
            text-align: left;
            padding-left: 20px;
        }

        .school-title h1 {
            font-size: 18pt;
            font-weight: 700;
            color: #1D3557;
            margin-bottom: 4px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .school-title .subtitle {
            font-size: 9pt;
            color: #555555;
            margin: 2px 0;
        }

        .document-badge {
            background-color: #1D3557;
            color: white;
            padding: 4px 12px;
            border-radius: 4px;
            font-size: 9pt;
            font-weight: bold;
            display: inline-block;
            margin-top: 8px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .emission-date {
            flex-shrink: 0;
            text-align: right;
            font-size: 8pt;
            color: #666666;
            line-height: 1.4;
        }

        .emission-date strong {
            display: block;
            font-size: 9pt;
            color: #222222;
            margin-top: 4px;
        }

        .content {
            padding: 0;
        }

        .student-card {
            border: 1px solid #d1d5db;
            border-radius: 4px;
            padding: 15px;
            margin-bottom: 25px;
            background-color: #f8fafc;
        }

        .card-title {
            font-size: 11pt;
            font-weight: 700;
            color: #1D3557;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1px solid #d1d5db;
            padding-bottom: 5px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px 20px;
        }

        .info-item {
            display: flex;
            flex-direction: column;
        }

        .info-label {
            font-size: 8pt;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 2px;
        }

        .info-value {
            font-size: 10pt;
            color: #0f172a;
            font-weight: 600;
            word-break: break-word;
        }

        .summary-boxes {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-bottom: 25px;
        }

        .summary-box {
            border: 1px solid #d1d5db;
            background-color: #ffffff;
            padding: 12px;
            border-radius: 4px;
            text-align: center;
        }

        .summary-box.secondary {
            background-color: #f8fafc;
        }

        .summary-box.warning {
            background-color: #fffbeb;
            border-color: #fde68a;
        }
        .summary-box.warning .summary-box-value { color: #b45309; }

        .summary-box.danger {
            background-color: #fef2f2;
            border-color: #fecaca;
        }
        .summary-box.danger .summary-box-value { color: #b91c1c; }

        .summary-box-label {
            font-size: 8pt;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }

        .summary-box-value {
            font-size: 14pt;
            font-weight: 700;
            color: #1D3557;
        }

        .section-header {
            font-size: 11pt;
            font-weight: 700;
            color: #1D3557;
            border-bottom: 2px solid #1D3557;
            padding-bottom: 6px;
            margin: 20px 0 15px 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .table-wrapper {
            margin-bottom: 25px;
            border: 1px solid #d1d5db;
            border-radius: 4px;
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
        }

        table thead th {
            background-color: #f1f5f9;
            padding: 10px 8px;
            text-align: center;
            font-weight: 700;
            font-size: 8pt;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #cbd5e1;
            border-right: 1px solid #e2e8f0;
        }

        table thead th:last-child {
            border-right: none;
        }

        table tbody td {
            padding: 10px 8px;
            border-bottom: 1px solid #e2e8f0;
            border-right: 1px solid #e2e8f0;
            text-align: center;
            font-size: 9pt;
            color: #334155;
        }

        table tbody td:last-child {
            border-right: none;
        }

        table tbody td:first-child {
            text-align: left;
            font-weight: 600;
            color: #0f172a;
        }

        table tbody tr:last-child td {
            border-bottom: none;
        }

        table tbody tr:nth-child(even) {
            background-color: #f8fafc;
        }

        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 8pt;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .badge-approved {
            color: #166534;
            background-color: #dcfce7;
            border: 1px solid #bbf7d0;
        }

        .badge-failed {
            color: #991b1b;
            background-color: #fee2e2;
            border: 1px solid #fecaca;
        }

        .badge-pending {
            color: #854d0e;
            background-color: #fef9c3;
            border: 1px solid #fef08a;
        }

        .observations-box {
            border: 1px solid #d1d5db;
            border-left: 4px solid #1D3557;
            background-color: #f8fafc;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }

        .observations-title {
            font-size: 10pt;
            font-weight: 700;
            color: #1D3557;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .observations-text {
            font-size: 9pt;
            line-height: 1.6;
            color: #334155;
        }

        .signatures {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin-top: 50px;
            padding-top: 20px;
        }

        .signature-line {
            text-align: center;
        }

        .signature-space {
            border-top: 1px solid #475569;
            height: 40px;
            margin-bottom: 8px;
            width: 80%;
            margin-left: auto;
            margin-right: auto;
        }

        .signature-name {
            font-size: 9pt;
            font-weight: 700;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .signature-role {
            font-size: 8pt;
            color: #64748b;
            margin-top: 2px;
        }

        .footer {
            border-top: 1px solid #cbd5e1;
            padding-top: 15px;
            margin-top: 30px;
            text-align: center;
            font-size: 8pt;
            color: #64748b;
            line-height: 1.5;
        }

        .footer-text {
            margin: 3px 0;
        }

        .download-info {
            display: none !important;
        }

        @media print {
            body {
                background-color: #ffffff;
            }
            .print-container {
                margin: 0;
                padding: 0;
                box-shadow: none;
                max-width: 100%;
                border: none;
            }
            .download-info {
                display: none;
            }
            @page {
                margin: 1.5cm;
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
