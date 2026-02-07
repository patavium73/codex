# OpenCMMS

OpenCMMS è un CMMS web-based in PHP 8+ con architettura MVC modulare, pensato per installazioni LAMP self-hosted e completamente open architecture.

## Requisiti

- PHP 8+
- Apache con `mod_rewrite`
- MySQL / MariaDB

## Installazione rapida

1. Creare il database e importare lo schema:
   ```sql
   SOURCE database/schema.sql;
   ```
2. Configurare le credenziali in `config/config.php` oppure usare il wizard di installazione.
3. Puntare il DocumentRoot di Apache alla cartella `public`.
4. Accedere con l'utente demo: `admin@opencmms.local` / `password`.

## Wizard di installazione

Apri `http://tuo-dominio/install` per:

- Verificare i requisiti server.
- Inserire le credenziali database e importare lo schema.
- Creare l'admin iniziale.

## Moduli inclusi

- Dashboard operativa e KPI
- Asset management con gerarchia e storico manutenzioni
- Work orders con checklist e tracking tempi
- Magazzino ricambi e scorte
- Tecnici e competenze
- Scheduler manutenzione programmata
- Reportistica e export (placeholder UI)
- Sistema notifiche (placeholder UI)
- Registrazione utenti e recupero password

## Sicurezza

- PDO con prepared statements.
- Password protette con `password_hash`.
- Protezione CSRF sui form.
- Session cookie con `HttpOnly` e `SameSite`.

## Demo user

- **Email:** admin@opencmms.local
- **Password:** password

## Note

- I moduli avanzati (report/export, notifiche email, upload allegati) sono predisposti con schema e UI base.
- Per upload file, configurare in Apache le dimensioni massime e validare i MIME types in produzione.
