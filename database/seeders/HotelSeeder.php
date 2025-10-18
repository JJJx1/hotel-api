<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HotelSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('hotels')->insert([
            [
                'name' => 'Bangkok Riverside Hotel',
                'location' => 'Bangkok',
                'price_per_night' => 3200,
                'rating' => 4.5,
                'available_rooms' => 20,
                'description' => 'โรงแรมวิวแม่น้ำเจ้าพระยา ใกล้สถานีรถไฟฟ้า BTS สะดวกสบาย',
            ],
            [
                'name' => 'Phuket Paradise Resort',
                'location' => 'Phuket',
                'price_per_night' => 2800,
                'rating' => 4.2,
                'available_rooms' => 25,
                'description' => 'รีสอร์ทติดทะเล พร้อมสระว่ายน้ำวิวทะเล',
            ],
            [
                'name' => 'Chiang Mai Heritage Hotel',
                'location' => 'Chiang Mai',
                'price_per_night' => 2100,
                'rating' => 4.4,
                'available_rooms' => 18,
                'description' => 'โรงแรมสไตล์ล้านนาแท้ ใจกลางเมืองเชียงใหม่',
            ],
            [
                'name' => 'Pattaya Beach Resort',
                'location' => 'Pattaya',
                'price_per_night' => 2500,
                'rating' => 4.0,
                'available_rooms' => 30,
                'description' => 'รีสอร์ทใกล้ชายหาดพัทยา เหมาะสำหรับครอบครัวและคู่รัก',
            ],
            [
                'name' => 'Krabi Seaview Hotel',
                'location' => 'Krabi',
                'price_per_night' => 2700,
                'rating' => 4.3,
                'available_rooms' => 22,
                'description' => 'โรงแรมติดทะเล พร้อมห้องพักวิวภูเขาและทะเลอันดามัน',
            ],
            [
                'name' => 'Hua Hin Palm Resort',
                'location' => 'Hua Hin',
                'price_per_night' => 2300,
                'rating' => 4.1,
                'available_rooms' => 26,
                'description' => 'รีสอร์ทเงียบสงบ เหมาะสำหรับพักผ่อนช่วงสุดสัปดาห์',
            ],
            [
                'name' => 'Kanchanaburi River Lodge',
                'location' => 'Kanchanaburi',
                'price_per_night' => 1900,
                'rating' => 4.0,
                'available_rooms' => 16,
                'description' => 'ที่พักริมน้ำแคว บรรยากาศธรรมชาติแท้ ๆ',
            ],
            [
                'name' => 'Ayutthaya Boutique Hotel',
                'location' => 'Ayutthaya',
                'price_per_night' => 1500,
                'rating' => 3.9,
                'available_rooms' => 14,
                'description' => 'โรงแรมใกล้โบราณสถาน และตลาดน้ำอยุธยา',
            ],
            [
                'name' => 'Suratthani Garden Inn',
                'location' => 'Suratthani',
                'price_per_night' => 1600,
                'rating' => 3.8,
                'available_rooms' => 12,
                'description' => 'โรงแรมขนาดกลาง บริการอบอุ่น ราคาประหยัด',
            ],
            [
                'name' => 'Khon Kaen Central Hotel',
                'location' => 'Khon Kaen',
                'price_per_night' => 1800,
                'rating' => 4.0,
                'available_rooms' => 20,
                'description' => 'อยู่ใกล้ศูนย์การค้าและตลาดกลางเมืองขอนแก่น',
            ],
            // ✅ เพิ่มข้อมูลอีก 20 แถวตัวอย่าง (สามารถคัดลอกบล็อกด้านบน แล้วแก้ชื่อ/ราคา/จังหวัด)
            [
                'name' => 'Nakhon Ratchasima Grand',
                'location' => 'Nakhon Ratchasima',
                'price_per_night' => 2000,
                'rating' => 4.1,
                'available_rooms' => 24,
                'description' => 'โรงแรมหรูใจกลางโคราช ใกล้เทอร์มินอล 21',
            ],
            [
                'name' => 'Trang Ocean View',
                'location' => 'Trang',
                'price_per_night' => 2100,
                'rating' => 4.2,
                'available_rooms' => 18,
                'description' => 'โรงแรมใกล้ทะเลตรัง วิวสวย สะอาด ปลอดภัย',
            ],
            [
                'name' => 'Nan Boutique Stay',
                'location' => 'Nan',
                'price_per_night' => 1400,
                'rating' => 4.0,
                'available_rooms' => 10,
                'description' => 'โรงแรมสไตล์มินิมอลใจกลางเมืองน่าน',
            ],
            [
                'name' => 'Sukhothai Old Town Hotel',
                'location' => 'Sukhothai',
                'price_per_night' => 1600,
                'rating' => 4.1,
                'available_rooms' => 12,
                'description' => 'ใกล้อุทยานประวัติศาสตร์สุโขทัย',
            ],
            [
                'name' => 'Nakhon Si Boutique',
                'location' => 'Nakhon Si Thammarat',
                'price_per_night' => 1500,
                'rating' => 3.9,
                'available_rooms' => 17,
                'description' => 'โรงแรมขนาดเล็กอบอุ่น ใจกลางเมืองนครศรีธรรมราช',
            ],
            [
                'name' => 'Buriram Castle Hotel',
                'location' => 'Buriram',
                'price_per_night' => 1700,
                'rating' => 4.2,
                'available_rooms' => 19,
                'description' => 'ที่พักใกล้สนามช้างอารีนา และบุรีรัมย์คาสเซิล',
            ],
            [
                'name' => 'Rayong Blue Sky Resort',
                'location' => 'Rayong',
                'price_per_night' => 2000,
                'rating' => 4.3,
                'available_rooms' => 23,
                'description' => 'รีสอร์ทติดชายหาดระยอง เหมาะกับครอบครัว',
            ],
            [
                'name' => 'Samui Sunset Hotel',
                'location' => 'Koh Samui',
                'price_per_night' => 3400,
                'rating' => 4.5,
                'available_rooms' => 27,
                'description' => 'โรงแรมติดทะเล วิวพระอาทิตย์ตกสุดโรแมนติก',
            ],
            [
                'name' => 'Chiang Rai Hill View',
                'location' => 'Chiang Rai',
                'price_per_night' => 1800,
                'rating' => 4.1,
                'available_rooms' => 21,
                'description' => 'โรงแรมใกล้วัดร่องขุ่น วิวภูเขาสวยงาม',
            ],
            [
                'name' => 'Loei Green Valley',
                'location' => 'Loei',
                'price_per_night' => 1500,
                'rating' => 3.8,
                'available_rooms' => 11,
                'description' => 'ที่พักกลางหุบเขา เหมาะสำหรับพักผ่อนธรรมชาติ',
            ],
        ]);
    }
}
