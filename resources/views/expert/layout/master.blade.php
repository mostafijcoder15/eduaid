
<!DOCTYPE html>
<html lang="en">

@include('expert.layout.top')
<body class="sidebar-mini fixed">
   <div class="wrapper">
      {{--<div class="loader-bg">--}}
         {{--<div class="loader-bar">--}}
         {{--</div>--}}
      {{--</div>--}}
      @include('expert.layout.navbar')
      <!-- Sidebar chat end-->
      <div class="content-wrapper">
         <!-- Container-fluid starts -->

          <div class="container-fluid">
              @if ($errors->any())
                  <div class="alert alert-danger">
                      <ul>
                          @foreach ($errors->all() as $error)
                              <li>{{ $error }}</li>
                          @endforeach
                      </ul>
                  </div>
              @endif

          </div>

            @yield('content')

         <!-- Container-fluid ends -->
      </div>
   </div>
   
    @include('expert.layout.bottom')
    @stack('js')
</body>

</html>
