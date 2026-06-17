<x-guest-layout>
<style>
    .card-header { text-align: center; margin-bottom: 1.75rem; }
    .card-icon {
        width: 56px; height: 56px; margin: 0 auto 1rem;
        background: linear-gradient(135deg, #22c55e, #16a34a);
        border-radius: 16px;
        display: flex; align-items: center; justify-content: center;
        box-shadow: 0 8px 20px rgba(34,197,94,0.35);
    }
    .card-title {
        font-family: 'Playfair Display', serif;
        font-size: 1.6rem; font-weight: 700; color: #111827; margin-bottom: 0.3rem;
    }
    .card-subtitle { font-size: 0.85rem; color: #6b7280; }

    .session-status {
        background: #f0fdf4; border: 1px solid #bbf7d0;
        color: #15803d; border-radius: 10px;
        padding: 0.7rem 1rem; font-size: 0.85rem;
        margin-bottom: 1.25rem;
    }

    .form-group { margin-bottom: 1.1rem; }
    .form-label {
        display: block; font-size: 0.82rem; font-weight: 600;
        color: #374151; margin-bottom: 0.4rem;
    }
    .form-input {
        width: 100%; padding: 0.7rem 0.9rem;
        background: #f9fafb;
        border: 1.5px solid #e5e7eb;
        border-radius: 10px;
        font-size: 0.9rem; color: #111827;
        font-family: 'Inter', sans-serif;
        transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
        outline: none;
    }
    .form-input:focus {
        border-color: #22c55e; background: #fff;
        box-shadow: 0 0 0 3px rgba(34,197,94,0.12);
    }
    .form-input::placeholder { color: #9ca3af; }
    .form-error { font-size: 0.78rem; color: #dc2626; margin-top: 0.3rem; }

    .input-icon-wrap { position: relative; }
    .input-icon {
        position: absolute; left: 0.8rem; top: 50%; transform: translateY(-50%);
        color: #9ca3af; pointer-events: none; display: flex;
    }
    .input-icon-wrap .form-input { padding-left: 2.4rem; }
    .password-wrap { position: relative; }
    .toggle-pw {
        position: absolute; right: 0.8rem; top: 50%; transform: translateY(-50%);
        background: none; border: none; cursor: pointer; color: #9ca3af; display: flex;
        padding: 0; transition: color 0.2s;
    }
    .toggle-pw:hover { color: #374151; }

    .remember-row {
        display: flex; align-items: center; justify-content: space-between;
        margin-bottom: 1.25rem;
    }
    .remember-label { display: flex; align-items: center; gap: 0.5rem; cursor: pointer; }
    .remember-check {
        width: 16px; height: 16px; accent-color: #22c55e; cursor: pointer;
    }
    .remember-text { font-size: 0.83rem; color: #6b7280; }
    .forgot-link {
        font-size: 0.83rem; color: #16a34a; font-weight: 500;
        text-decoration: none; transition: color 0.2s;
    }
    .forgot-link:hover { color: #15803d; text-decoration: underline; }

    .btn-submit {
        width: 100%; padding: 0.8rem;
        background: linear-gradient(135deg, #22c55e, #16a34a);
        border: none; border-radius: 10px;
        color: #fff; font-size: 0.95rem; font-weight: 600;
        font-family: 'Inter', sans-serif;
        cursor: pointer; transition: all 0.25s;
        box-shadow: 0 4px 14px rgba(34,197,94,0.4);
        display: flex; align-items: center; justify-content: center; gap: 0.5rem;
    }
    .btn-submit:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(34,197,94,0.5); }

    .divider { display: flex; align-items: center; gap: 0.75rem; margin: 1.25rem 0; }
    .divider-line { flex: 1; height: 1px; background: #e5e7eb; }
    .divider-text { font-size: 0.78rem; color: #9ca3af; white-space: nowrap; }

    .register-link { text-align: center; font-size: 0.85rem; color: #6b7280; }
    .register-link a { color: #16a34a; font-weight: 600; text-decoration: none; transition: color 0.2s; }
    .register-link a:hover { color: #15803d; text-decoration: underline; }
</style>

<div class="card-header">
    <div class="card-icon">
        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
            <polyline points="10 17 15 12 10 7"/>
            <line x1="15" y1="12" x2="3" y2="12"/>
        </svg>
    </div>
    <div class="card-title">Bienvenido de nuevo</div>
    <div class="card-subtitle">Ingresa a tu cuenta de AgroInventario</div>
</div>

@if (session('status'))
    <div class="session-status">{{ session('status') }}</div>
@endif

<form method="POST" action="{{ route('login') }}">
    @csrf

    <!-- Email -->
    <div class="form-group">
        <label class="form-label" for="email">Correo electrónico</label>
        <div class="input-icon-wrap">
            <span class="input-icon">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
            </span>
            <input id="email" name="email" type="email"
                class="form-input"
                placeholder="correo@ejemplo.com"
                value="{{ old('email') }}"
                required autofocus autocomplete="username">
        </div>
        @error('email')<div class="form-error">{{ $message }}</div>@enderror
    </div>

    <!-- Contraseña -->
    <div class="form-group">
        <label class="form-label" for="password">Contraseña</label>
        <div class="input-icon-wrap password-wrap">
            <span class="input-icon">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            </span>
            <input id="password" name="password" type="password"
                class="form-input" style="padding-right:2.8rem;"
                placeholder="Tu contraseña"
                required autocomplete="current-password">
            <button type="button" class="toggle-pw" onclick="togglePw()" title="Mostrar/ocultar">
                <svg id="eye-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
            </button>
        </div>
        @error('password')<div class="form-error">{{ $message }}</div>@enderror
    </div>

    <!-- Recordar + Olvidé -->
    <div class="remember-row">
        <label class="remember-label">
            <input id="remember_me" name="remember" type="checkbox" class="remember-check">
            <span class="remember-text">Recordarme</span>
        </label>
        @if (Route::has('password.request'))
            <a href="{{ route('password.request') }}" class="forgot-link">¿Olvidaste tu contraseña?</a>
        @endif
    </div>

    <button type="submit" class="btn-submit">
        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
        Iniciar sesión
    </button>
</form>

@if (Route::has('register'))
<div class="divider">
    <div class="divider-line"></div>
    <span class="divider-text">¿No tienes cuenta?</span>
    <div class="divider-line"></div>
</div>
<div class="register-link">
    <a href="{{ route('register') }}">Crear cuenta gratis →</a>
</div>
@endif

<script>
function togglePw() {
    const input = document.getElementById('password');
    const icon  = document.getElementById('eye-icon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.innerHTML = '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>';
    } else {
        input.type = 'password';
        icon.innerHTML = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>';
    }
}
</script>
</x-guest-layout>
