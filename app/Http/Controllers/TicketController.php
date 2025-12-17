<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Ticket;
use App\Models\Event;

class TicketController extends Controller
{
    public function purchase(Request $request, $id)
    {
        $user = Auth::user();

        $request->validate([
            'payment_method' => 'required|in:credit_card,paypal,mbway',
        ]);

        try {
            Ticket::purchase($user, $id, $request->payment_method);

            return redirect()->route('events.my', ['tab' => 'pills-tickets'])
                ->with('success', 'Pagamento efetuado! O teu bilhete está disponível.');

        } catch (\Illuminate\Database\QueryException $e) {
            $errorMessage = 'Ocorreu um erro ao processar a compra.';
            $msg = $e->getMessage();

            if (str_contains($msg, 'O evento está esgotado')) {
                $errorMessage = 'Lamentamos, mas o evento acabou de esgotar.';
            } elseif (str_contains($msg, 'já tem bilhete')) {
                $errorMessage = 'Já possuis um bilhete para este evento.';
            } elseif (str_contains($msg, 'aguarda aprovação')) {
                $errorMessage = 'A tua inscrição ainda aguarda aprovação.';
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

    public function showCheckout($id)
    {
        $event = Event::findOrFail($id);
        $user = Auth::user();

        // 1. Verificação de Capacidade
        $confirmedCount = $event->attendees()->wherePivot('status', 'confirmed')->count();
        
        if ($confirmedCount >= $event->capacity) {
            return redirect()->route('events.show', $id)
                ->with('error', 'Lamentamos, mas o evento esgotou enquanto tentavas aceder.');
        }

        // 2. Verificação de Policy
        if ($user->cannot('purchaseTicket', $event)) {
            return redirect()->route('events.show', $id)
                ->with('error', 'Não tens permissão para aceder ao pagamento deste evento neste momento.');
        }

        return view('pages.checkout', compact('event'));
    }
}