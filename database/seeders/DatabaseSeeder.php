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
                'phone' => '(206) 555-4605',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@cloudhallvirtual.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(206) 555-4605',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'registrar@cloudhallvirtual.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(206) 555-4605',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Cloudhall Virtual University',
            'company_phone' => '(206) 555-4605',
            'company_email' => 'hello@cloudhallvirtual.example',
            'whatsapp' => '12065554605',
            'service_area' => 'Seattle, Bellevue, Tacoma, Redmond & Puget Sound',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Annual Virtual Tuition', 'sku' => 'CVU-UG-TU', 'category' => 'service', 'unit_cost' => 100, 'unit_price' => 12150, 'stock_qty' => 999],
            ['name' => 'Immersive Campus Term Pass', 'sku' => 'CVU-CAMP', 'category' => 'service', 'unit_cost' => 85, 'unit_price' => 1890, 'stock_qty' => 999],
            ['name' => 'Virtual Admissions Briefing Fee', 'sku' => 'CVU-ADM', 'category' => 'service', 'unit_cost' => 95, 'unit_price' => 80, 'stock_qty' => 999],
            ['name' => 'Avatar Lab Hour Pack (10 hrs)', 'sku' => 'CVU-LAB', 'category' => 'service', 'unit_cost' => 70, 'unit_price' => 520, 'stock_qty' => 999],
            ['name' => 'Synchronous Studio Season', 'sku' => 'CVU-STU', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 740, 'stock_qty' => 999],
            ['name' => 'Virtual Commencement Guest Pass', 'sku' => 'CVU-COMM', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 35, 'stock_qty' => 999],
            ['name' => 'VR Headset Loaner Bundle', 'sku' => 'CVU-VR', 'category' => 'supplies', 'unit_cost' => 45, 'unit_price' => 0, 'stock_qty' => 38],
            ['name' => 'Cloud Transcript & Avatar ID', 'sku' => 'CVU-TRN', 'category' => 'supplies', 'unit_cost' => 130, 'unit_price' => 0, 'stock_qty' => 14],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Quinn Navarro', 'email' => 'quinn.navarro@example.com', 'phone' => '(206) 555-4751', 'company' => null, 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98101', 'address' => '2200 Westlake Ave'],
            ['name' => 'Puget Sound Immersive Guild', 'email' => 'immersive@psigguild.example', 'phone' => '(206) 555-4760', 'company' => 'Puget Sound Immersive Guild', 'city' => 'Bellevue', 'state' => 'WA', 'zip' => '98004', 'address' => '800 108th Ave NE'],
            ['name' => 'Harper Vale', 'email' => 'harper.vale@example.com', 'phone' => '(206) 555-4739', 'company' => null, 'city' => 'Tacoma', 'state' => 'WA', 'zip' => '98402', 'address' => '44 Cloud Lane'],
            ['name' => 'Redmond Avatar Studios Co-op', 'email' => 'studios@redmondavatar.example', 'phone' => '(206) 555-4728', 'company' => 'Redmond Avatar Studios Co-op', 'city' => 'Redmond', 'state' => 'WA', 'zip' => '98052', 'address' => '90 Studio Way'],
            ['name' => 'Cascade Workforce Collective', 'email' => 'workforce@cascadecollective.example', 'phone' => '(206) 555-4717', 'company' => 'Cascade Workforce Collective', 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98109', 'address' => '500 Valley St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Virtual briefing — Navarro', 'service_type' => 'admissions', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 80],
            ['customer' => 1, 'title' => 'Campus term pass — Immersive Guild', 'service_type' => 'undergraduate', 'status' => 'in_progress', 'sq_ft' => 22, 'quoted_amount' => 41580],
            ['customer' => 2, 'title' => 'Avatar lab pack — Vale', 'service_type' => 'graduate', 'status' => 'quoted', 'sq_ft' => 10, 'quoted_amount' => 5200],
            ['customer' => 3, 'title' => 'Cloud registrar transcript — Avatar Co-op', 'service_type' => 'housing', 'status' => 'completed', 'sq_ft' => 5, 'quoted_amount' => 70, 'final_amount' => 70],
            ['customer' => 4, 'title' => 'Virtual commencement — Workforce Collective', 'service_type' => 'continuing', 'status' => 'invoiced', 'sq_ft' => 48, 'quoted_amount' => 1680, 'final_amount' => 1680],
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
                    'notes' => 'Seeded demo job for Cloudhall ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (0.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2) : 0,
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
            ['title' => 'Virtual admissions briefing — Quinn Navarro'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'admissions',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Synchronous studio — Harper Vale'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[3]->id,
                'type' => 'student_services',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Avatar Check-Ins Should Feed the Registrar',
                'excerpt' => 'Presence logs need credit-ready timestamps.',
                'cover' => 'https://images.unsplash.com/photo-1577896854776-1c14d1b15f0b?auto=format&fit=crop&w=1200&q=80',
                'body' => "Cloudhall syncs avatar check-ins to ERP rows cloud registrars audit.",
            ],
            [
                'title' => 'Immersive Campuses Need Shared Facilitator Notes',
                'excerpt' => 'World leads and advisers must align.',
                'cover' => 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1200&q=80',
                'body' => "ERP campus rosters publish facilitation notes both teams trust.",
            ],
            [
                'title' => 'Commencement Tickets Belong on One Learner Page',
                'excerpt' => 'Guests deserve clarity before procession day.',
                'cover' => 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1200&q=80',
                'body' => "Commencement passes and degree holds merge on a single dashboard.",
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
            ['category' => 'issues', 'title' => 'Learner avatar fails device check', 'body' => "1. Swap loaner headset.
2. Re-run compatibility.
3. Log support note.
4. Reschedule briefing."],
            ['category' => 'issues', 'title' => 'Studio attendance missing from presence ledger', 'body' => "Reconcile session recording; update studio job; notify cloud registrar."],
            ['category' => 'guides', 'title' => 'First week in a virtual campus', 'body' => "1. Complete briefing.
2. Claim avatar ID.
3. Join immersive quad.
4. Book avatar lab.
5. Save commencement date."],
            ['category' => 'guides', 'title' => 'From lab hours to degree clearance', 'body' => "Finish lab rubric.
Meet cloud adviser.
Clear registrar holds.
Order virtual commencement pass."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add learners and worlds.
2. Create briefing and lab jobs.
3. Schedule studios.
4. Track VR loaners and transcript SKUs.
5. Invoice tuition.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: campuses, labs, invoices, commencement.
Staff: studios and appointment updates."],
            ['category' => 'issues', 'title' => 'VR headset loaner below safety threshold', 'body' => "Pause loans; sanitize batch; reorder units; notify studio leads."],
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
    }
}
