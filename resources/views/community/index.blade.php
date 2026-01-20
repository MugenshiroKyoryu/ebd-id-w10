@extends('layouts.app')




@section('title','ebd-w0')




@section('header')
    <h1 class="text-center text-6xl text-red-600 prompt-bold">Community</h1>
@endsection
   
@section('content')
    <div class="min-h-fit gap-2 w-full flex flex-col prompt-regular">
        <div>
            <a class="bg-green-500 hover:bg-green-700 text-white py-2 px-4 rounded" href="{{ route('community.create') }}">Create</a>
        </div>
        <div>
            <table class="table-auto border-collapse border border-amber-950 w-10/12 mx-auto">
                <thead>
                    <tr>
                        <th class="border border-amber-950">ID</th>
                        <th class="border border-amber-950">ชื่อชุมชน</th>
                        <th class="border border-amber-950">Location</th>
                        <th class="border border-amber-950">District</th>
                        <th class="border border-amber-950">Province</th>
<th class="border border-amber-950">Tag ที่เชื่อม</th>
<th class="border border-amber-950">จัดการ</th>

                    </tr>
                </thead>
                <tbody>
                    @foreach ($communities as $item)
<tr>
    <td class="border border-amber-950">{{ $item->id }}</td>
    <td class="border border-amber-950">{{ $item->name }}</td>
    <td class="border border-amber-950">{{ $item->location }}</td>
    <td class="border border-amber-950">{{ $item->district }}</td>
    <td class="border border-amber-950">{{ $item->province }}</td>

    {{-- แสดง Tag ที่เชื่อม --}}
    <td class="border border-amber-950">
        @if ($item->tags->isEmpty())
            <span class="text-gray-400">ไม่เชื่อม</span>
        @else
            <ul class="list-disc list-inside text-sm">
                @foreach ($item->tags as $t)
                    <li>{{ $t->tag_name }}</li>
                @endforeach
            </ul>
        @endif
    </td>

    {{-- จัดการ --}}
    <td class="border border-amber-950">
        <form action="{{ route('community.destroy',$item) }}" method="POST">
            <a class="bg-amber-500 hover:bg-amber-700 text-white py-2 px-4 rounded"
               href="{{ route('community.edit',$item) }}">
                <span class="material-symbols-outlined">edit</span>
            </a>

            @csrf
            @method('DELETE')

            <button type="submit"
                class="bg-red-500 hover:bg-red-700 text-white py-2 px-4 rounded"
                onclick="return confirm('ยืนยันการลบ?')">
                <span class="material-symbols-outlined">delete</span>
            </button>
        </form>
    </td>
</tr>
@endforeach

