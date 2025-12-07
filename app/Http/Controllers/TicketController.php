<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Services\NotificationService;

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

            // 2. Recuperar dados do evento para a notificação
            $event = Event::select('id', 'title', 'creator_id')->find($id);

            // 3. --- NOVA NOTIFICAÇÃO  ---
            if ($event && $event->creator_id !== $user->id) {
                NotificationService::send(
                    userId: $event->creator_id,
                    type: 'participant_added',
                    message: "O utilizador {$user->name} comprou bilhete e juntou-se a '{$event->title}'.",
                    relatedEntityId: $event->id,
                    priority: 'high' 
                );
            }

            return redirect()->route('events.my', ['tab' => 'pills-tickets'])
                ->with('success', 'Pagamento efetuado! O teu bilhete está disponível.');

        } catch (\Illuminate\Database\QueryException $e) {
            $errorMessage = 'Ocorreu um erro ao processar a compra.';

            if (str_contains($e->getMessage(), 'O evento está esgotado')) {
                $errorMessage = 'Lamentamos, mas o evento acabou de esgotar.';
            } elseif (str_contains($e->getMessage(), 'já tem bilhete')) {
                $errorMessage = 'Já possuis um bilhete para este evento.';
            } elseif (str_contains($e->getMessage(), 'aguarda aprovação')) {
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

        if ($user->cannot('purchaseTicket', $event)) {
            return redirect()->route('events.show', $id)
                ->with('error', 'Não tens permissão para aceder ao pagamento deste evento neste momento.');
        }

        return view('pages.checkout', compact('event'));
    }
}