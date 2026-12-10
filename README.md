# Best Things to Do in Sicily

Repository del codice custom del sito WordPress. Le regole di sviluppo sono in `AGENTS.md`.

## Sviluppo locale

- Repository: `https://github.com/DavideG89/bestthingstodoinsicily.git`
- Checkout: `/Users/davidegiuliano/Desktop/BEST THINGS/bestthingstodo`
- Sito Local: `bestthingstodo`, dominio `http://bestthingstodo.local`
- Installazione WordPress: `/Users/davidegiuliano/Local Sites/bestthingstodo/app/public`
- Ambiente creato in Local: PHP 8.2.29, nginx 1.26.1, MySQL 8.4.0.

La cartella `wp-content/themes/bestthingstodo` del checkout è riservata al tema custom e collegata simbolicamente nella directory dei temi dell’installazione Local. Modificare i sorgenti nel checkout: Local leggerà gli stessi file, senza copie da sincronizzare.

La cartella contiene token SCSS e una demo statica in `preview/`, esposta ora dal tema temporaneo attivo “Best Things to Do in Sicily — Preview”. La homepage WordPress mostra la demo tramite `index.php`. Tailwind e ACF non sono ancora configurati.

Homepage: `http://bestthingstodo.local/` (Local deve essere avviato). La copia statica resta disponibile sotto `/wp-content/themes/bestthingstodo/preview/index.html`. CSS, JavaScript e icone usano percorsi compatibili con il dominio di Live Link. Attivare Live Link da Local per condividere la demo; il tunnel esterno non è ancora stato verificato.

La demo usa HTML/CSS/JS, Lora e Source Sans 3 caricati da Google Fonts, foto remote del sito attuale e un marchio tipografico provvisorio. I testi principali provengono dal DOC; titoletti editoriali, pulsanti e brevi raccordi sono proposte da approvare. Il footer è dimostrativo, non quello definitivo. Il widget ufficiale TripAdvisor è sostituito temporaneamente dal collegamento alle recensioni reali; nessuna recensione o valutazione è inventata. Le card aprono una scheda dimostrativa con link al sito esistente, lo shop rimanda a Sicily Lover. Nessun form o pagamento viene gestito dalla demo.

La palette della demo importa `preview/tokens.css`, generato dalla sezione `:root` dei token SCSS. Rigenerarlo dopo modifiche ai token; la build Sass/Tailwind definitiva sarà configurata con il tema. I colori secondari della demo sono proposte. Verificati menu mobile, apertura/chiusura dialog e assenza di overflow a 390 px. Rapporti di contrasto: navy/bianco 14,8:1 circa, oro/navy 8,6:1 circa, blu/bianco 7,1:1 circa. Non è una certificazione completa WCAG.

Avviare il sito dall’app Local e aprire il pulsante WP Admin per amministrarlo. Le credenziali sono gestite localmente e non vanno salvate nel repository.

## Cosa versionare

Versionare tema custom, eventuali plugin di progetto e configurazioni di build. Core WordPress, plugin di terzi, database e media restano nell’installazione Local. Non aggiungere credenziali o backup al repository. Il file `.gitignore` protegge dai file locali più comuni, ma controllare sempre il diff prima di ogni commit.

## Passaggio a SiteGround

Distribuire i file reali del tema, non il collegamento simbolico locale. Migrare separatamente database, media e dipendenze, sostituendo gli URL con strumenti compatibili con i dati serializzati. Configurare credenziali e ambiente sul server. Seguire inventario URL, redirect, verifiche SEO e piano di rollback descritti in `AGENTS.md` prima del lancio.


### Revisione cliente — 1 dicembre 2026

Applicati ordine delle sezioni, testi e CTA del documento alla homepage. Le sei card sono link HTML completi; card, pulsanti finali e footer mantengono il planner dimostrativo per i cinque percorsi e lo shop esterno per il sesto. Il tema risolve i link del planner sullo stesso host (compatibile con Local Live Link).

Materiali ancora provvisori: logo, fotografie e video. La sezione recensioni riserva il posto al video YouTube definitivo e al widget ufficiale Tripadvisor: non contiene punteggi o recensioni inventati. Oro su fondi chiari: token `--color-gold-on-light` (#85621c). Anteprima sempre noindex. Controlli eseguiti: sintassi PHP/JS, struttura essenziale HTML, contrasto oro su superfici chiare. Nessuna verifica browser, come richiesto dal proprietario.

## Plugin Viaggi — primo step WordPress

Sorgente: `wp-content/plugins/bestthings-core/bestthings-core.php`. Registrazione di Esperienze (`bt_experience`) e Tour (`bt_tour`), raggruppati in Viaggi. Campi nativi: titolo, contenuto, riassunto e revisioni; immagine in evidenza predisposta (richiede supporto del tema definitivo). I campi SCF saranno aggiunti nello step successivo.

Per ora i CPT non generano pagine pubbliche, archivi, URL riscritti o endpoint REST. Nessuna modifica alla homepage dimostrativa, nessun invio email e nessun dato creato automaticamente. Non occorre rigenerare i permalink in questo step. SCF è già attivo secondo conferma del proprietario, senza verifica automatica.

Su Local collegare questa cartella sotto `wp-content/plugins/bestthings-core` e attivare “Best Things — Viaggi”. In produzione distribuire la cartella reale, come per il tema.


## Stato corrente — tema PHP 0.2.0

La homepage Local usa ora `front-page.php`, non più l’inclusione di `preview/index.html`. Nessuna modifica al database richiesta. Il vecchio prototipo resta consultabile e il planner continua a usare la versione statica.

- `functions.php`, `inc/theme.php`: setup, menu nativo, enqueue, URL portabili e caricamento dati.
- `header.php`, `footer.php`: elementi globali; menu WordPress con fallback ai collegamenti approvati.
- `template-parts/sections/`: hero, statement, story, roots, offers, benefits, reviews, closing.
- `template-parts/components/card.php`: varianti tour/planner. La variante planner è predisposta ma non ancora collegata al planner statico.
- `template-parts/components/button.php`: primary, secondary, text, play; semantica link/azione separata dallo stile.
- `template-parts/components/benefit.php`: icona, titolo e descrizione.
- `data/homepage.json`: snapshot approvato di offerte e vantaggi, ora renderizzati dal server senza JavaScript.
- `assets/css/`, `assets/js/`, `assets/icons/`: risorse attive del tema. Non modificare la copia preview per cambiare la homepage WordPress.

Il tema è una base PHP funzionante, non ancora l’integrazione SCF definitiva: i testi sono nei partial e nel JSON. Restano da implementare SCF Flexible Content/opzioni, build Sass/Tailwind, font locali, gestione media WordPress e migrazione del planner. Il noindex di sviluppo rimane attivo tramite filtro WordPress; rimuoverlo solo al lancio. Nessun invio email reale.

Il modello amministrativo successivo concordato è Tours → Custom Private Tours (esperienze) / Sicily Lovers’ Tour (edizioni). Il plugin attivo non è stato modificato in questo step del tema.


### Definizioni SCF locali

`inc/fields.php` registra in PHP il gruppo Homepage — sezioni, campo `bt_page_sections`. Sette layout, con Testo/media riutilizzato per i due blocchi introduttivi. Campi con chiavi stabili, immagini restituite come ID, link come array e formattazione controllata. Il gruppo compare nella pagina statica impostata come homepage; non è stata creata né assegnata una pagina in questo step. Nessun campo creato dal pannello o esportazione JSON duplicata.

Le definizioni preparano l’editor ma non modificano ancora il rendering. Prossimo step: adattatore dati SCF → componenti e importazione iniziale dei contenuti approvati, preservando eventuali modifiche editoriali. Header/footer globali ed edizioni saranno gestiti separatamente.


### Homepage WordPress / SCF attiva

Creata la pagina **Home** (ID locale 10), pubblicata e assegnata come pagina iniziale. Modifica da Pagine → Home → Homepage — sezioni. Otto sezioni salvate: hero, claim, due blocchi testo/media, offerte, vantaggi, recensioni e chiusura. Si possono modificare i contenuti e riordinare i layout; frontend e footer leggono le offerte salvate senza duplicarle. Header, fascia globale e struttura del footer restano nel tema in attesa dello step opzioni globali.

Sedici immagini uniche importate nella Libreria media: i campi memorizzano ID e il tema usa immagini responsive native. Logo e widget/video definitivi rimangono da fornire. Il planner resta il prototipo separato.

`inc/content.php` adatta i dati SCF ai template e limita i layout a una lista consentita. I componenti fanno escaping contestuale; i testi formattati usano `wp_kses_post`. Campi o sezioni svuotati non ripristinano contenuti statici. La homepage non legge più gli snapshot JSON al rendering.

Import eseguito con `wp eval-file tools/import-homepage.php`. Non ripeterlo per aggiornare testi: interrompe l'esecuzione se trova già i dati SCF, preservando modifiche editoriali. Le precedenti opzioni di pagina iniziale sono conservate in `bt_home_import_previous_settings`; la migrazione non ha eliminato pagine precedenti. Il file seed serve per nuovi ambienti vuoti; per SiteGround migrare il database con i media e sostituire gli URL con strumenti WordPress appropriati.

Verifica tecnica: lint PHP; rendering con WordPress; otto sezioni, sei card e otto vantaggi; testi confrontati con lo snapshot approvato (normalizzando la formattazione dei paragrafi); immagini valide, noindex, escaping H1 e assenza di fallback per sezioni vuote. Nessuna verifica browser.


### Build Tailwind e SCSS — 10 dicembre 2026

Dalla radice del repository, con Node.js 22 o successivo:

```sh
npm ci
npm run dev
# Prima del caricamento sul server:
npm run build
```

`dev` osserva SCSS, PHP e JS e ricompila; interrompere con Ctrl+C. Non avvia WordPress: Local rimane il server.

- `assets/scss/_tokens.scss`: fonte dei token condivisi (colori, font, scala tipografica e unità di spaziatura).
- `assets/scss/main.scss`: entrypoint Sass; `_existing.scss` conserva il CSS approvato. Estrarre progressivamente gli stili in componenti, senza riscrivere il layout in questa fase.
- `assets/scss/components/_header.scss`: stili del logo/header aggiunti dal proprietario.
- `assets/tailwind.css`: entrypoint Tailwind 4, mapping dei token e sorgenti PHP/JS esplicite; preview esclusa. Sass e Tailwind si compilano separatamente, senza passare direttive Tailwind a Sass.
- `assets/css/{tokens,main,tailwind}.css`: output generati e versionati. Non modificarli a mano. Caricare tutti e tre con il tema; sul server non serve Node o node_modules.

Tailwind non carica Preflight, per conservare il reset approvato. Esempi di utility: `bg-navy`, `text-gold`, `font-heading`, `text-hero`, `grid`, `md:grid-cols-2`. Scrivere classi complete nelle mappe delle varianti. Gli stili esistenti sono ancora CSS semantico non stratificato e prevalgono sulle utility stratificate in caso di conflitto: durante la migrazione rimuovere la vecchia dichiarazione equivalente, non aggiungere `!important`.

Il tema esistente non è stato convertito integralmente in utility. Controlli di questa fase: build produzione e lint PHP; nessuna verifica browser né deploy automatico.
