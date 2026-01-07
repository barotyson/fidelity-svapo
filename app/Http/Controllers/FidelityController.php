<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Transazione;

class FidelityController extends Controller
{
    public function index()
    {
        // Clienti con compleanno oggi
        $compleanniOggi = Cliente::whereMonth('compleanno', today()->month)
                                 ->whereDay('compleanno', today()->day)
                                 ->get();

        // Tutti i clienti, ordinati per cognome
        $clienti = Cliente::orderBy('cognome')->orderBy('nome')->get();

        return view('home', compact('clienti', 'compleanniOggi'));
    }

    public function storeCliente(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'cognome' => 'required|string|max:255',
            'telefono' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'compleanno' => 'nullable|date',
        ]);

        Cliente::create($request->all());

        return redirect()->route('home')->with('success', 'Cliente aggiunto con successo!');
    }

    public function show($id)
{
    $cliente = Cliente::findOrFail($id);
    $transazioni = $cliente->transazioni()->latest()->take(10)->get(); // ultime 10
    return view('cliente.show', compact('cliente', 'transazioni'));
}

public function registraAcquisto(Request $request)
{
    $request->validate([
        'cliente_id' => 'required|exists:clienti,id',
        'importo' => 'required|numeric|min:0.01',
    ]);

    $cliente = Cliente::findOrFail($request->cliente_id);
    $importo = $request->importo;
    $punti = floor($importo); // 1 punto per ogni euro intero

    // Aggiorna cliente
    $cliente->punti_attuali += $punti;
    $cliente->totale_speso += $importo;
    $cliente->save();

    // Registra transazione
    Transazione::create([
        'cliente_id' => $cliente->id,
        'importo' => $importo,
        'punti_guadagnati' => $punti,
        'tipo' => 'acquisto',
        'note' => "Acquisto di €{$importo}",
    ]);

    return redirect()->route('cliente.show', $cliente->id)
                     ->with('success', "Acquisto registrato! +{$punti} punti assegnati.");
}

public function redeemPunti(Request $request)
{
    $request->validate([
        'cliente_id' => 'required|exists:clienti,id',
    ]);

    $cliente = Cliente::findOrFail($request->cliente_id);

    if ($cliente->punti_attuali < 150) {
        return redirect()->back()->with('error', 'Punti insufficienti per redeem (servono 150)');
    }

    // Redeem uno sconto da 10€
    $cliente->punti_attuali -= 150;
    $cliente->save();

    Transazione::create([
        'cliente_id' => $cliente->id,
        'importo' => 10.00,
        'punti_guadagnati' => -150,
        'tipo' => 'redeem',
        'note' => 'Redeem: 150 punti → 10€ di sconto',
    ]);

    return redirect()->route('cliente.show', $cliente->id)
                     ->with('success', 'Redeem effettuato: -150 punti, sconto 10€ applicato!');
}
public function cancellaTransazione($id)
{
    $transazione = Transazione::findOrFail($id);

    $cliente = $transazione->cliente;

    // Se era un acquisto, togli i punti
    if ($transazione->tipo === 'acquisto') {
        $cliente->punti_attuali -= $transazione->punti_guadagnati;
        $cliente->totale_speso -= $transazione->importo;
    }

    // Se era un redeem, ridai i punti (raro, ma corretto)
    if ($transazione->tipo === 'redeem') {
        $cliente->punti_attuali += abs($transazione->punti_guadagnati); // erano -150
    }

    // Salva le modifiche al cliente
    $cliente->punti_attuali = max(0, $cliente->punti_attuali); // non andare sotto zero
    $cliente->totale_speso = max(0, $cliente->totale_speso);
    $cliente->save();

    // Cancella la transazione
    $transazione->delete();

    return redirect()->route('cliente.show', $cliente->id)
                     ->with('success', 'Transazione cancellata e punti corretti!');
}
}