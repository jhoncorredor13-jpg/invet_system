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

    .form-group { margin-bottom: 1.1rem; }
    .form-label {
        display: block; font-size: 0.82rem; font-weight: 600;
        color: #374151; margin-bottom: 0.4rem; letter-spacing: 0.01em;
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
        border-color: #22c55e;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(34,197,94,0.12);
    }
    .form-input::placeholder { color: #9ca3af; }
    .form-error { font-size: 0.78rem; color: #dc2626; margin-top: 0.3rem; }

    .input-icon-wrap { position: relative; }
    .input-icon {
        position: absolute; left: 0.8rem; top: 50%; transform: translateY(-50%);
        color: #9ca3af; pointer-events: none;
    }
    .input-icon-wrap .form-input { padding-left: 2.4rem; }

    .btn-submit {
        width: 100%; padding: 0.8rem;
        background: linear-gradient(135deg, #22c55e, #16a34a);
        border: none; border-radius: 10px;
        color: #fff; font-size: 0.95rem; font-weight: 600;
        font-family: 'Inter', sans-serif;
        cursor: pointer; transition: all 0.25s;
        box-shadow: 0 4px 14px rgba(34,197,94,0.4);
        margin-top: 0.5rem;
        display: flex; align-items: center; justify-content: center; gap: 0.5rem;
    }
    .btn-submit:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(34,197,94,0.5); }
    .btn-submit:active { transform: translateY(0); }

    .divider { display: flex; align-items: center; gap: 0.75rem; margin: 1.25rem 0; }
    .divider-line { flex: 1; height: 1px; background: #e5e7eb; }
    .divider-text { font-size: 0.78rem; color: #9ca3af; white-space: nowrap; }

    .login-link {
        text-align: center; font-size: 0.85rem; color: #6b7280; margin-top: 1.25rem;
    }
    .login-link a {
        color: #16a34a; font-weight: 600; text-decoration: none; transition: color 0.2s;
    }
    .login-link a:hover { color: #15803d; text-decoration: underline; }

    .row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 0.85rem; }
    @media (max-width: 480px) { .row-2 { grid-template-columns: 1fr; } }

    .strength-bar { display: flex; gap: 3px; margin-top: 0.4rem; }
    .strength-seg { flex: 1; height: 3px; background: #e5e7eb; border-radius: 2px; transition: background 0.3s; }
    .strength-label { font-size: 0.72rem; color: #9ca3af; margin-top: 0.25rem; }
</style>

<div class="card-header">
    <div class="card-icon">
        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
            <circle cx="9" cy="7" r="4"/>
            <line x1="19" y1="8" x2="19" y2="14"/>
            <line x1="22" y1="11" x2="16" y2="11"/>
        </svg>
    </div>
    <div class="card-title">Crear cuenta</div>
    <div class="card-subtitle">Regístrate para acceder al sistema agrícola</div>
</div>

<form method="POST" action="{{ route('register') }}">
    @csrf

    <!-- Nombre -->
    <div class="form-group">
        <label class="form-label" for="name">Nombre completo</label>
        <div class="input-icon-wrap">
            <span class="input-icon">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            </span>
            <input id="name" name="name" type="text"
                class="form-input"
                placeholder="Ej. Juan García"
                value="{{ old('name') }}"
                required autofocus autocomplete="name">
        </div>
        @error('name')<div class="form-error">{{ $message }}</div>@enderror
    </div>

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
                required autocomplete="username">
        </div>
        @error('email')<div class="form-error">{{ $message }}</div>@enderror
    </div>

    <!-- Contraseñas -->
    <div class="row-2">
        <div class="form-group" style="margin-bottom:0">
            <label class="form-label" for="password">Contraseña</label>
            <div class="input-icon-wrap">
                <span class="input-icon">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                </span>
                <input id="password" name="password" type="password"
                    class="form-input"
                    placeholder="Mínimo 8 caracteres"
                    required autocomplete="new-password"
                    oninput="checkStrength(this.value)">
            </div>
            <div class="strength-bar">
                <div class="strength-seg" id="s1"></div>
                <div class="strength-seg" id="s2"></div>
                <div class="strength-seg" id="s3"></div>
                <div class="strength-seg" id="s4"></div>
            </div>
            <div class="strength-label" id="slabel"></div>
            @error('password')<div class="form-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-group" style="margin-bottom:0">
            <label class="form-label" for="password_confirmation">Confirmar contraseña</label>
            <div class="input-icon-wrap">
                <span class="input-icon">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                </span>
                <input id="password_confirmation" name="password_confirmation" type="password"
                    class="form-input"
                    placeholder="Repite la contraseña"
                    required autocomplete="new-password">
            </div>
            @error('password_confirmation')<div class="form-error">{{ $message }}</div>@enderror
        </div>
    </div>

    <button type="submit" class="btn-submit" style="margin-top:1.5rem;">
        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/></svg>
        Crear mi cuenta
    </button>
</form>

<div class="divider">
    <div class="divider-line"></div>
    <span class="divider-text">¿Ya tienes cuenta?</span>
    <div class="divider-line"></div>
</div>

<div class="login-link">
    <a href="{{ route('login') }}">Iniciar sesión →</a>
</div>

<script>
function checkStrength(pw) {
    const segs = [document.getElementById('s1'),document.getElementById('s2'),document.getElementById('s3'),document.getElementById('s4')];
    const label = document.getElementById('slabel');
    let score = 0;
    if (pw.length >= 8) score++;
    if (/[A-Z]/.test(pw)) score++;
    if (/[0-9]/.test(pw)) score++;
    if (/[^A-Za-z0-9]/.test(pw)) score++;
    const colors = ['#ef4444','#f59e0b','#22c55e','#16a34a'];
    const labels = ['Muy débil','Débil','Buena','Fuerte'];
    segs.forEach((s,i) => s.style.background = i < score ? colors[score-1] : '#e5e7eb');
    label.textContent = pw.length ? labels[score-1] || '' : '';
    label.style.color = score > 0 ? colors[score-1] : '#9ca3af';
}
</script>
</x-guest-layout>
