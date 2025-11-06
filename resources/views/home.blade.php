@extends('layouts.app')
@section('title','SAAU • Adoção responsável')
@section('content')
<div class="grid md:grid-cols-2 gap-8 items-center">
  <div>
    <h1 class="text-3xl md:text-4xl font-bold text-saau-brown">Adote. Salve. Ame. 🐾</h1>
    <p class="mt-4 text-saau-gray">Encontre seu novo amigo entre dezenas de animais esperando um lar. A SAAU precisa de você.</p>
    <div class="mt-6 flex gap-3">
      <a href="{{ route('animals.index') }}" class="btn-brand">Ver animais</a>
      <a href="{{ url('/doacoes') }}" class="badge-accent inline-flex items-center">Doar agora</a>
    </div>
  </div>
  <div class="card-soft p-3">
    <img class="rounded-xl2" src="https://images.unsplash.com/photo-1543852786-1cf6624b9987?q=80&w=1200&auto=format&fit=crop" alt="Cães para adoção">
  </div>
</div>
@endsection
