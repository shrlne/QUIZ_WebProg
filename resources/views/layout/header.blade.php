<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
      <img src="{{ asset('img/logoEduFun.png') }}" width="70" height="50" alt="EduFun" class="me-2">
      <span class="fw-semibold">EduFun</span>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
      aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0 gap-3">
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="catDropdown" role="button"
            data-bs-toggle="dropdown" aria-expanded="false">
            Category
          </a>
          <ul class="dropdown-menu" aria-labelledby="catDropdown">
            <li><a class="dropdown-item" href="{{ route('categories.show','interactive-multimedia') }}">Interactive Multimedia</a></li>
            <li><a class="dropdown-item" href="{{ route('categories.show','software-engineering') }}">Software Engineering</a></li>
          </ul>
        </li>


        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('writers.*') ? 'active' : '' }}" href="{{ route('writers.index') }}">Writers</a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('aboutus') ? 'active' : '' }}" href="{{ route('aboutus') }}">About Us</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="#">Popular</a>
        </li>
      </ul>
    </div>
  </div>
</nav>