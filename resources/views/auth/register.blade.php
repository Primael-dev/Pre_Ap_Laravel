<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription — Présence App</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #DADEE1;
            --surface: #FFFFFF;
            --border: #C8CDD1;
            --primary: #09C8EA;
            --primary-dark: #07A8C5;
            --primary-light: #E0F9FC;
            --success: #6ECC8E;
            --success-light: #F0FBF4;
            --danger: #E57373;
            --danger-light: #FDECEA;
            --text: #111111;
            --muted: #666666;
            --shadow: 0 4px 24px rgba(0,0,0,0.08);
            --radius-sm: 8px;
            --radius-md: 10px;
            --radius-lg: 12px;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            background: var(--bg);
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1.5rem;
        }

        .register-wrapper { width: 100%; max-width: 640px; }

        .logo { text-align: center; margin-bottom: 2rem; }
        .logo-icon {
            width: 58px; height: 58px;
            background: var(--primary);
            border-radius: var(--radius-lg);
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 1rem;
            box-shadow: 0 4px 16px rgba(9,200,234,0.3);
        }
        .logo h1 { font-size: 1.4rem; font-weight: 700; color: var(--text); letter-spacing: -0.02em; }
        .logo p { color: var(--muted); font-size: 0.85rem; margin-top: 0.25rem; }

        .card {
            background: var(--surface);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow);
            padding: 2rem;
            border: 1px solid var(--border);
        }
        .card h2 { font-size: 1.1rem; font-weight: 700; color: var(--text); margin-bottom: 1.5rem; }

        .alert { padding: 0.8rem 1rem; border-radius: var(--radius-sm); margin-bottom: 1rem; font-size: 0.85rem; font-weight: 500; border: 1px solid; }
        .alert-success { background: var(--success-light); color: #2E9E56; border-color: #B7E8C8; }
        .alert-error { background: var(--danger-light); color: var(--danger); border-color: #F5C6C6; }

        /* Grilles */
        .row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        .row-3 { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }

        .form-group { margin-bottom: 1.1rem; }
        label {
            display: block; font-size: 0.78rem; font-weight: 600;
            color: var(--muted); text-transform: uppercase;
            letter-spacing: 0.06em; margin-bottom: 0.4rem;
        }
        input {
            width: 100%; padding: 0.72rem 0.95rem;
            border-radius: var(--radius-sm);
            border: 1.5px solid var(--border);
            font-family: 'DM Sans', sans-serif;
            font-size: 0.9rem; color: var(--text);
            background: #FAFAFA;
            transition: border-color 0.2s, box-shadow 0.2s;
            outline: none;
        }
        input::placeholder { color: #C8CDD1; }
        input:focus {
            border-color: var(--primary-dark);
            box-shadow: 0 0 0 3px rgba(9,200,234,0.15);
            background: white;
        }
        input.is-invalid { border-color: var(--danger); }
        .invalid-feedback { color: var(--danger); font-size: 0.78rem; font-weight: 500; margin-top: 0.3rem; display: block; }

        /* Séparateur de section */
        .section-divider {
            font-size: 0.72rem;
            font-weight: 600;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.08em;
            padding: 0.5rem 0;
            margin-bottom: 0.5rem;
            border-bottom: 1px solid var(--border);
        }

        .password-wrapper { position: relative; }
        .password-wrapper input { padding-right: 2.8rem; }
        .toggle-pwd {
            position: absolute; right: 0.8rem; top: 50%;
            transform: translateY(-50%);
            background: none; border: none; cursor: pointer;
            padding: 0; display: flex; align-items: center;
            color: var(--muted); transition: color 0.2s;
        }
        .toggle-pwd:hover { color: var(--text); }

        .btn-submit {
            width: 100%; padding: 0.78rem;
            border-radius: var(--radius-sm);
            border: none;
            background: var(--primary);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            font-weight: 600; font-size: 0.95rem;
            cursor: pointer; margin-top: 0.5rem;
            transition: background 0.2s, transform 0.1s;
            box-shadow: 0 2px 8px rgba(9,200,234,0.3);
        }
        .btn-submit:hover { background: var(--primary-dark); }
        .btn-submit:active { transform: scale(0.99); }

        .divider {
            display: flex; align-items: center; gap: 1rem;
            margin: 1.5rem 0; color: var(--muted); font-size: 0.8rem;
        }
        .divider::before, .divider::after { content: ''; flex: 1; height: 1px; background: var(--border); }

        .login-link { text-align: center; font-size: 0.875rem; color: var(--muted); }
        .login-link a { color: var(--text); font-weight: 600; text-decoration: none; border-bottom: 1px solid var(--muted); padding-bottom: 1px; transition: border-color 0.2s; }
        .login-link a:hover { border-color: var(--text); }

        @media (max-width: 560px) {
            .row-2 { grid-template-columns: 1fr; }
            .row-3 { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<div class="register-wrapper">
    <div class="logo">
        <div class="logo-icon">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                <rect x="3" y="4" width="18" height="18" rx="2"/>
                <path d="M16 2v4M8 2v4M3 10h18"/>
            </svg>
        </div>
        <h1>Présence App</h1>
        <p>Créez votre compte employé</p>
    </div>

    <div class="card">
        <h2>Inscription</h2>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-error">
                <ul style="list-style:none;padding:0;margin:0;">
                    @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register.post') }}">
            @csrf

            {{-- Ligne 1 : Prénom + Nom --}}
            <div class="row-2">
                <div class="form-group">
                    <label for="first_name">Prénom</label>
                    <input type="text" id="first_name" name="first_name"
                           value="{{ old('first_name') }}" placeholder="Jean"
                           class="{{ $errors->has('first_name') ? 'is-invalid' : '' }}"
                           required autofocus>
                    @error('first_name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label for="last_name">Nom</label>
                    <input type="text" id="last_name" name="last_name"
                           value="{{ old('last_name') }}" placeholder="Dupont"
                           class="{{ $errors->has('last_name') ? 'is-invalid' : '' }}"
                           required>
                    @error('last_name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
            </div>

            {{-- Ligne 2 : Username + Email --}}
            <div class="row-2">
                <div class="form-group">
                    <label for="username">Nom d'utilisateur</label>
                    <input type="text" id="username" name="username"
                           value="{{ old('username') }}" placeholder="jean.dupont"
                           class="{{ $errors->has('username') ? 'is-invalid' : '' }}"
                           required>
                    @error('username')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label for="email">Adresse email</label>
                    <input type="email" id="email" name="email"
                           value="{{ old('email') }}" placeholder="jean@entreprise.com"
                           class="{{ $errors->has('email') ? 'is-invalid' : '' }}"
                           required>
                    @error('email')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
            </div>

            {{-- Ligne 3 : Département + Téléphone --}}
            <div class="row-2">
                <div class="form-group">
                    <label for="department">Département</label>
                    <input type="text" id="department" name="department"
                           value="{{ old('department') }}" placeholder="Informatique">
                </div>
                <div class="form-group">
                    <label for="phone">Téléphone</label>
                    <input type="text" id="phone" name="phone"
                           value="{{ old('phone') }}" placeholder="+229 XX XX XX XX">
                </div>
            </div>

            {{-- Ligne 4 : Mot de passe + Confirmation --}}
            <div class="row-2">
                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <div class="password-wrapper">
                        <input type="password" id="password" name="password"
                               placeholder="••••••••"
                               class="{{ $errors->has('password') ? 'is-invalid' : '' }}"
                               required>
                        <button type="button" class="toggle-pwd" id="icon1" onclick="toggle('password','icon1')">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                    @error('password')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label for="password_confirmation">Confirmation</label>
                    <div class="password-wrapper">
                        <input type="password" id="password_confirmation" name="password_confirmation"
                               placeholder="••••••••" required>
                        <button type="button" class="toggle-pwd" id="icon2" onclick="toggle('password_confirmation','icon2')">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn-submit">Créer mon compte</button>
        </form>

        <div class="divider">ou</div>

        <div class="login-link">
            Déjà un compte ? <a href="{{ route('login') }}">Se connecter</a>
        </div>
    </div>
</div>

<script>
const eyeOpen = `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>`;
const eyeClosed = `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/></svg>`;

function toggle(inputId, btnId) {
    const input = document.getElementById(inputId);
    const btn = document.getElementById(btnId);
    if (input.type === 'password') { input.type = 'text'; btn.innerHTML = eyeClosed; }
    else { input.type = 'password'; btn.innerHTML = eyeOpen; }
}
</script>

</body>
</html>