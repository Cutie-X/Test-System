<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Sign in or create a student and employee portal account.">
        <title>@yield('title') | Student &amp; Employee Portal</title>
        <link rel="stylesheet" href="{{ asset('frontend/css/styles.css') }}">
        <link rel="stylesheet" href="{{ asset('frontend/css/auth.css') }}">
    </head>
    <body class="auth-page">
        <div class="auth-brand" aria-label="Student and Employee Portal">
            <span class="auth-brand-mark" aria-hidden="true">SE</span>
            <span>Student &amp; Employee Portal</span>
        </div>

        <main class="auth-main">
            <section class="auth-card" aria-labelledby="auth-heading">
                <header class="auth-card-header">
                    <h1 id="auth-heading">@yield('heading')</h1>
                    <p>@yield('subtitle')</p>
                </header>

                <div class="auth-card-body">
                    @if (session('success'))
                        <div class="alert alert-success" role="status">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('danger'))
                        <div class="alert alert-danger" role="alert">
                            {{ session('danger') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger" role="alert">
                            <p class="mb-1 fw-semibold">Please review the following:</p>
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @yield('content')
                </div>

                @hasSection('footer')
                    <footer class="auth-card-footer">
                        @yield('footer')
                    </footer>
                @endif
            </section>
        </main>

        <footer class="auth-page-footer">
            &copy; {{ now()->year }} Student &amp; Employee Portal
        </footer>

        <script src="{{ asset('frontend/js/auth.js') }}" defer></script>
    </body>
</html>
