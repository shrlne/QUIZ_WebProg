@extends('layout.master')
@section('title','Categories')

@section('content')
<div style="text-align:center; margin-top:50px;">
  <h1>Category</h1>
  <div style="display:flex; justify-content:center; gap:40px; margin-top:30px;">
    @foreach($categories as $c)
      <a href="{{ route('categories.show', $c->slug) }}"
         style="text-decoration:none; font-weight:700; color:#102c85;">
         {{ $c->name }}
      </a>
    @endforeach
  </div>
</div>
@endsection
