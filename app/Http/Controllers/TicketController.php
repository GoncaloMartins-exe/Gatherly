<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TicketController extends Controller
{
    public function purchase(Request $request, $id)
    {
        $user = Auth::user();

        $request->validate([
            'payment_method' => 'required|in:credit_card,paypal,mbway',
        ]);

        try {
            DB::statement('SELECT purchase_ticket(?, ?, ?)', [
                $user->id, 
                $id, 
                $request->payment_method
            ]);

            return back()->with('success', 'Pagamento efetuado com sucesso! O teu bilhete foi emitido.');

        } catch (\Illuminate\Database\QueryException $e) {

            $errorMessage = 'Ocorreu um erro ao processar a compra.';

            if (str_contains($e->getMessage(), 'O evento está esgotado')) {
                $errorMessage = 'Lamentamos, mas o evento acabou de esgotar.';
            } elseif (str_contains($e->getMessage(), 'já tem bilhete')) {
                $errorMessage = 'Já possuis um bilhete para este evento.';
            } 
            return back()->with('error', $errorMessage);
        } catch (\Exception $e) {
            return back()->with('error', 'Erro inesperado: ' . $e->getMessage());
        }
    }

    public function index()
    {
        $tickets = Ticket::with(['event', 'transaction'])
            ->where('user_id', Auth::id())
            ->orderBy('purchase_date', 'desc')
            ->get();

        return view('pages.my_tickets', compact('tickets')); 
    }
}