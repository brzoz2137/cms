<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edytuj stronę - {{ $page->title }}</title>
</head>
<body>
    <h1>Edytuj stronę: {{ $page->slug }}</h1>

    @if ($errors->any())
        <div style="color:red">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.pages.update', $page) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Tytuł:</label><br>
        <input type="text" name="title" value="{{ old('title', $page->title) }}"><br><br>

        <label>Treść:</label><br>
        <textarea name="content" rows="10" cols="50">{{ old('content', $page->content) }}</textarea><br><br>

        <button type="submit">Zapisz</button>
    </form>

    <br>
    <a href="{{ route('admin.pages.index') }}">Powrót do listy stron</a>
</body>
</html>