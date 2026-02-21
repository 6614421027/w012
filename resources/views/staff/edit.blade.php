@extends('layouts.app')

@section('title', 'Edit Staff')

@section('content')
<div class="w-2/3 mx-auto my-10">

    <h2 class="text-2xl font-bold text-center mb-6">
        Edit Staff
    </h2>

    <div class="bg-white shadow-md rounded px-8 pt-6 pb-8">

        <form action="{{ route('staff.update', $staff->id) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Title --}}
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">
                    Title
                </label>

                <select
                    name="tit_id"
                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight
                           focus:outline-none focus:shadow-outline @error('tit_id') border-red-500 @enderror"
                >
                    @foreach ($titles as $item)
                        <option value="{{ $item->id }}"
                            @if ($item->id == old('tit_id', $staff->tit_id))
                                selected
                            @endif
                        >
                            {{ $item->tit_name }}
                        </option>
                    @endforeach
                </select>

                @error('tit_id')
                    <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- Firstname --}}
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">
                    Firstname
                </label>

                <input
                    type="text"
                    name="fname"
                    value="{{ old('fname', $staff->fname) }}"
                    placeholder="Firstname"
                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight
                           focus:outline-none focus:shadow-outline @error('fname') border-red-500 @enderror"
                >

                @error('fname')
                    <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- Lastname --}}
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">
                    Lastname
                </label>

                <input
                    type="text"
                    name="lname"
                    value="{{ old('lname', $staff->lname) }}"
                    placeholder="Lastname"
                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight
                           focus:outline-none focus:shadow-outline @error('lname') border-red-500 @enderror"
                >

                @error('lname')
                    <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- Organization --}}
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">
                    Organization
                </label>

                <select
                    name="org_id"
                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight
                           focus:outline-none focus:shadow-outline @error('org_id') border-red-500 @enderror"
                >
                    @foreach ($organizations as $item)
                        <option value="{{ $item->id }}"
                            @if ($item->id == old('org_id', $staff->org_id))
                                selected
                            @endif
                        >
                            {{ $item->org_name }}
                        </option>
                    @endforeach
                </select>

                @error('org_id')
                    <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- ปุ่ม Back / Submit --}}
            <div class="flex items-center justify-between mt-6">

                <a
                    href="{{ route('staff.index') }}"
                    class="font-bold rounded text-xs bg-green-500 hover:bg-green-500/80 text-white px-4 py-2"
                >
                    Back
                </a>

                <button
                    type="submit"
                    class="font-bold rounded text-xs bg-blue-500 hover:bg-blue-500/80 text-white px-4 py-2"
                >
                    Submit
                </button>
            </div>

        </form>

    </div>

</div>
@endsection
