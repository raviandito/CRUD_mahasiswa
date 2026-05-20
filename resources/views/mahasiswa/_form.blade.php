@csrf

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label" for="nim">NIM</label>
        <input
            type="text"
            class="form-control @error('nim') is-invalid @enderror"
            id="nim"
            name="nim"
            value="{{ old('nim', $mahasiswa->nim) }}"
        >
        @error('nim')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label" for="nama">Nama Mahasiswa</label>
        <input
            type="text"
            class="form-control @error('nama') is-invalid @enderror"
            id="nama"
            name="nama"
            value="{{ old('nama', $mahasiswa->nama) }}"
        >
        @error('nama')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label" for="tempat_lahir">Tempat Lahir</label>
        <input
            type="text"
            class="form-control @error('tempat_lahir') is-invalid @enderror"
            id="tempat_lahir"
            name="tempat_lahir"
            value="{{ old('tempat_lahir', $mahasiswa->tempat_lahir) }}"
        >
        @error('tempat_lahir')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label" for="email">Email</label>
        <input
            type="email"
            class="form-control @error('email') is-invalid @enderror"
            id="email"
            name="email"
            value="{{ old('email', $mahasiswa->email) }}"
        >
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
{{--  --}}
<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label" for="tanggal_lahir">Tanggal Lahir</label>
        <input
            type="date"
            class="form-control @error('tanggal_lahir') is-invalid @enderror"
            id="tanggal_lahir"
            name="tanggal_lahir"
            value="{{ old('tanggal_lahir', optional($mahasiswa->tanggal_lahir)->format('Y-m-d')) }}"
        >
        @error('tanggal_lahir')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label" for="prodi">Program Studi</label>
        <select class="form-select @error('prodi') is-invalid @enderror" id="prodi" name="prodi">
            <option value="">Pilih Prodi</option>
            @foreach ($prodiOptions as $prodi)
                <option value="{{ $prodi }}" @selected(old('prodi', $mahasiswa->prodi) === $prodi)>
                    {{ $prodi }}
                </option>
            @endforeach
        </select>
        @error('prodi')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label" for="jk">Jenis Kelamin</label>
        <select class="form-select @error('jk') is-invalid @enderror" id="jk" name="jk">
            <option value="">Pilih Jenis Kelamin</option>
            @foreach ($jkOptions as $jk)
                <option value="{{ $jk }}" @selected(old('jk', $mahasiswa->jk) === $jk)>
                    {{ $jk }}
                </option>
            @endforeach
        </select>
        @error('jk')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="mb-4">
    <label class="form-label" for="alamat">Alamat</label>
    <textarea
        class="form-control @error('alamat') is-invalid @enderror"
        id="alamat"
        name="alamat"
        rows="4"
    >{{ old('alamat', $mahasiswa->alamat) }}</textarea>
    @error('alamat')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
