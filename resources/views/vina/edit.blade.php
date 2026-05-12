@extends('layouts.app')

@section('content')

<h1>Uredi vino</h1>

<form action="{{ route('vina.update', $vino) }}"
      method="POST">

    @csrf
    @method('PUT')

    <input type="text"
           name="naziv"
           value="{{ $vino->naziv }}"
           class="form-control mb-3">

    <input type="text"
           name="vrsta"
           value="{{ $vino->vrsta }}"
           class="form-control mb-3">

    <input type="number"
           step="0.01"
           name="cijena"
           value="{{ $vino->cijena }}"
           class="form-control mb-3">

    <select name="podrum_id"
            class="form-control mb-3">

        @foreach($podrumi as $podrum)

            <option value="{{ $podrum->id }}"
                {{ $vino->podrum_id == $podrum->id ? 'selected' : '' }}>

                {{ $podrum->naziv }}

            </option>

        @endforeach

    </select>

    <button class="btn btn-primary">

        Update

    </button>

</form>

@endsection