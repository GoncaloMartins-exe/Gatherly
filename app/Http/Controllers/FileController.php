<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\File;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class FileController extends Controller
{
    use AuthorizesRequests;

    /**
     * Mostra a página de ficheiros de um evento.
     */
    public function index(Event $event)
    {
        // Verificar permissão de visualização
        $this->authorize('view', $event);

        $files = $event->files()->with('uploader')->orderBy('uploaded_at', 'desc')->get();

        // Separar coleções
        $ownerFiles = $files->where('user_id', $event->creator_id);
        $attendeeFiles = $files->where('user_id', '!=', $event->creator_id);

        return view('pages.event_files', compact('event', 'ownerFiles', 'attendeeFiles'));
    }

    /**
     * Faz o upload de um ficheiro.
     */
    public function store(Request $request, Event $event)
    {
        $user = Auth::user();

        // 1. Autorização
        if (!$event->isOwner($user)) {
            $isAttendee = $event->attendees()
                ->where('user_id', $user->id)
                ->wherePivot('status', 'confirmed') 
                ->exists();

            if (!$isAttendee) {
                abort(403, 'Apenas o organizador ou participantes confirmados podem partilhar ficheiros.');
            }
        }

        // 2. Validação
        $request->validate([
            'file' => 'required|file|max:10240|mimes:jpg,jpeg,png,pdf,doc,docx,xls,xlsx', 
            'name' => 'required|string|max:255',
        ], [
            'file.required' => 'É obrigatório escolher um ficheiro.',
            'file.max' => 'O ficheiro é demasiado grande (Máximo: 10MB).',
            'file.mimes' => 'Formato não suportado. Aceitamos apenas: Imagens (JPG, PNG), PDF e Documentos.',
        ]);

        // 3. Upload
        $path = $request->file('file')->store("events/{$event->id}/files", 'public');

        // 4. Registar na BD
        $file = File::create([
            'name' => $request->input('name'),
            'path' => $path,
            'mime_type' => $request->file('file')->getMimeType(),
            'event_id' => $event->id,
            'user_id' => $user->id,
            'uploaded_at' => now(),
        ]);

        // 5. NOTIFICAÇÕES
        $fileName = $request->input('name');

        if ($event->isOwner($user)) {
            
            $attendees = $event->attendees()
                ->wherePivot('status', 'confirmed')
                ->get();

            foreach ($attendees as $attendee) {
                if ($attendee->id === $user->id) continue;

                NotificationService::send(
                    userId: $attendee->id,
                    type: 'file_uploaded', 
                    message: "O organizador partilhou o ficheiro '{$fileName}' no evento '{$event->title}'",
                    relatedEntityId: $event->id,
                    priority: 'medium'
                );
            }
        } 
        
        else {
            NotificationService::send(
                userId: $event->creator_id,
                type: 'file_uploaded',
                message: "{$user->name} partilhou o ficheiro '{$fileName}' no evento '{$event->title}'",
                relatedEntityId: $event->id,
                priority: 'medium'
            );
        }

        return redirect()->route('events.files', $event->id)
            ->with('success', 'Ficheiro adicionado com sucesso!');
    }
}
