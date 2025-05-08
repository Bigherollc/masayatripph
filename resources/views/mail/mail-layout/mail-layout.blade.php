<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        @media only screen and (max-width: 600px) {
            .email-padding {
                padding-left: 0 !important;
                padding-right: 0 !important;
            }
           .content-padding{
                padding: 20px !important;
           }
        }
        .content-padding{
            padding: 50px;
        }

    </style>
</head>
<body style="margin: 0; padding: 0; height: 100vh">
<div class="container">
   <div class="content">
       @yield('content')
   </div>
</div>
</body>
</html>
