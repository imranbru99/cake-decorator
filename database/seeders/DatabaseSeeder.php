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
                'phone' => '(615) 555-0162',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@pipestitchcakes.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(615) 555-0162',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'studio@pipestitchcakes.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(615) 555-0162',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Pipestitch Cakes',
            'company_phone' => '(615) 555-0162',
            'company_email' => 'hello@pipestitchcakes.example',
            'whatsapp' => '16155550162',
            'service_area' => 'Nashville, Franklin, Brentwood, Murfreesboro & Middle Tennessee events',
            'tax_rate' => '9.75',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Wedding Cake Deposit', 'sku' => 'CK-WED-DEP', 'category' => 'service', 'unit_cost' => 80.0, 'unit_price' => 250.0, 'stock_qty' => 999],
            ['name' => 'Birthday Showpiece', 'sku' => 'CK-BDAY', 'category' => 'service', 'unit_cost' => 60.0, 'unit_price' => 180.0, 'stock_qty' => 999],
            ['name' => 'Corporate Dessert Table', 'sku' => 'CK-CORP', 'category' => 'service', 'unit_cost' => 120.0, 'unit_price' => 650.0, 'stock_qty' => 999],
            ['name' => 'Cupcake Tower (36)', 'sku' => 'CK-CUP-36', 'category' => 'service', 'unit_cost' => 40.0, 'unit_price' => 145.0, 'stock_qty' => 999],
            ['name' => 'Tasting Flight', 'sku' => 'CK-TASTE', 'category' => 'service', 'unit_cost' => 15.0, 'unit_price' => 45.0, 'stock_qty' => 999],
            ['name' => 'Venue Delivery Setup', 'sku' => 'CK-DEL', 'category' => 'service', 'unit_cost' => 35.0, 'unit_price' => 95.0, 'stock_qty' => 999],
            ['name' => 'Fondant Roll Pack', 'sku' => 'SUP-FON', 'category' => 'supplies', 'unit_cost' => 8.0, 'unit_price' => 0, 'stock_qty' => 70],
            ['name' => 'Cake Board & Dowel Kit', 'sku' => 'SUP-STR', 'category' => 'supplies', 'unit_cost' => 6.0, 'unit_price' => 0, 'stock_qty' => 90],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Lauren Hayes', 'email' => 'lauren@example.com', 'phone' => '(615) 555-3301', 'company' => null, 'city' => 'Nashville', 'state' => 'TN', 'zip' => '37212', 'address' => '200 21st Ave S'],
            ['name' => 'Marcus Quinn', 'email' => 'marcus@franklinweddings.co', 'phone' => '(615) 555-3310', 'company' => 'Franklin Weddings Co', 'city' => 'Franklin', 'state' => 'TN', 'zip' => '37064', 'address' => '100 Main St'],
            ['name' => 'Sofia Reyes', 'email' => 'ops@brentwoodgalas.com', 'phone' => '(615) 555-3399', 'company' => 'Brentwood Galas', 'city' => 'Brentwood', 'state' => 'TN', 'zip' => '37027', 'address' => '5000 Maryland Way'],
            ['name' => 'Noah Kim', 'email' => 'noah.kim@example.com', 'phone' => '(615) 555-3188', 'company' => null, 'city' => 'Murfreesboro', 'state' => 'TN', 'zip' => '37130', 'address' => '300 Broad St'],
            ['name' => 'Elena Brooks', 'email' => 'elena@musiccityevents.org', 'phone' => '(615) 555-3177', 'company' => 'Music City Events', 'city' => 'Nashville', 'state' => 'TN', 'zip' => '37203', 'address' => '1 Broadway'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Wedding tiers — Hayes / venue setup', 'service_type' => 'wedding', 'status' => 'scheduled', 'sq_ft' => 120, 'quoted_amount' => 980],
            ['customer' => 1, 'title' => 'Corporate table — Brentwood Galas', 'service_type' => 'corporate', 'status' => 'in_progress', 'sq_ft' => 80, 'quoted_amount' => 720],
            ['customer' => 2, 'title' => 'Birthday showpiece — Kim', 'service_type' => 'birthday', 'status' => 'quoted', 'sq_ft' => 25, 'quoted_amount' => 210],
            ['customer' => 3, 'title' => 'Tasting flight — Franklin Weddings', 'service_type' => 'tasting', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 90, 'final_amount' => 90],
            ['customer' => 4, 'title' => 'Cupcake tower — Music City Events', 'service_type' => 'cupcake', 'status' => 'invoiced', 'sq_ft' => 36, 'quoted_amount' => 145, 'final_amount' => 145],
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
                    'notes' => 'Seeded demo job for Pipestitch ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (9.75/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+9.75/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+9.75/100), 2) : 0,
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
            ['title' => 'Design consult — Hayes wedding'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'wedding',
                'starts_at' => now()->addDays(1)->setTime(11, 0),
                'ends_at' => now()->addDays(1)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Venue delivery — Brentwood Galas'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'delivery',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Structure Plans Beat Pretty Sketches Alone',
                'excerpt' => 'Tall cakes fail without engineering.',
                'cover' => 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=1200&q=80',
                'body' => "Pipestitch documents dowels and tier weights before wedding week so venue setups stay calm.",
            ],
            [
                'title' => 'Nashville Venue Delivery Checklists',
                'excerpt' => 'Elevators and heat both melt timelines.',
                'cover' => 'https://images.unsplash.com/photo-1464349095439-e5a9af89a5a4?auto=format&fit=crop&w=1200&q=80',
                'body' => "We attach dock contacts and climate notes to every delivery job.",
            ],
            [
                'title' => 'Booking a Tasting Before You Commit',
                'excerpt' => 'Flavor choices stick better after a flight.',
                'cover' => 'https://images.unsplash.com/photo-1563729784474-d77dbb933a9e?auto=format&fit=crop&w=1200&q=80',
                'body' => "Tastings reserve studio time and lock choices onto the event record.",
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
            ['category' => 'issues', 'title' => 'Buttercream soft at outdoor venue', 'body' => "1. Check shade plan.
2. Stage chilled.
3. Limit sun exposure.
4. Note heat plan on job."],
            ['category' => 'issues', 'title' => 'Client changes design after deposit', 'body' => "Update sketch, confirm fee delta, and re-lock bake week capacity."],
            ['category' => 'guides', 'title' => 'Preparing for a Pipestitch consult', 'body' => "1. Share guest count.
2. Bring inspiration photos.
3. Note venue rules.
4. Confirm allergies."],
            ['category' => 'guides', 'title' => 'From sketch to venue set', 'body' => "Consult.
Deposit.
Bake.
Decorate.
Transport.
Assemble.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create cake/event jobs.
3. Schedule consults and deliveries.
4. Track fondant and boards.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: cakes, inventory, invoices, scheduling.
Staff: studio and delivery updates."],
            ['category' => 'troubleshoot', 'title' => 'Fondant roll stock zero mid-week', 'body' => "Return unused rolls from completed cakes. Adjust after delivery. Check open jobs holding supplies."],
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
