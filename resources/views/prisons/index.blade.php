@extends('layouts.app')
@section('title','Prisoners')
@section('content')
<form action="/prisons" method="get">
    @csrf
    <input type="text" name="search" placeholder="قائمة السجون">
    <button type="submit">Search</button>
</form>
<table border="1" cellpadding="5" cellspacing="0">
    <thead>
        <tr>
            <th>اسم السجن</th>
            <th>المدينة</th>
            <th>الاجراءات</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($prisons as $prison)
            <tr>
                <td>{{ $prison->prison_name }}</td>
                <td>{{ $prison->prison_city }}</td>
                <td>
                    <form action="/prisons/{{ $prison->id }}" method="post" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button style="display:inline-block;">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
        
    </tbody>
</table>
@endsection
