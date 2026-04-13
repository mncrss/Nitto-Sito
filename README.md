# Nitto Restaurant - Full-Stack Web Application (Laravel)

Progetto di sviluppo web dinamico ispirato allo storico ristorante/pescheria "Nitto" di Catania. L'applicazione nasce come re-engineering didattico per approfondire le architetture MVC e l'integrazione di servizi esterni tramite API.

## 🌟 Overview del Progetto

Il progetto non si limita alla replica dell'interfaccia originale (Home Page), ma estende le funzionalità del sito attraverso un sistema gestionale completo che copre l'intero flusso utente: dalla registrazione alla prenotazione del tavolo, fino alla gestione dei piatti preferiti.

## 🛠 Caratteristiche Tecniche

### Core Funzionalità
- **Autenticazione & Sicurezza**: Sistema completo di Login e Registrazione utenti con gestione delle sessioni e protezione delle rotte.
- **Booking System**: Motore di prenotazione tavoli con salvataggio persistente su database MySQL.
- **User Dashboard**: Area riservata per la consultazione dello storico delle prenotazioni e gestione del profilo.
- **Dynamic Menu**: 
    - Catalogo consultabile con funzione di ricerca testuale.
    - Sistema di **Personal Wishlist**: possibilità di aggiungere o rimuovere piatti dai preferiti.
- **Feedback System**: Gestione delle recensioni degli utenti per i servizi offerti.

### Integrazioni & API
- **Spotify API (OAuth 2.0)**: Integrazione del protocollo di autorizzazione OAuth per il collegamento al servizio musicale.
- **spoonacular API**: Consumo di API REST esterne per l'esposizione dinamica della carta dei vini.

## 💻 Stack Tecnologico

- **Backend**: PHP 8.x con framework **Laravel**
- **Database**: MySQL (progettato tramite Migrations e relazioni Eloquent)
- **Frontend**: Blade Template Engine, CSS3 (layout responsive), JavaScript
- **Tools**: Composer per la gestione delle dipendenze, Git per il versionamento
