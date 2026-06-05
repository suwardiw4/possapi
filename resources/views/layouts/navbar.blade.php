<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
        {{-- <li class="nav-item d-none d-sm-inline-block">
            <a href="/dashboard" class="nav-link">Home</a>
        </li> --}}
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
        <div class="dropdown d-flex">
            {{-- <div class="user-panel d-flex"> --}}
            <div class="image">
                <img src="{{ asset('adminlte') }}/dist/img/user2-160x160.jpg" class="img-circle img-sm"
                    alt="User Image">
            </div>
            <button class="btn  dropdown-toggle" type="button" data-toggle="dropdown" aria-expanded="false">
                {{ Auth::check() ? ucwords(Auth::user()->name) : 'Guest' }}
            </button>
            {{-- </div> --}}
            <div class="dropdown-menu">
                {{-- <a class="dropdown-item" href="#">Ganti Password</a> --}}
                <!-- Button trigger modal -->
                <button type="button" class="btn" data-toggle="modal" data-target="#formGantiPassword">
                    Ganti Password
                </button>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn text-danger">Logout</button>
                </form>
            </div>
        </div>

    </ul>
</nav>
