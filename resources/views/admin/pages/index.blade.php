<h1>Strony</h1>

<table>
@foreach($pages as $page)
    <tr>
        <td>{{ $page->slug }}</td>
        <td>{{ $page->title }}</td>
        <td><a href="{{ route('admin.pages.edit', $page) }}">Edytuj</a></td>
    </tr>
@endforeach
</table>