<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Client;
use App\Models\Policy;
use App\Models\Claim;
use App\Models\Payment;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create default admin
        Admin::create([
            'username' => 'admin',
            'password' => password_hash('admin123', PASSWORD_BCRYPT),
        ]);

        // Sample Clients
        $clients = [];
        $clientData = [
            ['Jean Pierre Habimana', '+250788123456', 'KN 5 Ave, Kigali'],
            ['Alice Mukamana', '+250788234567', 'KG 7 Ave, Kicukiro'],
            ['David Niyonzima', '+250788345678', 'KN 3 Rd, Nyarugenge'],
            ['Grace Uwimana', '+250788456789', 'KG 15 Ave, Gasabo'],
            ['Emmanuel Mugisha', '+250788567890', 'KN 8 Ave, Remera'],
        ];

        foreach ($clientData as $data) {
            $clients[] = Client::create([
                'full_name' => $data[0],
                'phone' => $data[1],
                'address' => $data[2],
            ]);
        }

        // Sample Policies
        $policies = [];
        $policyTypes = ['Health', 'Life', 'Auto', 'Property', 'Travel'];
        foreach ($clients as $i => $client) {
            $type = $policyTypes[$i % count($policyTypes)];
            $coverage = rand(5, 50) * 1000000;
            $policies[] = Policy::create([
                'client_id' => $client->client_id,
                'policy_type' => $type,
                'coverage_amount' => $coverage,
                'start_date' => now()->subMonths(rand(1, 12))->format('Y-m-d'),
                'end_date' => now()->addMonths(rand(6, 24))->format('Y-m-d'),
                'premium_amount' => round($coverage * 0.008, -2),
            ]);
        }

        // Sample Claims
        $statuses = ['pending', 'approved', 'rejected'];
        for ($i = 0; $i < 5; $i++) {
            $client = $clients[array_rand($clients)];
            Claim::create([
                'client_id' => $client->client_id,
                'policy_id' => $policies[array_rand($policies)]->policy_id,
                'claim_date' => now()->subDays(rand(1, 90))->format('Y-m-d'),
                'claim_amount' => rand(1, 20) * 100000,
                'status' => $statuses[$i % 3],
            ]);
        }

        // Sample Premium Payments
        foreach ($policies as $policy) {
            $paymentCount = rand(2, 6);
            for ($i = 0; $i < $paymentCount; $i++) {
                Payment::create([
                    'client_id' => $policy->client_id,
                    'policy_id' => $policy->policy_id,
                    'payment_date' => now()->subMonths($i)->format('Y-m-d'),
                    'amount' => $policy->premium_amount,
                ]);
            }
        }

        // Add extra payments for summary variety
        for ($i = 0; $i < 3; $i++) {
            $client = $clients[array_rand($clients)];
            Payment::create([
                'client_id' => $client->client_id,
                'policy_id' => $policies[array_rand($policies)]->policy_id,
                'payment_date' => now()->subDays(rand(1, 30))->format('Y-m-d'),
                'amount' => rand(5, 15) * 10000,
            ]);
        }
    }
}
