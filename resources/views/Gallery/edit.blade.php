@extends('layouts.app')

@section('title', 'Edit Gallery')
@section('nav_title', 'Gallery Management')

@section('content')
<div class="w-2/3 mx-auto my-10">

    <h2 class="text-2xl font-bold text-center mb-6">
        Edit Gallery
    </h2>

    <div class="bg-white shadow-md rounded px-8 pt-6 pb-8">

        <form action="{{ route('Gallery.update', $Gallery->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">
                    Name
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name', $Gallery->name) }}"
                    placeholder="Enter Gallery name"
                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight
                           focus:outline-none focus:shadow-outline @error('name') border-red-500 @enderror"
                >

                @error('name')
                    <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between mt-6">
                <a
                    href="{{ route('Gallery.index') }}"
                    class="font-bold rounded text-xs bg-gray-500 hover:bg-gray-600 text-white px-4 py-2"
                >
                    Back
                </a>

                <button
                    type="submit"
                    class="font-bold rounded text-xs bg-blue-500 hover:bg-blue-500/80 text-white px-4 py-2"
                >
                    Update
                </button>
            </div>

        </form>

    </div>

</div>
@endsection
