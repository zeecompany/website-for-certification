<?php

namespace Database\Seeders;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\CourseReview;
use App\Models\Enrollment;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\JobApplication;
use App\Models\JobPosting;
use App\Models\Lesson;
use App\Models\Organization;
use App\Models\Payment;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\User;
use App\Services\CertificateService;
use App\Services\EnrollmentService;
use App\Support\Notifier;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * OPT-IN demo dataset (php artisan db:seed --class=DemoDataSeeder).
 *
 * Creates a realistic, fully-linked dataset so every workflow can be
 * demonstrated end-to-end: courses with lessons, published exams,
 * enrollments with progress, issued QR-verified certificates, jobs,
 * applications, payments and audit entries.
 *
 * Demo account password: "password" for all seeded non-admin users.
 */
class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');

        /* ------------------------------------------------------------
         | Users
         *----------------------------------------------------------- */
        $instructor = User::firstOrCreate(
            ['email' => 'sarah.instructor@wazifiq.test'],
            [
                'name' => 'Sarah Miller', 'username' => 'sarah.m', 'role' => User::ROLE_INSTRUCTOR,
                'password' => $password, 'email_verified_at' => now(), 'is_active' => true,
                'headline' => 'Senior Software Engineer · 12 yrs experience',
                'bio' => 'Sarah has trained over 40,000 learners worldwide and previously led engineering teams at Fortune 500 companies.',
            ],
        );

        $instructor2 = User::firstOrCreate(
            ['email' => 'ahmed.instructor@wazifiq.test'],
            [
                'name' => 'Ahmed Hassan', 'username' => 'ahmed.h', 'role' => User::ROLE_INSTRUCTOR,
                'password' => $password, 'email_verified_at' => now(), 'is_active' => true,
                'headline' => 'Data Scientist & Business Consultant',
                'bio' => 'Ahmed helps professionals transition into data careers with practical, project-based teaching.',
            ],
        );

        $org1 = Organization::firstOrCreate(
            ['slug' => 'novatech-solutions'],
            [
                'name' => 'NovaTech Solutions', 'website' => 'https://novatech.example.com',
                'location' => 'Dubai, UAE', 'description' => 'NovaTech builds enterprise software for finance and logistics across the MENA region and Europe.',
                'is_active' => true,
            ],
        );

        $org2 = Organization::firstOrCreate(
            ['slug' => 'brightpath-group'],
            [
                'name' => 'BrightPath Group', 'website' => 'https://brightpath.example.com',
                'location' => 'Remote-first', 'description' => 'BrightPath is a global recruitment and talent solutions company hiring for clients in 30+ countries.',
                'is_active' => true,
            ],
        );

        $employer = User::firstOrCreate(
            ['email' => 'recruiter@novatech.test'],
            ['name' => 'Elena Rodriguez', 'username' => 'elena.r', 'role' => User::ROLE_EMPLOYER, 'password' => $password, 'email_verified_at' => now(), 'is_active' => true],
        );
        $employer->update(['organization_id' => $org1->id]);
        $org1->update(['owner_id' => $employer->id]);

        $employer2 = User::firstOrCreate(
            ['email' => 'hiring@brightpath.test'],
            ['name' => 'James Okafor', 'username' => 'james.o', 'role' => User::ROLE_EMPLOYER, 'password' => $password, 'email_verified_at' => now(), 'is_active' => true],
        );
        $employer2->update(['organization_id' => $org2->id]);
        $org2->update(['owner_id' => $employer2->id]);

        $students = collect();
        foreach ([
            ['Ali Khan', 'ali.k', 'Karachi, Pakistan'],
            ['Maria Gomez', 'maria.g', 'Madrid, Spain'],
            ['John Smith', 'john.s', 'Manchester, UK'],
            ['Fatima Al-Rashid', 'fatima.a', 'Riyadh, Saudi Arabia'],
        ] as [$name, $username, $location]) {
            $students->push(User::firstOrCreate(
                ['email' => $username.'@student.wazifiq.test'],
                [
                    'name' => $name, 'username' => $username, 'role' => User::ROLE_STUDENT,
                    'password' => $password, 'email_verified_at' => now(), 'is_active' => true,
                    'bio' => 'Continuous learner based in '.$location.'.',
                ],
            ));
        }

        /* ------------------------------------------------------------
         | Courses + lessons
         *----------------------------------------------------------- */
        $courseSpecs = [
            [
                'title' => 'Modern Laravel Development: From Zero to Production',
                'category' => 'information_technology', 'level' => 'intermediate', 'price' => 49,
                'instructor' => $instructor,
                'summary' => 'Master modern Laravel: routing, Eloquent, authentication, queues, testing and deployment — build and ship a production application.',
                'lessons' => [
                    ['Welcome & Course Roadmap', 8], ['Routing, Controllers & Responses', 22],
                    ['Blade Components & Frontend Assembly', 26], ['Eloquent ORM Deep Dive', 30],
                    ['Authentication & Authorization Done Right', 28], ['Queues, Jobs & Scheduling', 24],
                    ['Testing Your Application', 26], ['Deployment & CI/CD', 20],
                ],
            ],
            [
                'title' => 'Data Science Foundations with Python',
                'category' => 'data_science', 'level' => 'beginner', 'price' => 39,
                'instructor' => $instructor2,
                'summary' => 'Python, NumPy, Pandas, visualization and your first machine-learning models — the complete foundation for a data career.',
                'lessons' => [
                    ['Why Data Science?', 6], ['Python Crash Course for Analysts', 24],
                    ['NumPy: Arrays & Vectorization', 20], ['Pandas: Data Wrangling', 28],
                    ['Data Visualization Essentials', 18], ['Your First ML Model', 30],
                ],
            ],
            [
                'title' => 'Digital Marketing Strategy & Analytics',
                'category' => 'marketing', 'level' => 'beginner', 'price' => 0,
                'instructor' => $instructor,
                'summary' => 'A free, practical introduction to modern digital marketing: SEO, paid media, content strategy and measurement.',
                'lessons' => [
                    ['The Digital Marketing Landscape', 10], ['SEO That Actually Works', 22],
                    ['Paid Media & Funnels', 18], ['Measuring What Matters', 16],
                ],
            ],
            [
                'title' => 'UI/UX Design Professional Certificate Prep',
                'category' => 'design', 'level' => 'intermediate', 'price' => 79,
                'instructor' => $instructor2,
                'summary' => 'Design systems, prototyping, usability testing and portfolio-grade case studies — prepare for professional UX roles.',
                'lessons' => [
                    ['UX Foundations & Design Thinking', 14], ['Design Systems at Scale', 24],
                    ['Prototyping & Interaction Design', 20], ['Usability Testing Methods', 18],
                    ['Building Your Case Studies', 22],
                ],
            ],
            [
                'title' => 'Project Management Professional (PMP®) Exam Prep',
                'category' => 'business', 'level' => 'advanced', 'price' => 99,
                'instructor' => $instructor,
                'summary' => 'Structured PMP® exam preparation covering predictive, agile and hybrid approaches with practice exams and rationale.',
                'lessons' => [
                    ['Exam Structure & Strategy', 12], ['Scope, Schedule & Cost Management', 30],
                    ['Agile & Hybrid Delivery', 26], ['Risk & Quality Management', 22],
                    ['Full Practice Exam Walkthrough', 35],
                ],
            ],
            [
                'title' => 'Cloud Fundamentals: AWS Core Services',
                'category' => 'engineering', 'level' => 'beginner', 'price' => 29,
                'instructor' => $instructor2, 'statusOverride' => Course::STATUS_PENDING,
                'summary' => 'Compute, storage, networking and IAM on AWS — the foundation every cloud role expects.',
                'lessons' => [
                    ['How the Cloud Works', 10], ['EC2 & Elastic Scaling', 24],
                    ['S3, EBS & Storage Classes', 18], ['VPC Networking Basics', 22],
                    ['IAM & Security Best Practices', 20],
                ],
            ],
        ];

        $courses = collect();
        foreach ($courseSpecs as $i => $spec) {
            $course = Course::firstOrCreate(
                ['slug' => Course::generateSlug($spec['title'])],
                [
                    'instructor_id' => $spec['instructor']->id,
                    'title' => $spec['title'],
                    'summary' => $spec['summary'],
                    'description' => $spec['summary']."\n\nThis course combines short, focused video-style lessons with hands-on exercises. You will build real artifacts in every module, review them against industry standards, and finish with a portfolio-ready outcome.\n\nNo prior experience is assumed beyond basic computer usage; each concept is introduced from first principles and reinforced with practice.",
                    'category' => $spec['category'],
                    'level' => $spec['level'],
                    'price' => $spec['price'],
                    'status' => $spec['statusOverride'] ?? Course::STATUS_PUBLISHED,
                    'published_at' => ($spec['statusOverride'] ?? null) === Course::STATUS_PENDING ? null : now()->subDays(30 - $i * 3),
                    'submitted_at' => ($spec['statusOverride'] ?? null) === Course::STATUS_PENDING ? now()->subDay() : null,
                    'duration_minutes' => collect($spec['lessons'])->sum(fn ($l) => $l[1]),
                    'requirements' => "A laptop with internet access\nBasic computer literacy\nWillingness to practice between lessons",
                    'outcomes' => "Job-ready skills in ".$spec['title']."\nA portfolio artifact per module\nEligibility for the QR-verified Wazifiq certificate",
                ],
            );

            if ($course->lessons()->count() === 0) {
                foreach ($spec['lessons'] as $pos => [$lessonTitle, $minutes]) {
                    Lesson::create([
                        'course_id' => $course->id,
                        'title' => $lessonTitle,
                        'content' => "In this lesson: ".$lessonTitle.". Read the summary, watch the attached material where provided, and complete the practice exercise before moving on.",
                        'video_url' => $i === 0 && $pos === 0 ? 'https://www.youtube.com/watch?v=aqz-KE-bpKQ' : null,
                        'duration_minutes' => $minutes,
                        'position' => $pos + 1,
                        'is_preview' => $pos === 0,
                    ]);
                }
            }

            $courses->push($course);
        }

        /* ------------------------------------------------------------
         | Exams (course 1 & 4)
         *----------------------------------------------------------- */
        $examQuestions = [
            ['Which Laravel Artisan command creates a new controller?', ['make:controller', 'create:controller', 'gen:controller', 'add:controller'], 0, 2],
            ['What does the Eloquent `belongsToMany` relationship require?', ['A foreign key on the parent table', 'A pivot table', 'A polymorphic type column', 'A unique index on the child'], 1, 2],
            ['Which HTTP middleware protects routes from CSRF attacks?', ['VerifyCsrfToken', 'ThrottleRequests', 'EncryptCookies', 'TrimStrings'], 0, 1],
            ['In Laravel, where should authorization checks for viewing a resource live?', ['Only in Blade views', 'In policies/gates or controllers', 'In the database', 'In the router file only'], 1, 1],
            ['Which of the following is true about queued jobs?', ['They run synchronously in the web request', 'They can be retried automatically on failure', 'They cannot access the database', 'They are stored in session'], 1, 2],
        ];

        $examSpecs = [
            [$courses[0], 'Laravel Certification Exam', 45, 70],
            [$courses[3], 'UX Design Certification Exam', 40, 70],
        ];

        $exams = collect();
        foreach ($examSpecs as [$course, $title, $duration, $pass]) {
            $exam = Exam::firstOrCreate(
                ['course_id' => $course->id, 'title' => $title],
                [
                    'description' => 'Covers the core competencies of the course. You need '.$pass.'% to pass and earn your QR-verified certificate.',
                    'duration_minutes' => $duration,
                    'pass_percent' => $pass,
                    'max_attempts' => 3,
                    'status' => Exam::STATUS_PUBLISHED,
                    'published_at' => now()->subDays(10),
                ],
            );

            if ($exam->questions()->count() === 0) {
                foreach ($examQuestions as $pos => [$text, $options, $correctIndex, $points]) {
                    $question = Question::create([
                        'exam_id' => $exam->id,
                        'question_text' => $text,
                        'points' => $points,
                        'position' => $pos + 1,
                    ]);

                    foreach ($options as $oi => $optionText) {
                        QuestionOption::create([
                            'question_id' => $question->id,
                            'option_text' => $optionText,
                            'is_correct' => $oi === $correctIndex,
                            'position' => $oi + 1,
                        ]);
                    }
                }
            }

            $exams->push($exam);
        }

        /* ------------------------------------------------------------
         | Enrollments, progress, certificates
         *----------------------------------------------------------- */
        $enrollments = app(EnrollmentService::class);

        $student1 = $students[0]; // Ali — completes course 0 fully + exam → certificate
        $student2 = $students[1]; // Maria — partial progress on course 1
        $student3 = $students[2]; // John — enrolled, no progress yet
        $student4 = $students[3]; // Fatima — completed course 2 (free, no exam) → certificate

        $certService = app(CertificateService::class);

        // Ali: full completion of course 0 + passed exam.
        $e1 = Enrollment::firstOrCreate(
            ['user_id' => $student1->id, 'course_id' => $courses[0]->id],
            ['enrolled_at' => now()->subDays(20)],
        );
        if ($e1->lessonProgress()->count() === 0) {
            foreach ($courses[0]->lessons as $lesson) {
                $e1->lessonProgress()->create(['lesson_id' => $lesson->id, 'completed_at' => now()->subDays(15)]);
            }
            $enrollments->recalculateProgress($e1);

            $exam = $exams[0];
            $attempt = ExamAttempt::create([
                'exam_id' => $exam->id,
                'user_id' => $student1->id,
                'status' => ExamAttempt::STATUS_COMPLETED,
                'score' => 8,
                'max_score' => $exam->questions()->sum('points'),
                'percent' => 80,
                'passed' => true,
                'started_at' => now()->subDays(14),
                'submitted_at' => now()->subDays(14),
            ]);
            foreach ($exam->questions as $question) {
                $correct = $question->correctOption();
                $attempt->answers()->create([
                    'question_id' => $question->id,
                    'question_option_id' => $correct?->id,
                    'is_correct' => true,
                ]);
            }
            $e1->update(['final_grade' => 80]);
            $certService->issue($student1, $courses[0], $attempt);
        }

        // Maria: 2 of 6 lessons done on course 1.
        $e2 = Enrollment::firstOrCreate(
            ['user_id' => $student2->id, 'course_id' => $courses[1]->id],
            ['enrolled_at' => now()->subDays(6)],
        );
        if ($e2->lessonProgress()->count() === 0) {
            foreach ($courses[1]->lessons->take(2) as $lesson) {
                $e2->lessonProgress()->create(['lesson_id' => $lesson->id, 'completed_at' => now()->subDays(5)]);
            }
            $enrollments->recalculateProgress($e2);
        }

        // John: enrolled, nothing done.
        Enrollment::firstOrCreate(
            ['user_id' => $student3->id, 'course_id' => $courses[2]->id],
            ['enrolled_at' => now()->subDays(2)],
        );

        // Fatima: free course 2 completed (no exam) → certificate on lessons alone.
        $e4 = Enrollment::firstOrCreate(
            ['user_id' => $student4->id, 'course_id' => $courses[2]->id],
            ['enrolled_at' => now()->subDays(25)],
        );
        if ($e4->lessonProgress()->count() === 0) {
            foreach ($courses[2]->lessons as $lesson) {
                $e4->lessonProgress()->create(['lesson_id' => $lesson->id, 'completed_at' => now()->subDays(20)]);
            }
            $enrollments->recalculateProgress($e4);
        }

        // Keep public counters honest.
        foreach ($courses as $course) {
            $course->update(['enrolled_count' => Enrollment::where('course_id', $course->id)->count()]);
        }

        /* ------------------------------------------------------------
         | Reviews
         *----------------------------------------------------------- */
        $reviewTexts = [
            [5, 'Outstanding structure and pacing. The exercises made every concept stick — I passed the certification exam on the first attempt.'],
            [4, 'Very good course. A few sections could use more examples, but the overall quality is high and the certificate carries real weight.'],
            [5, 'The instructor explains complex topics simply. Highly recommended for anyone starting out.'],
        ];
        $reviewers = $students->take(3);
        foreach ($courses->take(4) as $ci => $course) {
            foreach ($reviewers->take(2) as $ri => $reviewer) {
                if (Enrollment::where('course_id', $course->id)->where('user_id', $reviewer->id)->exists()
                    && ! CourseReview::where('course_id', $course->id)->where('user_id', $reviewer->id)->exists()) {
                    [$rating, $text] = $reviewTexts[($ci + $ri) % count($reviewTexts)];
                    CourseReview::create([
                        'course_id' => $course->id,
                        'user_id' => $reviewer->id,
                        'rating' => $rating,
                        'comment' => $text,
                    ]);
                }
            }
            $avg = CourseReview::where('course_id', $course->id)->avg('rating');
            if ($avg !== null) {
                $course->update(['average_rating' => round($avg, 2)]);
            }
        }

        /* ------------------------------------------------------------
         | Jobs + applications
         *----------------------------------------------------------- */
        $jobSpecs = [
            [$org1, $employer, 'Senior Laravel Developer', 'Dubai, UAE', 'onsite', 'full_time', 'senior', 4500, 6500, JobPosting::STATUS_OPEN],
            [$org1, $employer, 'Frontend Engineer (Blade/Vue)', 'Remote', 'remote', 'full_time', 'mid', 2800, 4200, JobPosting::STATUS_OPEN],
            [$org1, $employer, 'QA Automation Engineer', 'Dubai, UAE', 'hybrid', 'contract', 'mid', 2000, 3000, JobPosting::STATUS_OPEN],
            [$org2, $employer2, 'Technical Recruiter', 'London, UK', 'hybrid', 'full_time', 'entry', 1800, 2400, JobPosting::STATUS_OPEN],
            [$org2, $employer2, 'Data Analyst (Global Clients)', 'Remote', 'remote', 'part_time', 'entry', 900, 1400, JobPosting::STATUS_PENDING],
            [$org1, $employer, 'DevOps Engineer (Closed)', 'Dubai, UAE', 'onsite', 'full_time', 'senior', 5000, 7000, JobPosting::STATUS_CLOSED],
        ];

        $jobs = collect();
        foreach ($jobSpecs as [$org, $user, $title, $location, $workplace, $type, $exp, $sMin, $sMax, $status]) {
            $job = JobPosting::firstOrCreate(
                ['organization_id' => $org->id, 'title' => $title],
                [
                    'posted_by' => $user->id,
                    'slug' => JobPosting::generateSlug($title.'-'.$org->id.'-'.fake()->unique()->numberBetween(1, 999)),
                    'description' => "You will join a high-performing team delivering software for international clients.\n\nResponsibilities:\n- Design, build and maintain our core product\n- Collaborate with product and design in an agile process\n- Write clean, tested and well-documented code\n- Participate in code reviews and mentoring\n\nWe invest in your growth: certification budgets, conference attendance and a clear career ladder.",
                    'requirements' => "Relevant hands-on experience\nStrong communication in English\nPortfolio or GitHub profile\nWillingness to work in an agile team",
                    'location' => $location,
                    'workplace' => $workplace,
                    'employment_type' => $type,
                    'experience_level' => $exp,
                    'salary_min' => $sMin,
                    'salary_max' => $sMax,
                    'currency' => 'USD',
                    'vacancies' => 1,
                    'status' => $status,
                    'posted_at' => $status === JobPosting::STATUS_PENDING ? null : now()->subDays(rand(3, 20)),
                    'expires_at' => now()->addDays(40),
                    'views_count' => rand(12, 340),
                ],
            );
            $jobs->push($job);
        }

        $appSpecs = [
            [$jobs[0], $student1, JobApplication::STATUS_SHORTLISTED],
            [$jobs[0], $student3, JobApplication::STATUS_PENDING],
            [$jobs[1], $student2, JobApplication::STATUS_HIRED],
            [$jobs[3], $student4, JobApplication::STATUS_REJECTED],
        ];
        foreach ($appSpecs as [$job, $applicant, $status]) {
            $application = JobApplication::firstOrCreate(
                ['job_posting_id' => $job->id, 'user_id' => $applicant->id],
                [
                    'cover_letter' => "I am excited to apply for this role. My background matches the requirements, and I hold a Wazifiq certification relevant to this position. I would welcome the chance to discuss how I can contribute to your team.",
                    'status' => $status,
                    'applied_at' => now()->subDays(rand(2, 15)),
                    'reviewed_by' => in_array($status, [JobApplication::STATUS_SHORTLISTED, JobApplication::STATUS_HIRED, JobApplication::STATUS_REJECTED], true) ? $job->posted_by : null,
                    'reviewed_at' => in_array($status, [JobApplication::STATUS_SHORTLISTED, JobApplication::STATUS_HIRED, JobApplication::STATUS_REJECTED], true) ? now()->subDay() : null,
                ],
            );

            if ($status !== JobApplication::STATUS_PENDING && $application->reviewed_by !== null) {
                Notifier::push(
                    $applicant,
                    'application-status',
                    'Application update',
                    "Your application for “{$job->title}” is now marked as {$status}.",
                    route('jobs.show', $job->slug),
                );
            }
        }

        /* ------------------------------------------------------------
         | Payments
         *----------------------------------------------------------- */
        $paidCourse = $courses[0]; // $49 — Ali paid
        Payment::firstOrCreate(
            ['invoice_number' => 'INV-'.now()->subDays(20)->format('Ym').'-00001'],
            [
                'user_id' => $student1->id,
                'course_id' => $paidCourse->id,
                'payer_name' => $student1->name,
                'payer_email' => $student1->email,
                'amount' => $paidCourse->price,
                'currency' => 'USD',
                'method' => Payment::METHOD_MANUAL,
                'status' => Payment::STATUS_PAID,
                'paid_at' => now()->subDays(20),
            ],
        );

        $freePaid = Payment::firstOrCreate(
            ['invoice_number' => 'INV-'.now()->subDays(5)->format('Ym').'-00002'],
            [
                'user_id' => $student2->id,
                'course_id' => $courses[1]->id,
                'payer_name' => $student2->name,
                'payer_email' => $student2->email,
                'amount' => $courses[1]->price,
                'currency' => 'USD',
                'method' => Payment::METHOD_MANUAL,
                'status' => Payment::STATUS_PENDING,
                'notes' => 'Bank transfer reference pending verification.',
            ],
        );

        /* ------------------------------------------------------------
         | In-app notifications for the demo admin
         *----------------------------------------------------------- */
        $admin = User::where('role', User::ROLE_ADMIN)->first();
        if ($admin !== null) {
            Notifier::push($admin, 'demo', 'Welcome to Wazifiq demo data', 'Demo dataset installed. Review the pending course and payment in the admin panel.', route('admin.dashboard'));
            Notifier::push($admin, 'demo', 'Pending review queue', 'A course is waiting for review approval.', route('admin.courses.index', ['status' => Course::STATUS_PENDING]));
        }

        $this->command?->info('Demo data installed. Student/instructor/employer password: "password"');
        $this->command?->info('Certificates issued: '.Certificate::count().' | Courses: '.Course::count().' | Jobs: '.JobPosting::count());
    }
}