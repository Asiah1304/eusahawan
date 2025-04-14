<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Naziran</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
        }

        .header {
            text-align: center;
            font-weight: bold;
            font-size: 16px;
            margin-bottom: 10px;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        .table th,
        .table td {
            border: 1px solid black;
            padding: 6px;
            text-align: left;
        }

        .table th {
            background-color: #cccccc;
            text-align: center;
        }

        .section-title {
            font-weight: bold;
            margin-top: 15px;
            border-bottom: 2px solid black;
            padding-bottom: 5px;
        }

        .info {
            margin-bottom: 10px;
        }

        .info label {
            font-weight: bold;
        }

        .center {
            text-align: center;
        }

        .right {
            text-align: right;
        }

        .logo {
            width: 60px;
            position: absolute;
            top: 10px;
            left: 10px;
        }
    </style>
</head>

<body>

    <img src="{{ public_path('logo-pkink.png') }}" class="logo">

    <div class="header">
        PERBADANAN KEMAJUAN IKTISAD NEGERI KELANTAN <br>
        LAPORAN NAZIRAN
    </div>

    <div style="text-align: right; font-size: 10px; margin-top: 20px;">
        Tarikh Cetak: {{ now()->format('d/m/Y') }} <br>
        Masa Cetak: {{ now()->format('H:i A') }}
    </div>

    <br><br>

    <table class="table">
        <tr>
            <th>NAMA PESERTA</th>
            <td>{{ strtoupper($participant->details->fullName) }}</td>
        </tr>
        <tr>
            <th>NAMA PROGRAM</th>
            <td>{{ strtoupper($event->name) }}</td>
        </tr>
        <tr>
            <th>KATEGORI PROGRAM</th>
            <td>{{ strtoupper($event->category->name ?? 'TIADA KATEGORI') }}</td>
        </tr>
        <tr>
            <th>TARIKH PROGRAM</th>
            <td>{{ \Carbon\Carbon::parse($event->date_start)->format('d/m/Y') }}
                @if($event->date_start != $event->date_end)
                hingga {{ \Carbon\Carbon::parse($event->date_end)->format('d/m/Y') }}
                @endif
            </td>
        </tr>
        <tr>
            <th>TEMPAT PROGRAM</th>
            <td>{{ strtoupper($event->location) }}</td>
        </tr>
    </table>

    <div class="section-title">MAKLUMAT PENGANUGERAH DI DALAM PROGRAM:</div>
    <table class="table">
        <tr>
            <th>SENARAI PENAZIRAN</th>
            <th>KETERANGAN</th>
        </tr>
        @foreach($event->audit_item as $item)
        <tr>
            <td>{{ strtoupper($item->name) }}</td>
            <td></td>
        </tr>
        @endforeach
    </table>

    <div class="section-title">MAKLUMAT NAZIR:</div>
    <table class="table">
        <tr>
            <th>BIL</th>
            <th>NAMA PENAZIR</th>
            <th>NO. K/P</th>
            <th>KATEGORI</th>
        </tr>
        @foreach($nazirs as $index => $nazir)
        <tr>
            <td class="center">{{ $index + 1 }}</td>
            <td>{{ strtoupper($nazir['name']) }}</td>
            <td class="center">{{ $nazir['nric'] }}</td>
            @php
            $roleTranslations = [
            'STUDENT' => 'PELAJAR',
            'TEACHER' => 'GURU',
            'ENTREPRENEUR' => 'USAHAWAN',
            'SECRETARIAT' => 'SEKRETARIAT',
            'ADMIN' => 'PENTADBIR',
            ];
            @endphp
            <td>{{ strtoupper($roleTranslations[$nazir['role']] ?? $nazir['role']) }}</td>
        </tr>
        @endforeach
    </table>

    <div class="section-title">MAKLUMAT PEMARKAHAN:</div>
    @php
    $totalOverall = 0; // Store total for "JUMLAH KESELURUHAN"
    $totalPossibleMarks = 0; // Store max possible marks
    @endphp

    @foreach($attandees as $no => $attandee)
    @php
    $totalMarks = array_sum($attandee->mark); // Sum of marks for each Nazir
    $totalOverall += $totalMarks; // Add to overall total
    $totalPossibleMarks += count($attandee->mark) * 100; // Calculate max possible marks
    @endphp

    <div class="info"><strong>NAMA NAZIR: {{ strtoupper($attandee->auditor->details->fullName) }}</strong></div>
    <table class="table">
        <tr>
            <th>BIL</th>
            <th>SENARAI PENAZIRAN</th>
            <th>MARKAH</th>
        </tr>
        @foreach( $attandee->event->audit_item as $index => $penaziran )
        <tr>
            <td class="center">{{ $index + 1 }}</td>
            <td>{{ $penaziran->name }}</td>
            <td class="center">{{ $attandee->mark[$index] }}</td>
        </tr>
        @endforeach
        <tr>
            <td colspan="2" class="right"><strong>JUMLAH</strong></td>
            <td class="center"><strong>{{ $totalMarks }}</strong></td>
        </tr>
    </table>
    @endforeach

    @php
    $finalScore = ($totalPossibleMarks > 0) ? round(($totalOverall / $totalPossibleMarks) * 100, 2) : 0;
    @endphp

    <table class="table">
        <tr>
            <td class="right"><strong>JUMLAH KESELURUHAN</strong></td>
            <td class="center"><strong>{{ $totalOverall }}</strong></td>
        </tr>
        <tr>
            <td class="right"><strong>MARKAH</strong></td>
            <td class="center"><strong>{{ $finalScore }}</strong></td>
        </tr>
    </table>

</body>

</html>