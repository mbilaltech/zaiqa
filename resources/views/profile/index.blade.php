@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
<div class="row">
    <div class="col-md-6 offset-md-3">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Account Information</h5>
            </div>
            <div class="card-body">
                <div class="mb-4">
                    <p class="mb-1 text-muted small text-uppercase">Full Name</p>
                    <h5 class="text-white">{{ $user->name }}</h5>
                </div>
                <div class="mb-4">
                    <p class="mb-1 text-muted small text-uppercase">Email Address</p>
                    <h5 class="text-white">{{ $user->email }}</h5>
                </div>
                <div class="mb-4">
                    <p class="mb-1 text-muted small text-uppercase">Role</p>
                    <span class="badge bg-orange">{{ strtoupper(str_replace('_', ' ', $user->role)) }}</span>
                </div>

                <hr class="border-secondary my-4">

                <h5 class="mb-3">Change Password</h5>
                <form action="{{ route('profile.password') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Current Password</label>
                        <input type="password" class="form-control" name="current_password" required>
                        @error('current_password') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">New Password</label>
                        <input type="password" class="form-control" name="new_password" required>
                        @error('new_password') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Confirm New Password</label>
                        <input type="password" class="form-control" name="new_password_confirmation" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 mt-2">Update Password</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
