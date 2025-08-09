@extends('layouts.user')

@section('title', 'Home')

@section('contents')

<div id="carouselExampleControls" class="carousel slide" data-ride="carousel">
    <div class="carousel-inner">
        <div class="carousel-item active">
            <img src="{{ asset('images/mbg.jpg') }}" class="d-block w-100" alt="...">
        </div>
        <div class="carousel-item">
            <img src="{{ asset('images/mbg1.jpg') }}" class="d-block w-100" alt="...">
        </div>
        <div class="carousel-item">
            <img src="{{ asset('images/mbg2.png') }}" class="d-block w-100" alt="...">
        </div>
    </div>
    <a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="sr-only">Previous</span>
    </a>
    <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="sr-only">Next</span>
    </a>
</div>

<div class="text-center mt-5">
    <h1 class="font-bold text-2xl ml-5 mt-6">Featured Places</h1>
    <hr />
    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
        @forelse($places as $place)
        <div class="bg-white rounded-lg shadow-md p-4">
            <img src="{{ asset($place->photo) }}" alt="{{ $place->place }}" class="w-full h-48 object-cover rounded-t-lg">
            <div class="p-4">
                <h2 class="text-xl font-semibold">{{ $place->place }}</h2>
                <p class="text-gray-700">{{ $place->location }}</p>
                <p class="mt-2">{{ $place->description }}</p>
                @if($place->map_link)
                <a href="{{ $place->map_link }}" class="mt-4 block text-center bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded-md" target="_blank">View Map</a>
                @endif
                <!-- Review Button -->
                <button onclick="toggleReviewForm({{ $place->id }})" class="mt-4 block text-center bg-green-500 hover:bg-green-600 text-white py-2 px-4 rounded-md">Leave a Review</button>
                <!-- Review Form -->
                <form id="reviewForm{{ $place->id }}" method="POST" action="{{ route('reviews.submit') }}" class="mt-4 hidden">
                    @csrf
                    <input type="hidden" name="user_id" value="{{ Auth::id() }}">
                    <input type="hidden" name="place_id" value="{{ $place->id }}">
                    <textarea name="comment" rows="3" class="form-control mt-2" placeholder="Write your review here..."></textarea>
                    <button type="submit" class="block text-center bg-green-500 hover:bg-green-600 text-white py-2 px-4 rounded-md mt-2">Submit Review</button>
                </form>
            </div>
        </div>
        @empty
        <p>No places found.</p>
        @endforelse
    </div>
</div>

<script>
    function toggleReviewForm(placeId) {
        var reviewForm = document.getElementById('reviewForm' + placeId);
        reviewForm.classList.toggle('hidden');
    }
</script>

@endsection
