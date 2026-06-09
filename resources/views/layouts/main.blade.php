<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Sisfo - @yield('judul')</title>
  <link href="{{ asset('sbadmin/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
  <link href="{{ asset('sbadmin/css/sb-admin-2.min.css') }}" rel="stylesheet">
  <link href="{{ asset('sbadmin/vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
</head>
<body id="page-top">
<div id="wrapper">
  @include('layouts.sidebar')
  <div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
      @include('layouts.topbar')
      <div class="container-fluid">
        <h1 class="h3 mb-4 text-gray-800">@yield('judul')</h1>
        @yield('konten')
      </div>
    </div>
    <footer class="sticky-footer bg-white">
      <div class="container my-auto text-center">
        <span>Copyright &copy; Sisfo {{ date('Y') }}</span>
      </div>
    </footer>
  </div>
</div>
<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog">
  <div class="modal-dialog"><div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title">Yakin akan keluar?</h5>
      <button class="close" type="button" data-dismiss="modal"><span>×</span></button>
    </div>
    <div class="modal-body">Klik tombol Logout untuk keluar dari aplikasi.</div>
    <div class="modal-footer">
      <button class="btn btn-secondary" data-dismiss="modal">Batal</button>
      <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-primary">Logout</button>
      </form>
    </div>
  </div></div>
</div>
<script src="{{ asset('sbadmin/vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('sbadmin/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('sbadmin/vendor/jquery-easing/jquery.easing.min.js') }}"></script>
<script src="{{ asset('sbadmin/js/sb-admin-2.min.js') }}"></script>
<script src="{{ asset('sbadmin/vendor/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('sbadmin/vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
@stack('scripts')
</body>
</html>