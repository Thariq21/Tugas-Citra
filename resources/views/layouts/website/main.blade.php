<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <title>{{ $page_title ?? 'Aplikasi satu'}}</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v6.0.0/css/all.css" />
    <!-- Google Fonts Roboto -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" />
    <!-- MDB -->
	<link rel="stylesheet" href="{{asset('css/mdb.min.css')}}" />
	<link rel="stylesheet" href="{{asset('css/style.css')}}" />
</head>
<body>
<header>
	@include('layouts.website.header')
</header>
  <!--Main Navigation-->

  <!--Main layout-->
  <main class="my-5">
    <div class="container">
		@yield('content')
    </div>
  </main>
  <!--Main layout-->

  <!--Footer-->
  @include('layouts.website.footer')
  <!--Footer-->
    <!-- MDB -->
	<script type="text/javascript" src="{{asset('js/mdb.min.js')}}"></script>
	<script type="text/javascript" src="{{asset('js/script.js')}}"></script>
</body>
</html>