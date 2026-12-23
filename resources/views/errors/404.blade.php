<!DOCTYPE html>
<html lang="en">
<head>
   <title>Error ! 404</title>
   <!-- HTML5 Shim and Respond.js IE9 support of HTML5 elements and media queries -->
   <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
   <!--[if lt IE 9]>
            <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
            <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
            <![endif]-->

   <!-- Meta -->
   <meta charset="utf-8">
   <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1.0, user-scalable=no">
   <meta http-equiv="X-UA-Compatible" content="IE=edge" />
   <meta name="description" content="codedthemes">
   <meta name="keywords" content=", Responsive, Landing, Bootstrap, App, Template, Mobile, iOS, Android, apple, creative app">
   <meta name="author" content="codedthemes">

   <!-- Favicon icon -->
   <link rel="shortcut icon" type="image/x-icon" href="{{asset('site/img/favicon.png')}}">

   <!-- Google font-->
   <link href="https://fonts.googleapis.com/css?family=Ubuntu:400,500,700" rel="stylesheet">

   <!-- themify -->
   

   <!-- Time line css -->
   <link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/css/style.css') }}">

   <!-- Style.css -->
   <link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/css/main.css') }}">
</head>
<body>
  <div class="container" style="margin-top: 10%">
    <div class="jumbotron">
        <div class="text-center">
          <a href="{{route('site-home')}}">
              <img src="{{asset('site/img/home1/logo.png')}}" alt="eduaid logo">
          </a>
        </div>
        <h1 class="text-center"><span style="color:red;font-size: 40px"><b>ERROR 404!</b></span><p> </p><p><small class="text-center" style="font-size:24px"> You don't have the permisson to access this page.</p>
        <p class="text-center"><a class="btn-link" href="{{ url('/') }}"><i class="fa fa-home"></i> Take Me Home</a></p>
    </div>
  </div>
</body>
</html>