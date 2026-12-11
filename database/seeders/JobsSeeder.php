<?php

namespace Database\Seeders;

use App\Models\Job;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class JobsSeeder extends Seeder
{
    public function run(): void
    {
        mt_srand(42); // Consistent sample data on every seed

        $companies = [
            'TechNova Solutions', 'Infosys Digital', 'Wipro Technologies', 'TCS iON', 'Zomato Careers',
            'Flipkart Hiring', 'Paytm Services', 'Byju\'s Learning', 'Swiggy Corporate', 'Ola Mobility',
            'HDFC Bank', 'ICICI Prudential', 'Tata Motors', 'Reliance Retail', 'Amazon India',
            'Bharti Airtel', 'Apollo Hospitals', 'BigBasket', 'Urban Company', 'PhonePe',
            'Mahindra Group', 'Dream11', 'Delhivery', 'Cred Technologies', 'Meesho',
        ];

        $locations = [
            'Patna, Bihar', 'Delhi', 'Mumbai, Maharashtra', 'Bengaluru, Karnataka', 'Hyderabad, Telangana',
            'Pune, Maharashtra', 'Kolkata, West Bengal', 'Chennai, Tamil Nadu', 'Noida, Uttar Pradesh',
            'Gurugram, Haryana', 'Jaipur, Rajasthan', 'Lucknow, Uttar Pradesh', 'Ranchi, Jharkhand',
            'Ahmedabad, Gujarat', 'Bhopal, Madhya Pradesh', 'Chandigarh', 'Indore, Madhya Pradesh',
            'Gaya, Bihar', 'Muzaffarpur, Bihar', 'Remote',
        ];

        // [title, type, salary min, salary max (per month, rupees)]
        $titles = [
            ['PHP Laravel Developer', 'Full-time', 30000, 60000],
            ['React Developer', 'Full-time', 35000, 70000],
            ['Node.js Backend Developer', 'Full-time', 40000, 80000],
            ['Python Developer', 'Full-time', 35000, 75000],
            ['Java Developer', 'Full-time', 40000, 85000],
            ['Flutter App Developer', 'Full-time', 30000, 65000],
            ['Android Developer', 'Full-time', 30000, 65000],
            ['UI/UX Designer', 'Full-time', 25000, 55000],
            ['Graphic Designer', 'Part-time', 12000, 25000],
            ['Data Analyst', 'Full-time', 35000, 70000],
            ['Software Tester (QA)', 'Full-time', 20000, 45000],
            ['DevOps Engineer', 'Full-time', 50000, 100000],
            ['Digital Marketing Executive', 'Full-time', 18000, 35000],
            ['SEO Specialist', 'Full-time', 20000, 40000],
            ['Content Writer', 'Part-time', 10000, 25000],
            ['Social Media Manager', 'Full-time', 20000, 40000],
            ['Customer Support Executive', 'Full-time', 15000, 25000],
            ['Telecaller', 'Part-time', 10000, 18000],
            ['Sales Executive', 'Full-time', 18000, 35000],
            ['Business Development Manager', 'Full-time', 30000, 60000],
            ['HR Recruiter', 'Full-time', 18000, 35000],
            ['Accountant', 'Full-time', 20000, 40000],
            ['Delivery Executive', 'Part-time', 12000, 22000],
            ['Warehouse Associate', 'Full-time', 14000, 22000],
            ['Store Manager', 'Full-time', 28000, 50000],
            ['Web Developer Intern', 'Internship', 5000, 12000],
            ['Marketing Intern', 'Internship', 4000, 10000],
            ['Data Entry Operator', 'Contract', 10000, 18000],
            ['Receptionist', 'Full-time', 12000, 20000],
            ['Operations Executive', 'Full-time', 20000, 38000],
        ];

        // Create an HR user for each company
        $hrUsers = [];
        $sharedPassword = Hash::make('Baseline@12!');

        foreach ($companies as $i => $name) {
            $hrUsers[] = User::firstOrCreate(
                ['email' => 'hr' . ($i + 1) . '@jobsget.test'],
                [
                    'name' => $name . ' HR',
                    'password' => $sharedPassword,
                    'role' => 'hr',
                    'company_name' => $name,
                ]
            );
        }

        $skills = ['Good communication', 'Teamwork', 'Problem solving', 'Basic computer knowledge', 'Time management'];

        for ($n = 0; $n < 130; $n++) {
            [$title, $type, $min, $max] = $titles[array_rand($titles)];
            $emp = $hrUsers[array_rand($hrUsers)];
            $loc = $locations[array_rand($locations)];
            $salary = $type === 'Internship'
                ? '₹' . number_format($min) . ' - ₹' . number_format($max) . '/month (stipend)'
                : '₹' . number_format($min) . ' - ₹' . number_format($max) . '/month';

            $description = "{$emp->company_name} ko {$loc} ke liye ek {$title} chahiye.\n\n"
                . "Responsibilities:\n- Assigned kaam time pe complete karna\n- Team ke saath coordinate karna\n- Daily reports share karna\n\n"
                . "Requirements:\n- {$skills[array_rand($skills)]}\n- {$skills[array_rand($skills)]}\n- Role se related basic knowledge\n\n"
                . "Benefits:\n- Growth opportunities\n- Friendly work environment";

            $job = Job::create([
                'user_id' => $emp->id,
                'title' => $title,
                'company' => $emp->company_name,
                'location' => $loc,
                'job_type' => $type,
                'salary' => $salary,
                'description' => $description,
            ]);

            // Varied posted dates across the past 30 days
            $date = now()->subDays(mt_rand(0, 30))->subHours(mt_rand(0, 23));
            $job->forceFill(['created_at' => $date, 'updated_at' => $date])->save();
        }
    }
}
