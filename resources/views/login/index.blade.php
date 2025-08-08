@extends('layouts.login.app')

@section('title', 'Login')

@section('content')
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="brand-icon">
                    <i class="fas fa-book-open"></i>
                </div>
                <h1>Manhwa343</h1>
                <p>Your Personal Manhwa Library</p>
            </div>

            <form method="POST" action="/verify" class="login-form" id="loginForm">
                <div class="form-group">
                    <label for="username" class="form-label">
                        <i class="fas fa-user me-2"></i>Username
                    </label>
                    <input type="text" class="form-control" id="username" placeholder="Enter your username"
                        autocomplete="username">
                    <p class="field-alert" id="username-alert">this field is required</p>
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">
                        <i class="fas fa-lock me-2"></i>Password
                    </label>
                    <div class="password-field">
                        <input type="password" class="form-control" id="password" placeholder="Enter your password"
                            autocomplete="current-password">
                        <button type="button" class="password-toggle" onclick="togglePassword()"
                            aria-label="Toggle password visibility">
                            <i class="fas fa-eye" id="passwordIcon"></i>
                        </button>
                    </div>
                    <p class="field-alert" id="password-alert">this field is required</p>
                </div>

                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-primary btn-lg" id="submitBtn">
                        <i class="fas fa-sign-in-alt me-2"></i>Sign In
                    </button>
                </div>
            </form>

            <div class="login-footer">
                <small>Self-hosted • Secure • Private</small>
            </div>
        </div>
    </div>
@endsection
