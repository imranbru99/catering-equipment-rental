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
                'phone' => '(312) 555-0218',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@rigplatter.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(312) 555-0218',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'dispatch@rigplatter.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(312) 555-0218',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Rigplatter Catering Gear',
            'company_phone' => '(312) 555-0218',
            'company_email' => 'hello@rigplatter.example',
            'whatsapp' => '13125550218',
            'service_area' => 'Chicago, Evanston, Oak Park, Naperville & Near Suburbs',
            'tax_rate' => '10.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Full Chafer (day)', 'sku' => 'CG-CHF-F', 'category' => 'equipment', 'unit_cost' => 12, 'unit_price' => 28, 'stock_qty' => 120],
            ['name' => 'Half Chafer (day)', 'sku' => 'CG-CHF-H', 'category' => 'equipment', 'unit_cost' => 9, 'unit_price' => 18, 'stock_qty' => 90],
            ['name' => 'Flatware 10-Guest Kit', 'sku' => 'CG-FW-10', 'category' => 'equipment', 'unit_cost' => 8, 'unit_price' => 22, 'stock_qty' => 200],
            ['name' => 'Beverage Urn (day)', 'sku' => 'CG-URN', 'category' => 'equipment', 'unit_cost' => 10, 'unit_price' => 24, 'stock_qty' => 60],
            ['name' => 'Buffet Riser Set', 'sku' => 'CG-RIS', 'category' => 'equipment', 'unit_cost' => 6, 'unit_price' => 16, 'stock_qty' => 80],
            ['name' => 'Venue Delivery Fee', 'sku' => 'CG-DEL', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 85, 'stock_qty' => 999],
            ['name' => 'Sanitation Cycle', 'sku' => 'CG-SAN', 'category' => 'service', 'unit_cost' => 4, 'unit_price' => 12, 'stock_qty' => 999],
            ['name' => 'Damage Hold Deposit', 'sku' => 'CG-DEP', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 150, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Nora Blake', 'email' => 'nora@lakefrontcater.example', 'phone' => '(312) 555-3301', 'company' => 'Lakefront Catering', 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60611', 'address' => '200 E Illinois'],
            ['name' => 'Jamal Reed', 'email' => 'jamal@loopfeasts.example', 'phone' => '(312) 555-3310', 'company' => 'Loop Feasts', 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60601', 'address' => '120 N LaSalle'],
            ['name' => 'Elena Ruiz', 'email' => 'ops@evanstongather.example', 'phone' => '(847) 555-3399', 'company' => 'Evanston Gather', 'city' => 'Evanston', 'state' => 'IL', 'zip' => '60201', 'address' => '1600 Chicago Ave'],
            ['name' => 'Chris Patel', 'email' => 'chris.patel@example.com', 'phone' => '(708) 555-3188', 'company' => null, 'city' => 'Oak Park', 'state' => 'IL', 'zip' => '60301', 'address' => '1100 Lake St'],
            ['name' => 'Sam Quinn', 'email' => 'sam@napervilleevents.example', 'phone' => '(630) 555-3177', 'company' => 'Naperville Events Co', 'city' => 'Naperville', 'state' => 'IL', 'zip' => '60540', 'address' => '200 S Main'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Wedding buffet — 180 guests', 'service_type' => 'chafer', 'status' => 'scheduled', 'sq_ft' => 180, 'quoted_amount' => 980],
            ['customer' => 1, 'title' => 'Corporate lunch flatware', 'service_type' => 'flatware', 'status' => 'in_progress', 'sq_ft' => 120, 'quoted_amount' => 264],
            ['customer' => 2, 'title' => 'Coffee station — conference', 'service_type' => 'beverage', 'status' => 'quoted', 'sq_ft' => 200, 'quoted_amount' => 240],
            ['customer' => 3, 'title' => 'Dock delivery — Loop venue', 'service_type' => 'delivery', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 85, 'final_amount' => 85],
            ['customer' => 4, 'title' => 'Grazing table risers', 'service_type' => 'buffet', 'status' => 'invoiced', 'sq_ft' => 80, 'quoted_amount' => 160, 'final_amount' => 150],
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
                    'notes' => 'Seeded demo job for Rigplatter ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (10.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2) : 0,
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
            ['title' => 'Dock drop — Lakefront wedding'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'delivery',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Pickup — Loop Feasts lunch'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'pickup',
                'starts_at' => now()->addDays(2)->setTime(16, 0),
                'ends_at' => now()->addDays(2)->setTime(17, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Count Sheets That Survive Venue Chaos',
                'excerpt' => 'Flatware returns fail without bagged counts.',
                'cover' => 'https://images.unsplash.com/photo-1555244162-803834f70033?auto=format&fit=crop&w=1200&q=80',
                'body' => "Rigplatter ships count sheets with every set so invoices match what left the truck.",
            ],
            [
                'title' => 'Dock Notes Beat Guessing Freight Elevators',
                'excerpt' => 'Security desks need contacts, not hope.',
                'cover' => 'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=1200&q=80',
                'body' => "Delivery jobs capture dock phones so gear is not stranded at the curb.",
            ],
            [
                'title' => 'Sanitation Logs for Chafer Peak Season',
                'excerpt' => 'Peak weekends need wash capacity, not stickers.',
                'cover' => 'https://images.unsplash.com/photo-1466978913421-dad2ebd01d17?auto=format&fit=crop&w=1200&q=80',
                'body' => "We log clean cycles against SKUs before the next booking leaves the warehouse.",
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
            ['category' => 'issues', 'title' => 'Missing flatware count on return', 'body' => "Pause deposit refund, recount bags, invoice shortages, and quarantine incomplete kits."],
            ['category' => 'issues', 'title' => 'Dock closed at load-in', 'body' => "Call venue contact, update window in ERP, and stage gear until freight reopens."],
            ['category' => 'guides', 'title' => 'Planner prep before delivery', 'body' => "1. Confirm dock and elevator.
2. Share guest count.
3. Review chafer fuel needs.
4. Keep phone on for window."],
            ['category' => 'guides', 'title' => 'From reserve to sanitized return', 'body' => "Reserve.
Deposit.
Sanitize.
Deliver.
Pickup.
Clean cycle.
Close invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create rental jobs.
3. Schedule delivery/pickup.
4. Track gear inventory.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: rentals, inventory, invoices, scheduling.
Staff: delivery and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'SKU available but truck empty', 'body' => "Return units from closed jobs. Adjust stock after count. Check open rentals holding gear."],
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
