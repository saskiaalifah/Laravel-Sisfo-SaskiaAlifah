@extends('layouts.main')
@section('judul') Manajemen Users @endsection
@section('konten')
@if(session('status'))
  <div class="alert alert-success alert-dismissible fade show">
    {{ session('status') }}
    <button type="button" class="close" data-dismiss="alert"><span>×</span></button>
  </div>
@endif
<div class="card shadow mb-4">
  <div class="card-header py-3 d-flex justify-content-between align-items-center">
    <h6 class="m-0 font-weight-bold text-primary">Daftar Users</h6>
    <a href="{{ route('users.create') }}" class="btn btn-primary btn-sm">+ Tambah User</a>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered" id="dataTable" width="100%">
        <thead><tr>
          <th>No</th><th>Nama</th><th>Username</th><th>Email</th><th>Level</th><th>Aksi</th>
        </tr></thead>
        <tbody>
          @foreach($users as $i => $user)
          <tr>
            <td>{{ $i+1 }}</td>
            <td>{{ $user->name }}</td>
            <td>{{ $user->username }}</td>
            <td>{{ $user->email }}</td>
            <td>{{ implode(', ', json_decode($user->level ?? '[]')) }}</td>
            <td>
              <a href="{{ route('users.edit', $user->id) }}" class="btn btn-sm btn-success">Edit</a>
              <form onsubmit="return confirm('Hapus user ini?')" class="d-inline"
                    action="{{ route('users.destroy', $user->id) }}" method="POST">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
              </form>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
@push('scripts')
<script>$(document).ready(function(){ $('#dataTable').DataTable(); });</script>
@endpush