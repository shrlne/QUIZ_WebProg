@extends('layout.master')
@section('title', 'About Us')

@section('content')
<div class="container py-5">            {{-- <-- bungkus pakai .container --}}
  <div class="mx-auto text-center" style="max-width: 800px;"> {{-- konten dibatasi & ditengah --}}
    <h1 class="mb-4" style="font-size: 50px; margin-top: 100px;">About Us</h1>

    <p style="font-size: 20px; margin-bottom: 50px; margin-top: 50px;">
      EduFun adalah perusahaan pendidikan berbasis teknologi asal Indonesia.
      EduFun menyediakan layanan akses pendidikan dalam format tulisan berbahasa Indonesia
      yang disajikan secara online melalui website.
    </p>

    <p style="font-size: 20px;">
      Hingga Juni 2024, EduFun memiliki lebih dari 10 ribu pengguna.
      EduFun hadir sebagai bentuk revolusi dari pendidikan di Indonesia
      dengan mengedepankan cara berpikir kritis, logis, rasional, dan
      sumber pengetahuan sains yang terintegrasi terhadap semua mahasiswa
      IT di Indonesia. EduFun bercita-cita mencetak generasi Indonesia yang
      memahami ilmu pengetahuan dan cinta belajar.
    </p>
  </div>
</div>
@endsection

@section('footer')
@endsection
