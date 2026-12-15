<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Absensi Sesi #{{ $session->id }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #333; }
        h1 { font-size: 18px; margin: 0 0 4px; }
        .sub { color: #666; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #ccc; padding: 6px 8px; text-align: left; }
        th { background: #f4f4f4; }
        .header-box { border: 1px solid #ddd; padding: 12px; margin-bottom: 12px; }
        .header-box p { margin: 3px 0; }
    </style>
</head>
<body>
    <h1>{{ config('app.name') }} - Laporan Absensi</h1>
    <p class="sub">Dicetak: {{ now()->format('d-m-Y H:i') }}</p>

    <div class="header-box">
        <p><strong>Kelas:</strong> {{ $session->kelas->nama }}</p>
        <p><strong>Mata Pelajaran:</strong> {{ $session->mataPelajaran->nama ?? '-' }}</p>
        <p><strong>Guru:</strong> {{ $session->teacher->name }}</p>
        <p><strong>Sesi dibuat:</strong> {{ $session->created_at->format('d-m-Y H:i') }}</p>
        <p><strong>Total hadir:</strong> {{ $session->attendanceRecords->count() }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NIS</th>
                <th>Nama Siswa</th>
                <th>Status</th>
                <th>Waktu Absen</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($session->attendanceRecords as $index => $record)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $record->siswa?->nis }}</td>
                    <td>{{ $record->siswa?->nama }}</td>
                    <td>{{ strtoupper($record->status) }}</td>
                    <td>{{ $record->scanned_at?->format('d-m-Y H:i:s') }}</td>
                </tr>
            @endforeach
            @if ($session->attendanceRecords->isEmpty())
                <tr><td colspan="5" style="text-align:center">Belum ada data absensi.</td></tr>
            @endif
        </tbody>
    </table>
</body>
</html>
