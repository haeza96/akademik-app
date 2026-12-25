@extends('layouts.app')

@section('title', 'Upload Dokumen')

@section('content')
    <h1>Upload Dokumen</h1>

    <section class="panel">
        <form action="{{ route('dokumen.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('dokumen._form')
        </form>
    </section>
@endsection
