@extends('layouts.app')

@section('content')
<div class="alert alert-warning">
    <h5>Konfirmasi Hapus Vehicle</h5>
    <p>Serial: <strong>{{ $vehicle->serial_number }}</strong></p>

    <form method="POST" action="{{ route('vehicles.destroy',$vehicle->id) }}">
        @csrf
        @method('DELETE')
        <button class="btn btn-danger">Hapus</button>
        <a href="{{ route('vehicles.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
