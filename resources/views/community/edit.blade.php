@extends('layouts.app')


@section('content')
<div class="w-2/3 mx-auto my-10">
    <div class="row">
        <div class="">
            <div class="my-4 text-center font-bold">
                <h2>Edit Tag</h2>
            </div>
            <div class="pull-right">
                <a class="my-4 font-bold rounded text-xs bg-green-500 hover:bg-green-500/80 text-white p-4" href="{{ route('community.index') }}" enctype="multipart/form-data">
                    Back</a>
            </div>
        </div>
    </div>
    @if ($message = Session::get('success'))
    <div class="bg-teal-100 border-t-4 border-teal-500 rounded-b text-teal-900 px-4 py-3 shadow-md" role="alert">
        <div class="flex">
          <div class="py-1"><svg class="fill-current h-6 w-6 text-teal-500 mr-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M2.93 17.07A10 10 0 1 1 17.07 2.93 10 10 0 0 1 2.93 17.07zm12.73-1.41A8 8 0 1 0 4.34 4.34a8 8 0 0 0 11.32 11.32zM9 11V9h2v6H9v-4zm0-6h2v2H9V5z"/></svg></div>
          <div>
            <p class="font-bold">{{ $message }}</p>
          </div>
        </div>
      </div>
    @endif
    @php
    $selected = $selectedTagIds ?? old('tag_id', []);    
    @endphp
<div class="bg-white rounded my-6">
    <form action="{{ route('community.update',$community->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="flex flex-row">
            <div class="basis-1/5">
                <strong>Name :</strong>
            </div>
            <div class="basis-4/5">
                <input class=" py-2 px-3 text-gray-700 bg-blue-50 border-amber-100 rounded-xs leading-tight focus:outline-none focus:shadow-outline"
                name="name"
                type="text"
                value="{{$community->name}}">
                @error('name')
                    <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <div class="flex flex-row">
            <div class="basis-1/5">
                <strong>Location :</strong>
            </div>
            <div class="basis-4/5">
                <input class=" py-2 px-3 text-gray-700 bg-blue-50 border-amber-100 rounded-xs leading-tight focus:outline-none focus:shadow-outline"
                name="location"
                type="text"
                value="{{$community->location}}">
                @error('name')
                    <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <div class="flex flex-row">
            <div class="basis-1/5">
                <strong>District :</strong>
            </div>
            <div class="basis-4/5">
                <input class=" py-2 px-3 text-gray-700 bg-blue-50 border-amber-100 rounded-xs leading-tight focus:outline-none focus:shadow-outline"
                name="district"
                type="text"
                value="{{$community->district}}">
                @error('name')
                    <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <div class="flex flex-row">
            <div class="basis-1/5">
                <strong>Province :</strong>
            </div>
            <div class="basis-4/5">
                <input class=" py-2 px-3 text-gray-700 bg-blue-50 border-amber-100 rounded-xs leading-tight focus:outline-none focus:shadow-outline"
                name="province"
                type="text"
                value="{{$community->province}}">
                @error('name')
                    <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <div class="flex flex-row">
            @foreach ($tags as $item)
                <div>
                <input class=" py-2 px-3 text-gray-700 bg-blue-50 border-amber-100 rounded-xs leading-tight focus:outline-none focus:shadow-outline"
                name="tag_id[]"
                type="checkbox"
                value="{{ $item->id }}"
                @checked(in_array($item->id, $selected))
                >
                <label>{{ $item->tag_name }}</label>
                </div>
            @endforeach
        </div>
        <button type="submit" class="font-bold rounded text-xs bg-blue-500 hover:bg-blue-500/80 text-white p-4">Submit</button>
    </form>
</div>
@endsection
