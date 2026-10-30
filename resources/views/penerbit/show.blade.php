@extends('layouts.app')

@section('title', 'Detail Penerbit')

@section('content')
  <h2>Detail Penerbit</h2>
  <table>
    <tr><th>Nama Penerbit</th><td>{{ $penerbit->nama }}</td></tr>
    <tr><th>Kontak Sales</th><td>{{ $penerbit->kontak }}</td></tr>
    <tr><th>Alamat</th><td>{{ $penerbit->alamat }}</td></tr>
    <tr><th>Wilayah Asal</th><td>{{ $penerbit->wilayah }}</td></tr>
  </table>
  <p><a href="{{ route('penerbit.index') }}">&laquo; Kembali ke daftar</a></p>
@endsection
