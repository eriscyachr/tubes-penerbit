@extends('layouts.app')

@section('title', 'Edit Penerbit')

@section('content')
  <h2>Edit Penerbit</h2>
  <form action="{{ route('penerbit.update', $penerbit) }}" method="POST">
    @csrf
    @method('PUT')
    @include('penerbit._form')
    <button type="submit">Simpan Perubahan</button>
  </form>
@endsection
