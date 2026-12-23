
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