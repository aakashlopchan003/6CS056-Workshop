<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $students = [
            ['John Thapa',       'john.thapa@example.com',       '9801234501'],
            ['Sita Sharma',      'sita.sharma@example.com',      '9801234502'],
            ['Ram Karki',        'ram.karki@example.com',        '9801234503'],
            ['Anisha Gurung',    'anisha.gurung@example.com',    '9801234504'],
            ['Bikash Rai',       'bikash.rai@example.com',       '9801234505'],
            ['Pooja Adhikari',   'pooja.adhikari@example.com',   '9801234506'],
            ['Suman Tamang',     'suman.tamang@example.com',     '9801234507'],
            ['Kritika Shrestha', 'kritika.shrestha@example.com', '9801234508'],
            ['Nabin Lama',       'nabin.lama@example.com',       '9801234509'],
            ['Rojina Basnet',    'rojina.basnet@example.com',    '9801234510'],
        ];

        foreach ($students as [$name, $email, $phone]) {
            Student::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'phone' => $phone,
                    'address' => 'Kathmandu',
                    'date_of_birth' => '2003-05-15',
                ]
            );
        }
    }
}
