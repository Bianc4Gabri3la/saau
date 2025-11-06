@extends('layouts.app')
@section('title', $animal->name . ' • Detalhe')
@section('content')
<div class="grid md:grid-cols-2 gap-8">
  <div class="card-soft overflow-hidden">
    <img src="{{ $animal->cover_url }}" class="w-full h-[380px] object-cover" alt="{{ $animal->name }}">
  </div>
  <div>
    <h1 class="text-3xl font-bold text-saau-brown">{{ $animal->name }}</h1>
    <p class="mt-2 text-saau-gray">{{ ucfirst($animal->species) }} • {{ $animal->size }} • {{ $animal->sex == 'female' ? 'Fêmea' : 'Macho' }}</p>
    <p class="mt-4">{{ $animal->description }}</p>
    <div class="mt-6 flex gap-3">
      <a href="{{ url('/solicitar-adocao/'.$animal->id) }}" class="btn-brand">Quero adotar</a>
      <a href="{{ route('animals.index') }}" class="px-4 py-2 rounded-md border border-black/10">Voltar</a>
    </div>
  </div>
</div>
@endsection
