@extends('layouts.app')

@section('title', $title)

@section('content')
    <x-page-header :title="$title" />
    <div class="alert alert-info">
        Halaman <strong>{{ $title }}</strong> masih dalam tahap pengembangan.
    </div>
@endsection