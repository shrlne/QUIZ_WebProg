@extends('layout.master')

@section('title', 'Subjects')

@section('content')
<div class="container mt-5 mb-5"> {{-- kasih margin atas & bawah --}}
  <h2 class="text-center mb-4" style="font-weight:600;">Daftar Subject</h2>
  <hr style="width:100px; border:2px solid #102c85; margin:auto; margin-bottom:40px;">

  @foreach ($subjects as $subject)
    <div class="p-4 mb-4 shadow-sm bg-white rounded" 
         style="max-width:900px; margin:auto;">
      <h4 style="color:#102c85;">{{ $subject->title }}</h4>
      <p class="text-muted mb-2">
        <strong>Kategori:</strong> {{ $subject->category->name }} |
        <strong>Penulis:</strong> {{ $subject->writer->name }}
      </p>
      <p style="text-align:justify;">{{ Str::limit($subject->description, 150) }}</p>
      <div class="text-end">
        <a href="{{ route('subjects.show', $subject->slug) }}" 
           class="btn btn-primary" 
           style="background-color:#102c85; border:none; border-radius:5px;">
          Read More
        </a>
      </div>
    </div>
  @endforeach
</div>
@endsection
