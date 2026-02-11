<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion | Administration SNAM</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <style>
        :root {
            --vert-snam: #009A44;
            --orange-snam: #FF8200;
            --gris-fonce: #343a40;
        }

        body {
            background-color: #f8f9fa;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .login-card {
            background: #fff;
            border-bottom: 5px solid var(--vert-snam);
            border-radius: 6px;
            padding: 40px;
            width: 100%;
            max-width: 500px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .login-header .icon-box {
            background: #f8f9fa;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            color: var(--vert-snam);
            font-size: 1.5rem;
            border: 2px solid #eee;
        }

        .login-card h3 {
            font-weight: 700;
            color: var(--gris-fonce);
            font-size: 1.6rem;
            margin-bottom: 5px;
        }

        .login-card p {
            color: #6c757d;
            font-size: 0.9rem;
        }

        .form-label {
            font-weight: 600;
            color: var(--gris-fonce);
            font-size: 0.9rem;
        }

        .form-control {
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #ddd;
            transition: all 0.3s;
        }

        .form-control:focus {
            border-color: var(--vert-snam);
            box-shadow: 0 0 0 0.25rem rgba(0, 154, 68, 0.1);
        }

        .btn-login {
            background: var(--vert-snam);
            color: white;
            border: none;
            padding: 12px;
            font-weight: 700;
            border-radius: 8px;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: 0.3s;
            margin-top: 10px;
        }

        .btn-login:hover {
            background: var(--orange-snam);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 130, 0, 0.3);
        }

        .footer-text {
            text-align: center;
            margin-top: 20px;
            font-size: 0.8rem;
            color: rgba(255,255,255,0.7);
        }
    </style>
</head>
<body>

<div class="wrapper">
    <div class="login-card">
        <div class="login-header">
            <div class="icon-box">
                <i class="fas fa-user-shield"></i>
            </div>
            <h3>Espace Admin</h3>
            <p>Connectez-vous pour gérer votre plateforme</p>
        </div>

        @include('layouts.message')

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Adresse Email</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-envelope text-muted"></i></span>
                    <input type="email" name="email" class="form-control border-start-0" placeholder="admin@snam.com" required autofocus>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Mot de passe</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-lock text-muted"></i></span>
                    <input type="password" name="password" class="form-control border-start-0" placeholder="••••••••" required>
                </div>
            </div>

            <button type="submit" class="btn btn-login w-100">
                <i class="fas fa-sign-in-alt me-2"></i> Connexion
            </button>
        </form>
    </div>
    
    <div class="footer-text">
        &copy; {{ date('Y') }} SNAM - Système de Gestion Intégré
    </div>
</div>

</body>
</html>