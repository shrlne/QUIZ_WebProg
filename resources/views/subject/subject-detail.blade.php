@extends('layout.master')

@section('title', $subject->title)

@section('content')
<div style="max-width: 960px; margin: 40px auto; text-align: center;">

  <h2 style="margin-bottom: 10px;">{{ $subject->title }}</h2>
  <p style="color:#666">
    <strong>Kategori:</strong> {{ $subject->category->name }} |
    <strong>Penulis:</strong> {{ $subject->writer->name }}
  </p>

  @php
    $img = \Illuminate\Support\Str::startsWith($subject->image_path, ['http://','https://'])
            ? $subject->image_path
            : asset('img/' . ltrim($subject->image_path ?? '', '/'));
  @endphp

  <img src="{{ $img }}"
       alt="{{ $subject->title }}"
       style="width:100%; max-width: 760px; border-radius:16px; object-fit:cover; 
              box-shadow:0 4px 12px rgba(0,0,0,.12); margin: 24px auto; display:block;">

  <div style="max-width: 760px; margin: 0 auto; text-align: justify; line-height: 1.8; font-size: 17px; margin-bottom: 100px;">
    {!! nl2br(e($subject->content)) !!}
  </div>

</div>
@endsection
