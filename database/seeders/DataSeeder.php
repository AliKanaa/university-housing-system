<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DataSeeder extends Seeder
{
    /**
     * Seed the application's database with users, bookings, and documents.
     */
    public function run(): void
    {
        $this->command->info('');
        $this->command->info('🚀 بدء إنشاء بيانات المستخدمين والطلبات والوثائق...');
        $this->command->info('');

        // جلب البيانات الأساسية المطلوبة
        $studentTypeId = DB::table('user_types')->where('name', 'student')->first()->id;
        $employeeTypeId = DB::table('user_types')->where('name', 'employee')->first()->id;
        $doctorTypeId = DB::table('user_types')->where('name', 'doctor')->first()->id;

        // ✅ تصحيح: academic_year_id (بدون s)
        $currentAcademicYear = DB::table('academic_years')
            ->where('yearname', '2025-2026')
            ->first();

        // تنظيف البيانات القديمة
        $this->command->info('🧹 تنظيف البيانات القديمة...');

        // تعطيل الـ Foreign Keys مؤقتاً
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        DB::table('documentations')->truncate();
        DB::table('bookingrequsts')->truncate();
        DB::table('students')->truncate();
        DB::table('users')->truncate();

        // إعادة تفعيل الـ Foreign Keys
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // جلب مباني الطلاب والموظفين
        $studentBuildings = DB::table('buildings')
            ->where('user_type_id', $studentTypeId)
            ->get();

        $employeeBuildings = DB::table('buildings')
            ->where('user_type_id', $employeeTypeId)
            ->get();

        // الاختصاصات المتاحة
        $faculties = [
            'informatics engineering',
            'technical engineering',
            'architecture',
            'electrical and electronic',
            'mechanical engineering',
            'agricultural engineering',
            'medicine',
            'pharmacy',
            'dentistry',
            'nursing',
        ];

        // ========================================
        // 1️⃣ إنشاء 200 طالب
        // ========================================
        $this->command->info('👥 إنشاء 200 طالب من اختصاصات مختلفة...');

        $studentCount = 0;
        for ($i = 1; $i <= 200; $i++) {
            $gender = $i % 2 == 0 ? 'female' : 'male';
            $faculty = $faculties[($i - 1) % count($faculties)];
            $level = rand(1, 4);

            // إنشاء مستخدم
            $userId = DB::table('users')->insertGetId([
                'name' => "طالب رقم {$i}",
                'email' => "student{$i}@university.edu",
                'password' => Hash::make('password123'),
                'nationalityID' => '9999999' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'phone' => '07' . str_pad($i, 9, '0', STR_PAD_LEFT),
                'gender' => $gender,
                'maritd_status' => rand(0, 1) ? 'single' : 'married',
                'faculty' => $faculty,
                'usertype_id' => $studentTypeId,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            // إنشاء بيانات الطالب
            DB::table('students')->insertGetId([
                'user_id' => $userId,
                'studentLevel' => $level,
                'unversitynumber' => 'STU' . str_pad($i, 6, '0', STR_PAD_LEFT),
                'academicstatus' => ['failed', 'freshman', 'passed'][rand(0, 2)],
                'created_at' => now(),
                'updated_at' => now()
            ]);

            // ✅ تصحيح: استخدام building_id فقط (بدون room_id)
            // واستخدام academic_year_id (بدون s)
            $randomBuilding = $studentBuildings->random();

            $bookingRequestId = DB::table('bookingrequsts')->insertGetId([
                'user_id' => $userId,
                'building_id' => $randomBuilding->id,
                'academic_year_id' => $currentAcademicYear->id, // ✅ تصحيح: academic_year_id
                'statusbooking' => 'pending',
                'created_at' => now(),
                'updated_at' => now()
            ]);

            // إنشاء وثيقة (صورة الهوية)
            $documentPath = $this->createDummyDocument($userId);

            // ✅ تصحيح: DocumentType (بـ capital D)
            DB::table('documentations')->insert([
                'user_id' => $userId,
                'bookingrequsts_id' => $bookingRequestId,
                'DocumentType' => 'هوية',
                'filePath' => $documentPath,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            $studentCount++;
            if ($i % 20 == 0) {
                $this->command->info("      ✅ تم إنشاء {$i} طالب...");
            }
        }

        // ========================================
        // 2️⃣ إنشاء 50 موظف
        // ========================================
        $this->command->info('');
        $this->command->info('👔 إنشاء 50 موظف...');

        $employeeCount = 0;
        for ($i = 1; $i <= 50; $i++) {
            $gender = $i % 2 == 0 ? 'female' : 'male';
            $faculty = $faculties[($i - 1) % count($faculties)];

            $userId = DB::table('users')->insertGetId([
                'name' => "موظف رقم {$i}",
                'email' => "employee{$i}@university.edu",
                'password' => Hash::make('password123'),
                'nationalityID' => '8888888' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'phone' => '06' . str_pad($i, 9, '0', STR_PAD_LEFT),
                'gender' => $gender,
                'maritd_status' => rand(0, 1) ? 'single' : 'married',
                'faculty' => $faculty,
                'usertype_id' => $employeeTypeId,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            $randomBuilding = $employeeBuildings->random();

            $bookingRequestId = DB::table('bookingrequsts')->insertGetId([
                'user_id' => $userId,
                'building_id' => $randomBuilding->id,
                'academic_year_id' => $currentAcademicYear->id,
                'statusbooking' => 'pending',
                'created_at' => now(),
                'updated_at' => now()
            ]);

            $documentPath = $this->createDummyDocument($userId);

            DB::table('documentations')->insert([
                'user_id' => $userId,
                'bookingrequsts_id' => $bookingRequestId,
                'DocumentType' => 'هوية',
                'filePath' => $documentPath,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            $employeeCount++;
            if ($i % 10 == 0) {
                $this->command->info("      ✅ تم إنشاء {$i} موظف...");
            }
        }

        // ========================================
        // 3️⃣ إنشاء 50 دكتور
        // ========================================
        $this->command->info('');
        $this->command->info('🩺 إنشاء 50 دكتور...');

        $doctorCount = 0;
        for ($i = 1; $i <= 50; $i++) {
            $gender = $i % 2 == 0 ? 'female' : 'male';
            $faculty = $faculties[($i - 1) % count($faculties)];

            $userId = DB::table('users')->insertGetId([
                'name' => "دكتور رقم {$i}",
                'email' => "doctor{$i}@university.edu",
                'password' => Hash::make('password123'),
                'nationalityID' => '7777777' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'phone' => '05' . str_pad($i, 9, '0', STR_PAD_LEFT),
                'gender' => $gender,
                'maritd_status' => rand(0, 1) ? 'single' : 'married',
                'faculty' => $faculty,
                'usertype_id' => $doctorTypeId,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            $randomBuilding = $employeeBuildings->random();

            $bookingRequestId = DB::table('bookingrequsts')->insertGetId([
                'user_id' => $userId,
                'building_id' => $randomBuilding->id,
                'academic_year_id' => $currentAcademicYear->id,
                'statusbooking' => 'pending',
                'created_at' => now(),
                'updated_at' => now()
            ]);

            $documentPath = $this->createDummyDocument($userId);

            DB::table('documentations')->insert([
                'user_id' => $userId,
                'bookingrequsts_id' => $bookingRequestId,
                'DocumentType' => 'هوية',
                'filePath' => $documentPath,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            $doctorCount++;
            if ($i % 10 == 0) {
                $this->command->info("      ✅ تم إنشاء {$i} دكتور...");
            }
        }

        // ========================================
        // عرض الإحصائيات النهائية
        // ========================================
        $this->command->info('');
        $this->command->info('✅ =================================');
        $this->command->info('✅ تم إنشاء البيانات بنجاح!');
        $this->command->info('✅ =================================');
        $this->command->info('');
        $this->command->info('👥 المستخدمون:');
        $this->command->info('   ├─ الطلاب: ' . $studentCount);
        $this->command->info('   ├─ الموظفين: ' . $employeeCount);
        $this->command->info('   └─ الدكاترة: ' . $doctorCount);
        $this->command->info('');
        $this->command->info('📋 طلبات الحجز:');
        $this->command->info('   ├─ إجمالي الطلبات: ' . ($studentCount + $employeeCount + $doctorCount));
        $this->command->info('   └─ 🟡 حالة جميع الطلبات: PENDING (قيد الانتظار)');
        $this->command->info('');
        $this->command->info('📄 الوثائق:');
        $this->command->info('   ├─ إجمالي الوثائق: ' . ($studentCount + $employeeCount + $doctorCount));
        $this->command->info('   └─ نوع الوثيقة: صورة الهوية (Identity)');
        $this->command->info('');
        $this->command->info('🚀 النظام جاهز للاستخدام!');
        $this->command->info('');
    }

    /**
     * إنشاء وثيقة وهمية (صورة placeholder)
     */
    private function createDummyDocument($userId)
    {
        // إنشاء مجلد للمستخدم إذا لم يكن موجوداً
        $userFolder = "documents/{$userId}";
        if (!Storage::disk('public')->exists($userFolder)) {
            Storage::disk('public')->makeDirectory($userFolder);
        }

        // إنشاء صورة placeholder بسيطة
        $filename = "identity_" . time() . rand(1000, 9999) . ".jpg";
        $filePath = $userFolder . "/" . $filename;

        // إنشاء صورة وهمية بسيطة
        $image = imagecreatetruecolor(200, 150);
        $white = imagecolorallocate($image, 255, 255, 255);
        $black = imagecolorallocate($image, 0, 0, 0);
        $blue = imagecolorallocate($image, 0, 102, 204);

        imagefill($image, 0, 0, $white);
        imagerectangle($image, 0, 0, 199, 149, $blue);

        // كتابة نص على الصورة
        imagestring($image, 5, 40, 30, "User ID: {$userId}", $black);
        imagestring($image, 5, 30, 70, "Identity Document", $black);
        imagestring($image, 5, 60, 110, date('Y-m-d'), $black);

        // حفظ الصورة
        $fullPath = storage_path("app/public/{$filePath}");
        imagejpeg($image, $fullPath, 90);
        imagedestroy($image);

        return $filePath;
    }
}
