@extends('layouts.app')
 
@section('title', 'Show Place')
 
@section('contents')
<h1 class="font-bold text-2xl ml-3">Place Details</h1>
<hr />
<div class="border-b border-gray-900/10 pb-12">
    <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
        <div class="sm:col-span-4">
            <label class="block text-sm font-medium leading-6 text-gray-900">Place</label>
            <div class="mt-2">
                {{ $place->place }}
            </div>
        </div>
 
        <div class="sm:col-span-4">
            <label class="block text-sm font-medium leading-6 text-gray-900">Location</label>
            <div class="mt-2">
                {{ $place->location }}
            </div>
        </div>
        <div class="sm:col-span-4">
            <label class="block text-sm font-medium leading-6 text-gray-900">Place Photo</label>
            <div class="mt-2">
                {{ $place->photo }}
            </div>
        </div>
        <div class="sm:col-span-4">
            <label class="block text-sm font-medium leading-6 text-gray-900">Description</label>
            <div class="mt-2">
                {{ $place->description }}
            </div>
        </div>
        </form>
    </div>
</div>
@endsection