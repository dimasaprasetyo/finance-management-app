<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finance Management Dashboard</title>
</head>
<body>

    <div>
        <h1>Finance Management Dashboard</h1>
    </div>
    <div class="row">
        {{-- Tabel User --}}
        @include('testing.user')
    </div>
    <br>
    <div>
        {{-- Tabel Wallet --}}
        @include('testing.wallet')
    </div>

</body>
</html>
