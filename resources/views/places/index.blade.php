@extends('layouts.app')

@section('title', 'Places List')

@section('contents')
<div>
    <h1 class="font-bold text-2xl ml-3">Places List</h1>
    <a href="{{ route('admin/places/create') }}" class="text-white float-right bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">Add Place</a>
    <hr />
    @if(Session::has('success'))
    <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400" role="alert">
        {{ Session::get('success') }}
    </div>
    @endif

    <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
            <tr>
                <th scope="col" class="px-6 py-3">Id</th>
                <th scope="col" class="px-6 py-3">Place</th>
                <th scope="col" class="px-6 py-3">Location</th>
                <th scope="col" class="px-6 py-3">Place Photo</th>
                <th scope="col" class="px-6 py-3">Description</th>
                <th scope="col" class="px-6 py-3">Map Link</th> <!-- Add a new column for the map link -->
                <th scope="col" class="px-6 py-3">Action</th>
            </tr>
        </thead>
        <tbody>
            @if($place->count() > 0)
            @foreach($place as $item)
            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                <!-- <td>{{ $loop->iteration }}</td> -->
                <td>{{ $item->id }}</td>
                <td>{{ $item->place }}</td>
                <td>{{ $item->location }}</td>
                <td>
                    <img src="{{ asset($item->photo) }}" width="50" height="50" alt="Place Photo">
                </td>
                <td>{{ $item->description }}</td>
                <td>
                    <input type="text" name="map_link" value="{{ $item->map_link }}" class="w-full rounded-md p-2"> <!-- Input field for map link -->
                    <a href="{{ $item->map_link }}" target="_blank" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
        View Map
    </a>
                </td>
                <td class="w-36">
                    <div class="h-14 pt-5">
                        <a href="{{ route('admin/places/show', $item->id) }}" class="text-blue-800">Detail</a> |
                        <a href="{{ route('admin/places/edit', $item->id)}}" class="text-green-800 pl-2">Edit</a> |
                        <form action="{{ route('admin/places/destroy', $item->id) }}" method="POST" onsubmit="return confirm('Delete?')" class="float-right text-red-800">
                            @csrf
                            @method('DELETE')
                            <button>Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
            @else
            <!-- <tr>
                <td class="text-center" colspan="5">Product not found</td>
            </tr> -->
            @endif
        </tbody>
    </table>
</div>
@endsection
