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
                'phone' => '(303) 555-0992',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@hybridroutetravel.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(303) 555-0992',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'desk@hybridroutetravel.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(303) 555-0992',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Hybridroute Travel Agency',
            'company_phone' => '(303) 555-0992',
            'company_email' => 'hello@hybridroutetravel.example',
            'whatsapp' => '13035550992',
            'service_area' => 'Boulder, Denver, Fort Collins & Colorado Front Range',
            'tax_rate' => '8.31',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Hybrid Travel Brief', 'sku' => 'HR-BRIEF', 'category' => 'service', 'unit_cost' => 65, 'unit_price' => 210, 'stock_qty' => 999],
            ['name' => 'Workation Itinerary', 'sku' => 'HR-WORK', 'category' => 'service', 'unit_cost' => 100, 'unit_price' => 580, 'stock_qty' => 999],
            ['name' => 'Offsite Venue Desk', 'sku' => 'HR-VENUE', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 320, 'stock_qty' => 999],
            ['name' => 'Team Lodging Stack', 'sku' => 'HR-LODGE', 'category' => 'service', 'unit_cost' => 70, 'unit_price' => 295, 'stock_qty' => 999],
            ['name' => 'Meeting-Zone Plan', 'sku' => 'HR-MEET', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 165, 'stock_qty' => 999],
            ['name' => 'AV Credit Pack', 'sku' => 'HR-AV', 'category' => 'supplies', 'unit_cost' => 35, 'unit_price' => 0, 'stock_qty' => 28],
            ['name' => 'Travel Insurance Desk Fee', 'sku' => 'HR-INS', 'category' => 'service', 'unit_cost' => 22, 'unit_price' => 120, 'stock_qty' => 999],
            ['name' => 'Trip-Week Support Day', 'sku' => 'HR-SUP', 'category' => 'service', 'unit_cost' => 24, 'unit_price' => 100, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Maya Ortiz', 'email' => 'maya@example.com', 'phone' => '(303) 555-3301', 'company' => null, 'city' => 'Boulder', 'state' => 'CO', 'zip' => '80302', 'address' => '1942 Broadway'],
            ['name' => 'Jonah Blake', 'email' => 'jonah@denverhybrid.example', 'phone' => '(303) 555-3310', 'company' => 'Denver Hybrid Travel Club', 'city' => 'Denver', 'state' => 'CO', 'zip' => '80202', 'address' => '1600 Glenarm Pl'],
            ['name' => 'Priya Singh', 'email' => 'ops@fortcollinsteams.example', 'phone' => '(970) 555-3399', 'company' => 'Fort Collins Team Travel Net', 'city' => 'Fort Collins', 'state' => 'CO', 'zip' => '80525', 'address' => '200 E Mountain Ave'],
            ['name' => 'Eli Navarro', 'email' => 'eli.navarro@example.com', 'phone' => '(303) 555-3188', 'company' => null, 'city' => 'Boulder', 'state' => 'CO', 'zip' => '80301', 'address' => '1000 Pearl St'],
            ['name' => 'Grace Kim', 'email' => 'grace@frontrangehybrid.example', 'phone' => '(303) 555-3177', 'company' => 'Front Range Hybrid League', 'city' => 'Denver', 'state' => 'CO', 'zip' => '80204', 'address' => '1201 Speer Blvd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Brief - Ortiz', 'service_type' => 'brief', 'status' => 'scheduled', 'sq_ft' => 5, 'quoted_amount' => 210],
            ['customer' => 1, 'title' => 'Workation - Denver Hybrid', 'service_type' => 'workation', 'status' => 'in_progress', 'sq_ft' => 10, 'quoted_amount' => 580],
            ['customer' => 2, 'title' => 'Venue desk - Fort Collins Teams', 'service_type' => 'offsite', 'status' => 'quoted', 'sq_ft' => 3, 'quoted_amount' => 320],
            ['customer' => 3, 'title' => 'Lodging - Navarro', 'service_type' => 'lodging', 'status' => 'completed', 'sq_ft' => 6, 'quoted_amount' => 295, 'final_amount' => 295],
            ['customer' => 4, 'title' => 'Meeting zones - Front Range Hybrid', 'service_type' => 'meeting', 'status' => 'invoiced', 'sq_ft' => 4, 'quoted_amount' => 165, 'final_amount' => 165],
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
                    'notes' => 'Seeded demo job for Hybridroute ERP.',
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
            ['title' => 'Brief - Ortiz'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'brief',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Workation - Denver Hybrid'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'workation',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(14, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Hybrid Briefs Need Meeting-Zone Notes on Day One',
                'excerpt' => 'A vague offsite wishlist creates remakes.',
                'cover' => 'https://images.unsplash.com/photo-1488082567084-e0cfaa028f4e?auto=format&fit=crop&w=1200&q=80',
                'body' => "Hybridroute keeps focus blocks and venue holds on one Boulder board.",
            ],
            [
                'title' => 'Workation Itineraries Fail Without Quiet Hours',
                'excerpt' => 'A scenic photo is not a work plan.',
                'cover' => 'https://images.unsplash.com/photo-1504609773096-104cd2c48bc2?auto=format&fit=crop&w=1200&q=80',
                'body' => "Workation jobs attach Wi-Fi notes before tickets.",
            ],
            [
                'title' => 'Offsite Venues Need Deposit Calendars Everyone Can See',
                'excerpt' => 'Slack threads lose payment dates.',
                'cover' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=1200&q=80',
                'body' => "Venue jobs publish hold expirations.",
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
            ['category' => 'issues', 'title' => 'Venue AV missing after lodging locked', 'body' => "Open the venue desk, confirm AV, and hold the deposit."],
            ['category' => 'issues', 'title' => 'Time-zone overlap chart missing mid-planning', 'body' => "Pull the meeting-zone plan, republish overlap, then re-share."],
            ['category' => 'guides', 'title' => 'First hybrid travel brief checklist', 'body' => "1. List team size and dates.
2. Note focus vs explore balance.
3. Share venue needs.
4. Flag lodging budget."],
            ['category' => 'guides', 'title' => 'From brief to boarding', 'body' => "Brief.
Workation itinerary.
Venue desk.
Lodging.
Meeting zones.
Trip-week support.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add teams.
2. Create hybrid trips.
3. Schedule briefs.
4. Track AV packs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: trips, inventory, invoices, scheduling.
Staff: booking status and traveler updates."],
            ['category' => 'troubleshoot', 'title' => 'AV credit inventory shows zero mid-quarter', 'body' => "Reconcile issued packs against open trips, restock, and pause add-ons until counts match."],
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
    }
}
