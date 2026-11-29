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
                'phone' => '(828) 555-0614',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@hopledger.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(828) 555-0614',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'taproom@hopledger.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(828) 555-0614',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Hopledger Brewing Co',
            'company_phone' => '(828) 555-0614',
            'company_email' => 'hello@hopledger.example',
            'whatsapp' => '18285550614',
            'service_area' => 'Asheville, West Asheville, River Arts District & Buncombe County',
            'tax_rate' => '7.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Taproom Flight Ticket', 'sku' => 'HL-FLIGHT', 'category' => 'service', 'unit_cost' => 5, 'unit_price' => 14, 'stock_qty' => 999],
            ['name' => 'Private Tour Package', 'sku' => 'HL-TOUR', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 180, 'stock_qty' => 999],
            ['name' => 'Release Day Crowler', 'sku' => 'HL-CROWL', 'category' => 'retail', 'unit_cost' => 8, 'unit_price' => 16, 'stock_qty' => 120],
            ['name' => 'Wholesale IPA Keg', 'sku' => 'KEG-IPA', 'category' => 'supplies', 'unit_cost' => 160, 'unit_price' => 0, 'stock_qty' => 14],
            ['name' => 'Pale Ale Keg', 'sku' => 'KEG-PALE', 'category' => 'supplies', 'unit_cost' => 150, 'unit_price' => 0, 'stock_qty' => 10],
            ['name' => 'Cascade Hop Lot', 'sku' => 'SUP-HOP', 'category' => 'supplies', 'unit_cost' => 45, 'unit_price' => 0, 'stock_qty' => 30],
            ['name' => 'Base Malt Sack', 'sku' => 'SUP-MALT', 'category' => 'supplies', 'unit_cost' => 38, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Fermenter Day Hold', 'sku' => 'EQ-FV', 'category' => 'equipment', 'unit_cost' => 20, 'unit_price' => 0, 'stock_qty' => 6],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Alex Rivera', 'email' => 'alex@example.com', 'phone' => '(828) 555-5501', 'company' => null, 'city' => 'Asheville', 'state' => 'NC', 'zip' => '28801', 'address' => '40 Coxe Ave'],
            ['name' => 'River Arts Collective', 'email' => 'events@rac.example', 'phone' => '(828) 555-5510', 'company' => 'River Arts Collective', 'city' => 'Asheville', 'state' => 'NC', 'zip' => '28801', 'address' => '191 Lyman St'],
            ['name' => 'West Ave Bottle Shop', 'email' => 'orders@westave.example', 'phone' => '(828) 555-5599', 'company' => 'West Ave Bottle Shop', 'city' => 'Asheville', 'state' => 'NC', 'zip' => '28806', 'address' => '700 Haywood Rd'],
            ['name' => 'Taylor Quinn', 'email' => 'taylor.quinn@example.com', 'phone' => '(828) 555-5188', 'company' => null, 'city' => 'Asheville', 'state' => 'NC', 'zip' => '28804', 'address' => '100 Charlotte St'],
            ['name' => 'South Slope Bars Group', 'email' => 'buying@southslope.example', 'phone' => '(828) 555-5177', 'company' => 'South Slope Bars', 'city' => 'Asheville', 'state' => 'NC', 'zip' => '28801', 'address' => '50 Patton Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Private tour — Rivera', 'service_type' => 'tour', 'status' => 'scheduled', 'sq_ft' => 8, 'quoted_amount' => 180],
            ['customer' => 1, 'title' => 'Release day — River Arts', 'service_type' => 'release', 'status' => 'in_progress', 'sq_ft' => 100, 'quoted_amount' => 0],
            ['customer' => 2, 'title' => 'Wholesale IPA — West Ave', 'service_type' => 'wholesale', 'status' => 'quoted', 'sq_ft' => 4, 'quoted_amount' => 640],
            ['customer' => 3, 'title' => 'Brew day experience — Quinn', 'service_type' => 'brewday', 'status' => 'completed', 'sq_ft' => 6, 'quoted_amount' => 420, 'final_amount' => 420],
            ['customer' => 4, 'title' => 'Taproom buyout — South Slope', 'service_type' => 'private', 'status' => 'invoiced', 'sq_ft' => 60, 'quoted_amount' => 1800, 'final_amount' => 1800],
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
                    'notes' => 'Seeded demo job for Hopledger ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+7.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+7.00/100), 2) : 0,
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
            ['title' => 'Tour — Rivera'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'service',
                'starts_at' => now()->addDays(1)->setTime(15, 0),
                'ends_at' => now()->addDays(1)->setTime(17, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Release setup — River Arts'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'service',
                'starts_at' => now()->addDays(2)->setTime(10, 0),
                'ends_at' => now()->addDays(2)->setTime(14, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Batch Notes Beat Mythology',
                'excerpt' => 'Storytelling is fine; gravity numbers are better.',
                'cover' => 'https://images.unsplash.com/photo-1555658636-6e4e9995ed23?auto=format&fit=crop&w=1200&q=80',
                'body' => "Hopledger stores mash and hop notes on every production ticket.",
            ],
            [
                'title' => 'Release Days Without Phantom Crowlers',
                'excerpt' => 'Hype without counts creates angry lines.',
                'cover' => 'https://images.unsplash.com/photo-1571613316887-6f8d5cbf7ef7?auto=format&fit=crop&w=1200&q=80',
                'body' => "We lock inventory holds before announcement posts.",
            ],
            [
                'title' => 'Wholesale That Respects Returns',
                'excerpt' => 'Empty kegs are part of the ledger too.',
                'cover' => 'https://images.unsplash.com/photo-1436076863939-06870fe779c2?auto=format&fit=crop&w=1200&q=80',
                'body' => "Wholesale accounts track deposits and returns alongside style availability.",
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
            ['category' => 'issues', 'title' => 'Listed pour kicked early', 'body' => "Ask staff to refresh the board. Managers reconcile bright-tank holds nightly."],
            ['category' => 'issues', 'title' => 'Wholesale order delayed', 'body' => "Confirm style availability on the account ticket. Check fermenter holds in inventory."],
            ['category' => 'guides', 'title' => 'Prep for a private tour', 'body' => "1. Share group size.
2. Note allergies for snacks.
3. Arrive on time for safety brief.
4. No open-toe shoes in production."],
            ['category' => 'guides', 'title' => 'From brew day to release', 'body' => "Mash.
Ferment.
Condition.
Package.
Count.
Announce."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients/accounts.
2. Create a batch or event ticket.
3. Schedule tours.
4. Track grain, hops, kegs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: batches, inventory, invoices, scheduling.
Staff: taproom notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Hop lot stock shows zero mid-brew', 'body' => "Reconcile open batch holds. Restock high-use lots. Adjust stock_qty after count."],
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
