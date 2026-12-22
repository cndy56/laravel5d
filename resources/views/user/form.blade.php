@extends('layouts.app')

@section('content_header')
    <h1>{{ $user->exists ? 'Edit' : 'Tambah' }} User</h1>
@stop

@section('content')
    <div class="card">
        <form method="POST" action="{{ $user->exists ? route('user.update', $user) : route('user.store') }}">
            @csrf
            @if ($user->exists)
                @method('PUT')
            @endif

            <div class="card-body">
                <div class="form-group">
                    <label for="name">Nama</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}"
                        class="form-control @error('name') is-invalid @enderror" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}"
                        class="form-control @error('email') is-invalid @enderror" required>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label for="role">Role</label>
                    <select name="role" id="role" class="form-control @error('role') is-invalid @enderror" required>
                        @foreach (['kasir' => 'Kasir', 'admin' => 'Admin'] as $nilai => $teks)
                            <option value="{{ $nilai }}" @selected(old('role', $user->role) === $nilai)>{{ $teks }}</option>
                        @endforeach
                    </select>
                    @if ($user->exists && $user->id === auth()->id())
                        <small class="text-muted">Role akunmu sendiri tidak bisa diubah.</small>
                    @endif
                    @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="password">Password <small class="text-muted">({{ $user->exists ? 'kosongkan kalau tidak diganti' : 'minimal 8 karakter' }})</small></label>
                        <input type="password" name="password" id="password" minlength="8" autocomplete="new-password"
                            class="form-control @error('password') is-invalid @enderror" @required(! $user->exists)>
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label for="password_confirmation">Ulangi password</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" minlength="8"
                            autocomplete="new-password" class="form-control" @required(! $user->exists)>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Simpan</button>
                <a href="{{ route('user.index') }}" class="btn btn-default">Batal</a>
            </div>
        </form>
    </div>
@stop
