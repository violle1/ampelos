# Guida Rapida • Gestione Ampelos con Elementor Free (v1.2.0)

Questa guida permette a qualsiasi collaboratore o redattore di gestire le pagine del sito **Ampelos** con **Elementor Free** in piena autonomia, mantenendo intatta la grafica della rivista.

---

## 1. Installazione una tantum (Amministratore)

1. **Aggiorna il Tema Child (`v1.2.0`):**
   - WordPress → **Aspetto > Temi > Aggiungi nuovo tema > Carica tema**.
   - Seleziona `hello-elementor-child.zip` dalla Scrivania e conferma **Sostituisci l'attuale con quello caricato**.
2. **Importa tutti i 9 Template Elementor Free in un solo clic:**
   - WordPress → **Template > Template salvati > Importa template**.
   - Seleziona il file **`ampelos-elementor-templates.zip`** dalla Scrivania e clicca su **Importa ora**.
   - Troverai subito nella libreria i 9 template pronti:
     - `Ampelos – Landing Pubblica (Non Abbonati)`
     - `Ampelos – Home Abbonati`
     - `Ampelos – Chi siamo`
     - `Ampelos – Volume Edizione 2027`
     - `Ampelos – Autori`
     - `Ampelos – Abbonati`
     - `Ampelos – Contatti`
     - `Ampelos – Percorsi Tematici`
     - `Ampelos – Atlante Geografico`
3. **Configura i Colori e Font Globali in Elementor (consigliato):**
   - Apri una qualsiasi pagina con Elementor → icona menu in alto a sinistra (`≡`) → **Impostazioni del sito**:
     - **Colori Globali:**
       - Primario (Verde Bosco): `#1a3325`
       - Secondario (Salvia): `#587563`
       - Testo: `#1d211e`
       - Accento (Terracotta): `#c46247`
       - Pergamena (aggiuntivo): `#faf7f2`
     - **Font Globali:**
       - Titoli (Primario): `Cormorant Garamond`
       - Testo / Pulsanti: `Plus Jakarta Sans`

---

## 2. Come passare una pagina al controllo visivo di Elementor

Finché non salvi una pagina in Elementor, il sito continua a mostrare il design PHP originale (nessuna pagina rimane mai vuota!).

Per rendere modificabile una pagina (es. *Chi siamo*):
1. Vai in **Pagine > Tutte le pagine** e clicca **Modifica con Elementor** sulla pagina scelta.
2. Nell'editor di Elementor, clicca sull'icona grigia della **Cartella ("Aggiungi template")**.
3. Vai nella scheda **I miei template** e clicca **Inserisci** sul template corrispondente (es. *Ampelos – Chi siamo*).
4. Modifica testi, foto o sezioni a piacimento e clicca **Aggiorna / Pubblica**.

> **Nota sulla Landing Pubblica (per visitatori non abbonati):**  
> Il tema ha creato automaticamente la pagina **Landing Pubblica (Non Abbonati)** (slug `landing-pubblica`). Se la apri con Elementor, inserisci il template `Ampelos – Landing Pubblica` e pubblichi, tutti i visitatori non abbonati vedranno automaticamente la tua versione Elementor!

---

## 3. Shortcode e Link Magici per Elementor Free

Puoi inserire blocchi dinamici in qualsiasi pagina usando il widget standard **Shortcode** di Elementor Free:

| Shortcode | Cosa mostra |
| :--- | :--- |
| `[ampelos_piani]` | I 3 piani di abbonamento con popup di registrazione. |
| `[ampelos_in_primo_piano]` | Cover Story (articolo più recente). Opzionali: `rubrica="luoghi"`, `id="123"`. |
| `[ampelos_ultimi_articoli numero="3" titolo="Ultimi Saggi"]` | Griglia articoli dinamica. Opzionali: `rubrica="idee"`, `escludi_primo="no"`, `solo_abbonati_badge="si"`. |
| `[ampelos_barra_benvenuto]` | Barra "Bentornato [Nome]" (visibile solo agli abbonati). |
| `[ampelos_form_contatti]` | Modulo contatti completo con invio email reale via WordPress. |
| `[ampelos_autori]` | Griglia profili autori della rivista. |
| `[ampelos_pulsante_accedi testo="Accedi" stile="outline"]` | Pulsante che apre la finestra di accesso (`stile`: `outline`, `primary`, `terracotta`; `azione`: `login`, `register`, `search`). |

### Link rapidi nei Pulsanti di Elementor
Nel campo **Link** di qualsiasi normale widget *Pulsante* di Elementor puoi scrivere:
- `#ampelos-login` → apre la finestra **Accedi**
- `#ampelos-register` → apre la finestra **Registrati**
- `#ampelos-search` → apre la finestra **Cerca**
- `#ampelos-plan-mensile` / `#ampelos-plan-annuale` / `#ampelos-plan-sostenitore` → apre la registrazione con il piano già selezionato

---

## 4. Sicurezza per i Collaboratori

1. Crea account con ruolo **Editore** (per gestire pagine e articoli) o **Autore** (per scrivere solo i propri saggi).
2. In **Elementor > Impostazioni > Generale**, lascia spuntato solo **Pagine** (deseleziona *Articoli*): i redattori scriveranno i saggi nell'editor pulito di WordPress (Gutenberg) e il tema applicherà automaticamente capilettera, barra di lettura e paywall.
3. In caso di errori di impaginazione, apri il pannello **Cronologia** (icona orologio in basso a sinistra nell'editor Elementor) per ripristinare subito una versione precedente.
