<nav class="main-header navbar navbar-expand {{ $data->dark_mode ? "navbar-dark" : "navbar-light"}} navbar-{{ $data->color }}">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
        {{-- <li class="nav-item d-none d-sm-inline-block">
            <a href="../../index3.html" class="nav-link">Home</a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="#" class="nav-link">Contact</a>
        </li> --}}
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
        <li class="nav-item">
            <a class="nav-link" data-widget="fullscreen" href="#" role="button">
              <i class="fas fa-expand-arrows-alt"></i>
            </a>
          </li>
        <li class="nav-item dropdown user-menu">
            <a data-turbolinks="false" href="#" class="nav-link dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
              <img src="{{ Auth::user()->photo_url == '-' ? asset('/storage/website/alfaicon.svg') : asset('/storage/'.Auth::user()->photo_url) }}" class="user-image img-circle elevation-2" alt="{{ Auth::user()->name }}">
              <span class="d-none d-md-inline">{{ Auth::user()->name }}</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right" style="left: inherit; right: 0px;">
              <!-- User image -->
              <li class="user-header bg-{{ $data->color }}">
                <img src="{{ Auth::user()->photo_url == '-' ? asset('/storage/website/alfaicon.svg') : asset('/storage/'.Auth::user()->photo_url) }}" class="img-circle elevation-2" alt="{{ Auth::user()->name }}">

                <p>
                    {{ Auth::user()->name }}
                  <small>{{ __('Member since')}} {{ Auth::user()->created_at->diffForHumans() }}</small>
                </p>
              </li>
              <!-- Menu Footer-->
              <li class="user-footer">
                <a href="{{ route('auth.account.profile.index', Auth::user()->id) }}" class="btn btn-default btn-flat">Profile</a>
                <a href="{{ route('logout') }}"
                onclick="event.preventDefault();
                              document.getElementById('logout-form').submit();" class="btn btn-default btn-flat float-right">Sign out</a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
              </li>
            </ul>
          </li>
    </ul>
</nav>
