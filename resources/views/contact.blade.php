@extends('layouts.base')

@section('title', 'Contactez nous !')

@section('content')

<div class="title m-b-md">
    Contact
</div>
@include('flash')
<form action="/contact" method="post">
    @csrf
    
    <div class="m-b-md">
        <div>Sujet</div>
        <input type="text" name="sujet" />
    </div>
    
    <div class="m-b-md">
        <div>Votre Adresse Mail</div>
        <input type="email" name="email" />
    </div>
    
    <div class="m-b-md">
        <div>Votre Message</div>
        <textarea name="message" rows="4"></textarea>
    </div>
    
    <div class="m-b-md">
        <button type="submit">Envoyer</button>
    </div>
</form>

@endsection