@extends('../layouts.app')

@section('title','ebd-w01-lecturer')

@section('header')
    <h1 class="anuphan-700 text-center text-6xl text-red-600">gallery_image</h1>
@endsection
   
@section('content')
    <div class="container mx-auto">
        <div class="overflow-x-auto">
            <table class="table table-auto w-full">
                <thead class="text-left">
                    <tr>
                        <th class="w-20">ID</th>
                        <th class="w-40">แกลลอรี</th>
                        <th class="w-64">ภาพ</th>
                        <th class="w-64">คำอธิบาย</th>	
                    </tr>
                </thead>    
                <tbody class="text-left">
                    @foreach ($gallery_images as $item)
                    <tr>
                        <td>{{ $item->id }}</td>
                        <td>{{ $item->gallery_id ?? '-' }}</td>
                        <td>{{ $item->image_path }}</td>   {{-- แสดงเป็นข้อความ --}}
                        <td>{{ $item->description }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
