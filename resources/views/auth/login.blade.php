<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - {{ env('COLLEGE_NAME_SHORT') }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #eef2f7, #dfe9f3);
            font-family: 'Poppins', sans-serif;
        }

        .login-card {
            width: 100%;
            max-width: 380px;
            padding: 35px 30px;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
            transition: 0.3s;
        }

        .login-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15);
        }

        .logo {
            display: block;
            margin: 0 auto 10px;
        }

        .title {
            font-weight: 600;
            text-align: center;
            margin-top: 5px;
        }

        .subtitle {
            text-align: center;
            font-size: 13px;
            color: #6c757d;
            margin-bottom: 25px;
        }

        .form-floating input {
            border-radius: 10px;
            height: 50px;
        }

        .form-floating label {
            font-size: 14px;
        }

        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.15);
        }

        .btn-login {
            height: 50px;
            border-radius: 10px;
            font-weight: 500;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            border: none;
            transition: 0.3s;
            color: #fff;
        }

        .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.35);
            color: #fff;
        }

        .form-control.is-invalid {
            border-color: #dc3545;
            box-shadow: 0 0 0 2px rgba(220,53,69,0.15);
        }

        .invalid-feedback {
            font-size: 13px;
            margin-top: 5px;
        }

        .alert {
            border-radius: 10px;
            font-size: 14px;
        }
    </style>
</head>

<body>

    <div class="login-card">

        {{-- @if ($errors->any())
            <div class="alert alert-danger text-center" id="error-alert">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>

            <script>
                setTimeout(() => {
                    document.getElementById('error-alert').style.display = 'none';
                }, 3000);
            </script>
        @endif --}}

        <img src="{{ asset('images/' . env('COLLEGE_IMAGE')) }}" class="logo" width="70">

        <div class="title">Admin Login</div>
        <div class="subtitle">Manage your institute dashboard</div>

        <form method="POST" action="{{ route('admin.login.post') }}">
            @csrf

            <!-- Email -->
            <div class="form-floating mb-3">
                <input type="email" name="email" id="email" placeholder="Email" value="{{ old('email') }}"
                    class="form-control @error('email') is-invalid @enderror" required>
                <label for="email">Email address</label>

                @error('email')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Password -->
            <div class="form-floating mb-3">
                <input type="password" name="password" id="password" placeholder="Password"
                    class="form-control @error('password') is-invalid @enderror" required>
                <label for="password">Password</label>

                @error('password')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <button class="btn btn-login w-100">Sign in</button>
        </form>

    </div>

</body>

</html>
