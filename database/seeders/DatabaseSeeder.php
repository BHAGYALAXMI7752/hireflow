<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\AuditLog;
use App\Models\JobPost;
use App\Models\RolePermission;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // [post jobs, view salary, approve offers, manage users]
        foreach (['ROLE_ADMIN' => [1, 1, 1, 1], 'ROLE_RECRUITER' => [1, 1, 1, 0], 'ROLE_CANDIDATE' => [0, 1, 0, 0]] as $role => $p) {
            RolePermission::updateOrCreate(['role' => $role], [
                'can_post_jobs' => $p[0], 'can_view_salary' => $p[1], 'can_approve_offers' => $p[2], 'can_manage_users' => $p[3],
            ]);
        }

        $mk = fn ($name, $email, $role, $dept = null) => User::updateOrCreate(['email' => $email], [
            'name' => $name, 'password' => 'password', 'role' => $role, 'department' => $dept, 'status' => 'active',
        ]);

        // The only Super Admin account.
        $admin = $mk('Bhagya', 'alonesoul2501@gmail.com', 'ROLE_ADMIN', 'Administration');
        $rec = $mk('Rohit Menon', 'recruiter@hireflow.com', 'ROLE_RECRUITER', 'Talent');
        $demo = $mk('Asha Verma', 'candidate@hireflow.com', 'ROLE_CANDIDATE');

        $people = [];
        foreach (['Riya Sharma', 'Arjun Rao', 'Dev Patel', 'Meera Iyer', 'Sam Joseph', 'Nisha Das'] as $n) {
            $people[$n] = $mk($n, strtolower(explode(' ', $n)[0]) . '@example.com', 'ROLE_CANDIDATE');
        }

        $q = ['Why are you interested in this role?', 'Describe a project you are proud of.'];
        $jobs = [
            ['Frontend Developer', 'Northwind Labs', 'Engineering', 'Bengaluru', 'Hybrid', 'Full-time', '1-3 years', 'React, TypeScript, Tailwind', 8, 12],
            ['Angular Developer', 'Apex Pay', 'Engineering', 'Bengaluru', 'Onsite', 'Full-time', '3-5 years', 'Angular, RxJS', 10, 14],
            ['WordPress Developer', 'Brightside Studio', 'Engineering', 'Remote', 'Remote', 'Full-time', '1-3 years', 'WordPress, WooCommerce, PHP', 6, 9],
            ['UI/UX Designer', 'Kite & Co', 'Design', 'Hyderabad', 'Onsite', 'Contract', 'Fresher', 'Figma, Prototyping', 7, 10],
            ['React Developer', 'Kite & Co', 'Engineering', 'Bengaluru', 'Hybrid', 'Contract', '3-5 years', 'React, Redux, Jest', 9, 13],
            ['Data Analyst', 'Orbit Analytics', 'Data & AI', 'Pune', 'Remote', 'Full-time', 'Fresher', 'SQL, Power BI, Python', 5, 8],
        ];
        $made = [];
        foreach ($jobs as $j) {
            $made[$j[0]] = JobPost::create([
                'title' => $j[0], 'company' => $j[1], 'department' => $j[2], 'location' => $j[3], 'work_mode' => $j[4],
                'job_type' => $j[5], 'experience_level' => $j[6], 'skills' => $j[7], 'salary_min' => $j[8], 'salary_max' => $j[9],
                'description' => "Join {$j[1]} as a {$j[0]} and help ship products used by thousands of people.",
                'requirements' => "Hands-on experience with {$j[7]}.\nGood communication and ownership.",
                'screening_questions' => $q, 'status' => 'open', 'recruiter_id' => $rec->id,
            ]);
        }

        $fe = $made['Frontend Developer'];
        foreach ([['Riya Sharma', 'applied', 4], ['Arjun Rao', 'applied', 3], ['Dev Patel', 'screening', 4],
                  ['Meera Iyer', 'technical', 5], ['Sam Joseph', 'final', 4], ['Nisha Das', 'offer', 5]] as [$n, $stage, $rating]) {
            Application::create([
                'job_post_id' => $fe->id, 'candidate_id' => $people[$n]->id, 'stage' => $stage, 'rating' => $rating,
                'screening_answers' => [['q' => $q[0], 'a' => 'I enjoy building polished interfaces.'], ['q' => $q[1], 'a' => 'A design-system migration for a fintech app.']],
            ]);
        }
        Application::create(['job_post_id' => $made['WordPress Developer']->id, 'candidate_id' => $demo->id, 'stage' => 'screening',
            'screening_answers' => [['q' => $q[0], 'a' => 'WooCommerce is my daily work.'], ['q' => $q[1], 'a' => 'Custom checkout plugin.']]]);
        $demo->savedJobs()->attach([$fe->id, $made['React Developer']->id]);

        foreach ([['Created job', 'Job #1 Frontend Developer', $rec], ['Granted can_post_jobs', 'ROLE_RECRUITER', $admin], ['Invited member (ROLE_RECRUITER)', 'rohit@hireflow.com', $admin]] as [$a, $t, $u]) {
            AuditLog::record($a, $t, $u->id);
        }
    }
}
