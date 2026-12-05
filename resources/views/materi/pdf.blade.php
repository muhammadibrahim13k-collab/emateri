<!DOCTYPE html>
<html>
<head>
    <title>Laporan Materi Pembelajaran</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background-color: #4318ff; color: #fff; }
    </style>
</head>
<body>
    <div class="header">
        <h2 style="margin:0;">LAPORAN REKAPITULASI MATERI PEMBELAJARAN</h2>
        <p style="margin:4px 0 0;">Sistem Informasi Pengelolaan Materi (E-Materi)</p>
    </div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Judul Materi</th>
                <th>Mata Pelajaran</th>
                <th>Kelas</th>
                <th>Kategori</th>
                <th>Pengunggah</th>
                <th>Tanggal Upload</th>
            </tr>
        </thead>
        <tbody>
            @foreach($materis as $index => $m)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $m->judul }}</td>
                <td>{{ $m->mataPelajaran->nama_mapel }}</td>
                <td>{{ $m->mataPelajaran->kelas }}</td>
                <td>{{ $m->kategori->nama_kategori }}</td>
                <td>{{ $m->user->name }}</td>
                <td>{{ $m->created_at->format('d/m/Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>