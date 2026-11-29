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
                'phone' => '(919) 555-0512',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@sightlineinspect.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(919) 555-0512',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'field@sightlineinspect.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(919) 555-0512',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Sightline Home Inspect',
            'company_phone' => '(919) 555-0512',
            'company_email' => 'hello@sightlineinspect.example',
            'whatsapp' => '19195550512',
            'service_area' => 'Raleigh, Durham, Cary, Chapel Hill & the Triangle',
            'tax_rate' => '7.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Buyer Inspection', 'sku' => 'HI-BUY', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 425, 'stock_qty' => 999],
            ['name' => 'Pre-Listing Inspection', 'sku' => 'HI-SELL', 'category' => 'service', 'unit_cost' => 170, 'unit_price' => 395, 'stock_qty' => 999],
            ['name' => 'New Construction Phase', 'sku' => 'HI-NEW', 'category' => 'service', 'unit_cost' => 160, 'unit_price' => 375, 'stock_qty' => 999],
            ['name' => 'Radon Test Add-on', 'sku' => 'HI-RAD', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 150, 'stock_qty' => 999],
            ['name' => 'Re-Inspection Visit', 'sku' => 'HI-RE', 'category' => 'service', 'unit_cost' => 80, 'unit_price' => 195, 'stock_qty' => 999],
            ['name' => 'Moisture Meter Kit', 'sku' => 'SUP-MOI', 'category' => 'supplies', 'unit_cost' => 32, 'unit_price' => 0, 'stock_qty' => 15],
            ['name' => 'Radon Kit Stock', 'sku' => 'SUP-RAD', 'category' => 'supplies', 'unit_cost' => 22, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Ladder Safety Gear', 'sku' => 'SUP-LAD', 'category' => 'supplies', 'unit_cost' => 55, 'unit_price' => 0, 'stock_qty' => 10],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Maya Ortega', 'email' => 'maya@triangleagents.example', 'phone' => '(919) 555-4401', 'company' => 'Triangle Agents', 'city' => 'Raleigh', 'state' => 'NC', 'zip' => '27601', 'address' => '200 W Martin St'],
            ['name' => 'Liam Carter', 'email' => 'liam.carter@example.com', 'phone' => '(919) 555-4410', 'company' => null, 'city' => 'Cary', 'state' => 'NC', 'zip' => '27513', 'address' => '100 Kildaire Farm Rd'],
            ['name' => 'Nora Patel', 'email' => 'ops@durhampm.example', 'phone' => '(919) 555-4499', 'company' => 'Durham PM', 'city' => 'Durham', 'state' => 'NC', 'zip' => '27701', 'address' => '300 W Main St'],
            ['name' => 'Jake Reynolds', 'email' => 'jake.reynolds@example.com', 'phone' => '(919) 555-4188', 'company' => null, 'city' => 'Chapel Hill', 'state' => 'NC', 'zip' => '27514', 'address' => '150 E Franklin St'],
            ['name' => 'Sofia Nguyen', 'email' => 'sofia@newbuildpartners.example', 'phone' => '(919) 555-4177', 'company' => 'NewBuild Partners', 'city' => 'Raleigh', 'state' => 'NC', 'zip' => '27615', 'address' => '4200 Six Forks Rd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Buyer inspection — Carter Cary', 'service_type' => 'buyer', 'status' => 'scheduled', 'sq_ft' => 2400, 'quoted_amount' => 425],
            ['customer' => 1, 'title' => 'Pre-listing — Triangle Agents', 'service_type' => 'seller', 'status' => 'in_progress', 'sq_ft' => 2100, 'quoted_amount' => 395],
            ['customer' => 2, 'title' => 'New construction phase — NewBuild', 'service_type' => 'new_const', 'status' => 'quoted', 'sq_ft' => 2800, 'quoted_amount' => 375],
            ['customer' => 3, 'title' => 'Radon + buyer — Reynolds Chapel Hill', 'service_type' => 'radon', 'status' => 'completed', 'sq_ft' => 1900, 'quoted_amount' => 575, 'final_amount' => 560],
            ['customer' => 4, 'title' => 'Rental turnover — Durham PM', 'service_type' => 'rental', 'status' => 'invoiced', 'sq_ft' => 1200, 'quoted_amount' => 280, 'final_amount' => 275],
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
                    'notes' => 'Seeded demo job for Sightline ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+7.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+7.25/100), 2) : 0,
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
            ['title' => 'Buyer walkthrough — Carter'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'buyer',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[1]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Radon drop — Reynolds'],
            [
                'customer_id' => $customers[3]->id,
                'project_id' => $projectModels[3]->id,
                'type' => 'radon',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[3]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Defect Photos That Survive Negotiation Day',
                'excerpt' => 'A blurry attic shot helps no one.',
                'cover' => 'https://images.unsplash.com/photo-1621905252507-b35492cc74b4?auto=format&fit=crop&w=1200&q=80',
                'body' => "Sightline labels severity so Triangle buyers know what to prioritize.",
            ],
            [
                'title' => 'Pre-Listing Inspections Reduce Fallout',
                'excerpt' => 'Surprises kill momentum.',
                'cover' => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1200&q=80',
                'body' => "Sellers who inspect early fix the loud items before offers.",
            ],
            [
                'title' => 'Radon Add-ons Belong on the Same Job Card',
                'excerpt' => 'Separate invoices create chaos.',
                'cover' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1200&q=80',
                'body' => "We attach radon kits and results to the inspection order.",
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
            ['category' => 'issues', 'title' => 'Roof access unsafe on day of inspection', 'body' => "1. Document conditions.
2. Use binoculars/drone if available.
3. Note limitations in report.
4. Offer follow-up if safe later."],
            ['category' => 'issues', 'title' => 'Client cannot open attic hatch', 'body' => "Request assistance, document obstruction, continue other systems."],
            ['category' => 'guides', 'title' => 'Buyer prep for inspection day', 'body' => "1. Confirm utilities on.
2. Share gate codes.
3. Attend final walkthrough.
4. List concerns in advance."],
            ['category' => 'guides', 'title' => 'From booking to report delivery', 'body' => "Book.
Confirm access.
Inspect.
Photo log.
Write.
Deliver.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create an inspection job.
3. Schedule the visit.
4. Track kits/supplies.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: jobs, inventory, invoices, scheduling.
Staff: field notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Radon kit stock shows zero', 'body' => "Reorder kits. Adjust inventory after delivery. Link kits to open jobs."],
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
