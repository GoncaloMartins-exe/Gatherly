<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Storage; // Necessário para imagens
use App\Services\NotificationService;   // Necessário para notificações

class Event extends Model
{
    use HasFactory;

    protected $table = 'event';
    public $timestamps = false;

    protected $fillable = [
        'title',
        'description',
        'start_date',
        'end_date',
        'location',
        'visibility',
        'status',
        'capacity',
        'price',
        'creator_id',
        'requires_approval',
        'latitude',
        'longitude',
        'image_path',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'datetime',
            'end_date' => 'datetime',
            'created_at' => 'datetime',
            'requires_approval' => 'boolean',
        ];
    }

    // --- RELATIONS ---
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class, 'event_id');
    }
    public function invitations(): HasMany
    {
        return $this->hasMany(Invitation::class, 'event_id');
    }
    public function polls(): HasMany
    {
        return $this->hasMany(Poll::class, 'event_id');
    }
    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'event_id');
    }
    public function files(): HasMany
    {
        return $this->hasMany(File::class, 'event_id');
    }
    public function reportsReceived(): HasMany
    {
        return $this->hasMany(Report::class, 'event_id');
    }

    public function attendees(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'userevent', 'event_id', 'user_id')
            ->withPivot('status', 'joined_at', 'last_read_at');
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'eventcategory', 'event_id', 'category_id');
    }

    // --- SCOPES ---
    public function scopeSearch($query, $term)
    {
        if (!$term)
            return $query;
        return $query->whereRaw("tsvectors @@ plainto_tsquery('english', ?)", [$term])
            ->orderByRaw("ts_rank(tsvectors, plainto_tsquery('english', ?)) DESC", [$term]);
    }
    public function scopeFilterByLocation($query, $location)
    {
        if ($location)
            return $query->whereRaw("to_tsvector('english', location) @@ to_tsquery('english', ?)", [$location . ':*']);
        return $query;
    }
    public function scopeFilterByPrice($query, $priceType, $min = null, $max = null)
    {
        if ($priceType === 'free')
            return $query->where('price', 0);
        if ($priceType === 'paid') {
            $query->where('price', '>', 0);
            if ($min !== null && is_numeric($min))
                $query->where('price', '>=', $min);
            if ($max !== null && is_numeric($max))
                $query->where('price', '<=', $max);
            return $query;
        }
        return $query;
    }
    public function scopeSortBy($query, $sortOption)
    {
        return match ($sortOption) {
            'date_asc' => $query->orderBy('start_date', 'asc'),
            'date_desc' => $query->orderBy('start_date', 'desc'),
            'created_desc' => $query->orderBy('created_at', 'desc'),
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            default => $query->orderBy('start_date', 'asc'),
        };
    }

    // --- HELPER METHODS ---

    public function isOwner($user)
    {
        return $user && $this->creator_id === $user->id;
    }

    public function hasValidTicket($userId)
    {
        if (!$userId)
            return false;
        return Ticket::where('event_id', $this->id)->where('user_id', $userId)->where('status', '!=', 'cancelled')->exists();
    }

    public function getEventImage()
    {
        // 1. Se não houver caminho definido, retorna placeholder
        if (!$this->image_path) {
            return 'https://placehold.co/1200x500/e9ecef/495057?text=Sem+Imagem';
        }

        // 2. NOVO: Se o caminho começar por 'seed/', assume que está na pasta public/seed
        if (str_starts_with($this->image_path, 'seed/')) {
            return asset($this->image_path);
        }

        // 3. Se for um URL externo completo
        if (str_starts_with($this->image_path, 'http')) {
            return $this->image_path;
        }

        // 4. Verifica se é um upload real na pasta storage
        if (Storage::disk('public')->exists($this->image_path)) {
            return asset('storage/' . $this->image_path);
        }

        // 5. Se não encontrar nada, retorna placeholder
        return 'https://placehold.co/1200x500/e9ecef/495057?text=Sem+Imagem';
    }
    public function messages()
    {
        return $this->hasMany(EventMessage::class)->orderBy('created_at', 'desc');
    }

    // --- BUSINESS LOGIC ---

    /**
     * Lógica completa de criação de evento
     */
    public static function createEvent(array $data, $creatorId, $categories = [], $imageFile = null)
    {
        // 1. Upload Imagem
        if ($imageFile) {
            $data['image_path'] = $imageFile->store('events', 'public');
        }

        $data['creator_id'] = $creatorId;
        $data['status'] = 'scheduled';

        // 2. Criar Registo
        $event = self::create($data);

        // 3. Associações
        if (!empty($categories)) {
            $event->categories()->attach($categories);
        }

        // 4. Adicionar Owner como participante
        $event->attendees()->attach($creatorId, [
            'status' => 'confirmed',
            'joined_at' => now(),
        ]);

        return $event;
    }

    /**
     * Lógica completa de atualização de evento e notificações
     */
    public function updateEvent(array $data, $categories = [], $imageFile = null)
    {
        // 1. Upload Imagem
        if ($imageFile) {
            if ($this->image_path && Storage::disk('public')->exists($this->image_path)) {
                Storage::disk('public')->delete($this->image_path);
            }
            $data['image_path'] = $imageFile->store('events', 'public');
        }

        // 2. Atualizar Dados
        $this->update($data);

        // 3. Atualizar Categorias
        $this->categories()->sync($categories);

        // 4. Notificar Participantes Confirmados
        $attendees = $this->attendees()->wherePivot('status', 'confirmed')->get();
        foreach ($attendees as $attendee) {
            if ($attendee->id !== $this->creator_id) {
                NotificationService::send(
                    userId: $attendee->id,
                    type: 'event_edited',
                    message: "O evento '{$this->title}' sofreu alterações.",
                    relatedEntityId: $this->id,
                    priority: 'medium'
                );
            }
        }
    }

    /**
     * Cancela o evento e trata de toda a limpeza e notificações
     */
    public function cancelEvent()
    {
        // 1. Notificar Participantes
        $confirmedAttendees = $this->attendees()->wherePivot('status', 'confirmed')->get();
        foreach ($confirmedAttendees as $attendee) {
            if ($attendee->id !== $this->creator_id) {
                NotificationService::send(
                    userId: $attendee->id,
                    type: 'event_cancelled',
                    message: "URGENTE: O evento '{$this->title}' foi cancelado pelo organizador.",
                    relatedEntityId: $this->id,
                    priority: 'high'
                );
            }
        }

        // 2. Atualizar Estado e Limpar Pendentes
        $this->update(['status' => 'cancelled']);
        $this->attendees()->wherePivot('status', 'pending')->detach();
        $this->invitations()->delete();
    }

    /**
     * Tenta adicionar um utilizado. Retorna array com estado para o Controller decidir.
     */
    public function attemptJoin(User $user)
    {
        // Verificações Básicas
        if ($this->attendees()->where('user_id', $user->id)->exists()) {
            return ['status' => 'info', 'msg' => 'Já tens uma candidatura ou inscrição neste evento.'];
        }
        if (in_array($this->status, ['finished', 'cancelled'])) {
            return ['status' => 'error', 'msg' => 'Este evento já terminou ou foi cancelado.'];
        }
        if ($user->isAdmin()) {
            return ['status' => 'error', 'msg' => 'Administradores não podem inscrever-se em eventos.'];
        }

        // Capacidade
        $confirmedCount = $this->attendees()->wherePivot('status', 'confirmed')->count();
        if (!$this->requires_approval && $confirmedCount >= $this->capacity) {
            return ['status' => 'error', 'msg' => 'O evento está esgotado.'];
        }

        $hasValidTicket = $this->hasValidTicket($user->id);

        // Caso 1: Requer Aprovação
        if ($this->requires_approval) {
            $this->attendees()->attach($user->id, ['status' => 'pending', 'joined_at' => now()]);

            NotificationService::send(
                userId: $this->creator_id,
                type: 'event_update_request',
                message: $user->name . " candidatou-se ao evento '{$this->title}'" . ($hasValidTicket ? " (Já possui bilhete)" : ""),
                relatedEntityId: $this->id,
                priority: 'medium'
            );
            return ['status' => 'success', 'msg' => 'Candidatura enviada! Aguarda aprovação do organizador.'];
        }

        // Caso 2: Pagamento necessário e sem bilhete
        if ($this->price > 0 && !$hasValidTicket) {
            return ['status' => 'redirect_checkout'];
        }

        // Caso 3: Entrada Direta
        $this->attendees()->attach($user->id, ['status' => 'confirmed', 'joined_at' => now()]);

        if ($this->creator_id !== $user->id) {
            NotificationService::send(
                userId: $this->creator_id,
                type: 'participant_added',
                message: "O utilizador {$user->name} inscreveu-se no teu evento '{$this->title}'" . ($hasValidTicket ? " (Reentrada com bilhete)" : ""),
                relatedEntityId: $this->id,
                priority: 'medium'
            );
        }

        return ['status' => 'success', 'msg' => 'Inscrição confirmada! Bem-vindo ao evento.'];
    }

    /**
     * Adiciona utilizador manualmente
     */
    public function manualAddUser(User $user)
    {
        if ($user->isAdmin()) {
            return ['status' => 'error', 'msg' => 'Não é possível adicionar administradores a eventos.'];
        }

        if ($this->attendees()->where('user_id', $user->id)->exists()) {
            return ['status' => 'error', 'msg' => 'O utilizador já pertence a este evento.'];
        }

        $confirmedCount = $this->attendees()->wherePivot('status', 'confirmed')->count();
        if ($confirmedCount >= $this->capacity) {
            return ['status' => 'error', 'msg' => 'Não é possível adicionar: Capacidade máxima atingida!'];
        }

        // Adicionar
        $this->attendees()->attach($user->id, ['status' => 'confirmed', 'joined_at' => now()]);

        // Bilhete e Notificação
        $messageSuffix = "";
        $notifType = 'participant_added';

        if ($this->price > 0) {
            Ticket::create([
                'user_id' => $user->id,
                'event_id' => $this->id,
                'status' => 'valid',
                'purchase_date' => now(),
            ]);
            $messageSuffix = " Foi-te oferecido um bilhete para o evento.";
            $notifType = 'ticket_gift';
        }

        NotificationService::send(
            userId: $user->id,
            type: $notifType,
            message: "Foste adicionado ao evento '{$this->title}' pelo organizador.{$messageSuffix}",
            relatedEntityId: $this->id,
            priority: 'medium'
        );

        return ['status' => 'success', 'msg' => 'Utilizador adicionado com sucesso!'];
    }

    public function chat_messages()
    {
        return $this->hasMany(\App\Models\GroupMessage::class, 'event_id');
    }

    public function countUnreadMessagesFor(?User $user): int
    {
        if (!$user) {
            return 0;
        }

        // 1. Obter o participante para saber a data de última leitura
        $participant = $this->attendees()
            ->where('user_id', $user->id)
            ->first();

        if (!$participant) {
            return 0;
        }

        // 2. Definir a data de referência 
        $lastRead = $participant->pivot->last_read_at
            ?? $participant->pivot->joined_at
            ?? '1970-01-01 00:00:00';

        // 3. Contar usando a relação 'chat_messages'
        return $this->chat_messages()
            ->where('created_at', '>', $lastRead)
            ->where('user_id', '!=', $user->id)
            ->count();
    }
}