<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\TimeLog;
use App\Models\Overtime;
use Carbon\Carbon;

class OvertimeSeeder extends Seeder
{
    public function run(): void
    {
        // Get approved status ID
        $approvedStatusId = 6;

        // Get all users except super_admin
        $users = User::whereHas('userType', function ($query) {
            $query->where('type_name', '!=', 'super_admin');
        })->get();

        foreach ($users as $user) {

            // Get unique dates where the user has time logs
            $dates = TimeLog::where('user_id', $user->id)
                ->whereNotNull('date')
                ->distinct()
                ->pluck('date');

            foreach ($dates as $date) {

                // 70% chance of generating overtime for this day
                if (rand(1, 100) > 70) {
                    continue;
                }

                // Random overtime duration: 1-3 hours
                $totalHours = rand(1, 3);

                // Overtime starts at 5 PM onwards
                $startTime = Carbon::createFromTime(17, 0, 0)
                    ->addMinutes(rand(0, 180));

                // Calculate end time based on total hours
                $endTime = $startTime->copy()
                    ->addHours($totalHours);

                Overtime::create([
                    'requester_id' => $user->id,
                    'signer_id' => $user->id, // Change if you have a separate approver
                    'status_id' => $approvedStatusId,
                    'date' => $date,
                    'start_time' => $startTime->format('H:i:s'),
                    'end_time' => $endTime->format('H:i:s'),
                    'reason' => 'System-generated overtime for testing purposes.',
                    'total_hours' => $totalHours,
                    'reject_reason' => null,
                ]);
            }
        }
    }
}