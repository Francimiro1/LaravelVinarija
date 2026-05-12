@extends('layouts.app')

@section('content')

<h1>Popis vina</h1>

<a href="{{ route('vina.create') }}"
   class="btn btn-success mb-3">

   Dodaj vino

</a>

<table class="table table-bordered">

    <tr>

        <th>ID</th>
        <th>Naziv</th>
        <th>Vrsta</th>
        <th>Cijena</th>
        <th>Podrum</th>
        <th>Akcije</th>

    </tr>

    @foreach($vina as $vino)

    <tr>

        <td>{{ $vino->id }}</td>

        <td>{{ $vino->naziv }}</td>

        <td>{{ $vino->vrsta }}</td>

        <td>{{ $vino->cijena }} €</td>

        <td>{{ $vino->podrum->naziv }}</td>

        <td>

            <a href="{{ route('vina.edit', $vino) }}"
               class="btn btn-warning">

               Edit

            </a>

            <form action="{{ route('vina.destroy', $vino) }}"
                  method="POST"
                  style="display:inline">

                @csrf
                @method('DELETE')

                <button class="btn btn-danger"
                        onclick="return confirm('Obrisati?')">

                    Delete

                </button>

            </form>

        </td>

    </tr>

    @endforeach

</table>

@endsection