<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container-fluid">
    <a class="navbar-brand" href="{{ auth()->user()->role === 'admin' ? route('admin.home') : route('user.home') }}">Binus Shop</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            {{ __('messages.language') }}
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
            <li><a class="dropdown-item" href="{{ route('language.switch', 'en') }}">English</a></li>
            <li><a class="dropdown-item" href="{{ route('language.switch', 'id') }}">Indo</a></li>
          </ul>
        </li>

        @if(auth()->user()->role === 'user')
        <li class="nav-item">
            <a class="nav-link" href="{{ route('cart.index') }}">Cart</a>
            @php $count = \App\Models\Cart::where('user_id', auth()->id())->sum('quantity'); @endphp
            @if($count > 0)
                <span class="badge bg-danger">{{ $count }}</span>
            @endif
        </li>
        @endif

        {{-- profile --}}
        <li class='nav-item'>
            <a href="{{ route('profile.edit') }}" class=nav-link>
                Profile
            </a>
        </li>

        {{-- logout --}}
        <li class="nav-item">
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button class="btn btn-primary" type="submit">
                    Logout
                </button>
            </form>
        </li>

      </ul>
    </div>
  </div>
</nav>