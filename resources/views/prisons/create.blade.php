@extends('layouts.app')
@section('title','Create Prisoner')
@section('content')
<h1>this is the create page</h1>
<form action="/prisons" method="post">
    @csrf
    <input type="text" name="prison_name" placeholder="اسم السجن">
    <input type="text" name="prison_city" placeholder="المدينة">
    <input type="text" name="prison_code" placeholder="رمز السجن">
    <input type="text" name="prison_manager" placeholder="مدير السجن">
    <input type="text" name="prisoners_number" placeholder="عدد السجناء">
    <input type="submit" value="Create">
</form>
@endsection