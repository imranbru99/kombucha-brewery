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
                'phone' => '(828) 555-0197',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@scobytrail.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(828) 555-0197',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'cellar@scobytrail.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(828) 555-0197',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Scobytrail Kombucha',
            'company_phone' => '(828) 555-0197',
            'company_email' => 'hello@scobytrail.example',
            'whatsapp' => '18285550197',
            'service_area' => 'Asheville, Black Mountain, Hendersonville & Western NC',
            'tax_rate' => '7.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Ginger Lemongrass Case (12)', 'sku' => 'KB-GINGER-12', 'category' => 'finished', 'unit_cost' => 18, 'unit_price' => 42, 'stock_qty' => 80],
            ['name' => 'Hibiscus Rose Case (12)', 'sku' => 'KB-HIB-12', 'category' => 'finished', 'unit_cost' => 18, 'unit_price' => 44, 'stock_qty' => 70],
            ['name' => 'Half-Barrel Keg Deposit', 'sku' => 'KB-KEG-HB', 'category' => 'finished', 'unit_cost' => 40, 'unit_price' => 120, 'stock_qty' => 25],
            ['name' => 'Organic Black Tea Leaf (lb)', 'sku' => 'RAW-TEA-BLK', 'category' => 'raw', 'unit_cost' => 6, 'unit_price' => 0, 'stock_qty' => 120],
            ['name' => 'Cane Sugar (50 lb)', 'sku' => 'RAW-SUGAR', 'category' => 'raw', 'unit_cost' => 28, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Glass Bottle 16oz', 'sku' => 'PKG-BTL-16', 'category' => 'packaging', 'unit_cost' => 0.35, 'unit_price' => 0, 'stock_qty' => 2000],
            ['name' => 'Private Label Setup', 'sku' => 'SVC-PL-SETUP', 'category' => 'service', 'unit_cost' => 250, 'unit_price' => 750, 'stock_qty' => 999],
            ['name' => 'Tour Seat', 'sku' => 'SVC-TOUR', 'category' => 'service', 'unit_cost' => 8, 'unit_price' => 25, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Maya Chen', 'email' => 'maya@riveroakcafe.example', 'phone' => '(828) 555-3301', 'company' => 'River Oak Cafe', 'city' => 'Asheville', 'state' => 'NC', 'zip' => '28801', 'address' => '12 Battery Park Ave'],
            ['name' => 'Luis Ortega', 'email' => 'ops@blackmtnmarket.example', 'phone' => '(828) 555-3310', 'company' => 'Black Mountain Market', 'city' => 'Black Mountain', 'state' => 'NC', 'zip' => '28711', 'address' => '100 W State St'],
            ['name' => 'Harper Quinn', 'email' => 'harper@hendersonvilleretail.example', 'phone' => '(828) 555-3399', 'company' => 'Hendersonville Retail Co-op', 'city' => 'Hendersonville', 'state' => 'NC', 'zip' => '28792', 'address' => '320 N Main St'],
            ['name' => 'Dev Patel', 'email' => 'dev@wncdraft.example', 'phone' => '(828) 555-3188', 'company' => 'WNC Draft Collective', 'city' => 'Asheville', 'state' => 'NC', 'zip' => '28806', 'address' => '800 Fairview Rd'],
            ['name' => 'Nina Brooks', 'email' => 'nina@blueridgeevents.example', 'phone' => '(828) 555-3177', 'company' => 'Blue Ridge Events', 'city' => 'Asheville', 'state' => 'NC', 'zip' => '28803', 'address' => '2 South Pack Square'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Wholesale ginger — River Oak', 'service_type' => 'wholesale', 'status' => 'scheduled', 'sq_ft' => 24, 'quoted_amount' => 1008],
            ['customer' => 1, 'title' => 'Keg rotation — Black Mountain', 'service_type' => 'keg', 'status' => 'in_progress', 'sq_ft' => 6, 'quoted_amount' => 720],
            ['customer' => 2, 'title' => 'Private label — Hendersonville', 'service_type' => 'private_label', 'status' => 'quoted', 'sq_ft' => 200, 'quoted_amount' => 8800],
            ['customer' => 3, 'title' => 'Flavor R&D — WNC Draft', 'service_type' => 'rd', 'status' => 'completed', 'sq_ft' => 4, 'quoted_amount' => 960, 'final_amount' => 940],
            ['customer' => 4, 'title' => 'Tasting launch — Blue Ridge', 'service_type' => 'event', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 650, 'final_amount' => 650],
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
                    'notes' => 'Seeded demo job for Scobytrail ERP.',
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
            ['title' => 'Cellar transfer — River Oak lot'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'brew',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Private label tasting — Hendersonville'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'tasting',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How We Schedule Second Ferments',
                'excerpt' => 'Windows beat wishful thinking.',
                'cover' => 'https://images.unsplash.com/photo-1622597467836-f3285f2131b8?auto=format&fit=crop&w=1200&q=80',
                'body' => "Scobytrail maps fruit additions against acidity targets so wholesale ship dates stay honest.",
            ],
            [
                'title' => 'Reading a Kombucha Lot Code',
                'excerpt' => 'Traceability for cafes.',
                'cover' => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?auto=format&fit=crop&w=1200&q=80',
                'body' => "Every case carries brew day, flavor, and bottle date so buyers can rotate coolers correctly.",
            ],
            [
                'title' => 'Keg Programs Without Flat Draft',
                'excerpt' => 'Shelf life is the product.',
                'cover' => 'https://images.unsplash.com/photo-1595981267035-7b04ca84a82d?auto=format&fit=crop&w=1200&q=80',
                'body' => "We book pulls against remaining carbonation life — not just when the truck is free.",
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
            ['category' => 'issues', 'title' => 'Batch acidity climbed overnight', 'body' => "1. Check temperature logs.
2. Hold bottling.
3. Retest pH/Brix.
4. Reassign the lot to vinegar or discard per SOP."],
            ['category' => 'issues', 'title' => 'Retailer reports leaking bottles', 'body' => "Quarantine the lot, inspect crown seals, notify affected accounts, and log CAPA."],
            ['category' => 'guides', 'title' => 'Prep checklist before brew day', 'body' => "1. Confirm tea leaf and sugar stock.
2. Sanitize vessels.
3. Verify SCOBY health notes.
4. Book cold-ship capacity."],
            ['category' => 'guides', 'title' => 'From pilot flavor to wholesale case', 'body' => "R&D pilot.
Sensory panel.
Scale ferment.
Bottle.
Invoice.
Ship."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add wholesale accounts.
2. Create a brew job.
3. Schedule transfers and tastings.
4. Track tea, sugar, bottles, kegs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: brew jobs, inventory, invoices, scheduling.
Staff: cellar notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Keg inventory shows zero mid-week', 'body' => "Return empties from completed jobs. Adjust after physical count. Check open draft programs."],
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
