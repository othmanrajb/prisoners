 <h1>Edit prison</h1>
 <form action="/prisons/{{ $prison->id }}" method="post">
    @csrf
    @method('PUT')
    <input type="text" name="prison_name" placeholder="اسم السجن" value="{{ $prison->prison_name }}">
    <input type="text" name="prison_city" placeholder="المدينة" value="{{ $prison->prison_city }}">
    <input type="text" name="prison_code" placeholder="رمز السجن" value="{{ $prison->prison_code }}">
    <input type="text" name="prison_manager" placeholder="مدير السجن" value="{{ $prison->prison_manager }}">
    <input type="text" name="prisoners_number" placeholder="عدد السجناء" value="{{ $prison->prisoners_number }}">
    <input type="submit" value="Update">
</form>

