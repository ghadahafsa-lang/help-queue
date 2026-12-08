@extends('layouts.app')

@section('content')
    <h1>Détail du ticket #{{ $ticket->id }}</h1>

    <p><strong>Nom :</strong> {{ $ticket->name }}</p>

    <p><strong>Sujet :</strong> {{ $ticket->topic }}</p>

    <p><strong>Description :</strong> {{ $ticket->description }}</p>

    <p><strong>Date :</strong> {{ $ticket->created_at->diffForHumans() }}</p>

    <a href="/tickets">Retour à la liste</a>
@endsection@extends('layouts.app')

@section('title', $ticket->name)

@section('content')
    <h1>{{ $ticket->name }}</h1>

    <p><span class="topic">{{ $ticket->topic }}</span> - {{ $ticket->status }}</p>

    <p>{{ $ticket->description ?? 'No description' }}</p>

    <p>Asked {{ $ticket->created_at->diffForHumans() }}</p>

    <p><a href="{{ route('tickets.index') }}">Back to the queue</a></p>
@endsection
