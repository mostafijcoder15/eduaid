<!DOCTYPE html>
<html lang="en">
<head>
   <title>Error ! 403</title>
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
   <link rel="shortcut icon" href="{{ asset('/others/favicon.ico') }}" type="image/x-icon">
   <link rel="icon" href="{{ asset('/others/favicon.ico') }}" type="image/x-icon">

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
<body>
  <div class="container" style="margin-top: 15%">
    <div class="jumbotron">
        <div class="text-center"><i class="fa fa-5x fa-frown-o" style="color:#d9534f;"></i></div>
        <h1 class="text-center"><span style="color:red;font-size: 40px"><b>ACCESS DENIED</b></span><p> </p><p><small class="text-center" style="font-size:30px"> You don't have the permisson to access this page.</p>
        <p class="text-center"><a class="btn btn-primary" href="{{ url('/') }}"><i class="fa fa-home"></i> Take Me Home</a></p>
    </div>
  </div>
</body>

    <!-- waves effects.js -->
    <script src="{{ asset('/admin/assets/js/waves.min.js') }}"></script>

    <!-- Scrollbar JS-->
    <script src="{{ asset('/admin/assets/js/jquery.slimscroll.js') }}"></script>
    
    <script src="{{ asset('/admin/assets/js/jquery.nicescroll.min.js') }}"></script>

    <!--classic JS-->
    <script src="{{ asset('/admin/assets/js/classie.js') }}"></script>

    <!-- notification -->
    <script src="{{ asset('/admin/assets/js/bootstrap-growl.min.js') }}"></script>

    <!-- Swithcery -->

    <script type="text/javascript" src="{{ asset('/admin/assets/js/switchery.min.js') }}"></script>

    
    <!--Data Table Js-->
    <script src="{{ asset('/admin/assets/js/jquery.dataTables.min.js') }}"></script>

    <script src="{{ asset('/admin/assets/js/dataTables.buttons.min.js') }}"></script>

    <script src="{{ asset('/admin/assets/js/jszip.min.js') }}"></script>

    <script src="{{ asset('/admin/assets/js/pdfmake.min.js') }}"></script>

    <script src="{{ asset('/admin/assets/js/vfs_fonts.js') }}"></script>

    <script src="{{ asset('/admin/assets/js/buttons.print.min.js') }}"></script>

    <script src="{{ asset('/admin/assets/js/buttons.html5.min.js') }}"></script>

    <script src="{{ asset('/admin/assets/js/dataTables.bootstrap4.min.js') }}"></script>
    
    <script src="{{ asset('/admin/assets/js/dataTables.responsive.min.js') }}"></script>
    
    <script src="{{ asset('/admin/assets/js/responsive.bootstrap4.min.js') }}"></script>

    <!-- custom js -->
    <script type="text/javascript" src="{{ asset('/admin/assets/js/main.min.js') }}"></script>
    
    <script type="text/javascript" src="{{ asset('/admin/assets/js/elements.js') }}"></script>
    
    <script src="{{ asset('/admin/assets/js/menu.min.js') }}"></script>
    <script src="{{ asset('/admin/assets/js/custom_notification.js') }}"></script>
    <script type="text/javascript">
        $('.notifications > .notifi_btn').on('click',function(e){
          e.preventDefault();
          var nFrom = $(this).attr('data-from');
          var nAlign = $(this).attr('data-align');
          var nIcons = $(this).attr('data-icon');
          var nType = $(this).attr('data-type');
          var nAnimIn = $(this).attr('data-animation-in');
          var nAnimOut = $(this).attr('data-animation-out');
          notify(nFrom, nAlign, nIcons, nType, nAnimIn, nAnimOut,title,msg);
       });
    </script>
    @stack('scripts')
  </html>