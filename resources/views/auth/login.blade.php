<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso Administrativo - COOP. MINERA ROSARIO</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        .login-container {
            max-width: 400px;
            margin: 80px auto;
            padding: 30px;
            background: #112233; /* El azul marino de tu web */
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
            border-top: 5px solid #d4af37; /* Detalle en oro */
            color: #ffffff;
        }
        .login-container h2 {
            text-align: center;
            color: #d4af37;
            margin-bottom: 25px;
        }
        .btn-login {
            background-color: #d4af37;
            color: #112233;
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 4px;
            font-weight: bold;
            cursor: pointer;
            font-size: 16px;
            margin-top: 15px;
            transition: 0.3s;
        }
        .btn-login:hover {
            background-color: #bfa030;
        }
        .error-box {
            background-color: #ff6b6b;
            color: white;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 20px;
            font-size: 14px;
        }
    </style>
</head>
<body style="background-color: #f4f4f4;">

    <div class="login-container">
        <h2>Panel de Control</h2>
        
        <!-- Alertas de error contra intrusos -->
        @if($errors->any())
            <div class="error-box">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ url('/login') }}" method="POST">
            <!-- BUENA PRÁCTICA: Token obligatorio contra ataques CSRF -->
            @csrf 

            <div class="campo-form">
                <label for="email" style="color: #ffffff;">Correo Electrónico:</label>
                <input type="email" id="email" name="email" required placeholder="pabloangel451@gmail.com" value="{{ old('email') }}">
            </div>

            <div class="campo-form">
                <label for="password" style="color: #ffffff;">Contraseña:</label>
                <input type="password" id="password" name="password" required placeholder="******">
            </div>

            <button type="submit" class="btn-login">Iniciar Sesión</button>
        </form>
    </div>

</body>
</html>
