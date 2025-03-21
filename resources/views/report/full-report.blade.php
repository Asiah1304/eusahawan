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
            table-layout: fixed;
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

        .page-break {
            page-break-before: always;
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

    <div style="text-align: right; font-size: 11px; margin-top: 20px;">
        Tarikh Cetak: {{ \Carbon\Carbon::now()->format('d/m/Y') }} |
        Masa Cetak: {{ \Carbon\Carbon::now()->format('h:i A') }}
    </div>

    <br><br><br><br><br> <!-- Jarak untuk elakkan bertindih dengan logo -->

    <table>
        <tr>
            <th>NAMA PROGRAM</th>
            <td>{{ strtoupper($event->name) }}</td>
        </tr>
        <tr>
            <th>KATEGORI PROGRAM</th>
            <td>{{ strtoupper(optional($event->category)->name ?? 'TIADA KATEGORI') }}</td>
        </tr>
        <tr>
            <th>TARIKH</th>
            <td>
                {{ $formattedDate }}
            </td>
        </tr>
        <tr>
            <th>TEMPAT</th>
            <td>{{ strtoupper($event->location) }}</td>
        </tr>
        <tr>
            <th>JUMLAH PENYERTAAN</th>
            <td>{{ count($attendance) }} PESERTA</td>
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
            @php
            $roleTranslations = [
            'STUDENT' => 'PELAJAR',
            'TEACHER' => 'GURU',
            'ENTREPRENEUR' => 'USAHAWAN',
            'SECRETARIAT' => 'SEKRETARIAT',
            'ADMIN' => 'PENTADBIR',
            ];
            @endphp
            <td>{{ strtoupper($roleTranslations[$penazir['role']] ?? $penazir['role']) }}</td>
        </tr>
        @endforeach
        @else
        <tr>
            <td colspan="4" style="text-align: center;">TIADA MAKLUMAT PENAZIR</td>
        </tr>
        @endif
    </table>

    <div class="page-break"></div>

    <!-- Laporan Senarai Peserta -->
    <h3 class="title">SENARAI KEHADIRAN PESERTA</h3>
    <table>
        <tr>
            <th style="width: 5%;">BIL</th>
            <th style="width: 17%;">NAMA PESERTA</th>
            <th style="width: 10%;">NO K/P</th>
            <th style="width: 10%;">KATEGORI</th>
            <th style="width: 10%;">SEKOLAH</th>
            <th style="width: 10%;">SYARIKAT</th>
            <th style="width: 10%;">EMEL</th>
            <th style="width: 8%;">NO TELEFON</th>
            <th style="width: 6%;">JUMLAH HADIR</th>
            <th style="width: 6%;">JUMLAH TIDAK HADIR</th>
            <th style="width: 8%;">PENGLIBATAN SESI</th>
        </tr>
        @if(!empty($attendance) && count($attendance) > 0)
        @foreach ($attendance as $index => $participant)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $participant['name'] }}</td>
            <td>{{ $participant['nric'] }}</td>
            @php
            $roleTranslations = [
            'STUDENT' => 'PELAJAR',
            'TEACHER' => 'GURU',
            'ENTREPRENEUR' => 'USAHAWAN',
            'SECRETARIAT' => 'SEKRETARIAT',
            ];
            @endphp

            <td>{{ strtoupper($roleTranslations[$participant['role']] ?? $participant['role']) }}</td>
            <td>{{ $participant['institution'] }}</td>
            <td>{{ $participant['company'] }}</td>
            <td style="max-width: 10%; word-wrap: break-word; word-break: break-word; overflow-wrap: break-word; white-space: normal;">{{ $participant['email'] }}</td>
            <td>{{ $participant['phoneNumber'] }}</td>
            <td>{{ $participant['present'] }}</td>
            <td>{{ $participant['absent'] }}</td>
            <td>{{ $participant['sessionParticipated'] }}</td>
        </tr>
        @endforeach
        @else
        <tr>
            <td colspan="11" style="text-align: center;">TIADA MAKLUMAT KEHADIRAN</td>
        </tr>
        @endif
    </table>
</body>

</html>