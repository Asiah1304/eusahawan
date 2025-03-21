<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LAPORAN PENUH AKTIVITI/PROGRAM</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }
    </style>
</head>

<body>

    <div style="text-align: center;">
        <h2>PERBADANAN KEMAJUAN IKTISAD NEGERI KELANTAN</h2>
        <h3>LAPORAN PENUH AKTIVITI/PROGRAM</h3>
    </div>

    <table>
        <tr>
            <th>NAMA PROGRAM</th>
            <td>{{ strtoupper($event->name) }}</td>
        </tr>
        <tr>
            <th>KATEGORI PROGRAM</th>
            <td>{{ strtoupper($event->category) }}</td>
        </tr>
        <tr>
            <th>TARIKH</th>
            <td>{{ date('d/m/Y', strtotime($event->date_start)) }} hingga {{ date('d/m/Y', strtotime($event->date_end)) }}</td>
        </tr>
        <tr>
            <th>TEMPAT</th>
            <td>{{ strtoupper($event->location) }}</td>
        </tr>
        <tr>
            <th>JUMLAH PENYERTAAN</th>
            <td>{{ count($participants) }} PESERTA</td>
        </tr>
    </table>

    <br>

    <h4>Senarai Kehadiran Peserta</h4>
    <table>
        <thead>
            <tr>
                <th>BIL</th>
                <th>NAMA PESERTA</th>
                <th>NO K/P</th>
                <th>KATEGORI PESERTA</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($participants as $index => $participant)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ strtoupper($participant->participant->details->fullName) }}</td>
                <td>{{ $participant->participant->nric }}</td>
                <td>
                    @switch($participant->participant->role->name)
                    @case('student')
                    PELAJAR
                    @break
                    @case('teacher')
                    GURU
                    @break
                    @case('entrepreneur')
                    USAHAWAN
                    @break
                    @case('secretariat')
                    SEKRETARIAT
                    @break
                    @default
                    {{ strtoupper($participant->participant->role->name) }}
                    @endswitch
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>

</html>