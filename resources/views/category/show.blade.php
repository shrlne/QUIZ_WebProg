@extends('layout.master')
@section('title', $category->name)

@section('content')
<div style="text-align:center; margin-top:40px;">
  <h1>{{ $category->name }}</h1>
  <p style="color:gray;">{{ $category->description }}</p>
</div>

@foreach($subjects as $subject)
@php
  $img = \Illuminate\Support\Str::startsWith($subject->image_path, ['http://','https://'])
        ? $subject->image_path
        : asset('img/' . ltrim($subject->image_path ?? '', '/'));
@endphp

<div class="row" style="display:flex; justify-content:center; margin-top:30px; margin-bottom:30px;">
  <div style="display:flex; gap:20px; max-width:1000px;">
    <img src="{{ $img }}" alt="{{ $subject->title }}"
         style="width:300px; height:170px; object-fit:cover; border-radius:14px;">
    <div style="flex:1;">
      <h3 style="margin:0;">{{ $subject->title }}</h3>
      <small>{{ $subject->created_at?->format('d M Y') }} | by {{ $subject->writer->name ?? 'Unknown' }}</small>
      <p style="max-width:560px; margin-top:8px;">
        {{ \Illuminate\Support\Str::limit($subject->description, 140) }}
      </p>
      <a href="{{ route('subjects.show', $subject->slug) }}"
         style="float:right; background:#102c85; color:#fff; padding:8px 16px; border-radius:6px; text-decoration:none;">
        Read more...
      </a>
    </div>
  </div>
</div>
@endforeach
@endsection
