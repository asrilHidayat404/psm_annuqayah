<!DOCTYPE html>
<html lang="en-US" dir="ltr">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Login | {{ config('app.name') }}</title>

    <!-- Favicons -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('user/assets/img/favicons/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32"
        href="{{ asset('user/assets/img/favicons/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16"
        href="{{ asset('user/assets/img/favicons/favicon-16x16.png') }}">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('user/assets/img/favicons/favicon.ico') }}">
    <link rel="manifest" href="{{ asset('user/assets/img/favicons/manifest.json') }}">
    <meta name="msapplication-TileImage" content="{{ asset('user/assets/img/favicons/mstile-150x150.png') }}">
    <meta name="theme-color" content="#ffffff">

    <!-- Styles -->
    <link href="{{ asset('user/vendors/hamburgers/hamburgers.min.css') }}" rel="stylesheet">
    <link href="{{ asset('user/vendors/loaders.css/loaders.min.css') }}" rel="stylesheet">
    <link href="{{ asset('user/assets/css/theme.min.css') }}" rel="stylesheet">
    <link href="{{ asset('user/assets/css/user.min.css') }}" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&family=Open+Sans:wght@300;400;600;700;800&display=swap"
        rel="stylesheet">
</head>

<body>
    <main class="main" id="top">
        <div class="preloader" id="preloader">
            <div class="loader">
                <div class="line-scale">
                    <div></div>
                    <div></div>
                    <div></div>
                    <div></div>
                    <div></div>
                </div>
            </div>
        </div>

        <section class="text-center py-0">
            <div class="bg-holder overlay overlay-2"
                style="background-image:url('{{ asset('user/assets/img/slide.jpg') }}');"></div>

            <div class="container">
                <div class="row min-vh-100 align-items-center">
                    <div class="col-md-8 col-lg-5 mx-auto">
                        <div class="mb-5"><a href="/"></a></div>

                        <div class="card">
                            <div class="card-body p-md-5">
                                <h4 class="text-uppercase fs-0 fs-md-1">Login</h4>

                                <form method="POST" action="{{ route('login') }}" class="text-start mt-4">
                                    @csrf

                                    <div class="mb-3">
                                        <div class="input-group">
                                            <div class="input-group-text bg-100">
                                                <span class="far fa-user"></span>
                                            </div>
                                            <input type="email" id="email" name="email"
                                                class="form-control @error('email') is-invalid @enderror"
                                                placeholder="Email address" value="{{ old('email') }}" required
                                                autofocus>
                                        </div>
                                        @error('email')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <div class="input-group">
                                            <div class="input-group-text bg-100">
                                                <span class="fas fa-lock"></span>
                                            </div>
                                            <input type="password" id="password" name="password"
                                                class="form-control @error('password') is-invalid @enderror"
                                                placeholder="Password" required>
                                        </div>
                                        @error('password')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="remember"
                                                id="remember" {{ old('remember') ? 'checked' : '' }}>
                                            <label class="form-check-label text-500" for="remember">Remember Me</label>
                                        </div>
                                        @if (Route::has('password.request'))
                                            <a class="text-decoration-none"
                                                href="{{ route('password.request') }}">Forgot Password?</a>
                                        @endif
                                    </div>

                                    <div>
                                        <button class="btn btn-primary w-100" type="submit">Login</button>
                                    </div>
                                </form>

                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- JavaScripts -->
    <script src="{{ asset('user/vendors/popper/popper.min.js') }}"></script>
    <script src="{{ asset('user/vendors/bootstrap/bootstrap.min.js') }}"></script>
    <script src="{{ asset('user/vendors/is/is.min.js') }}"></script>
    <script src="{{ asset('user/vendors/fontawesome/all.min.js') }}"></script>
    <script src="{{ asset('user/vendors/lodash/lodash.min.js') }}"></script>
    <script src="{{ asset('user/vendors/imagesloaded/imagesloaded.pkgd.min.js') }}"></script>
    <script src="{{ asset('user/vendors/gsap/gsap.js') }}"></script>
    <script src="{{ asset('user/vendors/gsap/customEase.js') }}"></script>
    <script src="{{ asset('user/assets/js/theme.js') }}"></script>
</body>

</html>
