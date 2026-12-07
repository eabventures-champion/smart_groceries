<!doctype html>
<html lang="en">
   <head>
      <!-- Required meta tags -->
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <meta name="csrf-token" content="{{ csrf_token() }}">

      <!--favicon-->
      <link rel="icon" href="{{ asset('back/assets/images/favicon-32x32.png') }}" type="image/png" />
      <!--plugins-->
      <link href="{{ asset('back/assets/plugins/input-tags/css/tagsinput.css') }}" rel="stylesheet" />
      <link href="{{ asset('back/assets/plugins/vectormap/jquery-jvectormap-2.0.2.css') }}" rel="stylesheet"/>
      <link href="{{ asset('back/assets/plugins/simplebar/css/simplebar.css') }}" rel="stylesheet" />
      <link href="{{ asset('back/assets/plugins/perfect-scrollbar/css/perfect-scrollbar.css') }}" rel="stylesheet" />
      <link href="{{ asset('back/assets/plugins/metismenu/css/metisMenu.min.css') }}" rel="stylesheet" />
      <!-- loader-->
      <link href="{{ asset('back/assets/css/pace.min.css') }}" rel="stylesheet" />
      <script>
         window.paceOptions = {
            ajax: false,
            restartOnRequestAfter: false,
            eventLag: false
         };
      </script>
      <script src="{{ asset('back/assets/js/pace.min.js') }}"></script>
      <!-- Bootstrap CSS -->
      <link href="{{ asset('back/assets/css/bootstrap.min.css') }}" rel="stylesheet">
      <link href="{{ asset('back/assets/css/app.css') }}" rel="stylesheet">
      <link href="{{ asset('back/assets/css/icons.css') }}" rel="stylesheet">
      <!-- Theme Style CSS -->
      <link rel="stylesheet" href="{{ asset('back/assets/css/dark-theme.css') }}" />
      <link rel="stylesheet" href="{{ asset('back/assets/css/semi-dark.css') }}" />
      <link rel="stylesheet" href="{{ asset('back/assets/css/header-colors.css') }}" />
      <link href="{{ asset('back/assets/plugins/datatable/css/dataTables.bootstrap5.min.css') }}" rel="stylesheet" />
      <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css" >
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css" integrity="sha512-1sCRPdkRXhBV2PBLUdRb4tMg1w2YPf37qatUFeS7zlBy7jJI8Lf4VHwWfZZfpXtYSLy85pkm9GaYVYMfw5BC1A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
      <link rel="stylesheet" href="{{ asset('front/assets/css/premium-select.css?v=' . (file_exists(public_path('front/assets/css/premium-select.css')) ? filemtime(public_path('front/assets/css/premium-select.css')) : '1.0')) }}" />

      <title>Admin Dashboard</title>
      <style>
         * {
             zoom: 98.7%;
         }
         html,
         body,
         .modal-backdrop,
         .modal,
         .swal2-container {
             zoom: 1 !important;
         }
         .modal-backdrop {
             position: fixed !important;
             inset: 0 !important;
             width: auto !important;
             height: auto !important;
         }
       </style>
   </head>
   <body>
      <!--wrapper-->
      <div class="wrapper">
         @include('back.admin.body.sidebar')
         @include('back.admin.body.header')

         <div class="page-wrapper">
            @if(\App\Http\Middleware\CheckMaintenanceMode::isEnabled())
               <div class="alert alert-danger d-flex justify-content-between align-items-center mb-0 rounded-0 py-2 px-4" role="alert">
                  <div>
                     <strong><i class="bx bx-wrench me-1"></i> Maintenance Mode is ACTIVE</strong> — Customers currently see the maintenance page.
                  </div>
                  @if(Auth::check() && Auth::user()->isDeveloper())
                     <a href="{{ route('admin.maintenance.index') }}" class="btn btn-sm btn-light text-danger fw-semibold">Manage</a>
                  @endif
               </div>
            @endif
            @yield('content')
         </div>

         <div class="overlay toggle-icon"></div>
         <!--end overlay-->
         <!--Start Back To Top Button--> <a href="javaScript:;" class="back-to-top"><i class='bx bxs-up-arrow-alt'></i></a>
         <!--End Back To Top Button-->
         @include('back.admin.body.footer')
      </div>
      <!--end wrapper-->
      <!--start switcher-->
      {{-- <div class="switcher-wrapper">
         <div class="switcher-btn"> <i class='bx bx-cog bx-spin'></i>
         </div>
         <div class="switcher-body">
            <div class="d-flex align-items-center">
               <h5 class="mb-0 text-uppercase">Theme Customizer</h5>
               <button type="button" class="btn-close ms-auto close-switcher" aria-label="Close"></button>
            </div>
            <hr/>
            <h6 class="mb-0">Theme Styles</h6>
            <hr/>
            <div class="d-flex align-items-center justify-content-between">
               <div class="form-check">
                  <input class="form-check-input" type="radio" name="flexRadioDefault" id="lightmode" checked>
                  <label class="form-check-label" for="lightmode">Light</label>
               </div>
               <div class="form-check">
                  <input class="form-check-input" type="radio" name="flexRadioDefault" id="darkmode">
                  <label class="form-check-label" for="darkmode">Dark</label>
               </div>
               <div class="form-check">
                  <input class="form-check-input" type="radio" name="flexRadioDefault" id="semidark">
                  <label class="form-check-label" for="semidark">Semi Dark</label>
               </div>
            </div>
            <hr/>
            <div class="form-check">
               <input class="form-check-input" type="radio" id="minimaltheme" name="flexRadioDefault">
               <label class="form-check-label" for="minimaltheme">Minimal Theme</label>
            </div>
            <hr/>
            <h6 class="mb-0">Header Colors</h6>
            <hr/>
            <div class="header-colors-indigators">
               <div class="row row-cols-auto g-3">
                  <div class="col">
                     <div class="indigator headercolor1" id="headercolor1"></div>
                  </div>
                  <div class="col">
                     <div class="indigator headercolor2" id="headercolor2"></div>
                  </div>
                  <div class="col">
                     <div class="indigator headercolor3" id="headercolor3"></div>
                  </div>
                  <div class="col">
                     <div class="indigator headercolor4" id="headercolor4"></div>
                  </div>
                  <div class="col">
                     <div class="indigator headercolor5" id="headercolor5"></div>
                  </div>
                  <div class="col">
                     <div class="indigator headercolor6" id="headercolor6"></div>
                  </div>
                  <div class="col">
                     <div class="indigator headercolor7" id="headercolor7"></div>
                  </div>
                  <div class="col">
                     <div class="indigator headercolor8" id="headercolor8"></div>
                  </div>
               </div>
            </div>
            <hr/>
            <h6 class="mb-0">Sidebar Backgrounds</h6>
            <hr/>
            <div class="header-colors-indigators">
               <div class="row row-cols-auto g-3">
                  <div class="col">
                     <div class="indigator sidebarcolor1" id="sidebarcolor1"></div>
                  </div>
                  <div class="col">
                     <div class="indigator sidebarcolor2" id="sidebarcolor2"></div>
                  </div>
                  <div class="col">
                     <div class="indigator sidebarcolor3" id="sidebarcolor3"></div>
                  </div>
                  <div class="col">
                     <div class="indigator sidebarcolor4" id="sidebarcolor4"></div>
                  </div>
                  <div class="col">
                     <div class="indigator sidebarcolor5" id="sidebarcolor5"></div>
                  </div>
                  <div class="col">
                     <div class="indigator sidebarcolor6" id="sidebarcolor6"></div>
                  </div>
                  <div class="col">
                     <div class="indigator sidebarcolor7" id="sidebarcolor7"></div>
                  </div>
                  <div class="col">
                     <div class="indigator sidebarcolor8" id="sidebarcolor8"></div>
                  </div>
               </div>
            </div>
         </div>
      </div> --}}
      <!--end switcher-->
      <!-- Bootstrap JS -->
      <script src="{{ asset('back/assets/js/bootstrap.bundle.min.js') }}"></script>
      <!--plugins-->
      <script src="{{ asset('back/assets/js/jquery.min.js') }}"></script>
      <script src="{{ asset('back/assets/plugins/simplebar/js/simplebar.min.js') }}"></script>
      <script src="{{ asset('back/assets/plugins/metismenu/js/metisMenu.min.js') }}"></script>
      <script src="{{ asset('back/assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js') }}"></script>
      <script src="{{ asset('back/assets/plugins/chartjs/js/Chart.min.js') }}"></script>
      <script src="{{ asset('back/assets/plugins/vectormap/jquery-jvectormap-2.0.2.min.js') }}"></script>
      <script src="{{ asset('back/assets/plugins/vectormap/jquery-jvectormap-world-mill-en.js') }}"></script>
      <script src="{{ asset('back/assets/plugins/jquery.easy-pie-chart/jquery.easypiechart.min.js') }}"></script>
      <script src="{{ asset('back/assets/plugins/sparkline-charts/jquery.sparkline.min.js') }}"></script>
      <script src="{{ asset('back/assets/plugins/jquery-knob/excanvas.js') }}"></script>
      <script src="{{ asset('back/assets/plugins/jquery-knob/jquery.knob.js') }}"></script>
      <script>
         $(function() {
          $(".knob").knob();
         });
      </script>
      <script src="{{ asset('back/assets/js/index.js') }}"></script>
      <script src="{{ asset('back/assets/js/validate.min.js') }}"></script>
      <script src="{{ asset('back/assets/plugins/datatable/js/jquery.dataTables.min.js') }}"></script>
      <script>
         $(document).ready(function() {
            $('#example').DataTable();
           } );
      </script>
      <!--app JS-->
      <script src="{{ asset('back/assets/js/app.js') }}"></script>
      <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

      <script>
      @if(Session::has('message'))
      var type = "{{ Session::get('alert-type','info') }}"
      switch(type){
         case 'info':
         toastr.info(" {{ Session::get('message') }} ");
         break;

         case 'success':
         toastr.success(" {{ Session::get('message') }} ");
         break;

         case 'warning':
         toastr.warning(" {{ Session::get('message') }} ");
         break;

         case 'error':
         toastr.error(" {{ Session::get('message') }} ");
         break;
      }
      @endif
      </script>
      <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
      <script src="{{ asset('back/assets/js/code.js?v=' . (file_exists(public_path('back/assets/js/code.js')) ? filemtime(public_path('back/assets/js/code.js')) : '1.0')) }}"></script>
      <script src="{{ asset('back/assets/plugins/input-tags/js/tagsinput.js') }}"></script>
      {{-- <script src='https://cdn.tiny.cloud/1/vdqx2klew412up5bcbpwivg1th6nrh3murc6maz8bukgos4v/tinymce/5/tinymce.min.js' referrerpolicy="origin"></script> --}}
      <script src="https://cdn.tiny.cloud/1/7ehj2utmvpcruqhy711yyib5x2kewibik7xk0ibm3yfyt5vh/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
      <script>
         tinymce.init({
           selector: '#mytextarea'
         });
      </script>
      <script src="{{ asset('front/assets/js/premium-select.js?v=' . (file_exists(public_path('front/assets/js/premium-select.js')) ? filemtime(public_path('front/assets/js/premium-select.js')) : '1.0')) }}" defer></script>
   </body>
</html>
