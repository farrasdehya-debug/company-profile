<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Guru - SDIT Nurhanifa</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1e293b; }
        h1 { font-size: 18px; margin-bottom: 4px; }
        p.subtitle { font-size: 12px; color: #64748b; margin-top: 0; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #cbd5e1; padding: 8px; text-align: left; }
        th { background-color: #f1f5f9; }
    </style>
</head>
<body>
    <h1>Laporan Data Guru</h1>
    <p class="subtitle">SDIT Nurhanifa &mdash; Dicetak pada {{ now()->format('d/m/Y H:i') }}</p>
    <table>
        <thead>
            <tr>
                <th style="width: 40px;">No</th>
                <th>Nama</th>
                <th>Jabatan</th>
                <th>Bio</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($teachers as $index => $teacher)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $teacher->name }}</td>
                    <td>{{ $teacher->position }}</td>
                    <td>{{ $teacher->bio ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align: center;">Tidak ada data guru.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
