<head>
   <title>{{ $page_title }}</title>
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
   <link rel="shortcut icon" href="{{ asset('/others/favicon.png') }}" type="image/x-icon">
   <link rel="icon" href="{{ asset('/others/favicon.png') }}" type="image/x-icon">

   <!-- Google font-->
   <link href="https://fonts.googleapis.com/css?family=Ubuntu:400,500,700" rel="stylesheet">

   <!-- themify -->
   <link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/icon/themify-icons/themify-icons.css') }}">

   <!-- iconfont -->
   <link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/icon/icofont/css/icofont.css') }}">

   <!-- simple line icon -->
   <link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/icon/simple-line-icons/css/simple-line-icons.css') }}">

   <!-- Material Icon -->
   <link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/icon/material-design/css/material-design-iconic-font.min.css') }}">

   <!-- ion icon css -->
   <link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/icon/ion-icon/css/ionicons.min.css') }}">


   <!-- Required Fremwork -->
   <link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/css/bootstrap.min.css') }}">

   <!--Data Table css-->
   <link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/css/dataTables.bootstrap4.min.css') }}">
   <link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/css/responsive.bootstrap4.min.css') }}">

   <!-- Time line css -->
   <link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/css/style.css') }}">

   <!-- Style.css -->
   <link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/css/main.css') }}">

   <!-- Responsive.css-->
   <link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/css/responsive.css') }}">

   <!-- Switchery.css-->
   <link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/css/switchery.min.css') }}">

   <script src="{{ asset('/admin/assets/js/jquery.min.js') }}"></script>

   <script src="{{ asset('/admin/assets/js/jquery-ui.min.js') }}"></script>

   <script src="{{ asset('/admin/assets/js/tether.min.js') }}"></script>

    <!-- Required Fremwork -->
   <script src="{{ asset('/admin/assets/js/bootstrap.min.js') }}"></script>
   @stack('styles')
</head>