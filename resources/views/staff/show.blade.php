@extends('layouts.app')

@section('title', 'Staff Detail')
@section('nav_title', 'Staff Management')

@section('content')
    <div class="w-2/3 mx-auto my-10">

        {{-- หัวข้อ + ปุ่ม Back --}}
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-800">
                Staff Detail
            </h2>

            <a
                href="{{ route('staff.index') }}"
                class="font-bold rounded text-xs bg-gray-500 hover:bg-gray-600 text-white px-4 py-2"
            >
                Back
            </a>
        </div>

        {{-- กล่องรายละเอียด --}}
        <div class="bg-white shadow-md rounded px-8 py-6">
    <dl class="divide-y divide-gray-200">

        {{-- ID --}}
        <div class="py-3 flex items-center">
            <dt class="w-1/4 text-sm font-medium text-gray-500">
                ID
            </dt>
            <dd class="text-sm text-gray-900">
                {{ $staff->id }}
            </dd>
        </div>

        {{-- ชื่อ-นามสกุล --}}
        <div class="py-3 flex items-center">
            <dt class="w-1/4 text-sm font-medium text-gray-500">
                ชื่อ – นามสกุล
            </dt>
            <dd class="text-sm text-gray-900">
                {{ $staff->title->tit_name }}
                {{ $staff->fname }}
                {{ $staff->lname }}
            </dd>
        </div>

        {{-- หน่วยงาน --}}
        <div class="py-3 flex items-center">
            <dt class="w-1/4 text-sm font-medium text-gray-500">
                หน่วยงาน
            </dt>
            <dd class="text-sm text-gray-900">
                {{ $staff->organization->org_name }}
            </dd>
        </div>

        {{-- วันที่สร้าง --}}
        <div class="py-3 flex items-center">
            <dt class="w-1/4 text-sm font-medium text-gray-500">
                วันที่สร้าง
            </dt>
            <dd class="text-sm text-gray-900">
                {{ $staff->created_at->format('d/m/Y H:i') }}
            </dd>
        </div>

    </dl>
</div>


    </div>
@endsection
