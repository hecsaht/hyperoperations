<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\OstTicket;
use App\Models\OstTicketStatus;
use App\Models\Ticket;
use App\Models\TicketStatus;
use App\Models\Organization;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SyncTickets extends Command
{
    protected $signature = 'sync:tickets';
    protected $description = 'Sincroniza tickets y estados desde osTicket';

    public function handle()
    {
        $this->info('Iniciando sincronización de tickets...');

        try {
            DB::transaction(function () {
                $this->syncStatuses();
                $this->syncTickets();
            });

            $this->info('Sincronización de tickets completada.');
        } catch (\Exception $e) {
            Log::error('Error en sync:tickets: ' . $e->getMessage());
            $this->error('Error: ' . $e->getMessage());
            return 1;
        }

        return 0;
    }

    private function syncStatuses()
    {
        $this->info('Sincronizando estados de tickets...');
        $ostStatuses = OstTicketStatus::all();
        foreach ($ostStatuses as $ost) {
            TicketStatus::updateOrCreate(
                ['id' => $ost->id],
                [
                    'name' => $ost->name,
                    'state' => $ost->state,
                ]
            );
        }
        $this->info('Estados sincronizados. Total: ' . $ostStatuses->count());
    }

    private function syncTickets()
    {
        $this->info('Sincronizando tickets...');
        $ostTickets = OstTicket::with('status')->get();
        $organizations = Organization::pluck('id')->toArray();

        foreach ($ostTickets as $ost) {
            // Verificar que la organización existe en HyperOperations (si no, se deja null)
            $orgId = in_array($ost->org_id, $organizations) ? $ost->org_id : null;

            Ticket::updateOrCreate(
                ['id' => $ost->ticket_id],
                [
                    'number' => $ost->number,
                    'organization_id' => $orgId,
                    'status_id' => $ost->status_id,
                    'created' => $ost->created,
                    'updated' => $ost->updated,
                    'closed' => $ost->closed ?? null,
                ]
            );
        }

        $this->info('Tickets sincronizados. Total: ' . $ostTickets->count());
    }
}
