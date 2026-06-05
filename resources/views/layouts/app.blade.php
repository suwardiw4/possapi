<!DOCTYPE html>
<!--
This is a starter template page. Use this page to start your new project from
scratch. This page gets rid of all links and provides the needed markup only.
-->
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>POS SAPI APP</title>
    @include('layouts.style')

</head>

<body class="hold-transition sidebar-mini">
    @include('sweetalert::alert')
    <div class="wrapper">
        @include('layouts.navbar')
        <!-- Navbar -->
        <!-- /.navbar -->
        <x-user.form-ganti-password />
        <!-- Main Sidebar Container -->
        {{-- <x-admin.aside /> --}}
        @include('layouts.sidebar')

        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1 class="m-0">@yield('content_title')</h1>
                        </div><!-- /.col -->
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                {{-- <li class="breadcrumb-item "><a href="/dashboard"><i
                                            class="fas fa-home mr-1"></i>Home</a></li>
                                <li class="breadcrumb-item active">@yield('content_title')</li> --}}

                                <!-- Selalu tampilkan Home di awal -->
                                <li class="breadcrumb-item">
                                    <a href="{{ route('dashboard') }}"><i class="fas fa-home"></i> Home</a>
                                </li>

                                @php
                                    $segments = request()->segments(); // Mengambil semua segmen URL (ex: ['master-data', 'mastersapi', 'form'])
                                    $url = url('');
                                    $currentRoute = Route::currentRouteName();
                                    // dd($segments);
                                @endphp

                                @foreach ($segments as $key => $segment)
                                    @php
                                        // Abaikan segmen jika namanya terlalu teknis atau tidak ingin ditampilkan
                                        // if ($segment == 'master-data') {
                                        //     continue;
                                        // }

                                        $vurl = str_replace('.', '/', $currentRoute);
                                        $vurl = str_replace('/index', '', $vurl);

                                        $url .= '/' . $segments[$key];
                                        $isLast = $key == count($segments) - 1;

                                        // Ubah teks url strip/underscore menjadi huruf kapital yang rapi
                                        $title = ucwords(str_replace(['-', '_'], ' ', $segment));

                                        // Kustomisasi teks tertentu agar sesuai keinginan visual
                                        // if (strtolower($title) == 'mastersapi') {
                                        //     $title = 'Listsapi';
                                        // }
                                        // if (strtolower($title) == 'form') {
                                        //     $title = 'Form Data sapi';
                                        // }

                                    @endphp

                                    @if ($isLast || $key == 0 || str_contains($url, 'form') || str_contains($url, 'role/'))
                                        <!-- Segmen terakhir menjadi teks aktif (Bukan Link) -->
                                        <li class="breadcrumb-item active" aria-current="page">
                                            {{ $title }}
                                        </li>
                                    @else
                                        <!-- Segmen tengah menjadi Link -->
                                        <li class="breadcrumb-item">
                                            <a href="{{ $url }}">{{ $title }}</a>
                                        </li>
                                    @endif
                                @endforeach
                            </ol>
                        </div><!-- /.col -->
                    </div><!-- /.row -->
                </div><!-- /.container-fluid -->
            </div>
            <!-- /.content-header -->

            <!-- Main content -->
            <div class="content">
                <div class="container-fluid">
                    @yield('content')
                </div><!-- /.container-fluid -->
            </div>
            <!-- /.content -->
        </div>
        <!-- /.content-wrapper -->
        <!-- Main Footer -->
        @include('layouts.footer')

    </div>
    <!-- ./wrapper -->

    <!-- REQUIRED SCRIPTS -->
    @include('layouts.script')

    <!-- Page specific script -->
    <script>
        $(function() {
            $("#table1").DataTable({
                "responsive": true,
                "lengthChange": true,
                "autoWidth": false,
                "buttons": ["print"]
            }).buttons().container().appendTo('#table1_wrapper .col-md-6:eq(0)');

            $('#table2').DataTable({
                "paging": true,
                "lengthChange": true,
                "searching": true,
                "ordering": true,
                "info": true,
                "autoWidth": true,
                "responsive": true,
            });
        });
    </script>
    @stack('scripts')
</body>

</html>
