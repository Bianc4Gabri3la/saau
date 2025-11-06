# SAAU Starter (Laravel 11 + Tailwind)

Pacote de início rápido com paleta SAAU, catálogo de animais e views base.

## Passo a passo
1. Criar projeto Laravel:
```bash
composer create-project laravel/laravel saau
cd saau
```
2. Copiar os arquivos deste pacote por cima da estrutura do Laravel.
3. Instalar deps frontend:
```bash
npm i -D tailwindcss postcss autoprefixer vite
```
4. Migrate + seed:
```bash
php artisan migrate
php artisan db:seed --class=AnimalSeeder
```
5. Rodar:
```bash
php artisan serve
npm run dev
```

Rotas: `/`, `/adote`, `/animais/{id}`.
