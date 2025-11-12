<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Hafalan Santri</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 0;
        }

        h2 {
            text-align: center;
            margin: 5px 0;
        }

        p {
            margin: 3px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 6px;
            text-align: center;
            vertical-align: middle;
        }

        th {
            background-color: #f2f2f2;
        }

        img {
            width: 100%;
            max-width: 100%;
            height: 150px;
            object-fit: contain;
            margin-bottom: 10px;
        }
    </style>
</head>

<body>
    <!-- Kop Surat -->
    <img src="{{ asset('assets/images/kop-surat.png') }}" alt="Kop Surat">

    <h2>Laporan Hafalan Santri</h2>
    <p><strong>Kegiatan:</strong> {{ $dataKegiatan->kegiatan }}</p>
    <p><strong>Periode:</strong> {{ \Carbon\Carbon::parse($tanggal_mulai)->format('d M Y') }} s/d
        {{ \Carbon\Carbon::parse($tanggal_selesai)->format('d M Y') }}</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Santri</th>
                <th>Jenis Hafalan</th>
                <th>Kitab / Surah</th>
                <th>Bab / Juz</th>
                <th>Progres</th>
                <th>Keterangan</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($hafalan as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->santri->nama_lengkap ?? '-' }}</td>
                    <td>{{ ucfirst($item->jenis_hafalan) }}</td>
                    <td>{{ $item->nama_kitab_surah }}</td>
                    <td>{{ $item->bab_juz }}</td>
                    <td>{{ $item->progres_belajar }}</td>
                    <td>{{ $item->keterangan ?? '-' }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal_menghafal)->format('d M Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">Tidak ada data hafalan dalam rentang tanggal ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>

</html>
