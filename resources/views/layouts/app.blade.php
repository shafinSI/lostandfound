<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Lost and Found - @yield('title')</title>
  @vite('resources/js/app.js')
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body
  x-data="{ page: 'signin', 'loaded': true, 'darkMode': true, 'stickyMenu': false, 'sidebarToggle': false, 'scrollTop': false }"
  x-init="
          darkMode = JSON.parse(localStorage.getItem('darkMode'));
          $watch('darkMode', value => localStorage.setItem('darkMode', JSON.stringify(value)))"
  :class="{'dark text-bodydark bg-boxdark-2': darkMode === true}">

    <!-- ===== Preloader Start ===== -->
    @includeIf('partials.preloader')
    <!-- ===== Preloader End ===== -->

  <!-- ===== Page Wrapper Start ===== -->
  <div class="flex h-screen overflow-hidden">

    {{-- @include('partials.sidebar') --}}

    <!-- ===== Content Area Start ===== -->
    <div class="relative flex flex-1 flex-col overflow-y-auto overflow-x-hidden no-scrollbar">
        <!-- ===== Header Start ===== -->
        @include('partials.header')
        <!-- ===== Header End ===== -->

        <!-- ===== Main Content Start ===== -->
        @yield('content')

    </div>
  </div>


  @session('error')
  <script>
      Swal.fire({
          icon: 'error',
          text: '{{ $value }}'
      })
  </script>
  @endsession

  @session('success')
  <script>
      Swal.fire({
          icon: 'success',
          text: '{{ $value }}'
      })
  </script>
  @endsession
</body>
</html>
