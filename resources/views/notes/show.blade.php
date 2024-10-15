@extends('layouts.app')

@section('content')
    <h1>Détails de la Note</h1>

    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Label FR: {{ $note->label_fr }}</h5>
            <h6 class="card-subtitle mb-2 text-muted">Label EN: {{ $note->label_en }}</h6>
            <p class="card-text">Entreprise: {{ $note->company }}</p>
            <img src="{{ asset('storage/'.$note->image) }}" alt="Note Image" class="img-fluid mb-2">
            <a href="{{ route('notes.edit', $note) }}" class="btn btn-warning">Modifier</a>
            <form action="{{ route('notes.destroy', $note) }}" method="POST" style="display: inline-block;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette note ?')">Supprimer</button>
            </form>
        </div>
    </div>
@endsection

