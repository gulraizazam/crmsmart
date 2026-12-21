<?php

namespace App\Services\Dashboard;

use App\Helpers\DashboardHelper;
use App\Helpers\GeneralFunctions;
use App\Models\AppointmentStatuses;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Finds patients whose last arrived session of a service is older than that
 * service's `followup_after_days`, with no future session of the same service booked.
 */
class AttentionService
{
    // Follow-ups that fell due longer ago than this drop off the banner, so
    // historical data doesn't flood it the day a service gets a setting.
    public const DUE_WINDOW_DAYS = 30;

    /**
     * @return array{count:int, items:array}
     */
    public function getPatientsNeedingAttention($userCentres = null, int $limit = 200): array
    {
        $userCentres = $userCentres ?? DashboardHelper::getUserCentres();
        $userCentres = collect($userCentres)->all();

        if (empty($userCentres)) {
            return ['count' => 0, 'items' => []];
        }

        $today = Carbon::today();
        $todayStr = $today->toDateString();
        $windowStart = $today->copy()->subDays(self::DUE_WINDOW_DAYS)->toDateString();
        $treatmentTypeId = config('constants.appointment_type_service');

        $cancelledStatusIds = AppointmentStatuses::where('account_id', Auth::user()->account_id)
            ->where('is_cancelled', 1)
            ->pluck('id')
            ->all();

        $lastSessions = DB::table('appointments as a')
            ->join('services as s', 's.id', '=', 'a.service_id')
            ->where('a.appointment_type_id', $treatmentTypeId)
            ->where('a.base_appointment_status_id', DashboardHelper::getArrivedStatusId())
            ->whereNull('a.deleted_at')
            ->whereNotNull('a.patient_id')
            ->whereNotNull('a.scheduled_date')
            ->whereIn('a.location_id', $userCentres)
            ->where('s.followup_after_days', '>', 0)
            ->groupBy('a.patient_id', 'a.service_id')
            ->select([
                'a.patient_id',
                'a.service_id',
                DB::raw('MAX(a.scheduled_date) as last_date'),
                DB::raw("SUBSTRING_INDEX(GROUP_CONCAT(a.id ORDER BY a.scheduled_date DESC, a.scheduled_time DESC, a.id DESC), ',', 1) as last_appointment_id"),
                DB::raw('MAX(s.followup_after_days) as followup_days'),
            ])
            ->havingRaw(
                'DATE_ADD(MAX(a.scheduled_date), INTERVAL MAX(s.followup_after_days) DAY) BETWEEN ? AND ?',
                [$windowStart, $todayStr]
            );

        $due = DB::query()
            ->fromSub($lastSessions, 'l')
            ->whereNotExists(function ($q) use ($treatmentTypeId, $todayStr, $cancelledStatusIds) {
                $q->select(DB::raw(1))
                    ->from('appointments as f')
                    ->whereColumn('f.patient_id', 'l.patient_id')
                    ->whereColumn('f.service_id', 'l.service_id')
                    ->where('f.appointment_type_id', $treatmentTypeId)
                    ->whereNull('f.deleted_at')
                    ->where('f.scheduled_date', '>=', $todayStr);

                if ($cancelledStatusIds) {
                    $q->whereNotIn('f.base_appointment_status_id', $cancelledStatusIds);
                }
            });

        $count = (clone $due)->count();

        if ($count === 0) {
            return ['count' => 0, 'items' => []];
        }

        $rows = $due
            ->join('appointments as la', 'la.id', '=', 'l.last_appointment_id')
            ->join('services as sv', 'sv.id', '=', 'l.service_id')
            ->leftJoin('users as p', 'p.id', '=', 'l.patient_id')
            ->leftJoin('locations as loc', 'loc.id', '=', 'la.location_id')
            ->select([
                'l.patient_id',
                'l.last_appointment_id',
                'l.followup_days',
                'la.scheduled_date',
                'la.scheduled_time',
                'sv.name as service_name',
                'p.name as patient_name',
                'p.phone as patient_phone',
                'loc.name as centre_name',
                DB::raw('DATE_ADD(l.last_date, INTERVAL l.followup_days DAY) as due_date'),
            ])
            ->orderBy('due_date')
            ->limit($limit)
            ->get();

        $items = $rows->map(function ($r) use ($today) {
            $dueDate = Carbon::parse($r->due_date);

            return [
                'appointment_id' => (int) $r->last_appointment_id,
                'patient_id' => (int) $r->patient_id,
                'patient_name' => $r->patient_name ?: 'Unknown',
                'patient_phone' => GeneralFunctions::prepareNumber4Call($r->patient_phone),
                'service_name' => $r->service_name,
                'centre_name' => $r->centre_name,
                'last_session_date' => $r->scheduled_date,
                'last_session_time' => $r->scheduled_time,
                'followup_after_days' => (int) $r->followup_days,
                'due_date' => $dueDate->toDateString(),
                'overdue_days' => (int) $dueDate->diffInDays($today),
            ];
        })->all();

        return ['count' => $count, 'items' => $items];
    }
}
