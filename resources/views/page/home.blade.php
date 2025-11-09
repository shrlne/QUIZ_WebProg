@extends('layout.master')
@section('title', 'Home')

@section('content')
<div class="row">
  <img src="{{ asset('img/peopleLearning.jpg') }}"
    alt="People Learning"
    style="width: 100%; height: 600px; display: block; object-fit: cover;">
</div>

{{-- Loop hanya 2 subject pertama dari database --}}
@foreach ($subjects as $subject)
@php
// Kalau image_path adalah URL (faker imageUrl), pakai langsung.
// Kalau bukan, anggap file lokal di public/img
$img = filter_var($subject->image_path, FILTER_VALIDATE_URL)
? $subject->image_path
: asset('img/' . ltrim($subject->image_path ?? '', '/'));
@endphp

<div class="row" style="display:flex; justify-content:center; margin-top:40px;">
  <div class="post-card" style="display:flex; gap:30px; max-width:1000px;">
    <div>
      <img src="{{ asset('img/' . $subject->image_path) }}"
        alt="{{ $subject->title }}"
        style="width:350px; height:200px; object-fit:cover; border-radius:20px;">

    </div>

    <div style="flex:1;" >
      <h3>{{ $subject->title }}</h3>
      <h6>
        {{ $subject->created_at?->format('d M Y') }}
        | by: {{ $subject->writer->name ?? 'Unknown' }}
      </h6>
      <p style="max-width:500px;">
        {{ \Illuminate\Support\Str::limit($subject->description, 120) }}
      </p>

      <div style="margin-bottom:10px;">
        <a href="{{ route('subjects.show', $subject->slug) }}"
          style="background-color:#102c85; color:white; border:none; border-radius:5px;
                  padding:8px 25px; text-decoration:none; float:right;">
          Read More...
        </a>
      </div>
    </div>
  </div>
</div>
@endforeach

<div style="margin-bottom:60px;"></div>
@endsection

@section('footer')
@endsection