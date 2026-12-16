<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SyncStaffNames extends Command
{
    protected $signature = 'sync:staff-names';
    protected $description = 'Sincroniza los nombres y apellidos del staff desde osTicket';

    public function handle()
    {
        $this->info('Sincronizando nombres de staff desde osTicket...');

        // Obtener staff desde osTicket
        $ostStaff = DB::connection('osticket')
            ->table('staff')
            ->select('staff_id', 'firstname', 'lastname', 'username')
            ->get();

        $count = 0;
        foreach ($ostStaff as $ost) {
            // Actualizar en HyperOperations
            $updated = DB::table('staff')
                ->where('id', $ost->staff_id)
                ->update([
                    'first_name' => $ost->firstname ?? '',
                    'last_name' => $ost->lastname ?? '',
                    'updated_at' => now(),
                ]);

            if ($updated) {
                $count++;
            }
        }

        $this->info("Sincronización completada. $count registros actualizados.");
    }
}
