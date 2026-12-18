@extends('layouts.app')
@section('title','Testimoni Pelanggan')
@section('content')
<section class="profile-hero"><span class="eyebrow">CUSTOMER STORIES</span><h1>Testimoni Pelanggan</h1><p>Ulasan dari pelanggan yang telah menyelesaikan pesanan di Uptown Cafe and Space.</p></section>
<section class="section"><div class="grid3">@forelse($reviews as $review)<article class="panel" style="padding:24px"><div style="color:#d49b36;font-size:22px">{{ str_repeat('★',$review->rating) }}{{ str_repeat('☆',5-$review->rating) }}</div><p>{{ $review->comment ?: 'Pelanggan memberikan rating untuk pesanan.' }}</p><b>{{ $review->user->name }}</b><small style="display:block">Ulasan terverifikasi · {{ $review->created_at->format('d M Y') }}</small></article>@empty<div class="empty">Belum ada testimoni yang ditampilkan.</div>@endforelse</div><div class="mt">{{ $reviews->links() }}</div><p class="mt">Sudah pernah memesan? <a class="textlink" href="{{ route('profile') }}">Masuk ke profil untuk memberi ulasan dan mendapatkan 5 poin.</a></p></section>
@endsection
