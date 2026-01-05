<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Category;
use App\Models\Event;
use App\Models\File;
use App\Models\Ticket;
use App\Models\Comment;
use App\Models\Poll;
use App\Models\Vote;
use App\Models\Notification;
use App\Models\UpdateNotification;
use App\Models\Report;
use App\Models\GroupMessage;
use App\Models\EventMessage;

class DatabaseSeeder extends Seeder
{
    /**
     * Runs database/thingy-seed.sql as-is.
     * The SQL reads current_setting('app.schema', true) and defaults to 'thingy'.
     */
    public function run(): void
    {
        // Get schema name from environment
        $schema = env('DB_SCHEMA');

        // Load the raw SQL file
        $path = base_path('database/thingy-seed.sql');
        $sql = file_get_contents($path);

        // If DB_SCHEMA is set, expose it to the SQL script
        if ($schema !== null) {
            DB::statement("SELECT set_config('app.schema', ?, false)", [$schema]);
        }

        // Run the SQL script
        DB::unprepared($sql);

        // Show a message in the Artisan console
        $this->command?->info('Database seeded using schema: ' . ($schema ?? 'thingy (default)'));

        // =================================================================
        // 2. GERAÇÃO 
        // =================================================================
        $this->command->info('A iniciar o Populate Ultra-Realista...');

        // Criar utilizadores via factory
        $newUsers = User::factory(60)->create();
        
        // --- FILTRO DE ADMINS ---
        $adminIds = User::whereHas('roles', function($query) {
            $query->where('name', 'admin');
        })->pluck('id')->toArray();

        $allUsers = User::all();
        $categories = Category::all();

        $regularUsersPool = $allUsers->reject(fn($user) => in_array($user->id, $adminIds));

        $newUsers->each(function ($creator) use ($allUsers, $categories, $adminIds, $regularUsersPool) {
            
            if (in_array($creator->id, $adminIds)) return;

            Event::factory(rand(0, 2))->create(['creator_id' => $creator->id])
                ->each(function ($event) use ($allUsers, $categories, $adminIds, $regularUsersPool) {

                    // A. Categorias & Ficheiros
                    if ($categories->count()) $event->categories()->attach($categories->random(rand(1, 3))->pluck('id'));
                    File::factory(rand(1, 3))->create(['event_id' => $event->id, 'user_id' => $event->creator_id]);

                    // B. EventMessages
                    EventMessage::factory(rand(1, 3))->create([
                        'event_id' => $event->id,
                        'created_at' => $event->created_at->addDays(rand(1, 5))
                    ]);

                    // C. PARTICIPANTES
                    $wanted = rand(10, 40);
                    $limit = min($wanted, max(0, $event->capacity - 1));
                    
                    $userPool = $regularUsersPool->where('id', '!=', $event->creator_id);
                    $countToTake = min($limit, $userPool->count());

                    if ($countToTake > 0) {
                        $attendees = $userPool->random($countToTake);

                        foreach ($attendees as $attendee) {
                            $calculatedJoinDate = $event->created_at->addDays(rand(1, 30));
                            $joinDate = $calculatedJoinDate > now() ? now()->subMinutes(rand(1, 100)) : $calculatedJoinDate;
                            
                            $event->attendees()->attach($attendee->id, [
                                'status' => 'confirmed',
                                'joined_at' => $joinDate,
                            ]);

                            if ($event->price > 0) {
                                if (!\App\Models\Ticket::where('user_id', $attendee->id)->where('event_id', $event->id)->exists()) {
                                    \App\Models\Transaction::factory()->create([
                                        'ticket_id' => Ticket::factory()->valid()->create([
                                            'user_id' => $attendee->id,
                                            'event_id' => $event->id,
                                            'purchase_date' => $joinDate
                                        ])->id
                                    ]);
                                }
                            }
                        }
                    }

                    // D. INTERAÇÕES VIVAS
                    $validParticipants = $event->attendees()->wherePivot('status', 'confirmed')->get();

                    if ($validParticipants->count() > 0) {
                        
                        // 1. CHAT
                        $chatMessagesCount = rand(5, 20);
                        $lastMsgTime = $event->created_at->addDays(5);
                        
                        for ($k = 0; $k < $chatMessagesCount; $k++) {
                            $chatter = $validParticipants->random();
                            $lastMsgTime = (clone $lastMsgTime)->modify('+' . rand(5, 120) . ' minutes'); 
                            
                            if ($lastMsgTime > now()) break;

                            if ($lastMsgTime > $chatter->pivot->joined_at) {
                                GroupMessage::factory()->create([
                                    'event_id' => $event->id,
                                    'user_id' => $chatter->id,
                                    'created_at' => $lastMsgTime,
                                    'updated_at' => $lastMsgTime
                                ]);
                            }
                        }

                        // 2. COMENTÁRIOS
                        Comment::factory(rand(3, 10))->make()->each(function ($comment) use ($event, $validParticipants) {
                            $author = $validParticipants->random();
                            $comment->event_id = $event->id;
                            $comment->user_id = $author->id;
                            
                            $startDate = $author->pivot->joined_at;
                            $endDate = now();
                            
                            if ($startDate > $endDate) $startDate = $endDate->subMinute();

                            $comment->created_at = fake()->dateTimeBetween($startDate, $endDate);
                            $comment->save();
                        });

                        // 3. POLLS
                        $numPolls = rand(1, 2);
                        for ($p = 0; $p < $numPolls; $p++) {
                            $poll = Poll::factory()
                                ->hasOptions(rand(2, 4))
                                ->create(['event_id' => $event->id]);

                            foreach ($validParticipants as $voter) {
                                if (rand(0, 100) < 70) {
                                    Vote::create([
                                        'user_id' => $voter->id,
                                        'option_id' => $poll->options->random()->id,
                                        'voted_at' => now()
                                    ]);
                                }
                            }
                        }
                    }
                });
        });

        // E. REPORTS
        $this->command->info('-> Gerando Reports (Eventos e Comentários)...');
        
        $allEvents = Event::all();
        $allComments = Comment::all();

        // 1. Reports de Eventos
        if ($allEvents->count() > 0) {
            for ($i = 0; $i < 15; $i++) {
                try {
                    Report::factory()->create([
                        'event_id' => $allEvents->random()->id,
                        'reporter_user_id' => $regularUsersPool->random()->id
                    ]);
                } catch (\Exception $e) {}
            }
        }

        // 2. Reports de Comentários
        if ($allComments->count() > 0) {
            for ($i = 0; $i < 10; $i++) {
                try {
                    Report::factory()
                        ->forComment($allComments->random()) 
                        ->create([
                            'reporter_user_id' => $regularUsersPool->random()->id
                        ]);
                } catch (\Exception $e) {}
            }
        }

        $this->command->info('✅ CONCLUÍDO!');
    }
}