@extends('admin.pages.index')

@section('content')
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel administratora</title>


</head>
<body>

    <div class="admin-container">
        <header>
            <nav>
                <a href="/admin/pages">Strony</a>
                <a href="/">Podgląd strony</a>
                <a href="/logout">Wyloguj</a>
            </nav>
        </header>

        {{-- tutaj ładuje się treść z create/edit/index --}}
        @yield('content')
    </div>

</body>
</html>

@endsection