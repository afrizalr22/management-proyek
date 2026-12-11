<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $report->report_number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; line-height: 1.6; }
        h1 { font-size: 16px; margin-bottom: 0; text-align: center; }
        h2 { font-size: 12px; margin-top: 24px; }
        .number { margin-top: 0; text-align: center; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 6px; text-align: left; vertical-align: top; }
        th { width: 30%; }
        .signature { margin-top: 32px; page-break-inside: avoid; }
        .signature td { width: 50%; text-align: center; }
        .signature-space { height: 64px; }
    </style>
</head>
<body>
    <h1>BERITA ACARA PENYELESAIAN PEKERJAAN</h1>
    <p class="number">{{ $report->report_number }}</p>

    <table>
        <tr><th>Tanggal BAPP</th><td>{{ $report->report_date->format('d/m/Y') }}</td></tr>
        <tr><th>Client</th><td>{{ $data['client_name'] }}</td></tr>
        <tr><th>Kode Project</th><td>{{ $data['project_code'] }}</td></tr>
        <tr><th>Project</th><td>{{ $data['project_name'] }}</td></tr>
        <tr><th>Lokasi pekerjaan</th><td>{{ $data['project_location'] ?? '—' }}</td></tr>
        <tr><th>Nomor Quotation</th><td>{{ $data['quotation_number'] }}</td></tr>
        <tr>
            <th>Nilai kontrak</th>
            <td>Rp {{ number_format((float) $data['contract_value'], 2, ',', '.') }}</td>
        </tr>
    </table>

    <h2>Pekerjaan yang telah diselesaikan</h2>
    <ol>
        @foreach ($data['completed_tasks'] as $task)
            <li>{{ $task }}</li>
        @endforeach
    </ol>

    <p>Berita acara ini dibuat sebagai bukti penyelesaian pekerjaan setelah ditandatangani oleh kedua pihak.</p>

    <table class="signature">
        <tr>
            <td>Pelaksana Pekerjaan</td>
            <td>Client</td>
        </tr>
        <tr class="signature-space">
            <td>&nbsp;</td>
            <td>&nbsp;</td>
        </tr>
        <tr>
            <td>(________________________)</td>
            <td>(________________________)</td>
        </tr>
    </table>
</body>
</html>