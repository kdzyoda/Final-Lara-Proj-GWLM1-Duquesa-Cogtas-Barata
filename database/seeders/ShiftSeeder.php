<?php

namespace Database\Seeders;

use App\Models\Shift;
use App\Models\User;
use Illuminate\Database\Seeder;

class ShiftSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $staff = User::where('role', '!=', 'admin')->get();

        foreach (range(1, 8) as $number) {
            $user = $staff[$number % $staff->count()];

            Shift::updateOrCreate(
                ['shift_number' => 'SHF-20261220-' . str_pad($number, 3, '0', STR_PAD_LEFT)],
                [
                    'branch_id' => $user->branch_id,
                    'user_id' => $user->id,
                    'reviewed_by' => $admin->id,
                    'status' => 'closed',
                ]
            );
        }
    }
}
