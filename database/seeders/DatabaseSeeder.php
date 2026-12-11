<?php

namespace Database\Seeders;

use App\Models\Job;
use App\Models\SubscriptionPlan;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Portal Admin',
            'email' => 'admin@test.com',
            'password' => Hash::make('Baseline@12!'),
            'role' => 'admin',
            'company_name' => null,
        ]);

        $hr = User::create([
            'name' => 'TechNova HR',
            'email' => 'hr@test.com',
            'password' => Hash::make('Baseline@12!'),
            'role' => 'hr',
            'company_name' => 'TechNova Pvt Ltd',
        ]);

        User::create([
            'name' => 'VIMAL',
            'email' => 'user@test.com',
            'password' => Hash::make('Baseline@12!'),
            'role' => 'user',
            'company_name' => null,
        ]);

        $plans = [
            [
                'name' => 'Starter Plan',
                'price' => 499,
                'duration_days' => 30,
                'job_limit' => 2,
                'description' => 'Ideal for small teams hiring occasionally. Post up to 2 jobs valid for 30 days.',
                'is_active' => true,
            ],
            [
                'name' => 'Growth Plan',
                'price' => 1499,
                'duration_days' => 60,
                'job_limit' => 10,
                'description' => 'Best for growing companies. Post up to 10 jobs with 60 days validity.',
                'is_active' => true,
            ],
            [
                'name' => 'Enterprise Plan',
                'price' => 3999,
                'duration_days' => 90,
                'job_limit' => 50,
                'description' => 'High-volume hiring package. Post up to 50 jobs across 90 days.',
                'is_active' => true,
            ],
        ];

        foreach ($plans as $plan) {
            SubscriptionPlan::create($plan);
        }

        $sampleJobs = [
            [
                'title' => 'PHP Laravel Developer Remote',
                'location' => 'Remote',
                'job_type' => 'Full-time',
                'salary' => '₹25,000 - ₹45,000 a month',
                'description' => "We are looking for an experienced PHP / Laravel Developer to design, build, and maintain scalable web applications.\n\nResponsibilities:\n- Develop clean, maintainable PHP/Laravel backend modules and Blade views.\n- Optimize MySQL queries and database schemas.\n- Collaborate with frontend and product teams to ship features quickly.\n\nRequirements:\n- 1-3+ years of hands-on experience with Laravel and MySQL.\n- Strong understanding of MVC architecture, REST APIs, and Git.",
                'created_at' => now()->subDay(),
                'updated_at' => now()->subDay(),
            ],
            [
                'title' => 'Frontend UI Developer (Bootstrap & JS)',
                'location' => 'Mumbai, Maharashtra',
                'job_type' => 'Full-time',
                'salary' => '₹23,000 - ₹28,000 a month',
                'description' => "TechNova Pvt Ltd is hiring a Frontend UI Developer passionate about responsive, accessible web interfaces.\n\nResponsibilities:\n- Build crisp, fast-loading pages using HTML5, CSS3, Bootstrap 5, and vanilla JavaScript.\n- Ensure cross-browser compatibility and mobile-first layouts.\n- Work closely with backend engineers to integrate Blade templates.\n\nRequirements:\n- 1-3 years of frontend development experience.\n- Eye for clean typography, spacing, and usability.",
                'created_at' => now()->subDays(2),
                'updated_at' => now()->subDays(2),
            ],
            [
                'title' => 'Web Development Intern',
                'location' => 'Pune, Maharashtra',
                'job_type' => 'Internship',
                'salary' => '₹15,000 - ₹20,000 a month',
                'description' => "Kickstart your software engineering career with our 6-month paid Web Development Internship.\n\nWhat you will learn:\n- Building real-world MVC applications with Laravel and MySQL.\n- Writing clean HTML, Bootstrap 5 layouts, and form validations.\n- Participating in code reviews and agile sprint planning.\n\nEligibility:\n- Final-year CS/IT students or recent graduates with basic PHP/SQL knowledge.",
                'created_at' => now()->subDays(4),
                'updated_at' => now()->subDays(4),
            ],
            [
                'title' => 'QA & Manual Testing Specialist',
                'location' => 'Delhi NCR',
                'job_type' => 'Contract',
                'salary' => '₹45,000 - ₹60,000 a month',
                'description' => "We need a detail-oriented QA Specialist on a 6-month renewable contract to test our web portals before release.\n\nResponsibilities:\n- Create and execute test plans, test cases, and regression suites.\n- Report clear, reproducible bug reports and verify fixes.\n- Test authentication flows, file uploads, and responsive UI across devices.",
                'created_at' => now()->subDays(6),
                'updated_at' => now()->subDays(6),
            ],
        ];

        foreach ($sampleJobs as $jobData) {
            Job::create([
                'user_id' => $hr->id,
                'company' => $hr->company_name,
                'title' => $jobData['title'],
                'location' => $jobData['location'],
                'job_type' => $jobData['job_type'],
                'salary' => $jobData['salary'],
                'description' => $jobData['description'],
                'created_at' => $jobData['created_at'],
                'updated_at' => $jobData['updated_at'],
            ]);
        }

        $this->call(JobsSeeder::class);
    }
}
