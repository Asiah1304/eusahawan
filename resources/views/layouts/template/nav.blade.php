<?php

if (!function_exists('renderDropdown')) {
    function renderDropdown($data)
    {
        if (array_key_exists('slug', $data) && $data['slug'] === 'dropdown') {
            echo '<li class="c-sidebar-nav-dropdown">';
            echo '<a class="c-sidebar-nav-dropdown-toggle" href="#">';
            if ($data['hasIcon'] === true && $data['iconType'] === 'coreui') {
                echo '<i class="' . $data['icon'] . ' c-sidebar-nav-icon"></i>';
            }
            echo $data['name'] . '</a>';
            echo '<ul class="c-sidebar-nav-dropdown-items">';
            renderDropdown($data['elements']);
            echo '</ul></li>';
        } else {
            for ($i = 0; $i < count($data); $i++) {
                if ($data[$i]['slug'] === 'link') {
                    echo '<li class="c-sidebar-nav-item">';
                    echo '<a class="c-sidebar-nav-link" href="' . url($data[$i]['href']) . '">';
                    echo '<span class="c-sidebar-nav-icon"></span>' . $data[$i]['name'] . '</a></li>';
                } elseif ($data[$i]['slug'] === 'dropdown') {
                    renderDropdown($data[$i]);
                }
            }
        }
    }
}
?>


<div class="c-sidebar-brand"><img class="c-sidebar-brand-full" src="{{ asset('/img/logo-BUIPA-pkink.png') }}" width="250"
        height="46" alt="BUIPA Logo">
    <img class="c-sidebar-brand-minimized" src="{{ asset('/img/logo-pkink.png') }}" width="118" height="46"
        alt="BUIPA Logo">
</div>
<ul class="c-sidebar-nav ps">
    <li class="c-sidebar-nav-item">
        <a class="c-sidebar-nav-link" href="/home">
            <i class=" c-sidebar-nav-icon fa fa-dashboard"></i>
            LAMAN UTAMA
        </a>
    </li>

    <li class="c-sidebar-nav-title">PROGRAM</li>
    @cannot('isSecretariatAndAdmin')
        <li class="c-sidebar-nav-item ">
            <a class="c-sidebar-nav-link " href="/events">
                <i class="c-sidebar-nav-icon fa fa-joomla"></i>
                PROGRAM
                <span class="badge badge-pill badge-warning" id="eventIcon" style="float:right;margin-top:-10px;"></span>
                <script>
                    $(document).ready(function() {

                        $.ajax({
                            type: 'GET',
                            url: '/eventsCount',
                            success: function(data) {
                                if (data) {
                                    $('#eventIcon').text(data);
                                }

                            },
                            error: function() {
                                $('#eventIcon').text("data");

                            }
                        });
                    });
                </script>
            </a>
        </li>
    @endcannot
    @can('isSecretariatAndAdmin')
        <li class="c-sidebar-nav-item c-sidebar-nav-dropdown"><a class="c-sidebar-nav-link c-sidebar-nav-dropdown-toggle">
                <i class=" c-sidebar-nav-icon fa fa-joomla"></i>
                PROGRAM</a>
            <ul class="c-sidebar-nav-dropdown-items">
                <li class="c-sidebar-nav-item"><a class="c-sidebar-nav-link" href="/events">
                        <span class="c-sidebar-nav-icon"></span> SEMUA PROGRAM</a>
                </li>
                <li class="c-sidebar-nav-item"><a class="c-sidebar-nav-link" href="/events/ongoing-events">
                        <span class="c-sidebar-nav-icon"></span> PROGRAM SEMASA</a>
                </li>
                <li class="c-sidebar-nav-item"><a class="c-sidebar-nav-link" href="/events/closed-events">
                        <span class="c-sidebar-nav-icon"></span> PROGRAM TELAH SELESAI</a>
                </li>
            </ul>
        </li>
        <li class="c-sidebar-nav-item"><a class="c-sidebar-nav-link" href="/events/registrations">
                <i class=" c-sidebar-nav-icon fa fa-registered"></i>
                </svg> PENDAFTARAN</a>
        </li>
    @endcan

    @cannot('isSecretariatAndAdmin')
        <li class="c-sidebar-nav-item">
            <a class="c-sidebar-nav-link" href="/events/my-events">
                <i class=" c-sidebar-nav-icon fa fa-star"></i>
                PROGRAM BERDAFTAR
        </li>
    @endcannot
    @canany(['isAdmin', 'isTutor'])
        <li class="c-sidebar-nav-title">E-USAHAWAN</li>

        <li class="c-sidebar-nav-item c-sidebar-nav-dropdown"><a class="c-sidebar-nav-link c-sidebar-nav-dropdown-toggle">
                <i class=" c-sidebar-nav-icon fa fa-institution"></i>
                SEKOLAH</a>
            <ul class="c-sidebar-nav-dropdown-items">
                @can('isSecretariat')
                    <!-- Teacher/Instructor/Secratariat -->
                    <li class="c-sidebar-nav-item"><a class="c-sidebar-nav-link" href="/mye-usahawan/view-list-institution">
                            <span class="c-sidebar-nav-icon"></span>SENARAI SEKOLAH</a>
                    </li>
                @endcan
                @can('isTeacher')
                    <!-- Teacher/Instructor/Secratariat -->
                    <li class="c-sidebar-nav-item"><a class="c-sidebar-nav-link"
                            href="/mye-usahawan/institution/{{ Auth::user()->institution->name }}">
                            <span class="c-sidebar-nav-icon"></span>SEKOLAH</a>
                    </li>
                @endcan
                @can('isAdmin')
                    <!-- Admin -->
                    <li class="c-sidebar-nav-item"><a class="c-sidebar-nav-link" href="/mye-usahawan/view-list-institution">
                            <span class="c-sidebar-nav-icon"></span> SENARAI SEKOLAH</a>
                    </li>
                    <!-- <li class="c-sidebar-nav-item"><a class="c-sidebar-nav-link" href="/mye-usahawan/pending-institution">
                            <span class="c-sidebar-nav-icon"></span> SEKOLAH BAHARU</a>
                    </li> -->
                @endcan
            </ul>
        </li>
        @can('isTutor')
            @if (Auth::user()->institution)
                <li class="c-sidebar-nav-item c-sidebar-nav-dropdown"><a
                        class="c-sidebar-nav-link c-sidebar-nav-dropdown-toggle">
                        <i class=" c-sidebar-nav-icon fa fa-users"></i>
                        GURU/PENYELIA</a>
                    <ul class="c-sidebar-nav-dropdown-items">
                        <!-- Teacher/Instructor/Secratariat -->
                        <li class="c-sidebar-nav-item"><a class="c-sidebar-nav-link"
                                href="/mye-usahawan/supervisor-user/student">
                                <span class="c-sidebar-nav-icon"></span> PELAJAR</a>
                        </li>
                        {{-- <li class="c-sidebar-nav-item"><a class="c-sidebar-nav-link" href="/mye-usahawan/supervisor-user/entrepreneur">
                                <span class="c-sidebar-nav-icon"></span> USAHAWAN</a>
                            </li> --}}
                    </ul>
                </li>
            @endif
        @endcan
        @can('isSecretariatAndAdmin')
            <!-- Admin and Secretariat-->
            <li class="c-sidebar-nav-item c-sidebar-nav-dropdown"><a class="c-sidebar-nav-link c-sidebar-nav-dropdown-toggle"
                    href="#">
                    <i class=" c-sidebar-nav-icon fa fa-users"></i>
                    PENGGUNA</a>
                <ul class="c-sidebar-nav-dropdown-items">

                    @can('isSecretariatAndAdmin')
                        <li class="c-sidebar-nav-item"><a class="c-sidebar-nav-link" href="/mye-usahawan/pending-user">
                                <span class="c-sidebar-nav-icon"><i></i></span> PENGGUNA BAHARU</a>
                        </li>
                        @can('isAdmin')
                            <li class="c-sidebar-nav-item"><a class="c-sidebar-nav-link" href="/mye-usahawan/secretariats">
                                    <span class="c-sidebar-nav-icon"></span> SEKRETERIAT</a>
                            </li>
                        @endcan
                        <li class="c-sidebar-nav-item"><a class="c-sidebar-nav-link" href="/mye-usahawan/students">
                                <span class="c-sidebar-nav-icon"></span> PELAJAR</a>
                        </li>
                        <li class="c-sidebar-nav-item"><a class="c-sidebar-nav-link" href="/mye-usahawan/teachers">
                                <span class="c-sidebar-nav-icon"></span> GURU</a>
                        </li>
                        <li class="c-sidebar-nav-item"><a class="c-sidebar-nav-link" href="/mye-usahawan/entrepreneurs">
                                <span class="c-sidebar-nav-icon"></span> USAHAWAN</a>
                        </li>
                        {{-- <li class="c-sidebar-nav-item"><a class="c-sidebar-nav-link" href="/mye-usahawan/instructors">
                        <span class="c-sidebar-nav-icon"></span> PENGAJAR</a>
                    </li>
                    <li class="c-sidebar-nav-item"><a class="c-sidebar-nav-link" href="/mye-usahawan/apprasers">
                        <span class="c-sidebar-nav-icon"></span> PENILAI</a>
                    </li> --}}
                    @endcan


                    {{-- @can('isSecretariat')
                    <li class="c-sidebar-nav-item"><a class="c-sidebar-nav-link" href="/mye-usahawan/sec/teachers">
                        <span class="c-sidebar-nav-icon"></span> GURU</a>
                    </li>    
                    <li class="c-sidebar-nav-item"><a class="c-sidebar-nav-link" href="/mye-usahawan/sec/instructors">
                        <span class="c-sidebar-nav-icon"></span> PENGAJAR</a>
                    </li>
                    <li class="c-sidebar-nav-item"><a class="c-sidebar-nav-link" href="/mye-usahawan/sec/apprasers">
                        <span class="c-sidebar-nav-icon"></span> PENILAI</a>
                    </li>
                    @endcan --}}
                </ul>
            </li>
        @endcan
        @can('isAdminSecTeacher')
            <li class="c-sidebar-nav-item c-sidebar-nav-dropdown"><a class="c-sidebar-nav-link c-sidebar-nav-dropdown-toggle"
                    href="#">
                    <i class=" c-sidebar-nav-icon fa fa-industry"></i>
                    SYARIKAT</a>
                <ul class="c-sidebar-nav-dropdown-items">
                    @can('isSecretariatAndAdmin')
                        <li class="c-sidebar-nav-item"><a class="c-sidebar-nav-link" href="/companies">
                                <span class="c-sidebar-nav-icon"></span> SENARAI SYARIKAT</a>
                        </li>
                    @endcan
                    @can('isTeacher')
                        <li class="c-sidebar-nav-item"><a class="c-sidebar-nav-link" href="/institution-company">
                                <span class="c-sidebar-nav-icon"></span>SYARIKAT SEMASA</a>
                        </li>
                        <li class="c-sidebar-nav-item"><a class="c-sidebar-nav-link" href="/companies">
                                <span class="c-sidebar-nav-icon"></span>SENARAI SYARIKAT</a>
                        </li>
                    @endcan
                </ul>
            </li>
        @endcan
    @endcanany
    <li class="c-sidebar-nav-title">LAPORAN</li>
    <!-- Student/Entrepreneur -->
    @if (Gate::check('isAdmin') || Gate::check('isUser'))
        <li class="c-sidebar-nav-item">
            <a class="c-sidebar-nav-link" href="/reports">
                <i class=" c-sidebar-nav-icon fa fa-list-alt"></i>
                LAPORAN PENUH
            </a>
        </li>
    @endif

    @can('isNotUser')
        <!-- Teacher/Instructor/Secratariat -->
        <li class="c-sidebar-nav-item">
            <a class="c-sidebar-nav-link" href="/penazirans">
                <i class=" c-sidebar-nav-icon fa fa-trophy"></i>
                PENAZIRAN
            </a>
        </li>
    @endcan

    <li class="c-sidebar-nav-title">DOKUMEN</li>
    <li class="c-sidebar-nav-item">
        <a class="c-sidebar-nav-link" href="/general-document">
            <i class=" c-sidebar-nav-icon fa fa-folder"></i>
            MUAT NAIK DOKUMEN
        </a>
    </li>
    <li class="c-sidebar-nav-item">
        <a class="c-sidebar-nav-link" href="/list-certificate-user">
            <i class=" c-sidebar-nav-icon fa fa-certificate"></i>
            SIJIL
        </a>
    </li>

    <li class="c-sidebar-nav-title">TETAPAN</li>
    @can('isUser')
        @if (Auth::user()->role->name == 'entrepreneur')
            <li class="c-sidebar-nav-item">
                <a class="c-sidebar-nav-link" href="/company">
                    <i class=" c-sidebar-nav-icon fa fa-industry"></i>
                    PROFIL SYARIKAT
                </a>
            </li>
        @endif
    @endcan
    @can('isAdmin')
        <!-- Admin -->
        <li class="c-sidebar-nav-item c-sidebar-nav-dropdown"><a class="c-sidebar-nav-link c-sidebar-nav-dropdown-toggle"
                href="#">
                <i class=" c-sidebar-nav-icon fa fa-gamepad"></i>
                PENTADBIRAN</a>
            <ul class="c-sidebar-nav-dropdown-items">
                <li class="c-sidebar-nav-item"><a class="c-sidebar-nav-link" href="/admin-tools/list-admin">
                        <span class="c-sidebar-nav-icon"></span> PENGGUNA PENTADBIR</a>
                </li>
                <li class="c-sidebar-nav-item"><a class="c-sidebar-nav-link" href="/admin-tools/system-settings">
                        <span class="c-sidebar-nav-icon"></span> TETAPAN SISTEM</a>
                </li>
                <li class="c-sidebar-nav-item"><a class="c-sidebar-nav-link" href="/admin-tools/finance-settings">
                        <span class="c-sidebar-nav-icon"></span> PERAKAUNAN</a>
                </li>
                <li class="c-sidebar-nav-item"><a class="c-sidebar-nav-link" href="/admin-tools/signboard-settings">
                        <span class="c-sidebar-nav-icon"></span> TETAPAN PAPAN TANDA</a>
                </li>
            </ul>
        </li>
    @endcan
    @if (Auth::user()->role->name == 'admin')
        <li class="c-sidebar-nav-item"><a class="c-sidebar-nav-link"
                href="{{ Route('admin.view.admin.update', [Auth::id()]) }}">
            @else
        <li class="c-sidebar-nav-item"><a class="c-sidebar-nav-link" href="{{ Route('account-setting') }}">
    @endif
    <i class=" c-sidebar-nav-icon fa fa-cogs"></i>
    TETAPAN AKAUN
    </a>
    </li>
</ul>
<button class="c-sidebar-minimizer c-class-toggler" type="button" data-target="_parent"
    data-class="c-sidebar-minimized"></button>
</div>
@section('javascript')
    <script src=”https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.12.0/js/all.min.js”></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.12.0/js/all.min.js"></script>
@endsection
