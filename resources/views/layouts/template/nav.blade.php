<?php

if(!function_exists('renderDropdown')){
    function renderDropdown($data){
        if(array_key_exists('slug', $data) && $data['slug'] === 'dropdown'){
            echo '<li class="c-sidebar-nav-dropdown">';
            echo '<a class="c-sidebar-nav-dropdown-toggle" href="#">';
            if($data['hasIcon'] === true && $data['iconType'] === 'coreui'){
                echo '<i class="' . $data['icon'] . ' c-sidebar-nav-icon"></i>';    
            }
            echo $data['name'] . '</a>';
            echo '<ul class="c-sidebar-nav-dropdown-items">';
            renderDropdown( $data['elements'] );
            echo '</ul></li>';
        }else{
            for($i = 0; $i < count($data); $i++){
                if( $data[$i]['slug'] === 'link' ){
                    echo '<li class="c-sidebar-nav-item">';
                    echo '<a class="c-sidebar-nav-link" href="' . url($data[$i]['href']) . '">';
                    echo '<span class="c-sidebar-nav-icon"></span>' . $data[$i]['name'] . '</a></li>';
                }elseif( $data[$i]['slug'] === 'dropdown' ){
                    renderDropdown( $data[$i] );
                }
            }
        }
    }
}
?>

<div class="c-sidebar-brand"><img class="c-sidebar-brand-full" src="/assets/brand/coreui-base-white.svg" width="118" height="46" alt="CoreUI Logo"><img class="c-sidebar-brand-minimized" src="assets/brand/coreui-signet-white.svg" width="118" height="46" alt="CoreUI Logo"></div>
    <ul class="c-sidebar-nav ps">
        <li class="c-sidebar-nav-item"><a class="c-sidebar-nav-link" href="index.html">
            <svg class="c-sidebar-nav-icon">
            <use xlink:href="vendors/@coreui/icons/svg/free.svg#cil-speedometer"></use>
            </svg> Dashboard<span class="badge badge-info">NEW</span></a>
        </li>

        <li class="c-sidebar-nav-title">Events</li>
            <li class="c-sidebar-nav-item"><a class="c-sidebar-nav-link" href="/">
                <svg class="c-sidebar-nav-icon">
                <use xlink:href="vendors/@coreui/icons/svg/git.svg#cil-drop"></use>
                </svg> Events</a>
            </li>
            <li class="c-sidebar-nav-item"><a class="c-sidebar-nav-link" href="/">
                <svg class="c-sidebar-nav-icon">
                <use xlink:href="vendors/@coreui/icons/svg/free.svg#cil-pencil"></use>
                </svg> My Events</a>
            </li>
        @canany(['isAdmin','isTutor'])
        <li class="c-sidebar-nav-title">My E-Usahawan</li>
       
            <li class="c-sidebar-nav-item c-sidebar-nav-dropdown"><a class="c-sidebar-nav-link c-sidebar-nav-dropdown-toggle" href="#">
            <svg class="c-sidebar-nav-icon">
            <use xlink:href="vendors/@coreui/icons/svg/free.svg#cil-cursor"></use>
            </svg> Institution</a>
                <ul class="c-sidebar-nav-dropdown-items">
                @can('isTutor')
                    <!-- Teacher/Instructor/Secratariat -->
                    <li class="c-sidebar-nav-item"><a class="c-sidebar-nav-link" href="buttons/buttons.html">
                        <span class="c-sidebar-nav-icon"></span> My Institution</a>
                    </li>
                    <li class="c-sidebar-nav-item"><a class="c-sidebar-nav-link" href="/mye-usahawan/register-institution">
                        <span class="c-sidebar-nav-icon"></span> Registration</a>
                    </li>
                @endcan
                @can('isAdmin')
                    <!-- Admin -->
                    <li class="c-sidebar-nav-item"><a class="c-sidebar-nav-link" href="/mye-usahawan/institutions">
                        <span class="c-sidebar-nav-icon"></span> Active Institution</a>
                    </li>
                    <li class="c-sidebar-nav-item"><a class="c-sidebar-nav-link" href="/mye-usahawan/pending-institution">
                        <span class="c-sidebar-nav-icon"></span> Pending Institution</a>
                    </li>
                @endcan
                </ul>
            </li>
           
            @can('isAdmin')
            <!-- Admin -->
            <li class="c-sidebar-nav-item c-sidebar-nav-dropdown"><a class="c-sidebar-nav-link c-sidebar-nav-dropdown-toggle" href="#">
            <svg class="c-sidebar-nav-icon">
            <use xlink:href="vendors/@coreui/icons/svg/free.svg#cil-cursor"></use>
            </svg> User</a>
                <ul class="c-sidebar-nav-dropdown-items">
                    <li class="c-sidebar-nav-item"><a class="c-sidebar-nav-link" href="/mye-usahawan/pending-user">
                        <span class="c-sidebar-nav-icon"><i></i></span> Pending User</a>
                    </li>
                    <li class="c-sidebar-nav-item"><a class="c-sidebar-nav-link" href="/mye-usahawan/students">
                        <span class="c-sidebar-nav-icon"></span> Student</a>
                    </li>
                    <li class="c-sidebar-nav-item"><a class="c-sidebar-nav-link" href="/mye-usahawan/entrepreneurs">
                        <span class="c-sidebar-nav-icon"></span> Entreprenuer</a>
                    </li>
                    <li class="c-sidebar-nav-item"><a class="c-sidebar-nav-link" href="/mye-usahawan/teachers">
                        <span class="c-sidebar-nav-icon"></span> Teacher</a>
                    </li>
                    <li class="c-sidebar-nav-item"><a class="c-sidebar-nav-link" href="/mye-usahawan/instructors">
                        <span class="c-sidebar-nav-icon"></span> Instructor</a>
                    </li>
                    <li class="c-sidebar-nav-item"><a class="c-sidebar-nav-link" href="/mye-usahawan/secretariats">
                        <span class="c-sidebar-nav-icon"></span> Secretariat</a>
                    </li>
                </ul>
            </li>
            @endcan

        @endcanany
            <li class="c-sidebar-nav-title">My Reports</li>
            <!-- Student/Entreprenuer -->
            <li class="c-sidebar-nav-item"><a class="c-sidebar-nav-link" href="/">
                <svg class="c-sidebar-nav-icon">
                <use xlink:href="vendors/@coreui/icons/svg/free.svg#cil-drop"></use>
                </svg> Reports</a>
            </li>

            <!-- Teacher/Instructor/Secratariat -->
            <li class="c-sidebar-nav-item"><a class="c-sidebar-nav-link" href="/">
                <svg class="c-sidebar-nav-icon">
                <use xlink:href="vendors/@coreui/icons/svg/free.svg#cil-drop"></use>
                </svg> Penaziran</a>
            </li>

        <li class="c-sidebar-nav-title">My Documents</li>
            <li class="c-sidebar-nav-item"><a class="c-sidebar-nav-link" href="/">
                <svg class="c-sidebar-nav-icon">
                <use xlink:href="vendors/@coreui/icons/svg/free.svg#cil-drop"></use>
                </svg> Documents</a>
            </li>
            <li class="c-sidebar-nav-item"><a class="c-sidebar-nav-link" href="/">
                <svg class="c-sidebar-nav-icon">
                <use xlink:href="vendors/@coreui/icons/svg/free.svg#cil-drop"></use>
                </svg> Certificates</a>
            </li>
        
        <li class="c-sidebar-nav-title">Settings</li>
            <li class="c-sidebar-nav-item"><a class="c-sidebar-nav-link" href="/">
                <svg class="c-sidebar-nav-icon">
                <use xlink:href="/assets/icons/coreui/fly.svg"></use>
                </svg> Account Setting</a>
            </li>
            <li class="c-sidebar-nav-item"><a class="c-sidebar-nav-link" href="/">
                <svg class="c-sidebar-nav-icon">
                <use xlink:href="vendors/@coreui/icons/svg/free.svg#cil-drop"></use>
                </svg> Company Profile</a>
            </li>

            <!-- Admin -->
            <li class="c-sidebar-nav-item"><a class="c-sidebar-nav-link" href="/">
                <svg class="c-sidebar-nav-icon">
                <use xlink:href="vendors/@coreui/icons/svg/free.svg#cil-drop"></use>
                </svg> Administrator</a>
            </li>
            <li class="c-sidebar-nav-item c-sidebar-nav-dropdown"><a class="c-sidebar-nav-link c-sidebar-nav-dropdown-toggle" href="#">
            <svg class="c-sidebar-nav-icon">
            <use xlink:href="vendors/@coreui/icons/svg/free.svg#cil-cursor"></use>
            </svg> Systems</a>
                <ul class="c-sidebar-nav-dropdown-items">
                    <li class="c-sidebar-nav-item"><a class="c-sidebar-nav-link" href="buttons/buttons.html">
                        <span class="c-sidebar-nav-icon"></span> Program Category</a>
                    </li>
                    <li class="c-sidebar-nav-item"><a class="c-sidebar-nav-link" href="buttons/button-group.html">
                        <span class="c-sidebar-nav-icon"></span> Service Sector</a>
                    </li>
                    <li class="c-sidebar-nav-item"><a class="c-sidebar-nav-link" href="buttons/button-group.html">
                        <span class="c-sidebar-nav-icon"></span> Region-State</a>
                    </li>
                </ul>
            </li>
            <li class="c-sidebar-nav-item"><a class="c-sidebar-nav-link" href="/">
                <svg class="c-sidebar-nav-icon">
                <use xlink:href="vendors/@coreui/icons/svg/free.svg#cil-drop"></use>
                </svg> Finance</a>
            </li>

        </ul>
    <button class="c-sidebar-minimizer c-class-toggler" type="button" data-target="_parent" data-class="c-sidebar-minimized"></button>
</div>