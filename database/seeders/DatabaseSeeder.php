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
                'phone' => '(615) 555-0812',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@brightspansigns.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(615) 555-0812',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'fab@brightspansigns.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(615) 555-0812',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Brightspan Sign Works',
            'company_phone' => '(615) 555-0812',
            'company_email' => 'hello@brightspansigns.example',
            'whatsapp' => '16155550812',
            'service_area' => 'Nashville, Franklin, Murfreesboro, Hendersonville & Middle Tennessee',
            'tax_rate' => '9.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Channel Letter Set', 'sku' => 'SG-CH', 'category' => 'service', 'unit_cost' => 800, 'unit_price' => 2400, 'stock_qty' => 999],
            ['name' => 'Vehicle Wrap Partial', 'sku' => 'SG-WRAP', 'category' => 'service', 'unit_cost' => 650, 'unit_price' => 1850, 'stock_qty' => 999],
            ['name' => 'Banner 3x8 Outdoor', 'sku' => 'SG-BAN', 'category' => 'product', 'unit_cost' => 45, 'unit_price' => 120, 'stock_qty' => 40],
            ['name' => 'Wayfinding Package', 'sku' => 'SG-WAY', 'category' => 'service', 'unit_cost' => 320, 'unit_price' => 980, 'stock_qty' => 999],
            ['name' => 'Vinyl Roll Credit', 'sku' => 'SUP-VIN', 'category' => 'supplies', 'unit_cost' => 85, 'unit_price' => 0, 'stock_qty' => 28],
            ['name' => 'Acrylic Sheet Stock', 'sku' => 'SUP-ACR', 'category' => 'supplies', 'unit_cost' => 42, 'unit_price' => 0, 'stock_qty' => 35],
            ['name' => 'Lift Day Rental', 'sku' => 'EQ-LIFT', 'category' => 'equipment', 'unit_cost' => 220, 'unit_price' => 380, 'stock_qty' => 2],
            ['name' => 'Permit Packet Fee', 'sku' => 'SG-PERM', 'category' => 'service', 'unit_cost' => 75, 'unit_price' => 175, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Jordan Blake', 'email' => 'jordan@example.com', 'phone' => '(615) 555-8701', 'company' => null, 'city' => 'Nashville', 'state' => 'TN', 'zip' => '37208', 'address' => '200 2nd Ave N'],
            ['name' => 'Priya Singh', 'email' => 'priya@musicrowretail.example', 'phone' => '(615) 555-8710', 'company' => 'Music Row Retail', 'city' => 'Nashville', 'state' => 'TN', 'zip' => '37203', 'address' => '1600 Division St'],
            ['name' => 'Marcus Webb', 'email' => 'ops@franklinplaza.org', 'phone' => '(615) 555-8799', 'company' => 'Franklin Plaza Mgmt', 'city' => 'Franklin', 'state' => 'TN', 'zip' => '37064', 'address' => '400 Main St'],
            ['name' => 'Tina Ortiz', 'email' => 'tina.ortiz@example.com', 'phone' => '(615) 555-8788', 'company' => null, 'city' => 'Murfreesboro', 'state' => 'TN', 'zip' => '37129', 'address' => '100 W College'],
            ['name' => 'Leo Chen', 'email' => 'leo@hvilleauto.example', 'phone' => '(615) 555-8777', 'company' => 'Hendersonville Auto', 'city' => 'Hendersonville', 'state' => 'TN', 'zip' => '37075', 'address' => '150 Main St E'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Channel letters — Blake cafe', 'service_type' => 'channel', 'status' => 'scheduled', 'sq_ft' => 24, 'quoted_amount' => 2400],
            ['customer' => 1, 'title' => 'Vehicle wrap — Music Row Retail', 'service_type' => 'wrap', 'status' => 'in_progress', 'sq_ft' => 1, 'quoted_amount' => 1850],
            ['customer' => 2, 'title' => 'Wayfinding — Franklin Plaza', 'service_type' => 'wayfind', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 980],
            ['customer' => 3, 'title' => 'Banner set — Ortiz event', 'service_type' => 'banner', 'status' => 'completed', 'sq_ft' => 6, 'quoted_amount' => 720, 'final_amount' => 720],
            ['customer' => 4, 'title' => 'Permitted install — Hendersonville Auto', 'service_type' => 'install', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 175, 'final_amount' => 175],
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
                    'notes' => 'Seeded demo job for Brightspan ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (9.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+9.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+9.25/100), 2) : 0,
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
            ['title' => 'Site measure — Jordan Blake'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'measure',
                'starts_at' => now()->addDays(1)->setTime(8, 0),
                'ends_at' => now()->addDays(1)->setTime(9, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Wrap proof — Music Row'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'proof',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Install Windows Belong on the Ticket',
                'excerpt' => 'Guessing lift days burns crews.',
                'cover' => 'https://images.unsplash.com/photo-1561070791-2526d30994b5?auto=format&fit=crop&w=1200&q=80',
                'body' => "Brightspan reserves lift slots with site notes before fab closes.",
            ],
            [
                'title' => 'Vinyl Lots Change Color Fast',
                'excerpt' => 'Batch swaps show outdoors.',
                'cover' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1200&q=80',
                'body' => "We track vinyl lots so reorders match the first wrap.",
            ],
            [
                'title' => 'ADA Plaques Need Height Notes',
                'excerpt' => 'Guess mounts fail inspection.',
                'cover' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1200&q=80',
                'body' => "ADA tickets document finish and mounting height.",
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
            ['category' => 'issues', 'title' => 'Wrap panels misaligned on vehicle', 'body' => "1. Pause install.
2. Recheck panel map.
3. Reheat and reset.
4. Photo-log completion."],
            ['category' => 'issues', 'title' => 'Permit packet missing for install', 'body' => "Hold the lift day, gather drawings, and reissue the packet before crew dispatch."],
            ['category' => 'guides', 'title' => 'Prep art for a custom sign quote', 'body' => "1. Share vector file.
2. Note size.
3. Pick substrate.
4. Confirm install access."],
            ['category' => 'guides', 'title' => 'From proof to permitted install', 'body' => "Proof.
Fab.
Permit.
Lift.
Install.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create sign tickets.
3. Schedule installs.
4. Track vinyl and acrylic.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: tickets, inventory, invoices, scheduling.
Staff: fab updates and appointment status."],
            ['category' => 'troubleshoot', 'title' => 'Vinyl roll shows zero mid-job', 'body' => "Check open tickets holding rolls. Release unused stock. Reorder under min."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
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
