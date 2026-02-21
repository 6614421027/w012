@extends('../layouts.app')

@section('activities','ebd-w0')

@section('header')
    <h1 class="text-center text-6xl text-red-600">activities</h1>
@endsection

@section('content')
    <div class="container mx-auto">
        <div class="overflow-x-auto">
            <table class="table table-auto w-full">
    <thead class="text-left">
        <tr>
            <th class="w-20">ID</th>
            <th>คำอธิบายแท็ก</th>
            <th class="w-40">วันที่</th>
        </tr>
    </thead>
    <tbody class="text-left">
        @foreach ($activities as $item)
        <tr>
            <td>{{ $item->id }}</td>
            <td>{{ $item->name }}</td>
            <td>{{ $item->date }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

        </div>
    </div>
@endsection
