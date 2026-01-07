<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestione Fidelity - Negozio Svapo</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

<div class="container mx-auto p-6 max-w-6xl">

    <h1 class="text-4xl font-bold text-center mb-8 text-indigo-700">
        🌬️ Gestionale Fidelity Svapo
    </h1>

    <!-- Avviso Compleanni Oggi -->
    @if($compleanniOggi->count() > 0)
        <div class="bg-red-100 border-l-8 border-red-500 p-6 mb-8 rounded shadow-lg">
            <h2 class="text-2xl font-bold text-red-800 mb-4">🎂 Compleanni Oggi! ({{ $compleanniOggi->count() }})</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach($compleanniOggi as $c)
                    <div class="bg-white p-4 rounded shadow text-center">
                        <p class="text-xl font-semibold">{{ $c->nome }} {{ $c->cognome }}</p>
                        <p class="text-gray-600">📞 {{ $c->telefono ?? 'Non inserito' }}</p>
                        <p class="text-green-600 font-bold mt-2">Sconto compleanno disponibile!</p>
                    </div>
                @endforeach
            </div>
            <p class="text-center mt-4 text-red-700 font-semibold">Ricorda di inviare un messaggio!</p>
        </div>
    @endif

    <!-- Form Aggiungi Cliente -->
    <div class="bg-white p-8 rounded-lg shadow-lg mb-10">
        <h2 class="text-2xl font-bold mb-6 text-indigo-600">Aggiungi Nuovo Cliente</h2>
        <form action="{{ route('clienti.store') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <input type="text" name="nome" placeholder="Nome *" required class="p-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <input type="text" name="cognome" placeholder="Cognome *" required class="p-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <input type="text" name="telefono" placeholder="Telefono" class="p-3 border rounded-lg">
                <input type="email" name="email" placeholder="Email" class="p-3 border rounded-lg">
                <input type="date" name="compleanno" placeholder="Compleanno" class="p-3 border rounded-lg">
                <div></div>
            </div>
            <button type="submit" class="mt-6 bg-indigo-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-indigo-700 transition">
                Aggiungi Cliente
            </button>
        </form>

       
    </div>

    <!-- Lista Clienti con Ricerca Rapida -->
<div class="bg-white rounded-lg shadow-lg overflow-hidden">
    <h2 class="text-2xl font-bold p-6 bg-indigo-600 text-white">
        Elenco Clienti ({{ $clienti->count() }})
    </h2>

    <!-- Barra di ricerca -->
    <div class="p-6 bg-gray-50 border-b">
        <input 
            type="text" 
            id="cercaCliente" 
            placeholder="🔍 Cerca per nome, cognome o telefono..." 
            class="w-full p-4 border border-gray-300 rounded-lg text-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
            autocomplete="off"
        >
    </div>

    <!-- Tabella clienti -->
    <div class="overflow-x-auto">
        <table class="w-full" id="tabellaClienti">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-6 py-4 text-left">Nome</th>
                    <th class="px-6 py-4 text-left">Telefono</th>
                    <th class="px-6 py-4 text-center">Punti</th>
                    <th class="px-6 py-4 text-center">Sconti 10€ disponibili</th>
                    <th class="px-6 py-4 text-center">Compleanno</th>
                </tr>
            </thead>
            <tbody>
                @foreach($clienti as $cliente)
                    <tr class="border-t hover:bg-gray-50">
                        <td class="px-6 py-4 font-semibold">
                            <a href="{{ route('cliente.show', $cliente->id) }}" 
                               class="text-indigo-600 hover:underline">
                                {{ $cliente->nome }} {{ $cliente->cognome }}
                            </a>
                        </td>
                        <td class="px-6 py-4">{{ $cliente->telefono ?? '-' }}</td>
                        <td class="px-6 py-4 text-center font-bold text-indigo-600">
                            {{ $cliente->punti_attuali }}
                        </td>
                        <td class="px-6 py-4 text-center text-green-600 font-bold">
                            {{ $cliente->quantiScontiDa150Punti() }}
                            @if($cliente->quantiScontiDa150Punti() > 0)
                                ({{ $cliente->quantiScontiDa150Punti() * 10 }}€)
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            {{ $cliente->compleanno?->format('d/m') ?? '-' }}
                            @if($cliente->haCompleannoOggi())
                                <span class="ml-2 text-red-600 font-bold">🎂 OGGI!</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Script JavaScript per la ricerca in tempo reale -->
<script>
    // Prende il campo di ricerca
    const inputRicerca = document.getElementById('cercaCliente');
    
    // Prende tutte le righe della tabella (tr nella tbody)
    const righe = document.querySelectorAll('#tabellaClienti tbody tr');

    // Ogni volta che l'utente digita qualcosa
    inputRicerca.addEventListener('input', function() {
        const testoRicerca = this.value.toLowerCase().trim();

        righe.forEach(function(riga) {
            // Prende tutto il testo visibile della riga
            const testoRiga = riga.textContent.toLowerCase();

            // Se il testo della riga contiene quello cercato → mostra, altrimenti nascondi
            if (testoRiga.includes(testoRicerca)) {
                riga.style.display = '';  // mostra la riga
            } else {
                riga.style.display = 'none';  // nasconde la riga
            }
        });
    });
</script>
</div>
@include('partials.messages')
</body>
</html>