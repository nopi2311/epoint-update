<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#f4f6f9">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <span class="navbar-brand">E-Point Siswa</span>

        <div>
            <a href="/admin/siswa" class="btn btn-light btn-sm">Data Siswa</a>
            <a href="/admin/akun" class="btn btn-light btn-sm">Data Akun</a>
            <a href="/admin/pelanggaran" class="btn btn-light btn-sm">Data Pelanggaran</a>
            <a href="/admin/pelanggar" class="btn btn-light btn-sm">Data Pelanggar</a>

            <form action="/logout" method="POST" class="d-inline">
                @csrf
                <button class="btn btn-danger btn-sm">Logout</button>
            </form>
        </div>
    </div>
</nav>

<div class="container mt-4">
    @yield('content')
</div>

</body>
</html>
