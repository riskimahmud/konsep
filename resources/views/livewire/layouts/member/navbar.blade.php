<nav
    class="main-header navbar navbar-expand {{ $data->dark_mode ? 'navbar-dark' : 'navbar-light' }} navbar-{{ $data->color }}">
    <a href="{{ route('member.dashboard.index') }}" class="navbar-brand">
        <img src="{{ $data->photo_url == '-' ? asset('/storage/website/alfaicon.svg') : asset('/storage/' . $data->photo_url) }}"
            alt="{{ $data->name }}" class="brand-image img-circle elevation-3" style="opacity: .8">
        <span class="brand-text font-weight-light">{{ $data->name }}</span>
    </a>

    <button class="navbar-toggler order-1" type="button" data-toggle="collapse" data-target="#navbarCollapse"
        aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="container">

        <!-- Right navbar links -->
        <ul class="order-1 order-md-3 navbar-nav navbar-no-expand ml-auto">
            <li class="nav-item">
                <a class="nav-link" href="{{ route('member.category.index', 'All')}}" role="button">
                    <i class="fas fa-search"></i>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                    <i class="fas fa-expand-arrows-alt"></i>
                </a>
            </li>
        </ul>
    </div>
</nav>
