<!DOCTYPE html>
<html>
<head>
    <title>Aplikasi Sewa Sepeda Listrik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="#">Sewa Sepeda Listrik</a>
    <div class="navbar-nav">
      <a class="nav-link" href="{{ route('vehicle-types.index') }}">Vehicle Types</a>
      <a class="nav-link" href="{{ route('vehicles.index') }}">Vehicles</a>
      <a class="nav-link" href="{{ route('rents.index') }}">Rents</a>
    </div>
  </div>
</nav>

<div class="container mt-4">
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</div>

<footer class="bg-light text-center py-3 mt-4">
    <small>&copy; Zulfan Lutfiansyah (1323030)</small>
</footer>

</body>
</html>
