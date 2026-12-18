@extends('layouts.app')
@section('title','Hubungi Kami · Uptown')
@section('content')
<section class="section" style="max-width:850px;margin:auto"><div class="section-head"><div><span class="eyebrow">CUSTOMER CARE</span><h1>Pengaduan & Contact</h1><p>Sampaikan pertanyaan, kendala pesanan, atau masukan untuk Uptown Cafe and Space.</p></div></div>
@if(!auth()->check())<div class="card" style="padding:24px"><p>Silakan masuk terlebih dahulu agar pengaduan tercatat pada akun dan kamu dapat memantau nomor tiket.</p><a class="btn" href="{{ route('login') }}">Masuk untuk Mengadu</a></div>@else
<form class="card" style="padding:26px" method="post" action="{{ route('complaints.store') }}">@csrf
<div class="field"><label>Nama</label><input value="{{ auth()->user()->name }}" disabled></div><div class="field"><label>Email</label><input value="{{ auth()->user()->email }}" disabled></div>
<div class="field"><label>Subjek Pengaduan</label><input name="subject" required maxlength="150" value="{{ old('subject') }}" placeholder="Contoh: Kendala pesanan"></div>
<div class="field"><label>Pesan / Keluhan</label><textarea name="message" rows="6" required minlength="10" placeholder="Jelaskan pengaduan atau pertanyaan kamu...">{{ old('message') }}</textarea></div>
<button class="btn" type="submit">Kirim Pengaduan</button> <a class="btn btn-outline" href="{{ route('complaints.mine') }}">Lihat Tiket Saya</a>
</form>@endif</section>@endsection
