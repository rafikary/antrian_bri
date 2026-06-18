<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Antrian</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; margin: 20px; }
        h2 { text-align: center; text-transform: uppercase; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid black; padding: 8px; text-align: center; }
        th { background-color: #f2f2f2; font-weight: bold; }
        .footer { margin-top: 20px; text-align: right; font-size: 12px; }
    </style>
</head>
<body>

    <h2>Laporan Antrian</h2>
    <p style="text-align: center;">Periode: {{ $startDate ?? '-' }} s/d {{ $endDate ?? '-' }}</p>

    <table>
        <thead>
            <tr>
                <th>No Antrian</th>
                <th>Tujuan</th>
                <th>Status</th>
                <th>Jenis Antrian</th>
                <th>Waktu</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($laporan as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->tujuan }}</td>
                    <td>{{ $item->status }}</td>
                    <td>{{ $item->jenis_antrian }}</td>
                    <td>{{ $item->created_at ? $item->created_at->format('Y-m-d H:i:s') : '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center; font-weight: bold;">Tidak ada data antrian</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ now()->format('Y-m-d H:i:s') }}
    </div>

</body>
</html>
