@extends('layout.master')
@section('title', 'Writers')

@section('content')
<div style="text-align:center; margin-top:108px;">
  <h1>Our Writers</h1>
  <div style="display:flex; justify-content:center; gap:60px; flex-wrap:wrap; margin-top:90px; margin-bottom:100px;">

    @foreach ($writers as $writer)
    <div style="width:250px; background-color:#f8f9fa; border-radius:20px; padding:20px; box-shadow:0 4px 6px rgba(0,0,0,0.1);">
      <img src="{{ asset('img/' . $writer->photo) }}" 
           alt="{{ $writer->name }}" 
           style="width:100px; height:100px; border-radius:50%; object-fit:cover;">
      <h4 style="margin-top:15px;">{{ $writer->name }}</h4>
      <p style="color:gray; font-size:14px;">Spesialis {{ $writer->bio }}</p>
      <a href="{{ route('writers.show', $writer->id) }}" 
         style="text-decoration:none; background-color:#102c85; color:white; border-radius:10px; padding:6px 16px; display:inline-block; margin-top:10px;">
         View Works
      </a>
    </div>
    @endforeach

  </div>
</div>
@endsection
