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
                'phone' => '(303) 555-0168',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@ridgeosoral.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(303) 555-0168',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'or@ridgeosoral.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(303) 555-0168',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Ridgeos Oral Surgery',
            'company_phone' => '(303) 555-0168',
            'company_email' => 'hello@ridgeosoral.example',
            'whatsapp' => '13035550168',
            'service_area' => 'Denver, Boulder, Aurora, Littleton & Front Range',
            'tax_rate' => '8.31',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Wisdom Teeth Consult', 'sku' => 'OS-CONS', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 120, 'stock_qty' => 999],
            ['name' => 'Wisdom Teeth Surgical Block', 'sku' => 'OS-WIS', 'category' => 'service', 'unit_cost' => 280, 'unit_price' => 980, 'stock_qty' => 999],
            ['name' => 'Single Implant Placement', 'sku' => 'OS-IMP', 'category' => 'service', 'unit_cost' => 450, 'unit_price' => 1850, 'stock_qty' => 999],
            ['name' => 'Bone Graft Kit', 'sku' => 'OS-GRF', 'category' => 'supplies', 'unit_cost' => 120, 'unit_price' => 0, 'stock_qty' => 18],
            ['name' => 'Biopsy Procedure', 'sku' => 'OS-BIO', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 350, 'stock_qty' => 999],
            ['name' => 'IV Sedation Add-On', 'sku' => 'OS-SED', 'category' => 'service', 'unit_cost' => 150, 'unit_price' => 450, 'stock_qty' => 999],
            ['name' => 'Surgical Irrigant Case', 'sku' => 'SUP-IRR', 'category' => 'supplies', 'unit_cost' => 28, 'unit_price' => 0, 'stock_qty' => 30],
            ['name' => 'Post-Op Follow-Up Visit', 'sku' => 'OS-FU', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 75, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Elena Vargas', 'email' => 'elena@example.com', 'phone' => '(303) 555-3301', 'company' => null, 'city' => 'Denver', 'state' => 'CO', 'zip' => '80202', 'address' => '1600 Blake St'],
            ['name' => 'Marcus Quinn', 'email' => 'marcus@boulderdds.example', 'phone' => '(303) 555-3310', 'company' => 'Boulder Family DDS', 'city' => 'Boulder', 'state' => 'CO', 'zip' => '80302', 'address' => '900 Pearl St'],
            ['name' => 'Priya Shah', 'email' => 'ops@auroradentalgroup.example', 'phone' => '(303) 555-3399', 'company' => 'Aurora Dental Group', 'city' => 'Aurora', 'state' => 'CO', 'zip' => '80012', 'address' => '14000 E Alameda'],
            ['name' => 'Jonah Reed', 'email' => 'jonah.reed@example.com', 'phone' => '(720) 555-3188', 'company' => null, 'city' => 'Littleton', 'state' => 'CO', 'zip' => '80120', 'address' => '5800 S Broadway'],
            ['name' => 'Hannah Cole', 'email' => 'hannah@oakandpine.org', 'phone' => '(303) 555-3177', 'company' => 'Oak & Pine Realty', 'city' => 'Denver', 'state' => 'CO', 'zip' => '80205', 'address' => '2500 Welton St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Wisdom teeth — Vargas', 'service_type' => 'wisdom', 'status' => 'scheduled', 'sq_ft' => 90, 'quoted_amount' => 1200],
            ['customer' => 1, 'title' => 'Implant #19 — Boulder DDS', 'service_type' => 'implant', 'status' => 'in_progress', 'sq_ft' => 75, 'quoted_amount' => 2100],
            ['customer' => 2, 'title' => 'Bone graft — Aurora Dental', 'service_type' => 'graft', 'status' => 'quoted', 'sq_ft' => 60, 'quoted_amount' => 980],
            ['customer' => 3, 'title' => 'Biopsy — Reed tongue lesion', 'service_type' => 'biopsy', 'status' => 'completed', 'sq_ft' => 40, 'quoted_amount' => 350, 'final_amount' => 350],
            ['customer' => 4, 'title' => 'IV sedation OR — Cole', 'service_type' => 'sedation', 'status' => 'invoiced', 'sq_ft' => 120, 'quoted_amount' => 1650, 'final_amount' => 1620],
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
                    'notes' => 'Seeded demo job for Ridgeos ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.31/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.31/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.31/100), 2) : 0,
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
            ['title' => 'Consult — Elena Vargas wisdom'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'OR block — Boulder implant'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'surgery',
                'starts_at' => now()->addDays(2)->setTime(7, 0),
                'ends_at' => now()->addDays(2)->setTime(9, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'What Happens at an Oral Surgery Consult',
                'excerpt' => 'Imaging and anesthesia plans before the calendar fills.',
                'cover' => 'https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&w=1200&q=80',
                'body' => "Ridgeos documents risks and recovery expectations so the OR day is not a surprise.",
            ],
            [
                'title' => 'Wisdom Teeth Timing on the Front Range',
                'excerpt' => 'School breaks and sports seasons shape scheduling.',
                'cover' => 'https://images.unsplash.com/photo-1579684385127-1ef15d508118?auto=format&fit=crop&w=1200&q=80',
                'body' => "We coordinate OR blocks with referring offices so recovery windows fit real life.",
            ],
            [
                'title' => 'Implant Notes Restorative Partners Need',
                'excerpt' => 'Site details belong on the shared record.',
                'cover' => 'https://images.unsplash.com/photo-1581595220892-b0739db3b8c5?auto=format&fit=crop&w=1200&q=80',
                'body' => "Implant jobs store restorative contacts so crowns start with accurate abutments.",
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
            ['category' => 'issues', 'title' => 'Swelling peak after extraction day', 'body' => "1. Follow ice/heat windows.
2. Keep head elevated.
3. Call if asymmetric swelling worsens after day three.
4. Keep the follow-up slot."],
            ['category' => 'issues', 'title' => 'NPO confusion before sedation', 'body' => "Confirm fasting window on the case notes; reschedule if instructions were broken."],
            ['category' => 'guides', 'title' => 'Day-of surgery checklist', 'body' => "1. Escort arranged.
2. Med list updated.
3. NPO confirmed.
4. Ice packs ready at home."],
            ['category' => 'guides', 'title' => 'From consult to recovery call', 'body' => "Consult.
Imaging review.
OR block.
Surgery.
Follow-up call.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add patients/referrers.
2. Create surgical cases.
3. Schedule OR blocks.
4. Track graft kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: cases, inventory, invoices, OR scheduling.
Staff: recovery and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Graft kit missing on OR day', 'body' => "Check case inventory links before the block. Adjust stock after receiving. Re-link SKUs to graft jobs."],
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
