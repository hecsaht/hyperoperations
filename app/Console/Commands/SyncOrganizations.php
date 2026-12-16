<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\OstOrganization;
use App\Models\OstStaff;
use App\Models\Organization;
use App\Models\OrganizationCdata;
use App\Models\Staff;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SyncOrganizations extends Command
{
    protected $signature = 'sync:organizations';
    protected $description = 'Sincroniza organizaciones y staff desde osTicket';

    public function handle()
    {
        $this->info('Iniciando sincronización...');

        try {
            DB::transaction(function () {
                $this->syncStaff();
                $this->syncOrganizations();
            });

            $this->info('Sincronización completada.');
        } catch (\Exception $e) {
            Log::error('Error en sincronización: ' . $e->getMessage());
            $this->error('Error: ' . $e->getMessage());
            return 1;
        }

        return 0;
    }

    private function syncStaff()
    {
        $this->info('Sincronizando staff...');
        $ostStaff = OstStaff::all();
        $existingIds = Staff::pluck('id')->toArray();
        $ostIds = $ostStaff->pluck('staff_id')->toArray();

        foreach ($ostStaff as $ost) {
            Staff::updateOrCreate(
                ['id' => $ost->staff_id],
                [
                    'username' => $ost->username ?? '',
                    'first_name' => $ost->first_name ?? '',
                    'last_name' => $ost->last_name ?? '',
                    'email' => $ost->email ?? '',
                    'active' => (bool) ($ost->active ?? 0),
                    'isadmin' => (bool) ($ost->isadmin ?? 0),
                    'isvisible' => (bool) ($ost->isvisible ?? 1),
                    'created' => $ost->created ?? null,
                    'updated' => $ost->updated ?? null,
                    'phone' => $ost->phone ?? null,
                    'mobile' => $ost->mobile ?? null,
                ]
            );
        }

        $toDelete = array_diff($existingIds, $ostIds);
        if (!empty($toDelete)) {
            Staff::whereIn('id', $toDelete)->delete();
            $this->info('Eliminados ' . count($toDelete) . ' staff obsoletos.');
        }

        $this->info('Staff sincronizado. Total: ' . count($ostStaff));
    }

    private function syncOrganizations()
    {
        $this->info('Sincronizando organizaciones...');
        $ostOrgs = OstOrganization::with('cdata')->get();
        $existingIds = Organization::pluck('id')->toArray();
        $ostIds = $ostOrgs->pluck('id')->toArray();

        foreach ($ostOrgs as $ostOrg) {
            $managerId = null;
            if (!empty($ostOrg->manager)) {
                $staff = Staff::where('username', $ostOrg->manager)->first();
                if ($staff) {
                    $managerId = $staff->id;
                }
            }

            $statusMap = Organization::getStatusMap();
            $statusText = $statusMap[$ostOrg->status] ?? 'Desconocido';

            Organization::updateOrCreate(
                ['id' => $ostOrg->id],
                [
                    'name' => $ostOrg->name,
                    'manager' => $ostOrg->manager,
                    'manager_id' => $managerId,
                    'status' => $ostOrg->status,
                    'status_text' => $statusText,
                    'domain' => $ostOrg->domain,
                    'extra' => $ostOrg->extra,
                    'created' => $ostOrg->created,
                    'updated' => $ostOrg->updated,
                ]
            );

            if ($ostOrg->cdata) {
                OrganizationCdata::updateOrCreate(
                    ['org_id' => $ostOrg->id],
                    [
                        'name' => $ostOrg->cdata->name,
                        'address' => $ostOrg->cdata->address,
                        'phone' => $ostOrg->cdata->phone,
                        'website' => $ostOrg->cdata->website,
                        'notes' => $ostOrg->cdata->notes,
                    ]
                );
            }
        }

        $toDelete = array_diff($existingIds, $ostIds);
        if (!empty($toDelete)) {
            OrganizationCdata::whereIn('org_id', $toDelete)->delete();
            Organization::whereIn('id', $toDelete)->delete();
            $this->info('Eliminadas ' . count($toDelete) . ' organizaciones obsoletas.');
        }

        $this->info('Organizaciones sincronizadas. Total: ' . count($ostOrgs));
    }
}
