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
   <!-- sweetalert css -->
   <link rel="stylesheet" href="{!! asset('js/sweetalert/sweetalert.css') !!}">
    <!-- toastr css -->
   <link rel="stylesheet" type="text/css" href="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.css">

    <!-- Start Include Editor style css. -->
   <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">

   <script src="{{ asset('/admin/assets/js/jquery.min.js') }}"></script>

   <script src="{{ asset('/admin/assets/js/jquery-ui.min.js') }}"></script>

   <script src="{{ asset('/admin/assets/js/tether.min.js') }}"></script>

    <!-- Required Fremwork -->
   <script src="{{ asset('/admin/assets/js/bootstrap.min.js') }}"></script>
   <!-- ckeditor -->
   <!-- <script src="{{ asset('js/ckeditor/ckeditor.js')}}"></script> -->  
   <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>

    <!-- toastr -->
   <script src="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
    
   <style type="text/css">
      .card-block{
         background: #fff;
      }

   .toast-top-right {
      margin-top:100px !important;
      margin: 0 auto; 
     }
   </style>
   @stack('styles')
  <script src="{!! asset('js/sweetalert/sweetalert-dev.js') !!}"></script>
   <script type="text/javascript">

     $(document).ready(function() {
            $('.textEditor').summernote({
              height: 200
            });
        });
     $(document).on('click', '.deleteBtn', function () {
                var actionTo=$(this).attr('href');
                var token=$(this).attr('data-token');
                var id=$(this).attr('data-id');

                swal({
                        title: "Are you sure?",
                        text: "You will not be able to recover this imaginary file!",
                        type: "success",
                        showCancelButton: true,
                        confirmButtonClass: 'btn-danger',
                        confirmButtonColor: "#DD6B55",
                        confirmButtonText: 'Yes, delete it!',
                        cancelButtonText: "Cancel",
                        closeOnConfirm: false,
                        closeOnCancel: false
                    },
                    function (isConfirm) {
                        if (isConfirm) {
                            $.ajax({
                                url:actionTo,
                                type: 'post',
                                data: {_method: 'delete',_token:token},
                                success: function (data) {

                                    if (data == 'hasForeignKey') {
                                        swal({
                                            title: "Oops!",
                                            text: "This data is used anywhere",
                                            type: "error"
                                        });
                                    } else if(data == 'success'){
                                        swal({
                                                title: "Deleted!",
                                                text: "Your information delete successfully.",
                                                type: "success"
                                            },
                                            function (isConfirm) {
                                                if (isConfirm) {
                                                    $('.' + id).fadeOut();
                                                }
                                            });
                                    }else{
                                        swal({
                                            title: "Fail to Delete!",
                                            text: "Something Error Found !, Please try again.",
                                            type: "error"
                                        });
                                    }
                                }

                            });
                        } else {
                            swal("Cancelled", "Your data is safe .", "error");
                        }
                    });
                return false;
            });


 $(function(){
       toastr.options = {
        "closeButton": true,
        "debug": false,
        "positionClass": "toast-top-right",
        "onclick": null,
        "showDuration": "1000",
        "hideDuration": "1000",
        "timeOut": "5000",
        "extendedTimeOut": "1000",
        "showEasing": "swing",
        "hideEasing": "linear",
        "showMethod": "fadeIn",
        "hideMethod": "fadeOut"
    }

    @if(Session::has('message'))
        var type = "{{ Session::get('alert-type', 'info') }}";
        switch(type){
            case 'info':
                toastr.info("{{ Session::get('message') }}");
                break;

            case 'warning':
                toastr.warning("{{ Session::get('message') }}");
                break;
            case 'success':
                toastr.success("{{ Session::get('message') }}");
                break;
            case 'error':
                toastr.error("{{ Session::get('message') }}");
                break;
        }
    @endif
        });
   </script>
</head>