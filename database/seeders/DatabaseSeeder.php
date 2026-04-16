<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Database\Seeders\UsersSeeder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->command->info('🚀 بدء إنشاء البيانات...');

        // 1. إنشاء أنواع المستخدمين
        $this->command->info('📋 إنشاء أنواع المستخدمين...');
        DB::table('user_types')->insert([
            ['name' => 'student', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'employee', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'doctor', 'created_at' => now(), 'updated_at' => now()],
        ]);

        $studentTypeId = DB::table('user_types')->where('name', 'student')->first()->id;
        $employeeTypeId = DB::table('user_types')->where('name', 'employee')->first()->id;
        $doctorTypeId = DB::table('user_types')->where('name', 'doctor')->first()->id;

        // 2. إنشاء السنوات الأكاديمية
        $this->command->info('📅 إنشاء السنوات الأكاديمية...');
        DB::table('academic_years')->insert([
            [
                'yearname' => '2024-2025',
                'startdate' => '2024-09-01',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'yearname' => '2025-2026',
                'startdate' => '2025-09-01',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'yearname' => '2026-2027',
                'startdate' => '2026-09-01',
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);

        // 3. إنشاء المباني (20 مبنى)
        $this->command->info('🏢 إنشاء المباني (20 مبنى)...');

        $buildings = [];

        // 9 مباني للطلاب الذكور
        $this->command->info('   → 9 مباني للطلاب الذكور...');
        for ($i = 1; $i <= 9; $i++) {
            $buildings[] = [
                'user_type_id' => $studentTypeId,
                'gender' => 'male',
                'number' => 'SM' . $i, // Student Male
                'countfloors' => 5,
                'description' => "مبنى الطلاب الذكور رقم {$i}",
                'image' => null,
                'created_at' => now(),
                'updated_at' => now()
            ];
        }

        // 10 مباني للطالبات
        $this->command->info('   → 10 مباني للطالبات...');
        for ($i = 1; $i <= 10; $i++) {
            $buildings[] = [
                'user_type_id' => $studentTypeId,
                'gender' => 'female',
                'number' => 'SF' . $i, // Student Female
                'countfloors' => 5,
                'description' => "مبنى الطالبات رقم {$i}",
                'image' => null,
                'created_at' => now(),
                'updated_at' => now()
            ];
        }

        // 1 مبنى مشترك للموظفين والدكاترة (ذكور وإناث)
        // سنقسمه إلى أقسام: أدوار للذكور وأدوار للإناث
        $this->command->info('   → 1 مبنى للموظفين والدكاترة (مشترك)...');
        $buildings[] = [
            'user_type_id' => $employeeTypeId, // يمكن أن يستخدمه الموظفين والدكاترة
            'gender' => 'male',
            'number' => 'STAFF-M',
            'countfloors' => 3,
            'description' => 'مبنى الموظفين والدكاترة - الذكور',
            'image' => null,
            'created_at' => now(),
            'updated_at' => now()
        ];

        $buildings[] = [
            'user_type_id' => $employeeTypeId,
            'gender' => 'female',
            'number' => 'STAFF-F',
            'countfloors' => 3,
            'description' => 'مبنى الموظفات والدكاترة - الإناث',
            'image' => null,
            'created_at' => now(),
            'updated_at' => now()
        ];

        // إدراج المباني وإنشاء الغرف
        $totalRooms = 0;
        $totalBeds = 0;

        foreach ($buildings as $buildingData) {
            $buildingId = DB::table('buildings')->insertGetId($buildingData);

            // تحديد عدد الأسرّة حسب نوع المبنى
            if ($buildingData['user_type_id'] == $studentTypeId) {
                // مباني الطلاب: 4 أسرّة لكل غرفة
                $bedsPerRoom = 4;
                $roomsCount = 252;
            } else {
                // مباني الموظفين والدكاترة: 2 سرير لكل غرفة (للعزاب)
                // الغرف الفردية للمتزوجين ستُخصص عند الحجز
                $bedsPerRoom = 2;
                $roomsCount = 252;
            }

            $this->command->info("      إنشاء {$roomsCount} غرفة في مبنى {$buildingData['number']}...");

            // إنشاء 252 غرفة لكل مبنى
            for ($roomNum = 1; $roomNum <= $roomsCount; $roomNum++) {
                // حساب رقم الغرفة: الطابق + رقم الغرفة
                // مثال: الغرفة 101, 102, ..., 201, 202, ...
                $floor = ceil($roomNum / 50); // تقريباً 50 غرفة لكل طابق
                $roomInFloor = $roomNum % 50 == 0 ? 50 : $roomNum % 50;
                $roomNumber = ($floor * 100) + $roomInFloor;

                $roomId = DB::table('rooms')->insertGetId([
                    'building_id' => $buildingId,
                    'room_Number' => (string)$roomNumber,
                    'count_beds' => $bedsPerRoom,
                    'availablebeds' => $bedsPerRoom,
                    'max_capacity' => $bedsPerRoom,
                    'current_occupancy' => 0,
                    'status' => 'available',
                    'created_at' => now(),
                    'updated_at' => now()
                ]);

                // إنشاء الأسرّة
                for ($bedNum = 1; $bedNum <= $bedsPerRoom; $bedNum++) {
                    DB::table('beds')->insert([
                        'room_id' => $roomId,
                        'user_id' => null,
                        'bed_number' => 'B' . $bedNum,
                        'status' => 'available',
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                    $totalBeds++;
                }

                $totalRooms++;
            }
        }

        // عرض الإحصائيات النهائية
        $this->command->info('');
        $this->command->info('✅ =================================');
        $this->command->info('✅ تم إنشاء البيانات بنجاح!');
        $this->command->info('✅ =================================');
        $this->command->info('');
        $this->command->info('📊 إحصائيات النظام:');
        $this->command->info('   ├─ أنواع المستخدمين: 3');
        $this->command->info('   ├─ السنوات الأكاديمية: 3');
        $this->command->info('   ├─ المباني: ' . count($buildings));
        $this->command->info('   │  ├─ مباني الطلاب الذكور: 9');
        $this->command->info('   │  ├─ مباني الطالبات: 10');
        $this->command->info('   │  └─ مباني الموظفين/الدكاترة: 2 (ذكور + إناث)');
        $this->command->info('   ├─ إجمالي الغرف: ' . $totalRooms);
        $this->command->info('   └─ إجمالي الأسرّة: ' . $totalBeds);
        $this->command->info('');
        $this->command->info('🎯 السعة الاستيعابية:');
        $this->command->info('   ├─ الطلاب: ' . (19 * 252 * 4) . ' طالب/ة');
        $this->command->info('   └─ الموظفين/الدكاترة: ' . (2 * 252 * 2) . ' شخص');
        $this->command->info('');
        $this->command->info('🚀 النظام جاهز للاستخدام!');




   $this->call(DataSeeder::class);

    }


}
