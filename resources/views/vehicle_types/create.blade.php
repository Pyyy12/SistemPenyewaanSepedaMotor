@extends('layouts.app')

@section('content')
<h4>Tambah Vehicle Type</h4>

<form method="POST" action="{{ route('vehicle-types.store') }}">
    @csrf

    <div class="mb-3">
        <label class="form-label">Type Name</label>
        <input type="text" name="type_name" class="form-control" value="{{ old('type_name') }}">
    </div>

    <button class="btn btn-success">Simpan</button>
    <a href="{{ route('vehicle-types.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
