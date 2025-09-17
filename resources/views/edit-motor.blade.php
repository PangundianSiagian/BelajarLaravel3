@extends('app')

@section('content')
<div class="container">
    <h1>Edit Data Motor</h1>
    <p class="lead">Silakan ubah detail motor pada form di bawah ini.</p>

    <form action="{{ route('motor.update', $motor->id) }}" method="POST" class="form-tambah">
        @csrf
        @method('PUT') 
        <div class="form-group">
            <label for="merk">Merk Motor</label>
            <input type="text" id="merk" name="merk" value="{{ $motor->merk }}" required>
        </div>

        <div class="form-group">
            <label for="jenis">Jenis Motor</label>
            <input type="text" id="jenis" name="jenis" value="{{ $motor->jenis }}" required>
        </div>

        <div class="form-group">
            <label for="cc">Kapasitas Mesin (CC)</label>
            <input type="text" id="cc" name="cc" value="{{ $motor->cc }}" required>
        </div>

        <div class="form-group">
            <button type="submit" class="btn">Update Data</button>
        </div>
    </form>
</div>
@endsection