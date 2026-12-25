@extends('layouts.app')

@section('title', 'Edit Dokumen')

@section('content')
    <h1>Edit Dokumen</h1>

    <section class="panel">
        <form action="{{ route('dokumen.update', $dokumen) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('dokumen._form')
        </form>
    </section>
@endsection
