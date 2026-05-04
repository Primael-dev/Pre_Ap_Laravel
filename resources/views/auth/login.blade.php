<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — Présence App</title>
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
            padding: 1.5rem;
        }

        .login-wrapper { width: 100%; max-width: 420px; }

        .logo { text-align: center; margin-bottom: 2rem; }
        .logo-icon {
            width: 58px; height: 58px;
            background: var(--primary);
            border-radius: var(--radius-lg);
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 1rem;
            box-shadow: 0 4px 16px rgba(185,216,225,0.5);
        }
        .logo h1 {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--text);
            letter-spacing: -0.02em;
        }
        .logo p { color: var(--muted); font-size: 0.85rem; margin-top: 0.25rem; }

        .card {
            background: var(--surface);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow);
            padding: 2rem;
            border: 1px solid var(--border);
        }
        .card h2 {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 1.5rem;
        }

        .alert {
            padding: 0.8rem 1rem;
            border-radius: var(--radius-sm);
            margin-bottom: 1rem;
            font-size: 0.85rem;
            font-weight: 500;
            border: 1px solid;
        }
        .alert-error { background: var(--danger-light); color: var(--danger); border-color: #F5C6C6; }
        .alert-success { background: var(--success-light); color: #2E9E56; border-color: #B7E8C8; }

        .form-group { margin-bottom: 1.1rem; }
        label {
            display: block;
            font-size: 0.78rem;
            font-weight: 600;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.06em;
            margin-bottom: 0.4rem;
        }
        input {
            width: 100%;
            padding: 0.72rem 0.95rem;
            border-radius: var(--radius-sm);
            border: 1.5px solid var(--border);
            font-family: 'DM Sans', sans-serif;
            font-size: 0.9rem;
            color: var(--text);
            background: #FAFAFA;
            transition: border-color 0.2s, box-shadow 0.2s;
            outline: none;
        }
        input::placeholder { color: #C8CDD1; }
        input:focus {
            border-color: var(--primary-dark);
            box-shadow: 0 0 0 3px rgba(185,216,225,0.3);
            background: white;
        }

        .password-wrapper { position: relative; }
        .password-wrapper input { padding-right: 2.8rem; }
        .toggle-password {
            position: absolute; right: 0.8rem; top: 50%;
            transform: translateY(-50%);
            background: none; border: none; cursor: pointer;
            color: var(--muted); padding: 0;
            display: flex; align-items: center;
            transition: color 0.2s;
        }
        .toggle-password:hover { color: var(--text); }
        .toggle-password svg { width: 18px; height: 18px; }

        .btn-submit {
            width: 100%;
            padding: 0.78rem;
            border-radius: var(--radius-sm);
            border: none;
            background: var(--primary);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            margin-top: 0.5rem;
            transition: background 0.2s, transform 0.1s;
            box-shadow: 0 2px 8px rgba(185,216,225,0.4);
        }
        .btn-submit:hover { background: var(--primary-dark); }
        .btn-submit:active { transform: scale(0.99); }

        .divider {
            display: flex; align-items: center; gap: 1rem;
            margin: 1.5rem 0; color: var(--muted); font-size: 0.8rem;
        }
        .divider::before, .divider::after {
            content: ''; flex: 1; height: 1px; background: var(--border);
        }

        .register-link { text-align: center; font-size: 0.875rem; color: var(--muted); }
        .register-link a { color: var(--text); font-weight: 600; text-decoration: none; border-bottom: 1px solid var(--muted); padding-bottom: 1px; transition: border-color 0.2s; }
        .register-link a:hover { border-color: var(--text); }
    </style>
</head>
<body>

<div class="login-wrapper">
    <div class="logo">
        <div class="logo-icon">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                <rect x="3" y="4" width="18" height="18" rx="2"/>
                <path d="M16 2v4M8 2v4M3 10h18"/>
            </svg>
        </div>
        <h1>Présence App</h1>
        <p>Gestion de présence en entreprise</p>
    </div>

    <div class="card">
        <h2>Connexion</h2>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            @foreach($errors->all() as $error)
                <div class="alert alert-error">{{ $error }}</div>
            @endforeach
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf

            <div class="form-group">
                <label>Adresse email</label>
                <input type="email" name="email" placeholder="votre@email.com"
                    value="{{ old('email') }}" required autofocus>
            </div>

            <div class="form-group">
                <label>Mot de passe</label>
                <div class="password-wrapper">
                    <input type="password" name="password" id="password"
                        placeholder="••••••••" required>
                    <button type="button" class="toggle-password" onclick="togglePassword()">
                        <svg id="icon-eye" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        <svg id="icon-eye-off" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display:none;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/>
                        </svg>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-submit">Se connecter</button>
        </form>

        <div class="divider">ou</div>

        <div class="register-link">
            Pas encore de compte ? <a href="{{ route('register') }}">S'inscrire</a>
        </div>
    </div>
</div>

<script>
function togglePassword() {
    const input = document.getElementById('password');
    const eyeOpen = document.getElementById('icon-eye');
    const eyeOff = document.getElementById('icon-eye-off');
    if (input.type === 'password') {
        input.type = 'text';
        eyeOpen.style.display = 'none';
        eyeOff.style.display = 'block';
    } else {
        input.type = 'password';
        eyeOpen.style.display = 'block';
        eyeOff.style.display = 'none';
    }
}
</script>

</body>
</html>