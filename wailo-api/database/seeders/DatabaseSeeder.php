<?php

namespace Database\Seeders;

use App\Enums\ItemStatus;
use App\Models\Category;
use App\Models\User;
use App\Models\WaitingItem;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(CategorySeeder::class);

        // Demo account for testing: demo@wailo.test / password
        $user = User::firstOrCreate(
            ['email' => 'demo@wailo.test'],
            ['name' => 'Demo User', 'password' => 'password'],
        );

        if ($user->waitingItems()->doesntExist()) {
            $item = WaitingItem::createWithHistory($user, [
                'category_id' => Category::where('name', 'Work and Career')->value('id'),
                'title' => 'Internship application',
                'description' => 'Waiting for the interview schedule.',
                'submitted_at' => today()->subDays(4),
                'expected_date' => today()->addDays(6),
            ]);

            $item->changeStatus(ItemStatus::Processing, 'Company acknowledged application.');
        }
    }
}
