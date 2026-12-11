<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <title>Nuova richiesta di contatto</title>
</head>
<body>
    <h1>Richiesta di contatto dal sito</h1>
    <p><strong>Nome:</strong> {{ $details['name'] }}</p>
    <p><strong>Cognome:</strong> {{ $details['surname'] }}</p>
    <p><strong>Email:</strong> {{ $details['email'] }}</p>
    @if (!empty($details['phone']))
        <p><strong>Telefono:</strong> {{ $details['phone'] }}</p>
    @endif
    <p><strong>Messaggio:</strong></p>
    <p>{!! nl2br(e($details['message'])) !!}</p>
    <hr>
    <p style="color:#666;font-size:12px">Il mittente ha dichiarato di aver letto l'informativa privacy. Per rispondere usa "Rispondi": l'indirizzo del mittente è impostato come reply-to.</p>
</body>
</html>
