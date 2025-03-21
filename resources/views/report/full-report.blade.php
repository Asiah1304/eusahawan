<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LAPORAN PENUH AKTIVITI/PROGRAM</title>
    <style>
        .logo {
            position: absolute;
            top: 10px;
            left: 10px;
            width: 80px;
            /* Ubah suai saiz ikut keperluan */
        }

        .header-title {
            text-align: center;
            font-size: 14px;
            font-weight: bold;
        }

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

    <!-- LOGO DI KIRI ATAS -->
    <img src="{{ public_path('logo-pkink.png') }}" class="logo">

    <!-- TAJUK LAPORAN -->
    <div class="header-title">
        PERBADANAN KEMAJUAN IKTISAD NEGERI KELANTAN <br>
        LAPORAN PENUH AKTIVITI/PROGRAM
    </div>

    <br><br><br><br><br><br><br> <!-- Jarak untuk elakkan bertindih dengan logo -->

    <table>
        <tr>
            <th>NAMA PROGRAM</th>
            <td>{{ strtoupper($event->name) }}</td>
        </tr>
        <tr>
            <th>KATEGORI PROGRAM</th>
            <td>{{ strtoupper($event->category->name) }}</td>
        </tr>
        <tr>
            <th>TARIKH</th>
            <td>
                {{ date('d/m/Y', strtotime($event->date_start)) }}
                @if ($event->date_start != $event->date_end)
                HINGGA {{ date('d/m/Y', strtotime($event->date_end)) }}
                @endif
            </td>
        </tr>
        <tr>
            <th>TEMPAT</th>
            <td>{{ strtoupper($event->location) }}</td>
        </tr>
        <tr>
            <th>JUMLAH PENYERTAAN</th>
            <td>{{ count($participants) }} PESERTA</td>
        </tr>
        <tr>
            <th>BIL. KEHADIRAN</th>
            <td>{{ $attendeesCount }} PESERTA</td>
        </tr>
        <tr>
            <th>YURAN PENDAFTARAN</th>
            <td>{{ $eventFee }}</td>
        </tr>
    </table>

    <br>

    <br>
    <strong>BAJET:</strong>
    <table>
        <tr>
            <th>JENIS PERBELANJAAN</th>
            <th>PERUNTUKAN (RM)</th>
            <th>JUMLAH DIGUNAKAN (RM)</th>
            <th>JUMLAH MELEBIHI BAJET (RM)</th>
        </tr>

        @if(!empty($budget) && !empty($budget->expenses_id))
        @foreach($budget->expenses_id as $index => $expenseId)
        <tr>
            <td>{{ strtoupper($expenses[$index]['name'] ?? 'Unknown') }}</td>
            <td style="text-align: right;">{{ number_format($expenses[$index]['allocation'] ?? 0, 2) }}</td>
            <td style="text-align: right;">{{ number_format($budget['expenses_used'][$index] ?? 0, 2) }}</td>
            <td style="text-align: right;">{{ number_format($budget['overBudget'][$index] ?? 0, 2) }}</td>
        </tr>
        @endforeach

        <tr>
            <th>JUMLAH</th>
            <th style="text-align: right;">{{ number_format(collect($expenses)->sum('allocation'), 2) }}</th>
            <th style="text-align: right;">{{ number_format(collect($budget['expenses_used'])->sum(), 2) }}</th>
            <th style="text-align: right;">{{ number_format(collect($budget['overBudget'])->sum(), 2) }}</th>
        </tr>
        @else
        <tr>
            <td colspan="4" style="text-align: center;">TIADA REKOD BAJET</td>
        </tr>
        @endif
    </table>

    <br>
    <strong>MAKLUMAT NAZIR:</strong>
    <table>
        <tr>
            <th>BIL</th>
            <th>NAMA PENAZIR</th>
            <th>NO. K/P</th>
            <th>KATEGORI</th>
        </tr>
        @if(!empty($penazirs) && count($penazirs) > 0)
        @foreach($penazirs as $index => $penazir)
        <tr>
            <td style="text-align: center;">{{ $index + 1 }}</td>
            <td>{{ $penazir['name'] }}</td>
            <td style="text-align: center;">{{ $penazir['nric'] }}</td>
            <td>{{ $penazir['role'] }}</td>
        </tr>
        @endforeach
        @else
        <tr>
            <td colspan="4" style="text-align: center;">TIADA MAKLUMAT PENAZIR</td>
        </tr>
        @endif
    </table>

    <br>
    <strong>SENARAI KEHADIRAN PESERTA:</strong>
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