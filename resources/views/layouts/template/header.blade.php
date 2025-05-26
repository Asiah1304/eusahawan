<div class="c-wrapper">
    <header class="c-header c-header-light c-header-fixed c-header-with-subheader">
        @if (Auth()->user()->registerComplete && Auth()->user()->isApproved)
        <button class="c-header-toggler c-class-toggler d-lg-none mr-auto" type="button" data-target="#sidebar" data-class="c-sidebar-show">
            <span class="c-header-toggler-icon"></span></button>
        <a class="c-header-brand d-sm-none" href="#"><img class="c-header-brand" src="{{ url('/assets/brand/coreui-base.svg') }}" width="97" height="46" alt="CoreUI Logo"></a>
        <button class="c-header-toggler c-class-toggler ml-3 d-md-down-none" type="button" data-target="#sidebar" data-class="c-sidebar-lg-show" responsive="true">
            <span class="c-header-toggler-icon"></span>
        </button>
        @endif
        <ul class="c-header-nav ml-auto mr-4">
            <li class="c-header-nav-item dropdown"><a class="c-header-nav-link" data-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false">
                    @if (!empty(Auth()->user()->details->profileImg))
                    @if (!empty(Auth()->user()->details->fullName))
                    <div class="mr-3">{{ strtoupper(Auth()->user()->details->fullName) }}
                        ({{ strtoupper(Auth()->user()->role->name) }})</div>
                    @else
                    <div class="mr-3">({{ strtoupper(Auth()->user()->role->name) }})</div>
                    @endif
                    <div class="c-avatar"><img class="c-avatar-img" src="{{ asset('storage/' . Auth()->user()->details->profileImg) }}" alt="{{ Auth()->user()->nric }}">
                        @else
                        @if (!empty(Auth()->user()->details->fullName))
                        <div class="mr-3">{{ strtoupper(Auth()->user()->details->fullName) }}
                            ({{ strtoupper(Auth()->user()->role->name) }})</div>
                        @else
                        <div class="mr-3">({{ strtoupper(Auth()->user()->role->name) }})</div>
                        @endif
                        <div class="c-avatar"><img class="c-avatar-img" src="{{ url('/assets/img/avatars/profile.png') }}" alt="{{ Auth()->user()->nric }}">
                            @endif
                        </div>
                </a>
                <div class="dropdown-menu dropdown-menu-right pt-0">
                    @can('isAdmin')
                    <a class="dropdown-item" href="{{ route('login.locked') }}">
                        <svg class="c-icon mr-2">
                            <use xlink:href="{{ url('/icons/sprites/free.svg#cil-lock-locked') }}"></use>
                        </svg> KUNCI AKAUN
                    </a>
                    @endcan
                    <a class="dropdown-item" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <svg class="c-icon mr-2">
                            <use xlink:href="{{ url('/icons/sprites/free.svg#cil-account-logout') }}"></use>
                        </svg>LOG KELUAR
                        <form id="logout-form" action="{{ route('signout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    </a>
                </div>
            </li>
        </ul>
        <div class="c-subheader px-3">
            <ol class="breadcrumb border-0 m-0">
                <!-- <li class="breadcrumb-item"><a href="/">Laman Utama</a></li> -->
                <?php $segments = ''; ?>
                @php
                $translations = [
                'home' => 'LAMAN UTAMA',
                'mye-usahawan' => 'E-USAHAWAN',
                'user' => 'BUTIRAN PENGGUNA',
                'user-report' => 'LAPORAN INDIVIDU',
                'user-details' => 'BUTIRAN PESERTA',
                'institution' => 'BUTIRAN SEKOLAH',
                'update-institution' => 'BUTIRAN SEKOLAH',
                'admin' => 'BUTIRAN PENTADBIR',
                'students' => 'PELAJAR',
                'entrepreneur' => 'USAHAWAN',
                'entrepreneurs' => 'USAHAWAN',
                'teachers' => 'GURU',
                'instructor' => 'PENGAJAR',
                'secretariats' => 'SEKRETARIAT',
                'events' => 'PROGRAM',
                'ongoing-events' => 'PROGRAM BERJALAN',
                'closed-events' => 'PROGRAM SELESAI',
                'update-events' => 'KEMASKINI PROGRAM',
                'view-events' => 'LIHAT PROGRAM',
                'create-report' => 'BUAT LAPORAN',
                'attendance-links' => 'PAUTAN KEHADIRAN',
                'attendance-all-participants' => 'KEHADIRAN SEMUA PESERTA',
                'create-penaziran' => 'PENAZIRAN',
                'list-participants' => 'SENARAI PESERTA',
                'penaziran-details' => 'BUTIRAN PENAZIRAN',
                'admin-setting' => 'TETAPAN PENTADBIR',
                'supervision-student' => 'PENYELIAAN PELAJAR',
                'supervision-entrepreneur' => 'PENYELIAAN USAHAWAN',
                'create-attendance' => 'KEHADIRAN',
                'review-report' => 'SEMAK LAPORAN',
                'view-list-institution' => 'SENARAI SEKOLAH',
                'pending-institution' => 'SENARAI SEKOLAH BAHARU',
                'pending-user' => 'PENGGUNA BAHARU',
                'companies' => 'SENARAI SYARIKAT',
                'reports' => 'LAPORAN',
                'general-documents' => 'DOKUMEN',
                'list-certificate-user' => 'SIJIL',
                'admin-tools' => 'PENTADBIRAN',
                'penazirans' => 'PENAZIRAN',
                'update-qr-event' => 'KEMASKINI QR PROGRAM',
                'attendance-participants' => 'SENARAI KEHADIRAN',
                'company-detail' => 'BUTIRAN SYARIKAT',
                'supervisor-user' => 'PENGGUNA PENYELIA',
                'attendance-link' => 'PAUTAN KEHADIRAN',
                'teacher' => 'GURU',
                'student' => 'PELAJAR',
                'secretariat' => 'SEKRETERIAT',
                'view-marks-details' => 'LIHAT BUTIRAN MARKAH',
                'report-writer' => 'PENJANA LAPORAN',
                'event-report' => 'LAPORAN PROGRAM',
                'event-details' => 'BUTIRAN PROGRAM',
                'registrations' => 'PENDAFTARAN',
                'list-admin' => 'SENARAI PENTADBIR',
                'system-settings' => 'TETAPAN SISTEM',
                'finance-settings' => 'TETAPAN KEWANGAN',
                'signboard-settings' => 'TETAPAN PENGUMUMAN',
                ];
                @endphp
                @for ($i = 1; $i <= count(Request::segments()); $i++) <?php $segments .= '/' . Request::segment($i); ?> @if ($i < count(Request::segments())) @if (Request::segment($i)=='mye-usahawan' ) <li class="breadcrumb-item">{{ $translations['mye-usahawan'] }}</li>
                    @elseif(Request::segment($i - 1) == 'attendance-participants')
                    @else
                    <li class="breadcrumb-item">{{ $translations[Request::segment($i)] }}</li>
                    @endif
                    @else
                    @if ($i > 1 && Request::segment($i - 1) == 'user')
                    <li class="breadcrumb-item active">BUTIRAN PENGGUNA</li>
                    @elseif($i > 1 && in_array(Request::segment($i - 1), ['institution', 'update-institution']))
                    <li class="breadcrumb-item active">BUTIRAN SEKOLAH</li>
                    @elseif($i > 1 && in_array(Request::segment($i - 1), ['admin']))
                    <li class="breadcrumb-item active">BUTIRAN PENTADBIR</li>
                    @elseif($i > 1 && in_array(Request::segment($i - 1), ['student', 'entrepreneur', 'teacher', 'instructor', 'secretariat']))
                    <li class="breadcrumb-item active">{{ $translations[Request::segment($i - 1)] }} Butiran</li>
                    @elseif(
                    $i > 1 &&
                    (in_array(Request::segment($i - 1), [
                    'update-events',
                    'view-events',
                    'create-report',
                    'attendance-links',
                    'attendance-all-participants',
                    'create-penaziran',
                    'list-participants',
                    'penaziran-details',
                    'admin-setting',
                    'supervision-student',
                    'supervision-entrepreneur',
                    'create-attendance',
                    'review-report',
                    ]) ||
                    Request::segment($i - 2) == 'attendance-participants'))
                    @else
                    <li class="breadcrumb-item active">{{ strtoupper(str_replace('-', ' ', $translations[Request::segment($i)] ?? Request::segment($i))) }}</li>
                    @endif
                    @endif
                    @endfor
            </ol>

        </div>
    </header>