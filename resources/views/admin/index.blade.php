@extends('layouts.admin')

@section('title', 'Reviews')

@section('content')
<div class="container">
    <h1 class="my-4">User Reviews</h1>
    <div class="row">
        <div class="col-lg-12">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Place</th>
                        <th>Review</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reviews as $review)
                    <tr>
                        <td>{{ $review->user->name }}</td>
                        <td>{{ $review->place }}</td>
                        <td>{{ $review->review }}</td>
                        <td>{{ $review->created_at->format('M d, Y') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
