@extends('layouts.app')

@section('content')
<div class="alert alert-warning">
    <h5>Konfirmasi Hapus</h5>
    <p>Yakin ingin menghapus vehicle type: <strong>{{ $vehicleType->type_name }}</strong>?</p>

    <form method="POST" action="{{ route('vehicle-types.destroy',$vehicleType->id) }}">
        @csrf
        @method('DELETE')

        <button class="btn btn-danger">Ya, Hapus</button>
        <a href="{{ route('vehicle-types.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
