<!DOCTYPE html>
<html>
<head>
    <title>Login</title>

    <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

    <link
    rel="stylesheet"
    href="{{ asset('css/login.css') }}">

    <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>
<body>

<div class="container">

    <div class="row justify-content-center align-items-center min-vh-100">

        <div class="col-md-5">

            <div class="card shadow login-card">

                <div class="login-header">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo Sekolah" class="logo">

                    <h2>
                        SIMON 7 KAIH
                    </h2>

                    <h6 class="mb-0">
                        Sistem Monitoring 7 Kebiasaan Anak Indonesia Hebat
                    </h6>

                   <br> <p>SLB-B PRIMA BHAKTI MULIA</p>

                </div>

                <div class="card-body p-4">

                    @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

<form action="/login" method="POST">
    @csrf

    <div class="mb-3">
        <label class="form-label">
            Email
        </label>

        <input
            type="email"
            name="email"
            class="form-control"
            placeholder="Masukkan email"
            required
        >
    </div>

    <div class="mb-3">
        <label class="form-label">
            Password
        </label>

        <div class="password-wrapper">

            <input
                type="password"
                name="password"
                id="password"
                class="form-control"
                placeholder="Masukkan password"
                required
            >

            <button
                type="button"
                class="password-toggle"
                onclick="togglePassword()"
            >
                <i
                    id="eyeIcon"
                    class="bi bi-eye"
                ></i>
            </button>

        </div>
    </div>

    <button
        type="submit"
        class="btn btn-primary w-100 btn-login"
    >
        Masuk
    </button>

</form>

                </div>

            </div>

        </div>

    </div>

</div>

<script>

function togglePassword()
{
    const password =
        document.getElementById('password');

    const eye =
        document.getElementById('eyeIcon');

    if(password.type === 'password')
    {
        password.type = 'text';

        eye.classList.remove('bi-eye');
        eye.classList.add('bi-eye-slash');
    }
    else
    {
        password.type = 'password';

        eye.classList.remove('bi-eye-slash');
        eye.classList.add('bi-eye');
    }
}

</script>

</body>
</html>