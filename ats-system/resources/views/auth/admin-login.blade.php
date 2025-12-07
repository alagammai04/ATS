<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body,
        html {
            margin: 0;
            padding: 0;
            height: 100%;
            overflow: hidden;
            font-family: 'Segoe UI', sans-serif;
        }

        .login-container {
            display: flex;
            height: 100vh;
            background: url('../images/home-login.png') no-repeat right center;
            background-size: cover;
            position: relative;
                justify-content: center;  /* Center horizontally */
    align-items: center;      /* Center vertically */

        }

        .login-box {
            background-color: rgba(255, 255, 255, 0.95);
            padding: 40px 30px;
            width: 380px;
            max-height: 480px;
            border-radius: 12px;
            box-shadow: 0 0 25px rgba(0, 0, 0, 0.15);
            
    animation: fadeInUp 0.8s ease-out; /* changed animation */
}

/* New animation for smooth effect */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

        .form-title {
            text-align: center;
            font-weight: 600;
            margin-bottom: 30px;
            font-size: 30px;
            font-weight: 700;
        }

        .form-control:focus {
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
        }

        .eye-icon {
            position: absolute;
            right: 12px;
            top: 40px;
            cursor: pointer;
        }

        .position-relative {
            position: relative;
        }

        .custom-login-btn {
            background-color: #200b4d;
            color: white;
            border: none;
            padding: 12px;
            font-weight: bold;
            font-family: 'Poppins', sans-serif;
            border-radius: 6px;
            transition: all 0.3s ease-in-out;

            position: relative;
            overflow: hidden;
        }

        .custom-login-btn::before {
            content: '';
            position: absolute;
            left: -75%;
            top: 0;
            width: 50%;
            height: 100%;
            background: rgba(255, 255, 255, 0.2);
            transform: skewX(-20deg);
            transition: all 0.5s ease;
        }

        .custom-login-btn:hover::before {
            left: 125%;
        }

        .custom-login-btn:hover {
            background-color: #200b4d;
            box-shadow: 0 6px 20px #200b4d;
            transform: translateY(-2px);
        }

        .form-floating-custom {
            position: relative;
            font-family: 'Poppins', sans-serif;
        }

        .form-control-custom {
            width: 100%;
            padding: 14px 16px 14px 12px;
            font-size: 1rem;
            border: 1px solid #ccc;
            border-radius: 8px;
            outline: none;
            background: #fff;
            transition: all 0.3s ease;
        }

        .form-control-custom:focus {
            border-color: #200b4d;
            box-shadow: 0 0 0 4px rgba(185, 45, 49, 0.15);
        }

        .form-floating-custom label {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: white;
            padding: 0 6px;
            color: #888;
            font-size: 0.95rem;
            transition: all 0.2s ease;
            pointer-events: none;
        }

        .form-control-custom:focus+label,
        .form-control-custom:not(:placeholder-shown)+label {
            top: 1px;
            font-size: 0.75rem;
            color: #B92D31;
        }

        .eye-icon {
            position: absolute;
            top: 50%;
            right: 14px;
            transform: translateY(-50%);
            cursor: pointer;
            color: #888;
            font-size: 1.1rem;
            transition: color 0.3s;
        }

        .eye-icon:hover {
            color: #B92D31;
        }

        #red-glow {
            position: fixed;
            width: 2px;
            height: 2px;
            background: radial-gradient(circle, rgba(18, 5, 41, 0.9) 20%, rgba(185, 45, 49, 0.1) 80%);
            border-radius: 50%;
            pointer-events: none;
            mix-blend-mode: multiply;
            /* Stronger effect on white */
            box-shadow:
                0 0 60px 30px rgba(239, 29, 36, 0.7),
                0 0 120px 60px rgba(245, 5, 13, 0.3);
            z-index: 9999;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            transition: top 3s ease, left 3s ease;
        }
    </style>
</head>

<body>
    <div id="red-glow"></div>
    
    <script>
        const glow = document.getElementById('red-glow');

        function moveGlow() {
            const vw = window.innerWidth;
            const vh = window.innerHeight;

            const x = Math.random() * (vw - 100); // prevent overflow
            const y = Math.random() * (vh - 100);

            glow.style.left = `${x}px`;
            glow.style.top = `${y}px`;
        }

        setInterval(moveGlow, 3000); // move every 3 seconds
    </script>
    



    <div class="login-container">
        <div class="login-box">
            <h4 class="form-title">Admin Login</h4>
            <form method="POST" action="{{ route('admin.login.submit') }}">
                @csrf
                <div class="form-floating-custom mb-4">
                    <input type="email" id="loginEmail" name="email" class="form-control-custom" placeholder="Email"
                        required autofocus />
                    <label for="loginEmail">Email Address</label>
                    @error('email')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-floating-custom mb-4 position-relative">
                    <input type="password" id="loginPassword" name="password" class="form-control-custom"
                        placeholder="Password" required />
                    <label for="loginPassword">Password</label>
                    <i class="bi bi-eye-slash eye-icon" id="togglePassword"></i>
                    @error('password')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="custom-login-btn w-100 mt-2">Login</button>

            </form>
        </div>
    </div>

    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const passwordInput = document.querySelector('#loginPassword');

        togglePassword.addEventListener('click', function () {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.classList.toggle('bi-eye');
            this.classList.toggle('bi-eye-slash');
        });
    </script>

</body>

</html>