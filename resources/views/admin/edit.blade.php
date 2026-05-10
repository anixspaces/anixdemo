@extends('layouts.admin')
@section('title', 'Edit Gallery Image')

@section('header-actions')
    <a href="{{ route('admin.gallery.index') }}" class="text-sm text-ink-muted hover:text-ink flex items-center gap-1 transition-colors">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg> Back
    </a>
@endsection

@section('content')
<form method="POST" action="{{ route('admin.gallery.update', $gallery) }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    @include('admin.gallery._form', ['gallery' => $gallery])
</form>
@endsection