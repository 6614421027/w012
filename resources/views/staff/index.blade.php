@extends('layouts.app')

@section('title', 'Staff List')

@section('nav_title', 'Staff Management')

@section('content')

    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold text-gray-800">
            รายการบุคลากร
        </h1>

        <a
            href="{{ route('staff.create') }}"
            class="inline-flex items-center px-4 py-2 rounded-md bg-green-600 hover:bg-green-700 text-white text-sm font-medium"
        >
            + เพิ่มบุคลากรใหม่
        </a>
    </div>

    <div class="bg-white rounded-lg shadow border border-gray-200 overflow-x-auto">
        <table class="min-w-full">
            <thead class="bg-gray-100 border-b border-gray-200">
                <tr>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">ID</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">ชื่อ</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">หน่วยงาน</th>
                    <th class="px-4 py-2 text-center text-sm font-medium text-gray-700 w-48">จัดการ</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($staffs as $item)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-4 py-2 text-sm text-gray-800">
                            {{ $item->id }}
                        </td>

                        <td class="px-4 py-2 text-sm text-gray-800">
                            {{ $item->title->tit_name }}
                            {{ $item->fname }}
                            {{ $item->lname }}
                        </td>

                        <td class="px-4 py-2 text-sm text-gray-800">
                            {{ $item->organization->org_name }}
                        </td>

                        <td class="px-4 py-2 text-center">
                            <div class="flex items-center justify-center space-x-2">

                                {{-- Detail --}}
                                <a
                                    href="{{ route('staff.show', $item->id) }}"
                                    class="px-3 py-1 bg-yellow-500 hover:bg-yellow-600 text-white rounded-md text-xs font-medium"
                                >
                                    Detail
                                </a>

                                {{-- Edit --}}
                                <a
                                    href="{{ route('staff.edit', $item->id) }}"
                                    class="px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white rounded-md text-xs font-medium"
                                >
                                    Edit
                                </a>

                                {{-- Delete --}}
                                <form
                                    action="{{ route('staff.destroy', $item->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('ยืนยันการลบข้อมูลบุคลากรนี้?');"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="px-3 py-1 bg-red-600 hover:bg-red-700 text-white rounded-md text-xs font-medium"
                                    >
                                        Delete
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                @endforeach

                @if ($staffs->isEmpty())
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-center text-sm text-gray-500">
                            ยังไม่มีข้อมูลบุคลากรในระบบ
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>

@endsection
