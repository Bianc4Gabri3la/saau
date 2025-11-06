@extends('layouts.app')
@section('title','Adote um amigo')
@section('content')
<h2 class="text-2xl font-semibold text-saau-brown mb-4">Animais para adoção</h2>

<form method="GET" class="grid md:grid-cols-5 gap-3 mb-6">
  <input name="q" value="{{ request('q') }}" placeholder="Buscar por nome ou cidade" class="px-3 py-2 rounded border border-black/10">
  <select name="species" class="px-3 py-2 rounded border border-black/10">
    <option value="">Espécie</option>
    <option value="dog" @selected(request('species')=='dog')>Cachorro</option>
    <option value="cat" @selected(request('species')=='cat')>Gato</option>
  </select>
  <select name="size" class="px-3 py-2 rounded border border-black/10">
    <option value="">Porte</option>
    <option value="small" @selected(request('size')=='small')>Pequeno</option>
    <option value="medium" @selected(request('size')=='medium')>Médio</option>
    <option value="large" @selected(request('size')=='large')>Grande</option>
  </select>
  <select name="sex" class="px-3 py-2 rounded border border-black/10">
    <option value="">Sexo</option>
    <option value="female" @selected(request('sex')=='female')>Fêmea</option>
    <option value="male" @selected(request('sex')=='male')>Macho</option>
  </select>
  <button class="btn-brand">Filtrar</button>
</form>

@if($animals->count()==0)
  <div class="p-6 card-soft">Nenhum animal disponível no momento.</div>
@else
  <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach($animals as $a)
      <div class="card-soft overflow-hidden hover:shadow-lg transition">
        <a href="{{ route('animals.show',$a) }}">
          <img src="{{ $a->cover_url }}" class="w-full h-48 object-cover" alt="{{ $a->name }}">
        </a>
        <div class="p-4">
          <span class="text-xs bg-saau-beige px-2 py-1 rounded">{{ ucfirst($a->species) }} • {{ $a->size }}</span>
          <h3 class="mt-2 text-lg font-semibold text-saau-brown">{{ $a->name }}</h3>
          <p class="text-sm text-saau-gray">{{ $a->city }}</p>
          <a class="mt-3 inline-flex items-center gap-2 px-4 py-2 rounded-md bg-saau-orange text-white hover:opacity-90" href="{{ route('animals.show',$a) }}">
            Quero adotar
          </a>
        </div>
      </div>
    @endforeach
  </div>
  <div class="mt-6">{{ $animals->withQueryString()->links() }}</div>
@endif
@endsection
