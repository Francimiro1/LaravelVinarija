@extends('layouts.app')

@section('content')

<h1>Dodaj vino</h1>

@if($errors->any())

    <div class="alert alert-danger">

        <ul>

            @foreach($errors->all() as $error)

                <li>{{ $error }}</li>

            @endforeach

        </ul>

    </div>

@endif

<form action="{{ route('vina.store') }}" method="POST">

    @csrf

    <input type="text"
           name="naziv"
           value="{{ old('naziv') }}"
           placeholder="Naziv vina"
           class="form-control mb-3">

    <input type="text"
           name="vrsta"
           value="{{ old('vrsta') }}"
           placeholder="Vrsta vina"
           class="form-control mb-3">

    <input type="number"
           step="0.01"
           name="cijena"
           value="{{ old('cijena') }}"
           placeholder="Cijena"
           class="form-control mb-3">

    <select name="podrum_id" class="form-control mb-3">

        @foreach($podrumi as $podrum)

            <option value="{{ $podrum->id }}">

                {{ $podrum->naziv }}

            </option>

        @endforeach

    </select>

    <button class="btn btn-success">

        Spremi

    </button>

</form>

@endsection