@extends('layouts.base')

@section('title', 'Bienvenue')

@section('content')
@if($word == 'PING')
<p>La page est en mode PING ({{ time() }})</p>
@else
<p>La page est en mode PONG ({{ time() }})</p>
@endif
   <h1>{{ $word }}</h1>
<form action="/traitement" method="post">
  @csrf
  <input type="text" name="texte" />
  <button type="submit">Envoyer</button>
</form>
@endsection