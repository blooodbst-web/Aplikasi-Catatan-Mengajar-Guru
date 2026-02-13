{{-- resources/views/laporan/bulanan.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Kegiatan Mengajar - {{ $periode }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.6;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h2 {
            margin: 5px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table, th, td {
            border: 1px solid #000;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f0f0f0;
        }
        .info-table th {
            width: 30%;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h2>LAPORAN KEGIATAN MENGAJAR BULANAN</h2>
        <h3>Periode: {{ $periode }}</h3>
    </div>

    <!-- Informasi Guru -->
    <table class="info-table">
        <tr>
            <th>Nama Guru</th>
            <td>{{ $guru->nama }}</td>
        </tr>
        <tr>
            <th>NIP</th>
            <td>{{ $guru->nip }}</td>
        </tr>
        <tr>
            <th>Periode</th>
            <td>{{ $periode }}</td>
        </tr>
    </table>

    <!-- Statistik -->
    <table>
        <tr>
            <th>Total Kegiatan Mengajar</th>
            <td>{{ $total_kegiatan }} kali</td>
        </tr>
        <tr>
            <th>Total Jam Mengajar</th>
            <td>{{ $total_jam }} jam</td>
        </tr>
        <tr>
            <th>Jumlah Mata Pelajaran</th>
            <td>{{ $per_mapel->count() }}</td>
        </tr>
    </table>

    <!-- Rincian Per Mata Pelajaran -->
    <h4>Rincian Per Mata Pelajaran</h4>
    <table>
        <thead>
            <tr>
                <th style="width: 10%;">No</th>
                <th style="width: 60%;">Mata Pelajaran</th>
                <th style="width: 30%;">Jumlah Pertemuan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($per_mapel as $mapel => $data)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $mapel }}</td>
                    <td class="text-center">{{ $data['jumlah'] }} kali</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Detail Kegiatan -->
    <h4>Detail Kegiatan Mengajar</h4>
    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 12%;">Tanggal</th>
                <th style="width: 15%;">Kelas</th>
                <th style="width: 20%;">Mata Pelajaran</th>
                <th style="width: 33%;">Materi</th>
                <th style="width: 15%;">Jam</th>
            </tr>
        </thead>
        <tbody>
            @forelse($kegiatan as $k)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $k->tanggal->format('d/m/Y') }}</td>
                    <td>{{ $k->kelas->nama_kelas }}</td>
                    <td>{{ $k->jadwalMengajar->mata_pelajaran }}</td>
                    <td>{{ $k->materi }}</td>
                    <td class="text-center">{{ date('H:i', strtotime($k->jam_mulai)) }} - {{ date('H:i', strtotime($k->jam_selesai)) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Tidak ada kegiatan mengajar pada periode ini</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Footer -->
    <div style="margin-top: 40px;">
        <table style="border: none; width: 100%;">
            <tr>
                <td style="width: 50%; border: none;"></td>
                <td style="width: 50%; text-align: center; border: none;">
                    <p>Mengetahui,<br>Kepala Sekolah</p>
                    <br><br><br>
                    <p>_______________________</p>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>