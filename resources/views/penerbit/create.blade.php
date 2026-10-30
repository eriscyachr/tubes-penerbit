@extends('layouts.app')

@section('title', 'Tambah Penerbit')

@section('content')
  <h2>Tambah Penerbit</h2>
  <form action="{{ route('penerbit.store') }}" method="POST">
    @csrf
    @include('penerbit._form')
    <button type="submit">Simpan</button>
  </form>
@endsection
