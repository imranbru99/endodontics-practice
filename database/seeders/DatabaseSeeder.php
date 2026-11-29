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
                'phone' => '(512) 555-0191',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@pulpwellendo.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(512) 555-0191',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'ops@pulpwellendo.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(512) 555-0191',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Pulpwell Endodontics',
            'company_phone' => '(512) 555-0191',
            'company_email' => 'hello@pulpwellendo.example',
            'whatsapp' => '15125550191',
            'service_area' => 'Austin, Round Rock, Cedar Park, San Marcos & Central Texas',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Endo Consult / Eval', 'sku' => 'EN-CONS', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 125, 'stock_qty' => 999],
            ['name' => 'Anterior RCT', 'sku' => 'EN-RCT-A', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 750, 'stock_qty' => 999],
            ['name' => 'Molar RCT', 'sku' => 'EN-RCT-M', 'category' => 'service', 'unit_cost' => 260, 'unit_price' => 1100, 'stock_qty' => 999],
            ['name' => 'Retreatment Block', 'sku' => 'EN-RET', 'category' => 'service', 'unit_cost' => 300, 'unit_price' => 1250, 'stock_qty' => 999],
            ['name' => 'Apicoectomy', 'sku' => 'EN-APC', 'category' => 'service', 'unit_cost' => 350, 'unit_price' => 1450, 'stock_qty' => 999],
            ['name' => 'NiTi File Assortment', 'sku' => 'SUP-FILE', 'category' => 'supplies', 'unit_cost' => 85, 'unit_price' => 0, 'stock_qty' => 24],
            ['name' => 'Obturation Points Box', 'sku' => 'SUP-GP', 'category' => 'supplies', 'unit_cost' => 22, 'unit_price' => 0, 'stock_qty' => 50],
            ['name' => 'Trauma Triage Visit', 'sku' => 'EN-TRM', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 200, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Carlos Mendez', 'email' => 'carlos@example.com', 'phone' => '(512) 555-3301', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78704', 'address' => '1800 S Lamar'],
            ['name' => 'Rita Singh', 'email' => 'rita@southcongressdds.example', 'phone' => '(512) 555-3310', 'company' => 'South Congress DDS', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78704', 'address' => '1400 S Congress'],
            ['name' => 'Ben Alvarez', 'email' => 'ops@roundrocksmiles.example', 'phone' => '(512) 555-3399', 'company' => 'Round Rock Smiles', 'city' => 'Round Rock', 'state' => 'TX', 'zip' => '78664', 'address' => '300 E Palm Valley'],
            ['name' => 'Chloe Hart', 'email' => 'chloe.hart@example.com', 'phone' => '(512) 555-3188', 'company' => null, 'city' => 'Cedar Park', 'state' => 'TX', 'zip' => '78613', 'address' => '500 Brushy Creek'],
            ['name' => 'Devon Price', 'email' => 'devon@oakandpine.org', 'phone' => '(512) 555-3177', 'company' => 'Oak & Pine Realty', 'city' => 'San Marcos', 'state' => 'TX', 'zip' => '78666', 'address' => '120 N LBJ'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Molar RCT — Mendez #19', 'service_type' => 'rct', 'status' => 'scheduled', 'sq_ft' => 90, 'quoted_amount' => 1100],
            ['customer' => 1, 'title' => 'Retreatment — South Congress', 'service_type' => 'retreat', 'status' => 'in_progress', 'sq_ft' => 100, 'quoted_amount' => 1300],
            ['customer' => 2, 'title' => 'Crack eval — Round Rock', 'service_type' => 'crack', 'status' => 'quoted', 'sq_ft' => 40, 'quoted_amount' => 125],
            ['customer' => 3, 'title' => 'Trauma triage — Hart', 'service_type' => 'trauma', 'status' => 'completed', 'sq_ft' => 50, 'quoted_amount' => 200, 'final_amount' => 200],
            ['customer' => 4, 'title' => 'Apico — Price #8', 'service_type' => 'apico', 'status' => 'invoiced', 'sq_ft' => 80, 'quoted_amount' => 1450, 'final_amount' => 1420],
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
                    'notes' => 'Seeded demo job for Pulpwell ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2) : 0,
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
            ['title' => 'RCT — Carlos Mendez #19'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'rct',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Retreatment — South Congress DDS'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'retreat',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'When a Hot Tooth Needs Same-Week Triage',
                'excerpt' => 'Voicemail loops do not relieve pressure.',
                'cover' => 'https://images.unsplash.com/photo-1609840114154-6bbfa726f2a5?auto=format&fit=crop&w=1200&q=80',
                'body' => "Pulpwell keeps triage slots so referring offices can move patients before weekends.",
            ],
            [
                'title' => 'Retreatment Notes Restorative Teams Need',
                'excerpt' => 'Prior materials and risks belong on paper.',
                'cover' => 'https://images.unsplash.com/photo-1629909613654-28e377c37b09?auto=format&fit=crop&w=1200&q=80',
                'body' => "Our retreat records travel with the handoff so crowns are not planned blindly.",
            ],
            [
                'title' => 'Microscope Visibility Changes Decisions',
                'excerpt' => 'Extra canals are not surprises when you look.',
                'cover' => 'https://images.unsplash.com/photo-1551601651-2a8555f1a136?auto=format&fit=crop&w=1200&q=80',
                'body' => "Working-length and anatomy notes stay on the ERP case for every revisit.",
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
            ['category' => 'issues', 'title' => 'Post-RCT bite tenderness day two', 'body' => "1. Soft diet.
2. Use prescribed anti-inflammatories if allowed.
3. Call if swelling increases.
4. Keep the restorative appointment."],
            ['category' => 'issues', 'title' => 'Temporary filling feels high', 'body' => "Avoid chewing that side; call for an adjustment if the bite stays uneven."],
            ['category' => 'guides', 'title' => 'After root canal home care', 'body' => "1. No chewing hard foods until crowned.
2. Maintain hygiene.
3. Watch for swelling.
4. Schedule restorative promptly."],
            ['category' => 'guides', 'title' => 'From referral to restorative handoff', 'body' => "Triage/consult.
RCT or retreat.
Obturation notes.
Handoff report.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add patients/referrers.
2. Create endo cases.
3. Schedule triage and chairs.
4. Track file inventory.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: cases, inventory, invoices, scheduling.
Staff: chair-facing appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'NiTi file stock shows zero', 'body' => "Adjust after receiving shipments. Scrapped files must be logged out. Re-link assortments to case types."],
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
