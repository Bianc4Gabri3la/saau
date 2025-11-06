<header class="bg-saau-yellow text-saau-brown shadow">
  <div class="max-w-6xl mx-auto flex items-center justify-between p-4">
    <a href="{{ url('/') }}" class="flex items-center gap-3">
      <img src="/img/logo-saau.svg" alt="SAAU" class="h-9">
      <span class="font-semibold tracking-wide">SAAU Umuarama</span>
    </a>
    <nav class="flex gap-6 text-sm">
      <a href="{{ route('animals.index') }}" class="hover:text-saau-orange">Adote</a>
      <a href="{{ url('/como-funciona') }}" class="hover:text-saau-orange">Como funciona</a>
      <a href="{{ url('/doacoes') }}" class="hover:text-saau-orange">Doações</a>
      @auth
        <a href="{{ url('/admin') }}" class="hover:text-saau-orange">Admin</a>
      @endauth
    </nav>
  </div>
</header>
