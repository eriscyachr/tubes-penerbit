@extends('layouts.app')

@section('title', 'Daftar Penerbit')

@section('content')
  <h2>Daftar Penerbit</h2>
  <table>
    <tr>
      <th>Nama Penerbit</th>
      <th>Kontak Sales</th>
      <th>Alamat</th>
      <th>Wilayah Asal</th>
      <th>Aksi</th>
    </tr>
    @forelse ($penerbit as $p)
    <tr>
      <td>{{ $p->nama }}</td>
      <td>{{ $p->kontak }}</td>
      <td>{{ $p->alamat }}</td>
      <td>{{ $p->wilayah }}</td>
      <td class="aksi">
        <a href="{{ route('penerbit.show', $p) }}">Detail</a>

        @can('update', $p)
          <a href="{{ route('penerbit.edit', $p) }}">Edit</a>
        @endcan

        {{-- Tombol Hapus disembunyikan untuk role selain admin --}}
        @can('delete', $p)
          <form action="{{ route('penerbit.destroy', $p) }}" method="POST"
                onsubmit="return confirm('Yakin hapus data ini?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="hapus">Hapus</button>
          </form>
        @endcan
      </td>
    </tr>
    @empty
    <tr><td colspan="5">Belum ada data penerbit.</td></tr>
    @endforelse
  </table>
@endsection
