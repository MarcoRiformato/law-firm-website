<?php

// Messaggi di validazione in italiano (subset delle regole usate nel sito).
// Le chiavi mancanti ricadono sui messaggi inglesi del framework.

return [
    'accepted' => 'Il campo :attribute deve essere accettato.',
    'boolean' => 'Il campo :attribute deve essere vero o falso.',
    'confirmed' => 'La conferma di :attribute non corrisponde.',
    'current_password' => 'La password non è corretta.',
    'date' => 'Il campo :attribute non è una data valida.',
    'email' => 'Il campo :attribute deve essere un indirizzo email valido.',
    'exists' => 'Il valore selezionato per :attribute non è valido.',
    'file' => 'Il campo :attribute deve essere un file.',
    'image' => 'Il campo :attribute deve essere un\'immagine.',
    'in' => 'Il valore selezionato per :attribute non è valido.',
    'integer' => 'Il campo :attribute deve essere un numero intero.',
    'max' => [
        'numeric' => 'Il campo :attribute non può essere superiore a :max.',
        'file' => 'Il file :attribute non può superare :max kilobyte.',
        'string' => 'Il campo :attribute non può superare :max caratteri.',
        'array' => 'Il campo :attribute non può avere più di :max elementi.',
    ],
    'mimes' => 'Il file :attribute deve essere di tipo: :values.',
    'min' => [
        'numeric' => 'Il campo :attribute deve essere almeno :min.',
        'file' => 'Il file :attribute deve essere almeno :min kilobyte.',
        'string' => 'Il campo :attribute deve contenere almeno :min caratteri.',
        'array' => 'Il campo :attribute deve avere almeno :min elementi.',
    ],
    'numeric' => 'Il campo :attribute deve essere un numero.',
    'password' => [
        'letters' => 'Il campo :attribute deve contenere almeno una lettera.',
        'mixed' => 'Il campo :attribute deve contenere almeno una lettera maiuscola e una minuscola.',
        'numbers' => 'Il campo :attribute deve contenere almeno un numero.',
        'symbols' => 'Il campo :attribute deve contenere almeno un simbolo.',
        'uncompromised' => 'La password indicata è comparsa in una fuga di dati. Scegline un\'altra.',
    ],
    'required' => 'Il campo :attribute è obbligatorio.',
    'string' => 'Il campo :attribute deve essere un testo.',
    'unique' => 'Il valore di :attribute è già in uso.',
    'uploaded' => 'Il caricamento di :attribute non è riuscito.',

    'attributes' => [
        'name' => 'nome',
        'surname' => 'cognome',
        'email' => 'email',
        'phone' => 'telefono',
        'message' => 'messaggio',
        'password' => 'password',
        'title' => 'titolo',
        'body' => 'testo',
        'slug' => 'slug',
        'status' => 'stato',
        'category_id' => 'categoria',
        'media_file' => 'immagine',
        'meta_description' => 'descrizione meta',
        'description' => 'descrizione',
        'organization' => 'organizzazione',
    ],
];
