<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $cliente->nome }} {{ $cliente->cognome }} - Fidelity Svapo</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="container mx-auto p-6 max-w-4xl">
    <a href="{{ route('home') }}" class="text-indigo-600 hover:underline mb-6 inline-block">&larr; Torna alla lista</a>

    <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
        <h1 class="text-4xl font-bold text-indigo-700 mb-4">
            {{ $cliente->nome }} {{ $cliente->cognome }}
            @if($cliente->haCompleannoOggi()) <span class="text-red-600 text-3xl">🎂 OGGI È IL SUO COMPLEANNO!</span> @endif
        </h1>
        <div class="grid grid-cols-2 gap-6 text-lg">
            <p><strong>Telefono:</strong> {{ $cliente->telefono ?? '-' }}</p>
            <p><strong>Email:</strong> {{ $cliente->email ?? '-' }}</p>
            <p><strong>Compleanno:</strong> {{ $cliente->compleanno?->format('d/m/Y') ?? '-' }}</p>
            <p><strong>Totale speso:</strong> €{{ number_format($cliente->totale_speso, 2) }}</p>
        </div>

        <div class="mt-8 p-6 bg-indigo-50 rounded-lg">
            <p class="text-3xl font-bold text-indigo-800">Punti attuali: {{ $cliente->punti_attuali }}</p>
            <p class="text-2xl text-green-600 mt-2">
                Sconti 10€ disponibili: <strong>{{ $cliente->quantiScontiDa150Punti() }}</strong>
                ({{ $cliente->quantiScontiDa150Punti() * 10 }}€ totali)
            </p>
        </div>
    </div>

    <!-- Form Registra Acquisto -->
    <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
        <h2 class="text-2xl font-bold mb-6 text-indigo-600">Registra Nuovo Acquisto</h2>
        <form action="{{ route('acquisto.registra') }}" method="POST">
            @csrf
            <input type="hidden" name="cliente_id" value="{{ $cliente->id }}">
            <div class="flex gap-4 items-end">
                <div class="flex-1">
                    <label class="block text-gray-700 font-semibold mb-2">Importo (€)</label>
                    <input type="number" step="0.01" name="importo" required class="w-full p-4 border rounded-lg text-xl" placeholder="es. 45.50">
                </div>
                <button type="submit" class="bg-green-600 text-white px-8 py-4 rounded-lg font-bold text-xl hover:bg-green-700">
                    + Assegna Punti
                </button>
            </div>
        </form>
    </div>

    <!-- Bottone Redeem -->
    @if($cliente->punti_attuali >= 150)
    <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
        <form action="{{ route('redeem') }}" method="POST" onsubmit="return confirm('Confermi il redeem di 150 punti per 10€ di sconto?')">
            @csrf
            <input type="hidden" name="cliente_id" value="{{ $cliente->id }}">
            <button type="submit" class="bg-red-600 text-white px-12 py-6 rounded-lg font-bold text-2xl hover:bg-red-700 w-full">
                REDEEM: Usa 150 punti per 10€ di sconto
            </button>
        </form>
    </div>
    @endif

    <!-- Storico Transazioni -->
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <h2 class="text-2xl font-bold p-6 bg-indigo-600 text-white">Ultime 10 Transazioni</h2>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left">Data</th>
                        <th class="px-6 py-4 text-left">Tipo</th>
                        <th class="px-6 py-4 text-right">Importo</th>
                        <th class="px-6 py-4 text-right">Punti</th>
                        <th class="px-6 py-4 text-left">Note</th>
                        <th class="px-6 py-4 text-center">Azioni</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transazioni as $t)
                        <tr class="border-t">
                            <td class="px-6 py-4">{{ $t->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-6 py-4 font-semibold">
                                @if($t->tipo == 'acquisto') 🛒 Acquisto
                                @elseif($t->tipo == 'redeem') 🎁 Redeem
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">€{{ number_format($t->importo, 2) }}</td>
                            <td class="px-6 py-4 text-right font-bold {{ $t->punti_guadagnati > 0 ? 'text-green-600' : 'text-red-600' }}">
                                {{ $t->punti_guadagnati > 0 ? '+' : '' }}{{ $t->punti_guadagnati }}
                            </td>
                            <td class="px-6 py-4">{{ $t->note }}</td>
                            <td class="px-6 py-4 text-center">
                                <form action="{{ route('transazione.cancella', $t->id) }}" method="POST" onsubmit="return confirm('Sicuro di voler cancellare questa transazione?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 font-bold">✗ Cancella</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    
</div>
    @include('partials.messages')
</body>
</html>