@extends('welcome')

@section('content')
    <h2>Eliminar Proyecto</h2>
    <p>¿Estás seguro que deseas eliminar el proyecto <strong>{{ $proyecto->nombre }}</strong>?</p>
    <form action="{{ route('projects.destroy', $proyecto->id) }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit">Eliminar</button>
        <a href="{{ route('projects.index') }}">Cancelar</a>
    </form>
@endsection
