<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <style>
        /* CSS cố định sidebar cho toàn bộ admin */
        .navbar-default.navbar-static-side {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: 220px;
            z-index: 1000;
            overflow-y: auto;
            box-shadow: 2px 0 5px rgba(0,0,0,0.05);
        }

        #page-wrapper {
            margin-left: 220px;
            min-height: 100vh;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .navbar-default.navbar-static-side {
                position: relative;
                width: 100%;
                height: auto;
            }
            
            #page-wrapper {
                margin-left: 0;
            }
        }
    </style>
    
    @yield("style")
</head>

<body>
    <div id="wrapper">
        @include("backend.components.nav")
                
        @yield('content')
       
    </div>
@stack('scripts')
    
</body>
</html>