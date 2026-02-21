@extends('layouts.app')

@section('title', 'Gallery List')
@section('nav_title', 'Gallery Management')

@section('content')

<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-semibold text-gray-800">
        รายการ Gallery
    </h1>

    <a
        href="{{ route('Gallery.create') }}"
        class="px-4 py-2 rounded-md bg-green-600 hover:bg-green-700 text-white text-sm font-medium"
    >
        + เพิ่ม Gallery ใหม่
    </a>
</div>

<div class="bg-white rounded-lg shadow border border-gray-200 overflow-x-auto">
    <table class="min-w-full">
        <thead>
            <tr>
                <th class="px-4 py-2 text-left">ID</th>
                <th class="px-4 py-2 text-left">Name</th>
                <th class="px-4 py-2 text-center w-40">จัดการ</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($galleries as $item)
                <tr class="border-b">
                    <td class="px-4 py-2">{{ $item->id }}</td>
                    <td class="px-4 py-2">{{ $item->name }}</td>
                    <td class="px-4 py-2 text-center">
                        <div class="flex justify-center space-x-2">
                            <a href="{{ route('Gallery.show', $item->id) }}"
                               class="px-3 py-1 bg-yellow-500 text-white rounded text-xs">
                                Detail
                            </a>

                            <a href="{{ route('Gallery.edit', $item->id) }}"
                               class="px-3 py-1 bg-blue-600 text-white rounded text-xs">
                                Edit
                            </a>

                            <form action="{{ route('Gallery.destroy', $item->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Confirm delete?')">
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="px-3 py-1 bg-red-600 text-white rounded text-xs">
                                    Delete
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection
