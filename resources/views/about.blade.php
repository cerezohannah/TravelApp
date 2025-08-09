@extends('layouts.user')

@section('title', 'About')

@section('contents')
<section class="py-3 py-md-5 mt-10"> <!-- Added mt-8 for margin top -->
  <div class="container">
    <div class="row gy-3 gy-md-4 gy-lg-0 align-items-lg-center">
      <div class="col-12 col-lg-6 col-xl-5">
        <img class="img-fluid rounded" loading="lazy" src="{{ asset('images/logo.png')}}" alt="About 1">
      </div>
      <div class="col-12 col-lg-6 col-xl-7">
        <div class="row justify-content-xl-center">
          <div class="col-12 col-xl-11">
            <h2 class="mb-3">Who Are We?</h2>
            <p class="lead fs-4 text-secondary mb-3">We are Travel Guide App helps you explore Dagupan City! Find the best spot to stay, eat, and visit in this place. Whether you're a local or a visitor, we've got you covered with info about places you want to explore. Start your Dagupan adventure with us!</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
