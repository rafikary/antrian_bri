<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>My Bri</title>
    <link rel="icon" href="/image/BRIlogo.png" type="image/x-icon" />
    <!--plugins-->
    <link href="/assets/plugins/simplebar/css/simplebar.css" rel="stylesheet" />
    <link href="/assets/plugins/perfect-scrollbar/css/perfect-scrollbar.css" rel="stylesheet" />
    <link href="/assets/plugins/metismenu/css/metisMenu.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="/assets/plugins/notifications/css/lobibox.min.css" />

    <!-- CSS Files -->
    <link href="/assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="/assets/css/bootstrap-extended.css" rel="stylesheet">
    <link href="/assets/css/style.css" rel="stylesheet">
    <link href="/assets/css/icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <!--Theme Styles-->
    <link href="/assets/css/dark-theme.css" rel="stylesheet" />
    <link href="/assets/css/semi-dark.css" rel="stylesheet" />
    <link href="/assets/css/header-colors.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('/css/app.css') }}">
    @stack('style')
</head>

<body>
    @yield('main')
</body>
<!-- JS Files-->
<script src="/assets/js/jquery.min.js"></script>
<script src="/assets/plugins/simplebar/js/simplebar.min.js"></script>
<script src="/assets/plugins/metismenu/js/metisMenu.min.js"></script>

<script src="/assets/js/bootstrap.bundle.min.js"></script>
<script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
<!--plugins-->
<script src="/assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js"></script>
<!--notification js -->
<script src="/assets/plugins/notifications/js/lobibox.min.js"></script>
<script src="/assets/plugins/notifications/js/notifications.min.js"></script>

<!-- Main JS-->
<script src="/assets/js/main.js"></script>
@if (session('success'))
    <script>
        Lobibox.notify('success', {
            pauseDelayOnHover: true,
            continueDelayOnInactiveTab: false,
            position: 'center top',
            size: 'mini',
            msg: '{{ session('success') }}',
            icon: 'bx bx-check-circle',
        });
    </script>
@endif
    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <script>
                Lobibox.notify('error', {
                    pauseDelayOnHover: true,
                    continueDelayOnInactiveTab: false,
                    position: 'center top',
                    size: 'mini',
                    msg: '{{ $error }}',
                    icon: 'bx bx-error',
                });
            </script>
        @endforeach
    @endif
    @if (session('error'))
        <script>
            Lobibox.notify('error', {
                pauseDelayOnHover: true,
                continueDelayOnInactiveTab: false,
                position: 'center top',
                size: 'mini',
                msg: '{{ session('error') }}',
                icon: 'bx bx-error',
            });
        </script>
    @endif
    @stack('script')

    </html>
