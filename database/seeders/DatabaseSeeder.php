<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(612) 555-0186',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@motionpathpt.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(612) 555-0186',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'front@motionpathpt.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(612) 555-0186',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Motionpath Physical Therapy',
            'company_phone' => '(612) 555-0186',
            'company_email' => 'hello@motionpathpt.example',
            'whatsapp' => '16125550186',
            'service_area' => 'Minneapolis, St. Paul, Bloomington, Edina & Twin Cities',
            'tax_rate' => '8.025',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'PT Evaluation', 'sku' => 'PT-EVAL', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 195, 'stock_qty' => 999],
            ['name' => 'Follow-up Session', 'sku' => 'PT-FU', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 125, 'stock_qty' => 999],
            ['name' => 'Post-Op Session', 'sku' => 'PT-PO', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 145, 'stock_qty' => 999],
            ['name' => 'Sports PT Session', 'sku' => 'PT-SPT', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 155, 'stock_qty' => 999],
            ['name' => 'Resistance Band Kit', 'sku' => 'SUP-BND', 'category' => 'supplies', 'unit_cost' => 10, 'unit_price' => 28, 'stock_qty' => 80],
            ['name' => 'Foam Roller Loan', 'sku' => 'SUP-FR', 'category' => 'supplies', 'unit_cost' => 12, 'unit_price' => 0, 'stock_qty' => 25],
            ['name' => 'Kinesiology Tape Roll', 'sku' => 'SUP-KT', 'category' => 'supplies', 'unit_cost' => 4, 'unit_price' => 12, 'stock_qty' => 100],
            ['name' => 'Balance Pad (day)', 'sku' => 'EQ-BAL', 'category' => 'equipment', 'unit_cost' => 6, 'unit_price' => 18, 'stock_qty' => 15],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Sam Rivera', 'email' => 'sam@example.com', 'phone' => '(612) 555-3301', 'company' => null, 'city' => 'Minneapolis', 'state' => 'MN', 'zip' => '55415', 'address' => '200 S 2nd St'],
            ['name' => 'Olivia Berg', 'email' => 'olivia@twinops.com', 'phone' => '(612) 555-3310', 'company' => 'Twin Ops Logistics', 'city' => 'St. Paul', 'state' => 'MN', 'zip' => '55101', 'address' => '100 5th St E'],
            ['name' => 'Jake Olson', 'email' => 'jake@bloomingtonrun.org', 'phone' => '(612) 555-3399', 'company' => 'Bloomington Run Club', 'city' => 'Bloomington', 'state' => 'MN', 'zip' => '55425', 'address' => '1800 W Old Shakopee Rd'],
            ['name' => 'Emma Nilsen', 'email' => 'emma.nilsen@example.com', 'phone' => '(612) 555-3188', 'company' => null, 'city' => 'Edina', 'state' => 'MN', 'zip' => '55424', 'address' => '4801 W 50th St'],
            ['name' => 'Noah Kim', 'email' => 'noah@lakesidemfg.com', 'phone' => '(612) 555-3177', 'company' => 'Lakeside MFG', 'city' => 'Minneapolis', 'state' => 'MN', 'zip' => '55401', 'address' => '90 S 9th St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Knee eval — Rivera', 'service_type' => 'eval', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 195],
            ['customer' => 1, 'title' => 'ACL post-op phase 2', 'service_type' => 'postop', 'status' => 'in_progress', 'sq_ft' => 12, 'quoted_amount' => 1680],
            ['customer' => 2, 'title' => 'Shoulder ortho follow-up', 'service_type' => 'ortho', 'status' => 'quoted', 'sq_ft' => 8, 'quoted_amount' => 960],
            ['customer' => 3, 'title' => 'Runner return-to-sport', 'service_type' => 'sports', 'status' => 'completed', 'sq_ft' => 10, 'quoted_amount' => 1400, 'final_amount' => 1350],
            ['customer' => 4, 'title' => 'Discharge HEP — Berg', 'service_type' => 'discharge', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 125, 'final_amount' => 125],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'JOB-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $customer->id,
                    'title' => $p['title'],
                    'service_type' => $p['service_type'],
                    'status' => $p['status'],
                    'sq_ft' => $p['sq_ft'],
                    'quoted_amount' => $p['quoted_amount'],
                    'final_amount' => $p['final_amount'] ?? null,
                    'start_date' => now()->subDays(10 - $i)->toDateString(),
                    'site_address' => trim(($customer->address ?? '').', '.$customer->city.', '.$customer->state),
                    'notes' => 'Seeded demo job for Motionpath ERP.',
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-26'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.025/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.025/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.025/100), 2) : 0,
                    'status' => in_array($project->status, ['completed', 'invoiced'], true) ? 'paid' : 'sent',
                ]
            );

            if ($invoice->status === 'paid') {
                Payment::query()->updateOrCreate(
                    ['reference' => 'PMT-'.$invoice->invoice_number],
                    [
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total,
                        'paid_at' => now()->subDays(3)->toDateString(),
                        'method' => 'card',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'Eval — Rivera'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'eval',
                'starts_at' => now()->addDays(1)->setTime(8, 0),
                'ends_at' => now()->addDays(1)->setTime(9, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Post-op — Twin Ops'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'postop',
                'starts_at' => now()->addDays(2)->setTime(15, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'What a Good PT Evaluation Looks Like',
                'excerpt' => 'Tests first, then load.',
                'cover' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?auto=format&fit=crop&w=1200&q=80',
                'body' => "Motionpath captures baselines so every follow-up has something to measure against.",
            ],
            [
                'title' => 'Post-Op Rehab Without Skipping Phases',
                'excerpt' => 'Criteria beat calendar wishful thinking.',
                'cover' => 'https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=1200&q=80',
                'body' => "We track phase gates on the case so progressions are earned — not guessed.",
            ],
            [
                'title' => 'Home Programs People Actually Do',
                'excerpt' => 'Clarity beats a photo dump.',
                'cover' => 'https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?auto=format&fit=crop&w=1200&q=80',
                'body' => "HEP lives on your visit record with sets, stops, and when to message the clinic.",
            ],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'cover_image' => $post['cover'],
                    'is_published' => true,
                    'published_at' => now()->subDays(random_int(2, 20)),
                ]
            );
        }

        $articles = [
            ['category' => 'issues', 'title' => 'Flare after increasing load', 'body' => "1. Drop to last comfortable dose.
2. Ice/relative rest if advised.
3. Note which exercise flared.
4. Message your therapist before the next jump."],
            ['category' => 'issues', 'title' => 'Forgot home program details', 'body' => "Open your last visit HEP notes. If unclear, book a short HEP review."],
            ['category' => 'guides', 'title' => 'Prep for your Motionpath evaluation', 'body' => "1. Wear athletic clothes.
2. Bring imaging/surgery notes.
3. List goals (stairs, sport, work).
4. Arrive 10 minutes early."],
            ['category' => 'guides', 'title' => 'From eval to discharge', 'body' => "Eval.
Plan.
Progressive loading.
Reassess.
HEP lock-in.
Discharge."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add patients/customers.
2. Create a therapy case.
3. Schedule evals and follow-ups.
4. Track bands and tape.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: cases, inventory, invoices, scheduling.
Staff: clinic-facing records and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Band kit inventory low', 'body' => "Check open cases holding kits. Return unused loans. Reorder common resistances."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
        ];
        foreach ($articles as $article) {
            KnowledgeArticle::query()->updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'body' => $article['body'],
                    'is_published' => true,
                ]
            );
        }

        $this->call(BusinessOpsSeeder::class);
    }
}
