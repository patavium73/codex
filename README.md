🧱 Stack Tecnologico Richiesto

Backend: PHP 8+
Database: MySQL / MariaDB
Server: Apache
Frontend: HTML5, CSS3, JavaScript
Framework opzionale: Bootstrap 5
Architettura: MVC modulare
Sicurezza: PDO prepared statements, password_hash, CSRF protection
Compatibilità mobile responsive

📦 Output richiesto

Struttura cartelle organizzata
File database.sql completo
File config.php configurabile
Script installazione guidata
Documentazione installazione
Demo user e credenziali admin
Commenti nel codice

🔐 Sistema Utenti
Il sistema deve includere:
Registrazione e login
Ruoli utente:
Admin
Manager
Tecnico
Visualizzatore
Gestione permessi granulare
Recupero password
Log attività utenti

🏭 Funzionalità CMMS richieste
📋 Gestione Asset
Creazione e gestione asset
Gerarchia asset
Storico manutenzioni
Documenti e immagini allegati
Codici QR asset

🛠 Gestione Ordini di Lavoro
Creazione work order
Stati personalizzabili
Priorità
Assegnazione tecnici
Tracking tempo lavoro
Checklist manutenzione
Allegati file

🔁 Manutenzione Programmata
Pianificazione automatica
Scheduler ricorrenze
Promemoria
Generazione automatica work order

📦 Magazzino Ricambi
Gestione parti di ricambio
Livelli scorte minime
Movimenti magazzino
Collegamento ricambi agli asset
Storico utilizzo componenti

👷 Gestione Tecnici
Profili tecnici
Competenze
Calendario interventi
Assegnazione attività

📊 Dashboard e Report
KPI manutenzione
Grafici
Storico interventi
Costi manutenzione
Export PDF / Excel

🔔 Sistema Notifiche

Email notifiche
Alert scadenze manutenzione
Avvisi stock minimo
🗄 Database
Genera schema SQL con:
Tabelle normalizzate
Relazioni chiave esterna
Indici performance
Dati demo

🎨 UI / UX

Design moderno dashboard
Sidebar navigazione
Dark mode opzionale
Responsive mobile friendly
⚙ Installazione
Il sistema deve includere:
Wizard installazione
Controllo requisiti server
Setup database automatico
Creazione admin iniziale

🔒 Sicurezza

Implementare:
Sanitizzazione input
Prepared statements PDO
CSRF token
Session security
Protezione upload file

📁 Struttura progetto
Generare struttura simile:

/cmms
 ├── config
 ├── controllers
 ├── models
 ├── views
 ├── assets
 ├── uploads
 ├── install
 ├── database
 └── index.php
