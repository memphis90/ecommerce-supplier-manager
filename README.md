# Ecommerce Supplier Manager

Simulazione di un sistema di gestione fornitori per un ecommerce. Permette di associare prodotti a più fornitori, confrontare le offerte (prezzo e disponibilità) e aggiornare il fornitore attivo con un click.

## Funzionalità

- **Prodotti** — lista con fornitore attuale, alternativa migliore e delta costo evidenziato (verde/rosso)
- **Switch fornitore** — cambio del fornitore attivo con confirm dialog
- **Dettaglio prodotto** — modifica dati e gestione fornitori collegati
- **Fornitori** — lista con accesso al dettaglio
- **Dettaglio fornitore** — dati anagrafici, lista prodotti collegati con qty/costo, aggiunta/rimozione prodotti

## Stack

- **Backend** — Laravel 13, PHP 8.3, SQLite
- **Frontend** — Vue 3, Inertia.js v3, Tailwind CSS v4
- **Auth** — Laravel Fortify
- **Routing TS** — Laravel Wayfinder

## Requisiti

- PHP 8.3+
- Composer
- Node.js 20+
- npm

## Installazione

```bash
# 1. Clona il repository
git clone https://github.com/memphis90/ecommerce-supplier-manager.git
cd ecommerce-supplier-manager

# 2. Installa le dipendenze PHP
composer install

# 3. Installa le dipendenze JS
npm install

# 4. Copia il file di configurazione
cp .env.example .env

# 5. Genera la chiave applicazione
php artisan key:generate

# 6. Crea il database SQLite
touch database/database.sqlite

# 7. Esegui le migration e i seed
php artisan migrate:fresh --seed
```

## Avvio

```bash
# Avvia tutti i processi (Laravel + Vite)
composer run dev
```

Oppure separatamente:

```bash
# Terminale 1 — server Laravel
php artisan serve

# Terminale 2 — Vite (hot reload)
npm run dev
```

Apri [http://localhost:8000](http://localhost:8000) e accedi con:

| Campo | Valore |
|-------|--------|
| Email | `admin@brico.com` |
| Password | `password` |

## Comandi utili

```bash
# Reset completo del database con dati di esempio
php artisan migrate:fresh --seed

# Rigenera le rotte TypeScript (dopo modifiche ai controller)
php artisan wayfinder:generate

# Formattazione PHP
vendor/bin/pint

# Build produzione
npm run build
```
