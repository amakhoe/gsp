# Projecto BillingFlow

Este projecto é uma aplicação web em Laravel com uma interface moderna em Tailwind CSS, focada em autenticação, gestão de facturas e páginas de apresentação.

## O que inclui

- Página inicial com layout moderno e responsivo
- Páginas de autenticação para login e registo
- Dashboard com visão geral para gestão de facturação
- Rotas para gestão de parties/facturação

## Requisitos do ambiente

O ambiente já está preparado com:

- PHP 8.2
- Laravel 12
- Node.js 24
- npm 11

## Como correr o projecto

1. Entre na pasta do projecto:
   ```bash
   cd c:\Users\Amakhoe\Desktop\lv\gsp
   ```

2. Instale as dependências PHP, se ainda não estiverem disponíveis:
   ```bash
   composer install
   ```

3. Instale as dependências do frontend:
   ```bash
   npm install
   ```

4. Inicie o servidor de desenvolvimento Laravel:
   ```bash
   php artisan serve
   ```

5. Em outro terminal, compile os assets com Vite:
   ```bash
   npm run dev
   ```

A aplicação ficará disponível em:
- http://127.0.0.1:8000

## Rotas principais

- `/` — página inicial
- `/login` — página de login
- `/register` — página de registo
- `/dashboard` — dashboard principal
- `/parties` — gestão de parties

## Estrutura principal

- `app/Http/Controllers/` — controladores da aplicação
- `resources/views/` — templates Blade com HTML e Tailwind
- `routes/web.php` — definição das rotas
- `database/` — migrations e seeders

## Comandos úteis

- Criar uma nova migration:
  ```bash
  php artisan make:migration nome_da_migration
  ```

- Executar migrations:
  ```bash
  php artisan migrate
  ```

- Executar testes:
  ```bash
  php artisan test
  ```

## Observações

Se quiser continuar o desenvolvimento, o próximo passo ideal é ligar a interface criada ao backend real, substituindo os dados estáticos por dados vindos da base de dados.
