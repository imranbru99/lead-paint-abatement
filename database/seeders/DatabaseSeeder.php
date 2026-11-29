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
                'phone' => '(401) 555-0100',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@helixsafe.example'],
            [
                'name' => 'Morgan Ellis',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(401) 555-0101',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'tech@helixsafe.example'],
            [
                'name' => 'Jordan Ruiz',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(401) 555-0102',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'HelixSafe Lead Abatement',
            'company_phone' => '(401) 555-0188',
            'company_email' => 'hello@helixsafe.example',
            'whatsapp' => '14015550188',
            'service_area' => 'Providence & Southern New England',
            'tax_rate' => '7.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Lead Encapsulant — Interior', 'sku' => 'ENC-INT-5', 'category' => 'chemical', 'unit_cost' => 42, 'unit_price' => 89, 'stock_qty' => 48, 'unit' => 'gallon'],
            ['name' => 'Lead Encapsulant — Exterior', 'sku' => 'ENC-EXT-5', 'category' => 'chemical', 'unit_cost' => 48, 'unit_price' => 98, 'stock_qty' => 36, 'unit' => 'gallon'],
            ['name' => '6-mil Containment Poly Sheeting', 'sku' => 'CNT-POLY-6', 'category' => 'tool', 'unit_cost' => 18, 'unit_price' => 36, 'stock_qty' => 80, 'unit' => 'roll'],
            ['name' => 'HEPA Filter Cartridge', 'sku' => 'HEPA-CART', 'category' => 'tool', 'unit_cost' => 55, 'unit_price' => 95, 'stock_qty' => 40, 'unit' => 'each'],
            ['name' => 'Tyvek Suit Case (25)', 'sku' => 'PPE-TYVEK', 'category' => 'ppe', 'unit_cost' => 62, 'unit_price' => 120, 'stock_qty' => 22, 'unit' => 'case'],
            ['name' => 'N100 Respirator Filters (pair)', 'sku' => 'PPE-N100', 'category' => 'ppe', 'unit_cost' => 12, 'unit_price' => 28, 'stock_qty' => 120, 'unit' => 'pair'],
            ['name' => 'Lead Inspection Survey', 'sku' => 'SVC-XRF', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 475, 'stock_qty' => 999, 'unit' => 'visit'],
            ['name' => 'Clearance Coordination Package', 'sku' => 'SVC-CLR', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 325, 'stock_qty' => 999, 'unit' => 'visit'],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(
                ['sku' => $product['sku']],
                $product + ['description' => $product['name'].' for lead inspection and abatement jobs.', 'is_active' => true]
            );
        }

        $customers = collect([
            ['name' => 'Elena Vargas', 'email' => 'elena@example.com', 'phone' => '(401) 555-2211', 'company' => null, 'city' => 'Providence', 'state' => 'RI', 'zip' => '02906', 'address' => '214 Hope St'],
            ['name' => 'Narragansett Rentals LLC', 'email' => 'ops@narragansettrentals.example', 'phone' => '(401) 555-7788', 'company' => 'Narragansett Rentals', 'city' => 'Warwick', 'state' => 'RI', 'zip' => '02886', 'address' => '88 Post Rd'],
            ['name' => 'Chris & Dana Keller', 'email' => 'keller@example.com', 'phone' => '(401) 555-0199', 'company' => null, 'city' => 'Cranston', 'state' => 'RI', 'zip' => '02920', 'address' => '19 Oaklawn Ave'],
            ['name' => 'East Bay Realty', 'email' => 'inspections@eastbayrealty.example', 'phone' => '(401) 555-4410', 'company' => 'East Bay Realty', 'city' => 'Providence', 'state' => 'RI', 'zip' => '02903', 'address' => '120 Westminster St'],
            ['name' => 'Ava Chen', 'email' => 'ava.chen@example.com', 'phone' => '(401) 555-6622', 'company' => null, 'city' => 'Pawtucket', 'state' => 'RI', 'zip' => '02860', 'address' => '77 Benefit St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'XRF survey — Hope St Victorian', 'service_type' => 'inspection', 'status' => 'scheduled', 'sq_ft' => 2100, 'quoted_amount' => 525],
            ['customer' => 1, 'title' => 'Unit turnover abatement — Warwick 3-flat', 'service_type' => 'abatement', 'status' => 'in_progress', 'sq_ft' => 2800, 'quoted_amount' => 18600],
            ['customer' => 2, 'title' => 'Window friction rehab — Cranston', 'service_type' => 'window', 'status' => 'quoted', 'sq_ft' => 12, 'quoted_amount' => 4120],
            ['customer' => 3, 'title' => 'Pre-sale inspection — Westminster', 'service_type' => 'inspection', 'status' => 'completed', 'sq_ft' => 1800, 'quoted_amount' => 475, 'final_amount' => 475],
            ['customer' => 4, 'title' => 'Encapsulation + clearance — Pawtucket', 'service_type' => 'encapsulation', 'status' => 'invoiced', 'sq_ft' => 940, 'quoted_amount' => 6920, 'final_amount' => 6920],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'HS-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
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
                    'notes' => 'Seeded demo job for HelixSafe Lead Abatement ERP.',
                    'created_at' => now()->subMonths(5 - ($i % 6))->addDays($i),
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-HS'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * 0.07, 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * 1.07, 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * 1.07, 2) : 0,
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
            ['title' => 'XRF — Vargas Hope St'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'inspection',
                'starts_at' => now()->addDays(2)->setTime(10, 0),
                'ends_at' => now()->addDays(2)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Abatement day 3 — Narragansett Rentals'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'abatement',
                'starts_at' => now()->addDays(1)->setTime(7, 30),
                'ends_at' => now()->addDays(1)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why pre-1978 Providence homes need a lead plan before renovation',
                'excerpt' => 'Dry-sanding painted trim is the fastest way to spread dust through a triple-decker.',
                'cover' => 'https://images.unsplash.com/photo-1568605114967-8130f3a36994?auto=format&fit=crop&w=1400&q=80',
                'body' => "Southern New England housing stock is packed with layers of paint applied long before 1978. Opening walls or sanding sashes without containment spreads lead dust into HVAC returns and soft furnishings.\n\nHelixSafe starts with a survey, then scopes removal versus encapsulation so your renovation does not become a clearance failure.",
            ],
            [
                'title' => 'Clearance dust wipes: what fails and how to avoid it',
                'excerpt' => 'Most failures are residual dust on sills — not mysterious lead in the air.',
                'cover' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1400&q=80',
                'body' => "Clearance is about measurable dust on floors and window troughs after work. Skipping final HEPA cleaning, leaving poly debris, or tracking dirt from staging areas are common failure modes.\n\nWe clean to visual standards and coordinate independent clearance so your sale or rental license can move forward.",
            ],
            [
                'title' => 'Encapsulation vs removal on friction surfaces',
                'excerpt' => 'Not every painted component should be stripped to bare wood.',
                'cover' => 'https://images.unsplash.com/photo-1562259949-e8e7689d7828?auto=format&fit=crop&w=1400&q=80',
                'body' => "Stable walls may accept professional encapsulants. Windows and doors that grind paint into dust usually need friction rehab or component replacement.\n\nA written component-level plan keeps landlords, buyers, and inspectors aligned before crews mobilize.",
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
            ['category' => 'issues', 'title' => 'Peeling paint near a child play area', 'body' => "1. Keep children away from the surface.\n2. Do not dry-sand or power-wash the paint.\n3. Cover the area temporarily if safe to do so.\n4. Schedule a HelixSafe inspection to decide removal vs encapsulation."],
            ['category' => 'issues', 'title' => 'Clearance dust wipe failure on sills', 'body' => "Re-clean window troughs and floors with HEPA methods, replace poly if contaminated, restrict traffic, and retest. Log the failure and retest result on the job record."],
            ['category' => 'guides', 'title' => 'How to prepare for a lead inspection visit', 'body' => "Clear access to rooms, attics, and painted cabinets. Secure pets. Share year built, renovation plans, and whether children under 6 occupy the unit. We bring testing gear and floor protection."],
            ['category' => 'guides', 'title' => 'Choosing encapsulation vs full abatement', 'body' => "Encapsulation suits intact, non-friction surfaces after proper prep. Removal is preferred for failing, chalking, or high-touch components. We quote both paths when the survey supports either option."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.\n1. Add customers in CRM.\n2. Create a Job/Project with service type and quote.\n3. Schedule appointments for inspection/abatement.\n4. Convert completed jobs to invoices and record payments.\n5. Use AI Studio for blog drafts and troubleshooting.\n6. Update company Settings for phone, WhatsApp, and tax rate."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.\nManager: jobs, inventory, invoices, scheduling.\nStaff: field-facing records and appointment updates.\nAssign roles on the Users resource."],
            ['category' => 'troubleshoot', 'title' => 'Job running over encapsulant gallons', 'body' => "Confirm measured square footage vs quote. Account for extra coats on porous substrates. Log additional gallons on job notes, create a change-order invoice line, and update inventory stock."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache. The public chatbot and AI Studio will prefer live models when keys are present."],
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
