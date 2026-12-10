# Best Things to Do in Sicily — regole di sviluppo

## Obiettivo e ambito

- Fase attuale autorizzata: migrazione progressiva della homepage approvata a un tema PHP, principalmente in inglese. Prototipo conservato come riferimento. Possiamo riorganizzare le sezioni per migliorare la comunicazione e mettere in evidenza i tour. Le pagine dei singoli tour e relativi form sono una direzione futura, ancora da definire. Consentiti piccoli adeguamenti della palette per accessibilità; evitare oro su bianco nei testi e cornici luminose. Font scelti per la demo: Lora e Source Sans 3.
- Rifare bestthingstodoinsicily.com con un tema WordPress custom in PHP/HTML, Tailwind CSS e SCF (Secure Custom Fields), mantenendo lo stesso dominio.
- Il visitatore sceglie un tour e invia una richiesta all’agenzia tramite form. La richiesta non costituisce una prenotazione confermata. Non implementare pagamenti, checkout o disponibilità in tempo reale senza un nuovo requisito esplicito.
- Rendere il sito scalabile e semplice da aggiornare sia per il proprietario sia per la cliente, riducendo la necessità di intervenire sul codice per modifiche editoriali.
- Alberatura, landing di riferimento, contenuti e identità visiva sono ancora da definire. Non inventare template, palette, font, testi definitivi, tassonomie o struttura degli URL. Prima di implementare pagine, verificare i materiali e le decisioni approvate.
- Queste regole orientano le decisioni future: non richiedono di installare dipendenze o creare subito l’intera struttura del tema.

## Verifica del progetto e metodo di lavoro

- Preferenza esplicita del proprietario: modifiche mirate e controlli tecnici proporzionati; non aprire il browser per verifiche visive o funzionali senza richiesta. Il proprietario prova il risultato dopo la consegna.
- Revisione homepage: seguire i testi esatti di `modifiche alla landing page 1 dicembre 2026.doc`, senza riscritture autonome. Footer simile al precedente con le nuove voci e shop esterno. Media definitivi e widget ufficiale Tripadvisor ancora da fornire.

- La cartella di progetto e radice Git è `bestthingstodo`. Il repository condiviso dal proprietario è `https://github.com/DavideG89/bestthingstodoinsicily.git`, configurato come remote `origin`. Non cambiare remote senza indicazioni.
- Lo sviluppo WordPress avverrà con Local; il sito sarà trasferito su SiteGround al termine. Definire il collegamento tra checkout e installazione Local quando quest’ultima sarà disponibile, senza presumere che la radice del repository coincida con la document root WordPress.
- Mantenere portabili percorsi e URL tramite API WordPress e configurazione per ambiente. Non versionare database, upload, credenziali o configurazioni private di Local e SiteGround. Preparare la migrazione di database e media separatamente dal codice, preservando i dati serializzati quando si sostituiscono gli URL.
- Prima di intervenire, controllare workspace, radice Git, stato delle modifiche e istruzioni applicabili. Non sovrascrivere il lavoro esistente.
- Se manca il repository, dichiararlo; non inventare remote, branch o una cronologia già esistente.
- Esaminare prima codice, dipendenze, componenti, campi ACF e documentazione disponibili. Riutilizzare convenzioni sensate già presenti.
- Procedere con modifiche piccole, verificabili e proporzionate. Documentare decisioni che incidono su editor, modello dei dati, URL e manutenzione.
- Separare ambiente locale, staging e produzione. Non includere credenziali, dump con dati personali o configurazioni private nel repository.

## Architettura WordPress e PHP/HTML

- Seguire la template hierarchy e le API native di WordPress. Stabilire i template necessari solo dopo l’approvazione dell’alberatura.
- Separare recupero/preparazione dei dati, presentazione e comportamento. Mantenere i template leggibili e suddividere le responsabilità in file coerenti.
- Usare template part o funzioni di rendering con parametri espliciti e documentati; evitare dipendenze implicite da variabili globali o dal contesto di un ciclo.
- Tenere nel tema la presentazione. Collocare in un plugin di progetto le funzionalità che devono sopravvivere al cambio di tema, ad esempio eventuali tipi di contenuto, tassonomie e gestione delle richieste.
- Registrare script e stili tramite enqueue; non duplicare librerie e non modificare il core WordPress o plugin di terzi.
- Dichiarare versioni supportate di PHP, WordPress, ACF e strumenti di build quando si configura il progetto. Gestire chiaramente dipendenze mancanti senza fatal error sul sito pubblico.

## Design system e Tailwind

- Direzione concordata: evolvere lo stile esistente migliorando gerarchia, spaziature e dimensioni, dando maggiore evidenza ai tour. Usare i colori originali recuperati dal CSS come base in `assets/scss/_tokens.scss` del tema; collegare in seguito le proprietà CSS a Tailwind senza duplicare valori. Tipografia approvata: Lora e Source Sans 3.
- Pubblico principale: americani. Lingua principale inglese; considerare anche visitatori anziani e navigazione mobile. Logo principale Sicily Lover con firma Best Things to Do in Sicily; lo shop è un sito esterno, collegato tramite link.
- Per la nuova homepage includere al momento solo sezioni e offerte previste nel documento della cliente; questo non autorizza a cancellare pagine o URL esistenti. Team building rientra nel testo Corporate Trips & Events. Foto e loghi vettoriali saranno forniti.
- Usare i testi del documento come base, chiedendo quelli mancanti senza inventarli o riscriverli come definitivi. Gli screenshot sono riferimenti da interpretare nella direzione concordata.
- Dopo l’approvazione visiva, definire un’unica fonte di verità per colori semantici, tipografia, spaziature, contenitori, breakpoint, bordi, raggi e ombre.
- Usare nomi semantici per i token, legati alla funzione e non alla singola pagina. Mappare i token a Tailwind con il meccanismo previsto dalla versione installata.
- Definire una scala tipografica coerente, gerarchie dei titoli, interlinee e larghezze di lettura; una scala di spaziature e regole di layout responsive condivise.
- Evitare valori arbitrari ripetuti e varianti locali quasi identiche. Introdurre un’eccezione solo per un’esigenza reale, documentandone la ragione.
- Usare utility Tailwind e componenti di markup riutilizzabili; aggiungere classi CSS semantiche condivise quando migliorano leggibilità o gestiscono comportamenti complessi. Non trasformare ogni combinazione di utility in un’astrazione.
- Mantenere i nomi completi delle classi rilevabili dalla build. Per varianti dinamiche usare mappe esplicite di classi consentite e, solo se necessario, il meccanismo di inclusione della versione Tailwind adottata.
- Non permettere agli editor di inserire liberamente classi CSS, colori o spaziature. Esporre soltanto varianti approvate e comprensibili.

## Componenti e riuso

- Prima di creare un componente, cercare un equivalente nel progetto e verificarne struttura, dati, varianti, accessibilità e comportamento responsive.
- Riutilizzare o estendere un componente quando la sua responsabilità rimane chiara. Non forzare il riuso se richiede molti flag, condizioni annidate o accoppiamenti tra contesti diversi.
- Creare componenti distinti quando le differenze sono sostanziali; estrarre soltanto le parti realmente comuni.
- Definire per ogni componente dati richiesti e opzionali, varianti ammesse, comportamento con dati mancanti e stati interattivi pertinenti.
- Mantenere un inventario essenziale dei componenti con percorso, scopo e modalità d’uso. Evitare duplicazioni e sistemi di componenti più complessi delle esigenze reali.

## Modello dei contenuti e ACF

- Progettare il modello dei dati dopo l’alberatura approvata. Separare contenuti riutilizzabili, dati globali e dati specifici delle pagine senza duplicare informazioni.
- Scegliere tra campi nativi WordPress, ACF, relazioni e tassonomie in base alla funzione dei dati. Non memorizzare nello stesso campo informazioni che devono essere filtrate o gestite separatamente.
- Usare nomi tecnici coerenti e prefissati, chiavi stabili, etichette chiare, istruzioni editoriali, vincoli e validazione. Documentare tipo, obbligatorietà e formato di ritorno dei campi.
- Organizzare i gruppi per compito editoriale con sezioni, tab e logica condizionale essenziali. Esporre alla cliente ciò che serve per lavorare senza richiedere conoscenze tecniche.
- Usare repeater e Flexible Content soltanto quando servono davvero e quando l’edizione ACF adottata li supporta; definire limiti e composizioni consentite. Evitare un page builder senza vincoli e annidamenti profondi.
- Preferire ID per immagini e relazioni quando appropriato; risolverli con API WordPress. Non salvare HTML impaginato o URL assoluti interni quando esiste una rappresentazione strutturata più robusta.
- Versionare i gruppi tramite ACF Local JSON o registrazione PHP, scegliendo e documentando un flusso unico. Tenere stabili le chiavi e verificare la sincronizzazione tra ambienti.
- Le modifiche ai campi non migrano automaticamente i contenuti: prevedere backup, migrazione e verifica dei dati per rinomine, eliminazioni e cambi di tipo.
- Gestire campi opzionali vuoti senza blocchi inutili o layout rotti. Per dati essenziali mancanti, usare validazione editoriale e segnalazioni chiare, senza inventare contenuti pubblici.

## Tour e form di richiesta

- Definire i dati del tour e i campi del form in base ai requisiti approvati. Raccogliere solo informazioni necessarie alla gestione della richiesta.
- Associare la richiesta al tour tramite un identificatore validato lato server; non fidarsi di campi nascosti o parametri inviati dal browser.
- Prevedere etichette, istruzioni, errori associati ai campi, mantenimento dei dati validi e conferma comprensibile dell’invio. Rendere chiaro che l’agenzia deve ancora confermare la richiesta.
- Validare e normalizzare lato server; applicare protezioni CSRF appropriate, antispam e limitazione degli abusi. Un nonce non sostituisce autenticazione, autorizzazione o antispam.
- Usare destinatari configurati sul server e proteggere gli header delle email. Verificare consegna e gestione degli errori: il successo della funzione di invio non dimostra la consegna al destinatario.
- Concordare canale di recapito, eventuale archiviazione, tempi di conservazione e accessi ai dati. Non registrare dati personali nei log ordinari.
- Usare informative e consensi approvati; tenere separata un’eventuale adesione marketing dalla richiesta di informazioni. Non inventare testi legali.

## Accessibilità

- Assumere WCAG 2.2 livello AA come obiettivo di implementazione e verifica.
- Usare HTML semantico, landmark, gerarchia dei titoli coerente, link per navigare e pulsanti per azioni. Preferire elementi nativi all’ARIA.
- Garantire navigazione da tastiera, focus visibile e non coperto, ordine logico e gestione del focus nei componenti che lo richiedono.
- Verificare contrasto, zoom, ridisposizione dei contenuti, dimensione dei bersagli e assenza di informazioni affidate soltanto al colore.
- Distinguere immagini informative e decorative; prevedere testi alternativi editoriali appropriati. Rispettare la preferenza di movimento ridotto.
- Verificare manualmente navigazione, menu e form con tastiera e almeno uno screen reader; integrare controlli automatici senza considerarli sufficienti da soli.

## Prestazioni

- Generare CSS Tailwind per la produzione includendo tutte le sorgenti pertinenti. Caricare JavaScript solo dove serve e preferire miglioramenti progressivi.
- Usare immagini WordPress responsive con dimensioni dichiarate, formati e compressione appropriati. Applicare lazy loading alle immagini fuori schermo, non all’immagine principale responsabile del LCP.
- Limitare varianti e pesi dei font, script esterni e plugin. Aggiungere preload solo per risorse effettivamente critiche.
- Evitare query ripetute, recuperi illimitati e problemi N+1. Usare paginazione e cache quando servono, con una strategia di invalidazione esplicita.
- Misurare pagine rappresentative su mobile e desktop. Obiettivi Core Web Vitals al 75° percentile: LCP ≤ 2,5 s, INP ≤ 200 ms, CLS ≤ 0,1; usare test di laboratorio prima del lancio e dati reali quando disponibili.
- Definire budget di peso e script sulla base dei layout approvati. Non dichiarare prestazioni verificate senza riportare ambiente e metodo di misura.

## Sicurezza e qualità del codice

- Seguire WordPress Coding Standards, prefissare o usare namespace per il codice di progetto e mantenere funzioni con responsabilità limitate.
- Validare gli input e sanificare in base al tipo; effettuare escaping al momento dell’output con il contesto corretto, anche per dati provenienti da ACF.
- Controllare capability e nonce per operazioni protette. Preferire API WordPress e query preparate quando SQL diretto è necessario.
- Evitare segreti nel codice, output di debug pubblici, errori silenziati e log contenenti dati sensibili.
- Versionare manifest e lockfile. Documentare installazione, build, deploy, gestione dei campi e dipendenze; distinguere sorgenti e artefatti generati.
- Prima della consegna eseguire controlli pertinenti: sintassi PHP, lint e build disponibili, verifica delle pagine coinvolte e dei percorsi critici. Aggiungere test automatici per logica e regressioni significative, senza test che replicano soltanto il markup.
- Controllare responsive, dati mancanti, errori del form, link e console. Riportare controlli eseguiti, risultati e verifiche ancora mancanti.

## Migrazione SEO sullo stesso dominio

### Inventario e pianificazione

- Prima di cambiare URL o struttura, raccogliere gli URL esistenti da crawl, sitemap, Search Console, analytics e altre fonti disponibili. Segnalare copertura e fonti mancanti.
- Conservare un inventario versionato con URL, stato HTTP, indicizzabilità, canonical, title, meta description, H1, lingua e dati di traffico/backlink disponibili.
- Mappare ogni URL rilevante verso la destinazione nuova, la conservazione dell’URL o una rimozione motivata. Valutare anche media, documenti e varianti storiche.
- Conservare gli URL validi quando possibile. Per cambi permanenti usare redirect server-side 301 verso la destinazione finale pertinente, evitando catene, loop e redirect indiscriminati alla home.
- Per contenuti rimossi senza alternativa pertinente scegliere esplicitamente 404 o 410. Non inventare destinazioni prima dell’approvazione dell’alberatura.

### Verifiche prima del lancio

- Proteggere staging dall’accesso pubblico e dall’indicizzazione; robots.txt da solo non protegge contenuti riservati. Prevedere un controllo esplicito per rimuovere in produzione blocchi e noindex non desiderati.
- Verificare metadati, canonical, heading, link interni, immagini, codici HTTP e sitemap. Gestire hreflang soltanto se esistono versioni linguistiche approvate.
- Usare dati strutturati coerenti con contenuti visibili e requisiti applicabili; non inventare recensioni, prezzi o disponibilità.
- Evitare output SEO duplicati tra tema e plugin: assegnare una sola responsabilità a title, canonical, sitemap e schema.
- Testare l’intera mappa dei redirect e controllare che le destinazioni siano corrette, rispondano 200 e siano indicizzabili quando previsto.
- Preparare backup verificato, piano di deploy e rollback, accessi necessari e una baseline SEO/prestazioni. Verificare form e recapito senza inviare richieste di prova a clienti reali.

### Verifiche al lancio e dopo il lancio

- Controllare HTTPS, host canonico, robots.txt, meta robots, header X-Robots-Tag, sitemap, canonical e assenza di riferimenti a staging. Svuotare le cache necessarie.
- Eseguire un crawl del sito pubblico e verificare URL storici, redirect, link interni, risorse, 404 inattesi, soft 404 e pagine escluse per errore.
- Verificare il form in produzione con dati di prova concordati e controllare che l’agenzia riceva la richiesta con il riferimento al tour.
- Aggiornare/inviare la sitemap in Search Console quando si dispone dell’accesso. Non usare un cambio di indirizzo per un rifacimento che mantiene lo stesso dominio.
- Monitorare errori, indicizzazione, traffico organico, conversioni del form e Core Web Vitals dopo il rilascio e nelle settimane successive, confrontandoli con la baseline e considerando la stagionalità.
- Mantenere i redirect almeno un anno e, per URL ancora usati o con backlink, preferibilmente a lungo termine. Non rimuoverli senza verifica.
- Documentare esito del lancio, problemi aperti, responsabili e controlli successivi. Nessun deploy in produzione è implicito nella sola implementazione del tema.

## Precisazioni cliente — audio del 1 dicembre 2026

- Il planner riguarda soltanto Custom Private Tours; pacchetti, ancestry e altre offerte avranno pagine dedicate sui materiali della cliente. In attesa, usare placeholder espliciti.
- Pubblico principalmente americano, anche anziano e prevalentemente mobile: gerarchia semplice, testo leggibile, azioni evidenti. Non aggiungere claim o riscrivere i testi della cliente.
- Scala homepage in token: corpo 18px, H1 36–52px, titoli sezione 28–36px, titoli card/blocchi 22–24px, claim 20–24px (valori equivalenti con radice 16px). Font Lora/Source Sans 3, pesi 400/500/600 e 700 per navigazione attiva.

## Componenti card concordati

- Le card della sezione “Explore our Sicily Tours & Experiences” e quelle del planner devono diventare componenti riutilizzabili del tema definitivo; il markup attuale è la base del prototipo.
- Card offerta: immagine, titolo, descrizione e CTA; un unico link rende cliccabile tutta la card. Riutilizzare la variante CTA testuale con freccia e gli stati hover/focus approvati.
- Card esperienza del planner: proporzioni quadrate, altezze uniformi, apertura dettagli e selezione/rimozione dalla richiesta. Mantenere separati i controlli, senza annidare elementi interattivi.
- Un unico componente Card con varianti `tour` e `planner`: condividere token e parti comuni, mantenendo specifici i controlli di navigazione e selezione. Nel tema definitivo i contenuti saranno parametrizzati e collegati ai campi editoriali, senza duplicare markup o stili per ogni card.

- Nel planner è obbligatorio selezionare almeno un’esperienza per proseguire. Rimuovendo l’ultima selezione negli step successivi si torna alla selezione. Applicare la stessa regola lato server quando sarà implementato l’invio reale.

## Avvio WordPress definitivo — 7 dicembre 2026

- SCF (Secure Custom Fields) è stato installato e attivato dal proprietario: non verificarne l'installazione su sua richiesta. Usarlo al posto di ACF Pro. Flexible Content approvato per sezioni riordinabili con varianti controllate.
- Plugin `bestthings-core`: menu Viaggi con CPT `bt_experience` e `bt_tour`. In questa fase sono editoriali: nessun archivio, URL pubblico o endpoint REST. Riabilitare le funzionalità pubbliche solo dopo definizione di template e mappatura SEO.
- Usare le capability native dei post per amministratori/editor; nessun ruolo o permesso aggiuntivo. La disattivazione del plugin non elimina contenuti.


## Regole del tema PHP — avvio 7 dicembre 2026

- La pagina Small Group Sicily Tours (`/sicily-vacation-packages/`) presenta il Sicily Lovers’ Tour: non creare una seconda pagina omonima. Il DOC della cliente prevale sui testi del vecchio sito, incluso il deposito di 450 €.
- Architettura amministrativa approvata per lo step successivo: menu Tours; CPT esperienze con etichetta Custom Private Tours; CPT edizioni con etichetta Sicily Lovers’ Tour. Questo sostituisce la proposta iniziale di repeater partenze. Non eliminare o migrare contenuti esistenti senza piano esplicito. Il plugin attuale non è ancora migrato a questo modello.
- `front-page.php` compone la homepage tramite `template-parts/sections/`; header e footer sono condivisi. Non caricare o manipolare l’HTML del prototipo durante le richieste WordPress.
- I componenti ricevono dati espliciti in `$args` tramite `get_template_part`. Nessuna query o chiamata SCF nei componenti: preparare i dati nel livello della pagina. Un solo componente Card con varianti tour/planner.
- Button: varianti primary, secondary, text, play. Link per navigare, button per azioni; aria-pressed per selezioni. Nella card-link la CTA è uno span, mai un controllo interattivo annidato.
- Definizioni SCF locali registrate in `inc/fields.php` tramite `acf/init` (API compatibile SCF). Gruppo `group_bt_home_sections`, campo `bt_page_sections`, sette layout: hero, statement, media_text, offers, benefits, reviews, closing. Si applicano alla pagina statica impostata come homepage. Collegamento al frontend attivo tramite `inc/content.php`; pagina Home popolata con i contenuti approvati; non modificare i testi della cliente. La pagina deve poter riordinare sezioni senza esporre HTML, CSS, colori o font liberi.
- I contenuti della homepage sono ora nei campi SCF della pagina Home; `inc/content.php` prepara i dati per i componenti. `data/homepage-seed.json` e `data/homepage.json` restano solo snapshot di migrazione, mai fallback ai campi vuoti. `tools/import-homepage.php` importa una sola volta senza sovrascrivere dati editoriali già presenti. Immagini importate come allegati WordPress, output con `wp_get_attachment_image`.
- CSS attivo in `assets/css/main.css`, JS in `assets/js/main.js`; enqueue WordPress con versione da filemtime. Token sorgente `assets/scss/_tokens.scss`, output `assets/css/tokens.css`. Build configurata nella radice Git: `npm ci`, `npm run dev`, `npm run build`. Sass e Tailwind 4 hanno entrypoint separati. Modificare SCSS e `assets/tailwind.css`, mai gli output in `assets/css/`. Token condivisi tramite custom properties; Tailwind senza Preflight per preservare il reset esistente. Versionare gli output CSS per il deploy manuale.
- `preview/` rimane il prototipo di riferimento indipendente. Non applicare le nuove modifiche grafiche sia al tema sia al prototipo; il tema PHP è la sorgente corrente della homepage. Il planner resta provvisoriamente in preview fino allo step dedicato.
- Progettare i nuovi layout mobile-first. Partenze: grid 1/2/3 colonne, card flex verticale, nessuna altezza fissa per il testo. Riutilizzare header, hero, fascia claim, video, recensioni e footer; aggiungere solo i componenti necessari.
- Conservare noindex durante lo sviluppo; il filtro temporaneo `bt_theme_preview_robots` va rimosso deliberatamente nella checklist di lancio, insieme alla verifica delle impostazioni WordPress. Non attivare indicizzazione per errore.
- Controlli mirati: lint PHP/JS e rendering server-side quando utile. Nessun browser, screenshot o verifica dell’installazione SCF salvo richiesta del proprietario.
