<?php

namespace Database\Seeders;

use App\Models\DrivingLicense;
use App\Models\Person;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;

// بيانات وهمية بالكامل — أسماء وأرقام غير حقيقية
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['119900000001', 'أحمد علي سالم',     'LY-100001', [['5-100001', 'تويوتا', 'كامري', 'أبيض', 2019], ['5-100002', 'هيونداي', 'النترا', 'رمادي', 2015]]],
            ['119900000002', 'محمد خالد عمر',     'LY-100002', [['5-100003', 'كيا', 'سيراتو', 'أسود', 2021]]],
            ['119900000003', 'سالم عبدالله مفتاح', 'LY-100003', []], // سائق بدون سيارة باسمه
            ['119900000004', 'فاطمة يوسف إبراهيم', 'LY-100004', [['5-100004', 'نيسان', 'صني', 'أحمر', 2018]]],
            ['119900000005', 'عمر مصطفى حسن',     'LY-100005', [['5-100005', 'تويوتا', 'هايلكس', 'أبيض', 2020], ['5-100006', 'مرسيدس', 'C200', 'فضي', 2012], ['5-100007', 'شيفروليه', 'كروز', 'أزرق', 2016]]],
        ];

        foreach ($data as $i => [$nid, $name, $license, $vehicles]) {
            Person::updateOrCreate(['national_id' => $nid], [
                'full_name'  => $name,
                'phone'      => '09100000' . str_pad($i + 1, 2, '0', STR_PAD_LEFT),
                'birth_date' => (1980 + $i * 3) . '-05-15',
            ]);

            DrivingLicense::updateOrCreate(['license_number' => $license], [
                'national_id'  => $nid,
                'license_type' => $i === 4 ? 'مهنية' : 'خاصة',
                'issue_date'   => '2020-01-10',
                // رخصة واحدة قريبة الانتهاء لتجربة تنبيه قرب الانتهاء
                'expiry_date'  => $i === 1 ? now()->addDays(20)->toDateString() : '2030-01-10',
            ]);

            foreach ($vehicles as $j => [$plate, $make, $model, $color, $year]) {
                Vehicle::updateOrCreate(['plate_number' => $plate], [
                    'owner_national_id'   => $nid,
                    'chassis_number'      => 'CH' . str_replace('-', '', $plate) . $j,
                    'make'                => $make,
                    'model'               => $model,
                    'color'               => $color,
                    'manufacture_year'    => $year,
                    'registration_expiry' => '2027-06-30',
                ]);
            }
        }
    }
}
