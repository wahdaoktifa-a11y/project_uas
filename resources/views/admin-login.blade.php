@extends('layouts.app')

@section('title', 'Admin Login - Viyu Art Project')

@section('content')
    <section class="hero">
        <h1>Login Admin</h1>
        <p>Masuk dengan kredensial admin untuk mengakses dashboard dan pengaturan keamanan.</p>
    </section>

    <div class="d-flex justify-content-center" style="margin-top: 1.5rem;">
        <div class="card" style="max-width: 520px; width:100%; padding:1.25rem 1.5rem;">
        <form method="post" action="{{ route('admin.authenticate') }}">
            @csrf
            <div class="form-grid">
                <div class="form-field" style="grid-column: 1 / -1;">
                    <label for="username">Username atau Email</label>
                    <input id="username" type="text" name="username" value="{{ old('username') }}" class="form-control" required>
                    @error('username') <div class="field-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-field" style="grid-column: 1 / -1;">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" class="form-control" required>
                    @error('password') <div class="field-error">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Masuk</button>
                <a href="{{ route('home') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
        </div>
    </div>
@endsection
