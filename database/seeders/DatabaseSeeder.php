<?php

namespace Database\Seeders;

use App\Models\Batch;
use App\Models\BatchLog;
use App\Models\CutBatch;
use App\Models\Distribution;
use App\Models\ManufacturingBatch;
use App\Models\ManufacturingStep;
use App\Models\Sale;
use App\Models\Store;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
        ]);

        // Create operators
        $operators = collect([
            User::create(['name' => 'Ahmed Mohamed', 'email' => 'ahmed@example.com', 'password' => Hash::make('password')]),
            User::create(['name' => 'Sara Ali', 'email' => 'sara@example.com', 'password' => Hash::make('password')]),
            User::create(['name' => 'Omar Hassan', 'email' => 'omar@example.com', 'password' => Hash::make('password')]),
        ]);

        // Create suppliers
        $suppliers = collect([
            Supplier::create(['name' => 'Australian Beef Co.', 'phone' => '+61-2-1234-5678', 'email' => 'info@aubeef.com', 'country' => 'Australia']),
            Supplier::create(['name' => 'Brazilian Meats Ltd.', 'phone' => '+55-11-9876-5432', 'email' => 'contact@brmeats.com', 'country' => 'Brazil']),
            Supplier::create(['name' => 'US Prime Cuts', 'phone' => '+1-555-123-4567', 'email' => 'sales@usprimecuts.com', 'country' => 'USA']),
            Supplier::create(['name' => 'New Zealand Farm Fresh', 'phone' => '+64-9-8765-4321', 'email' => 'orders@nzfarmfresh.co.nz', 'country' => 'New Zealand']),
        ]);

        // Create stores
        $stores = collect([
            Store::create(['name' => 'Downtown Butcher', 'location' => 'Cairo Downtown']),
            Store::create(['name' => 'Mall Meat Shop', 'location' => 'City Stars Mall']),
            Store::create(['name' => 'Maadi Fresh Market', 'location' => 'Maadi']),
            Store::create(['name' => 'Nasr City Grocers', 'location' => 'Nasr City']),
            Store::create(['name' => 'Zamalek Delicatessen', 'location' => 'Zamalek']),
        ]);

        // Create batches with full traceability
        foreach (range(1, 10) as $i) {
            $supplier = $suppliers->random();
            $daysAgo = rand(1, 30);

            $batch = Batch::create([
                'supplier_id' => $supplier->id,
                'expiry_date' => now()->addDays(rand(7, 60)),
                'weight' => rand(50, 500),
                'status' => 'import',
                'created_at' => now()->subDays($daysAgo),
                'updated_at' => now()->subDays($daysAgo),
            ]);

            // Create import log
            BatchLog::create([
                'batch_id' => $batch->id,
                'stage' => 'import',
                'action' => 'created',
                'note' => "Batch imported from supplier: {$supplier->name}",
                'user_id' => $admin->id,
                'created_at' => $batch->created_at,
            ]);

            // Randomly progress batches through stages
            if ($i <= 8) {
                // Create cut batches
                $cutTypes = ['slices', 'minced', 'cubes'];
                $numCuts = rand(1, 3);
                $remainingWeight = $batch->weight;

                foreach (range(1, $numCuts) as $j) {
                    $cutWeight = $j == $numCuts ? $remainingWeight : rand(10, (int)($remainingWeight / 2));
                    $remainingWeight -= $cutWeight;

                    $cutBatch = CutBatch::create([
                        'batch_id' => $batch->id,
                        'type' => $cutTypes[array_rand($cutTypes)],
                        'weight' => $cutWeight,
                        'operator_id' => $operators->random()->id,
                        'cut_at' => $batch->created_at->addHours(rand(2, 24)),
                    ]);

                    if ($i <= 6) {
                        // Create manufacturing batch
                        $processTypes = ['burger', 'sausage', 'kofta'];
                        $mfgBatch = ManufacturingBatch::create([
                            'cut_batch_id' => $cutBatch->id,
                            'process_type' => $processTypes[array_rand($processTypes)],
                            'input_weight' => $cutWeight,
                            'output_weight' => $cutWeight * 0.95, // 5% loss
                            'operator_id' => $operators->random()->id,
                            'manufactured_at' => $cutBatch->cut_at->addHours(rand(1, 12)),
                        ]);

                        // Create manufacturing steps
                        $steps = ['preparation', 'forming', 'cooling', 'packaging'];
                        foreach ($steps as $order => $stepName) {
                            ManufacturingStep::create([
                                'manufacturing_batch_id' => $mfgBatch->id,
                                'step_name' => $stepName,
                                'step_order' => $order + 1,
                                'duration_minutes' => rand(15, 60),
                                'operator_id' => $operators->random()->id,
                                'completed_at' => $mfgBatch->manufactured_at->addMinutes(($order + 1) * rand(15, 30)),
                            ]);
                        }
                    }
                }

                $batch->update(['status' => 'cutting']);
                BatchLog::create([
                    'batch_id' => $batch->id,
                    'stage' => 'cutting',
                    'action' => 'cut_created',
                    'note' => "Batch cut into {$numCuts} pieces",
                    'user_id' => $operators->random()->id,
                    'created_at' => $batch->created_at->addHours(rand(2, 24)),
                ]);
            }

            if ($i <= 6) {
                // Create distribution
                $store = $stores->random();
                $distribution = Distribution::create([
                    'batch_id' => $batch->id,
                    'store_id' => $store->id,
                    'vehicle' => 'Truck-' . rand(100, 999),
                    'delivered_at' => $i <= 5 ? now()->subDays(rand(1, 5)) : null,
                    'created_at' => $batch->created_at->addDays(1),
                ]);

                $batch->update(['status' => 'distribution']);
                BatchLog::create([
                    'batch_id' => $batch->id,
                    'stage' => 'distribution',
                    'action' => 'distributed',
                    'note' => "Distributed to store: {$store->name}",
                    'user_id' => $admin->id,
                    'created_at' => $distribution->created_at,
                ]);

                if ($distribution->delivered_at) {
                    BatchLog::create([
                        'batch_id' => $batch->id,
                        'stage' => 'distribution',
                        'action' => 'delivered',
                        'note' => "Delivered to store: {$store->name}",
                        'user_id' => $admin->id,
                        'created_at' => $distribution->delivered_at,
                    ]);
                }
            }

            if ($i <= 4) {
                // Create sale
                $saleStore = $stores->random();
                Sale::create([
                    'batch_id' => $batch->id,
                    'store_id' => $saleStore->id,
                    'sold_at' => now()->subDays(rand(0, 3)),
                ]);

                $batch->update(['status' => 'sold']);
                BatchLog::create([
                    'batch_id' => $batch->id,
                    'stage' => 'shop',
                    'action' => 'sold',
                    'note' => "Sold at store: {$saleStore->name}",
                    'user_id' => $admin->id,
                    'created_at' => now()->subDays(rand(0, 3)),
                ]);
            }

            // Mark one batch as spoiled
            if ($i == 10) {
                $batch->update(['status' => 'spoiled']);
                BatchLog::create([
                    'batch_id' => $batch->id,
                    'stage' => 'storage',
                    'action' => 'marked_spoiled',
                    'note' => 'Batch marked as spoiled due to temperature breach',
                    'user_id' => $admin->id,
                ]);
            }
        }

        // Create a batch expiring soon
        $supplier = $suppliers->random();
        $expiringBatch = Batch::create([
            'supplier_id' => $supplier->id,
            'expiry_date' => now()->addDays(3),
            'weight' => rand(50, 200),
            'status' => 'storage',
        ]);

        BatchLog::create([
            'batch_id' => $expiringBatch->id,
            'stage' => 'import',
            'action' => 'created',
            'note' => "Batch imported from supplier: {$supplier->name}",
            'user_id' => $admin->id,
        ]);
    }
}
