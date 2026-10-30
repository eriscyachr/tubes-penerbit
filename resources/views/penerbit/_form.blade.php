<label for="nama">Nama Penerbit</label>
<input type="text" id="nama" name="nama" value="{{ old('nama', $penerbit->nama ?? '') }}" required>
@error('nama') <small class="error">{{ $message }}</small> @enderror

<label for="kontak">Kontak Sales</label>
<input type="text" id="kontak" name="kontak" value="{{ old('kontak', $penerbit->kontak ?? '') }}" required>
@error('kontak') <small class="error">{{ $message }}</small> @enderror

<label for="alamat">Alamat</label>
<input type="text" id="alamat" name="alamat" value="{{ old('alamat', $penerbit->alamat ?? '') }}" required>
@error('alamat') <small class="error">{{ $message }}</small> @enderror

<label for="wilayah">Wilayah Asal</label>
<input type="text" id="wilayah" name="wilayah" value="{{ old('wilayah', $penerbit->wilayah ?? '') }}" required>
@error('wilayah') <small class="error">{{ $message }}</small> @enderror
