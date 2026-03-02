@extends('layouts.app')

@section('content')
<div style="display: flex; justify-content: center; align-items: center; min-height: 80vh;">
    <div class="card glass" style="width: 100%; max-width: 400px;">
        <div style="text-align: center; margin-bottom: 2rem;">
            <h2 style="font-size: 1.875rem; font-weight: 800; margin-bottom: 0.5rem;">Welcome back</h2>
            <p style="color: var(--text-muted);">Sign in to your tenant account</p>
        </div>

        @if ($errors->any())
            <div class="alert" style="background: rgba(239, 68, 68, 0.1); color: var(--error); border: 1px solid var(--error);">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" name="email" id="email" class="input" placeholder="name@company.com" required value="{{ old('email') }}">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" class="input" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;">Sign In</button>
        </form>

        <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid var(--border); text-align: center; font-size: 0.875rem; color: var(--text-muted);">
            <p>Demo Accounts:</p>
            <p style="margin-top: 0.5rem; font-family: monospace;">admin@companya.com / password</p>
            <p style="font-family: monospace;">admin@companyb.com / password</p>
        </div>
    </div>
</div>
@endsection
