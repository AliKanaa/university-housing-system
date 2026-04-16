<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class UsersSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('👥 بدء إنشاء 2000 مستخدم...');

        $faker = Faker::create('ar_SA');

        // جلب IDs الأنواع
        $studentTypeId = DB::table('user_types')->where('name', 'student')->first()->id;
        $employeeTypeId = DB::table('user_types')->where('name', 'employee')->first()->id;
        $doctorTypeId = DB::table('user_types')->where('name', 'doctor')->first()->id;

        $faculties = [
            'informatics engineering', 'technical engineering', 'architecture',
            'electrical and electronic', 'mechanical engineering', 'agricultural engineering',
            'medicine', 'pharmacy', 'dentistry', 'nursing', 'chemistry', 'mathematics',
            'physics', 'economics', 'arts', 'tourism', 'sharia', 'fine_arts',
            'psychology', 'arabic_literature', 'english_literature'
        ];

        $users = [];
        $usersCount = 0;

        // 1. إنشاء 1500 طالب (750 ذكور + 750 إناث)
        $this->command->info('   📚 إنشاء 1500 طالب...');

        // طلاب ذكور
        for ($i = 1; $i <= 750; $i++) {
            $users[] = [
                'usertype_id' => $studentTypeId,
                'name' => $faker->firstNameMale . ' ' . $faker->lastName,
                'email' => 'student_m_' . $i . '@university.edu',
                'password' => Hash::make('password123'),
                'nationalityID' => $faker->unique()->numerify('##########'),
                'gender' => 'male',
                'phone' => $faker->numerify('05########'),
                'maritd_status' => 'single',
                'faculty' => $faker->randomElement($faculties),
                'created_at' => now(),
                'updated_at' => now()
            ];

            $usersCount++;
            if ($usersCount % 100 == 0) {
                $this->command->info("      ✓ تم إنشاء {$usersCount} مستخدم...");
            }
        }

        // طالبات
        for ($i = 1; $i <= 750; $i++) {
            $users[] = [
                'usertype_id' => $studentTypeId,
                'name' => $faker->firstNameFemale . ' ' . $faker->lastName,
                'email' => 'student_f_' . $i . '@university.edu',
                'password' => Hash::make('password123'),
                'nationalityID' => $faker->unique()->numerify('##########'),
                'gender' => 'female',
                'phone' => $faker->numerify('05########'),
                'maritd_status' => 'single',
                'faculty' => $faker->randomElement($faculties),
                'created_at' => now(),
                'updated_at' => now()
            ];

            $usersCount++;
            if ($usersCount % 100 == 0) {
                $this->command->info("      ✓ تم إنشاء {$usersCount} مستخدم...");
            }
        }

        // 2. إنشاء 300 موظف (150 ذكور + 150 إناث)
        $this->command->info('   👔 إنشاء 300 موظف...');

        for ($i = 1; $i <= 150; $i++) {
            $users[] = [
                'usertype_id' => $employeeTypeId,
                'name' => $faker->firstNameMale . ' ' . $faker->lastName,
                'email' => 'employee_m_' . $i . '@university.edu',
                'password' => Hash::make('password123'),
                'nationalityID' => $faker->unique()->numerify('##########'),
                'gender' => 'male',
                'phone' => $faker->numerify('05########'),
                'maritd_status' => $faker->randomElement(['single', 'married']),
                'created_at' => now(),
                'updated_at' => now()
            ];
            $usersCount++;
        }

        for ($i = 1; $i <= 150; $i++) {
            $users[] = [
                'usertype_id' => $employeeTypeId,
                'name' => $faker->firstNameFemale . ' ' . $faker->lastName,
                'email' => 'employee_f_' . $i . '@university.edu',
                'password' => Hash::make('password123'),
                'nationalityID' => $faker->unique()->numerify('##########'),
                'gender' => 'female',
                'phone' => $faker->numerify('05########'),
                'maritd_status' => $faker->randomElement(['single', 'married']),
                'created_at' => now(),
                'updated_at' => now()
            ];
            $usersCount++;
        }

        $this->command->info("      ✓ تم إنشاء {$usersCount} مستخدم...");

        // 3. إنشاء 200 دكتور (100 ذكور + 100 إناث)
        $this->command->info('   🎓 إنشاء 200 دكتور...');

        for ($i = 1; $i <= 100; $i++) {
            $users[] = [
                'usertype_id' => $doctorTypeId,
                'name' => 'د. ' . $faker->firstNameMale . ' ' . $faker->lastName,
                'email' => 'doctor_m_' . $i . '@university.edu',
                'password' => Hash::make('password123'),
                'nationalityID' => $faker->unique()->numerify('##########'),
                'gender' => 'male',
                'phone' => $faker->numerify('05########'),
                'maritd_status' => $faker->randomElement(['single', 'married']),
                'created_at' => now(),
                'updated_at' => now()
            ];
            $usersCount++;
        }

        for ($i = 1; $i <= 100; $i++) {
            $users[] = [
                'usertype_id' => $doctorTypeId,
                'name' => 'د. ' . $faker->firstNameFemale . ' ' . $faker->lastName,
                'email' => 'doctor_f_' . $i . '@university.edu',
                'password' => Hash::make('password123'),
                'nationalityID' => $faker->unique()->numerify('##########'),
                'gender' => 'female',
                'phone' => $faker->numerify('05########'),
                'maritd_status' => $faker->randomElement(['single', 'married']),
                'created_at' => now(),
                'updated_at' => now()
            ];
            $usersCount++;
        }

        $this->command->info("      ✓ تم إنشاء {$usersCount} مستخدم...");

        // إدراج البيانات
        $this->command->info('   💾 حفظ البيانات في قاعدة البيانات...');

        $chunks = array_chunk($users, 500);
        foreach ($chunks as $index => $chunk) {
            DB::table('users')->insert($chunk);
            $this->command->info("      ✓ تم حفظ دفعة " . ($index + 1) . " من " . count($chunks));
        }

        // الإحصائيات النهائية
        $this->command->info('');
        $this->command->info('✅ =================================');
        $this->command->info('✅ تم إنشاء المستخدمين بنجاح!');
        $this->command->info('✅ =================================');
        $this->command->info('');
        $this->command->info('📊 إحصائيات المستخدمين:');
        $this->command->info('   ├─ الطلاب: 1500 (750 ذكور + 750 إناث)');
        $this->command->info('   ├─ الموظفين: 300 (150 ذكور + 150 إناث)');
        $this->command->info('   └─ الدكاترة: 200 (100 ذكور + 100 إناث)');
        $this->command->info('   ────────────────────────────────');
        $this->command->info('   📈 الإجمالي: 2000 مستخدم');
        $this->command->info('');
        $this->command->info('🔐 كلمة المرور لجميع المستخدمين: password123');
    }
}
