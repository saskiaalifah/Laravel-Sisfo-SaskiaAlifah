<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
  <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ url('/home') }}">
    <div class="sidebar-brand-icon"><i class="fas fa-school"></i></div>
    <div class="sidebar-brand-text mx-3">SISFO</div>
  </a>
  <hr class="sidebar-divider my-0">
  <li class="nav-item {{ Request::is('home') ? 'active' : '' }}">
    <a class="nav-link" href="{{ url('/home') }}">
      <i class="fas fa-fw fa-tachometer-alt"></i><span>Dashboard</span>
    </a>
  </li>
  <hr class="sidebar-divider">
  <div class="sidebar-heading">Master Data</div>
  <li class="nav-item {{ Request::is('users*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('users.index') }}">
      <i class="fas fa-fw fa-users"></i><span>Users</span>
    </a>
  </li>
  <hr class="sidebar-divider d-none d-md-block">
  <div class="text-center d-none d-md-inline">
    <button class="rounded-circle border-0" id="sidebarToggle"></button>
  </div>
</ul>
