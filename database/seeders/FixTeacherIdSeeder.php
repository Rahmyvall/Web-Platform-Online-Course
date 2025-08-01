<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;
use App\Models\Teacher;

class FixTeacherIdSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil teacher pertama sebagai default
        $defaultTeacher = Teacher::first();

        if (!$defaultTeacher) {
            $defaultTeacher = Teacher::create([
                'user_id' => 1, // pastikan ada user_id 1
                'name' => 'Default Teacher',
            ]);
        }

        Course::whereNull('teacher_id')->update([
            'teacher_id' => $defaultTeacher->id
        ]);

        $this->command->info("✅ Semua course sudah diberi teacher_id: {$defaultTeacher->name}");
    }
}