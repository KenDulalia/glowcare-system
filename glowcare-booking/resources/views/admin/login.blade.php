<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GlowCare Admin Login</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f7f3ef;
            color: #1f2933;
        }

        .page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            border: 1px solid #e4ddd5;
            border-radius: 8px;
            padding: 32px;
            box-shadow: 0 16px 40px rgba(31, 41, 51, 0.08);
        }

        h1 {
            margin: 0 0 12px;
            font-size: 32px;
            line-height: 1.1;
        }

        p {
            margin: 0 0 24px;
            color: #4b5563;
            font-size: 16px;
            line-height: 1.5;
        }

        form {
            display: grid;
            gap: 16px;
        }

        label {
            display: grid;
            gap: 8px;
            color: #374151;
            font-size: 14px;
            font-weight: 700;
        }

        input {
            width: 100%;
            box-sizing: border-box;
            border: 1px solid #d6cec6;
            border-radius: 6px;
            padding: 12px 14px;
            font: inherit;
        }

        button {
            border: 0;
            border-radius: 6px;
            padding: 12px 16px;
            background: #111827;
            color: #ffffff;
            cursor: pointer;
            font: inherit;
            font-weight: 700;
        }

        .notice {
            margin: 0 0 20px;
            border: 1px solid #9bd3b0;
            border-radius: 6px;
            padding: 12px 14px;
            background: #eefaf2;
            color: #166534;
            font-size: 14px;
            font-weight: 700;
        }

        .error {
            color: #b42318;
            font-size: 14px;
            font-weight: 700;
        }
    </style>
</head>
<body>
    <main class="page">
        <section class="login-card">
            <h1>Admin Login</h1>
            <p>Enter the admin password to manage appointment requests.</p>

            @if (session('success'))
                <div class="notice">{{ session('success') }}</div>
            @endif

            <form action="/admin/login" method="POST">
                @csrf

                <label>
                    Password
                    <input type="password" name="password">
                    @error('password')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </label>

                <button type="submit">Log In</button>
            </form>
        </section>
    </main>
</body>
</html>
