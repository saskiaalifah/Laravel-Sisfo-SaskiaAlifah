@extends('layouts.main')
@section('judul') Edit User @endsection
@section('konten')
<div class="card shadow mb-4">
  <div class="card-header py-3">
    <h6 class="m-0 font-weight-bold text-primary">Form Edit User</h6>
  </div>
  <div class="card-body">
    <form method="POST" action="{{ route('users.update', $user->id) }}">
      @csrf @method('PUT')
      <div class="form-group row">
        <label class="col-sm-3 col-form-label">Nama Lengkap</label>
        <div class="col-sm-9">
          <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                 value="{{ old('nama', $user->name) }}">
          @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
      </div>
      <div class="form-group row">
        <label class="col-sm-3 col-form-label">Email</label>
        <div class="col-sm-9">
          <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                 value="{{ old('email', $user->email) }}">
          @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
      </div>
      <div class="form-group row">
        <label class="col-sm-3 col-form-label">Username</label>
        <div class="col-sm-9">
          <input type="text" name="username" class="form-control @error('username') is-invalid @enderror"
                 value="{{ old('username', $user->username) }}">
          @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
      </div>
      <div class="form-group row">
        <label class="col-sm-3 col-form-label">Password Baru</label>
        <div class="col-sm-9">
          <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak diubah">
        </div>
      </div>
      <div class="form-group row">
        <label class="col-sm-3 col-form-label">Level</label>
        <div class="col-sm-9">
          <select name="level[]" class="form-control select2-multiple" multiple>
            @php $levels = json_decode($user->level ?? '[]'); @endphp
            <option value="ADMIN" {{ in_array('ADMIN',$levels) ? 'selected' : '' }}>ADMIN</option>
            <option value="GURU"  {{ in_array('GURU', $levels) ? 'selected' : '' }}>GURU</option>
            <option value="STAFF" {{ in_array('STAFF',$levels) ? 'selected' : '' }}>STAFF</option>
          </select>
        </div>
      </div>
      <div class="form-group row">
        <div class="col-sm-9 offset-sm-3">
          <a href="{{ route('users.index') }}" class="btn btn-warning btn-sm">Batal</a>
          <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
        </div>
      </div>
    </form>
  </div>
</div>
@endsection
@push('scripts')
<script>
$(document).ready(function(){
  $('.select2-multiple').select2({ placeholder: 'Pilih Level', allowClear: true });
});
</script>
@endpush