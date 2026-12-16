@extends('layouts.app')
@section('title', $topic->name)
@section('content')
    <h1>Topic: {{ $topic->name }}</h1>
     <p>{{ $ticketCount }} {{ $ticketCount === 1 ? 'ticket' : 'tickets' }}</p>
    @foreach ($tickets as $ticket)
        @include('tickets._card', ['ticket' => $ticket])
    @endforeach
@endsection