<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Company;
use App\Models\Hotel;
use App\Models\HotelImage;
use App\Models\Room;
use App\Models\RatePeriod;
use App\Models\User;
use App\Services\PricingService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class HotelDemoSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@manara.test'],
            ['name' => 'مدير المجموعة', 'password' => Hash::make('manara2026')],
        );

        $company = Company::query()->updateOrCreate(['id' => 1], [
            'name_ar' => 'مجموعة المنارة الذهبية',
            'name_en' => 'Al Manara Golden Group',
            'tagline_ar' => 'فندقان في مكة والمدينة، بضيافة واحدة',
            'tagline_en' => 'Two hotels in Makkah and Madinah, one standard of hospitality',
            'description_ar' => 'مجموعة فندقية صغيرة تدير فندقين قريبين من الحرمين: المنارة الذهبية في مكة المكرمة على 350 مترًا من المسجد الحرام، والمنارة الذهبية المدينة على 200 متر من المسجد النبوي. نفس الفريق، ونفس مستوى الخدمة، ولوحة تحكم واحدة تدير الاثنين.',
            'description_en' => 'A small hotel group running two properties near the holy mosques: Al Manara Golden in Makkah, 350 metres from the Grand Mosque, and Al Manara Golden Madinah, 200 metres from the Prophet\'s Mosque. One team, one standard, one dashboard for both.',
            'hero_image' => 'demo/hero.webp',
            'phone' => '+966 12 555 0140',
            'email' => 'hello@manara-demo.example',
        ]);

        $makkah = Hotel::query()->updateOrCreate(['slug' => 'al-manara-makkah'], [
            'company_id' => $company->id,
            'sort_order' => 1,
            'name_ar' => 'فندق المنارة الذهبية',
            'name_en' => 'Al Manara Golden Hotel',
            'tagline_ar' => 'ضيافة هادئة على بُعد خطوات من الحرم',
            'tagline_en' => 'Quiet hospitality, steps from the Haram',
            'intro_ar' => 'في قلب مكة المكرمة، وعلى مسافة قصيرة من المسجد الحرام، يجمع فندق المنارة الذهبية بين هدوء الإقامة وقُرب المكان. غرف واسعة بتشطيبات دافئة، وفريق استقبال يعمل على مدار الساعة، وتفاصيل صغيرة تصنع فرقًا كبيرًا في رحلتك.',
            'intro_en' => 'In the heart of Makkah, a short walk from the Grand Mosque, Al Manara Golden Hotel pairs calm rooms with a location that keeps the Haram close.',
            'description_ar' => "يقع الفندق في شارع إبراهيم الخليل بحي أجياد، على بعد 350 مترًا من ساحات الحرم.\n\nيضم الفندق 51 غرفة موزعة على عشرة أدوار، من غرف بسرير واحد للفرد إلى غرف بستة أسرّة للمجموعات والعائلات الكبيرة. جميع الغرف معزولة صوتيًا ومجهزة بتكييف مركزي وواي فاي مجاني.",
            'description_en' => "The hotel sits on Ibrahim Al Khalil Street in Ajyad, 350 metres from the courtyards of the Grand Mosque.\n\nFifty-one rooms spread over ten floors, from a single room for one guest to six-bed rooms for groups and large families.",
            'city_ar' => 'مكة المكرمة',
            'city_en' => 'Makkah',
            'address_ar' => 'شارع إبراهيم الخليل، حي أجياد، مكة المكرمة 24231',
            'address_en' => 'Ibrahim Al Khalil Street, Ajyad, Makkah 24231',
            'distance_ar' => '350 مترًا من الحرم',
            'distance_en' => '350 m from the Haram',
            'stars' => 5,
            'whatsapp' => '201225933893',
            'phone' => '+966 12 555 0140',
            'email' => 'reservations@manara-demo.example',
            'map_lat' => 21.4185000,
            'map_lng' => 39.8262000,
            'check_in_time' => '15:00',
            'check_out_time' => '12:00',
            'amenities' => ['wifi', 'breakfast', 'shuttle', 'parking', 'front_desk', 'laundry', 'restaurant', 'room_service', 'prayer', 'elevator', 'family', 'concierge'],
            'policies_ar' => "تسجيل الوصول من 3:00 عصرًا، والمغادرة حتى 12:00 ظهرًا.\nإلغاء مجاني حتى 48 ساعة قبل الوصول.\nالدفع عند الوصول نقدًا أو بالبطاقة، ولا يُخصم أي مبلغ عند الحجز.",
            'policies_en' => "Check-in from 3:00 pm, check-out by 12:00 noon.\nFree cancellation up to 48 hours before arrival.\nPay on arrival by cash or card.",
            'hero_image' => 'demo/lobby-wide.webp',
            'is_demo' => true,
            'currency' => 'EGP',
        ]);

        $madinah = Hotel::query()->updateOrCreate(['slug' => 'al-manara-madinah'], [
            'company_id' => $company->id,
            'sort_order' => 2,
            'name_ar' => 'فندق المنارة الذهبية المدينة',
            'name_en' => 'Al Manara Golden Madinah',
            'tagline_ar' => 'هدوء على خطوات من المسجد النبوي',
            'tagline_en' => 'Calm, two minutes from the Prophet\'s Mosque',
            'intro_ar' => 'على بعد 200 متر من ساحات المسجد النبوي، يقدّم فندق المنارة الذهبية المدينة غرفًا هادئة بإطلالة على المدينة، وفطورًا شرقيًا كل صباح، وخدمة استقبال على مدار الساعة.',
            'intro_en' => 'Two hundred metres from the courtyards of the Prophet\'s Mosque, Al Manara Golden Madinah offers quiet rooms, a daily breakfast and a desk that never sleeps.',
            'description_ar' => "الفندق في شارع الحارثية، قريب من باب السلام، ويتكوّن من 26 غرفة بينها غرف مزدوجة وعائلية.\n\nكل الغرف مجهزة بتكييف وواي فاي، ويوجد مصلى ومطعم يقدّم الفطور والعشاء.",
            'description_en' => "On Al Harithiyah street, close to Bab Al Salam, with 26 rooms including doubles and family rooms.\n\nEvery room has air conditioning and Wi-Fi, and the hotel has a prayer room and a restaurant serving breakfast and dinner.",
            'city_ar' => 'المدينة المنورة',
            'city_en' => 'Madinah',
            'address_ar' => 'شارع الحارثية، المدينة المنورة 42311',
            'address_en' => 'Al Harithiyah Street, Madinah 42311',
            'distance_ar' => '200 متر من المسجد النبوي',
            'distance_en' => '200 m from the Prophet\'s Mosque',
            'stars' => 4,
            'whatsapp' => '201225933893',
            'phone' => '+966 14 555 0180',
            'email' => 'madinah@manara-demo.example',
            'map_lat' => 24.4672000,
            'map_lng' => 39.6111000,
            'check_in_time' => '14:00',
            'check_out_time' => '12:00',
            'amenities' => ['wifi', 'breakfast', 'front_desk', 'laundry', 'restaurant', 'prayer', 'elevator', 'family'],
            'policies_ar' => "تسجيل الوصول من 2:00 عصرًا، والمغادرة حتى 12:00 ظهرًا.\nإلغاء مجاني حتى 72 ساعة قبل الوصول.",
            'policies_en' => "Check-in from 2:00 pm, check-out by 12:00 noon.\nFree cancellation up to 72 hours before arrival.",
            'hero_image' => 'demo/prayer.webp',
            'is_demo' => true,
            'currency' => 'EGP',
        ]);

        $this->rooms($makkah, [
            ['سنجل - سرير واحد', 'Single - 1 bed', 1, 1, 0, 8, 2600, 'demo/room-deluxe.webp', 'غرفة بسرير مفرد ومكتب صغير، مناسبة للمسافر اللي بيسافر لوحده.', 'A single bed with a small desk, made for one guest.'],
            ['دبل - سريران', 'Double - 2 beds', 2, 2, 1, 14, 3900, 'demo/room-twin.webp', 'سريران في غرفة واحدة، الخيار الأنسب للزوجين أو صديقين.', 'Two beds in one room, the easy choice for a couple or two friends.'],
            ['تريبل - 3 أسرّة', 'Triple - 3 beds', 3, 3, 1, 10, 5200, 'demo/room-family.webp', 'ثلاثة أسرّة في غرفة واسعة، مناسبة للأصدقاء أو أسرة صغيرة.', 'Three beds in a wide room, good for friends or a small family.'],
            ['رباعية - 4 أسرّة', 'Quad - 4 beds', 4, 4, 2, 8, 6500, 'demo/room-superior.webp', 'أربعة أسرّة ومساحة جلوس، مناسبة للعائلة.', 'Four beds with a sitting area, made for a family.'],
            ['خماسية - 5 أسرّة', 'Quint - 5 beds', 5, 5, 2, 6, 7800, 'demo/room-suite.webp', 'خمسة أسرّة في غرفة كبيرة مع حمام واسع.', 'Five beds in a large room with a wide bathroom.'],
            ['سداسية - 6 أسرّة', 'Sextuple - 6 beds', 6, 6, 2, 5, 9100, 'demo/room-family.webp', 'ستة أسرّة في غرفة واحدة، للمجموعات والعائلات الكبيرة.', 'Six beds in one room, for groups and big families.'],
        ]);

        $this->rooms($madinah, [
            ['سنجل - سرير واحد', 'Single - 1 bed', 1, 1, 0, 10, 3200, 'demo/room-superior.webp', 'غرفة بسرير مفرد، هادئة وقريبة من المسجد النبوي.', 'A single room, quiet and close to the Prophet\'s Mosque.'],
            ['دبل - سريران', 'Double - 2 beds', 2, 2, 1, 7, 4400, 'demo/room-twin.webp', 'سريران وحمام خاص، مناسبة للزوجين أو صديقين.', 'Two beds and a private bathroom, for a couple or two friends.'],
            ['تريبل - 3 أسرّة', 'Triple - 3 beds', 3, 3, 1, 5, 5600, 'demo/room-family.webp', 'ثلاثة أسرّة وإطلالة جانبية على المدينة.', 'Three beds with a side view over the city.'],
            ['رباعية - 4 أسرّة', 'Quad - 4 beds', 4, 4, 2, 4, 6800, 'demo/room-family.webp', 'أربعة أسرّة، مناسبة للعائلة الصغيرة.', 'Four beds, made for a small family.'],
        ]);

        $this->seasons($makkah);
        $this->seasons($madinah);

        $this->gallery($makkah, [
            ['demo/lobby.webp', 'البهو الرئيسي', 'The lobby'],
            ['demo/entrance.webp', 'مدخل الفندق', 'Hotel entrance'],
            ['demo/restaurant.webp', 'المطعم', 'The restaurant'],
            ['demo/prayer.webp', 'المصلى', 'Prayer room'],
            ['demo/bath.webp', 'الحمام الرخامي', 'Marble bathroom'],
            ['demo/room-suite.webp', 'الجناح التنفيذي', 'Executive suite'],
        ]);

        $this->gallery($madinah, [
            ['demo/lobby-wide.webp', 'البهو', 'The lobby'],
            ['demo/room-superior.webp', 'غرفة بإطلالة', 'A room with a view'],
            ['demo/restaurant.webp', 'المطعم', 'The restaurant'],
            ['demo/prayer.webp', 'المصلى', 'Prayer room'],
        ]);

        $this->bookings($makkah, [
            [1, -2, 1, 'فهد الدوسري', '+966500000101', 2, 0, 'confirmed', 'ar'],
            [2, -1, 2, 'عبدالله الشمري', '+966500000102', 3, 1, 'confirmed', 'ar'],
            [3, 4, 7, 'Mohammed Al Otaibi', '+966500000103', 4, 2, 'confirmed', 'en'],
            [4, 9, 11, 'سارة الحربي', '+966500000104', 5, 1, 'pending', 'ar'],
            [0, 2, 4, 'خالد القحطاني', '+966500000105', 1, 0, 'cancelled', 'ar'],
            [5, 12, 14, 'Noura Al Harbi', '+966500000106', 6, 0, 'confirmed', 'en'],
        ]);

        $this->bookings($madinah, [
            [1, 1, 3, 'ماجد العنزي', '+966500000201', 2, 0, 'confirmed', 'ar'],
            [2, 5, 8, 'Ahmed Farouk', '+966500000202', 3, 1, 'pending', 'en'],
        ]);
    }

    private function rooms(Hotel $hotel, array $definitions): void
    {
        Room::query()->where('hotel_id', $hotel->id)->delete();

        foreach ($definitions as $index => [$nameAr, $nameEn, $beds, $adults, $children, $units, $price, $image, $descAr, $descEn]) {
            Room::query()->create([
                'hotel_id' => $hotel->id,
                'name_ar' => $nameAr,
                'name_en' => $nameEn,
                'description_ar' => $descAr,
                'description_en' => $descEn,
                'bed_ar' => match (true) { $beds === 1 => 'سرير مفرد', $beds === 2 => 'سريران', default => $beds.' أسرّة' },
                'bed_en' => match (true) { $beds === 1 => 'Single bed', $beds === 2 => 'Two beds', default => $beds.' beds' },
                'beds' => $beds,
                'view_ar' => 'إطلالة على المدينة',
                'view_en' => 'City view',
                'size_m2' => 28 + ($beds * 4),
                'adults' => $adults,
                'children' => $children,
                'total_units' => $units,
                'base_price' => $price,
                'amenities' => ['wifi', 'breakfast', 'room_service', 'prayer', 'elevator'],
                'image' => $image,
                'gallery' => ['demo/bath.webp', 'demo/lobby.webp'],
                'sort_order' => $index + 1,
                'is_active' => true,
            ]);
        }
    }

    private function seasons(Hotel $hotel): void
    {
        $seasons = [
            ['موسم الذروة', 'Peak season', '2026-12-25', '2027-01-05', 1.45, 2, 10],
            ['موسم منخفض', 'Low season', '2027-02-01', '2027-03-15', 0.85, 1, 5],
            ['عطلة الربيع', 'Spring break', '2027-03-20', '2027-04-05', 1.25, 2, 8],
        ];

        foreach (Room::query()->where('hotel_id', $hotel->id)->get() as $room) {
            RatePeriod::query()->where('room_id', $room->id)->delete();

            foreach ($seasons as [$ar, $en, $from, $to, $factor, $minNights, $priority]) {
                RatePeriod::query()->create([
                    'room_id' => $room->id,
                    'label_ar' => $ar,
                    'label_en' => $en,
                    'starts_on' => $from,
                    'ends_on' => $to,
                    'price' => round($room->base_price * $factor / 5) * 5,
                    'min_nights' => $minNights,
                    'priority' => $priority,
                ]);
            }
        }
    }

    private function gallery(Hotel $hotel, array $images): void
    {
        HotelImage::query()->where('hotel_id', $hotel->id)->delete();

        foreach ($images as $index => [$path, $ar, $en]) {
            HotelImage::query()->create([
                'hotel_id' => $hotel->id,
                'path' => $path,
                'caption_ar' => $ar,
                'caption_en' => $en,
                'sort_order' => $index,
            ]);
        }
    }

    private function bookings(Hotel $hotel, array $rows): void
    {
        Booking::query()->whereIn('room_id', Room::query()->where('hotel_id', $hotel->id)->pluck('id'))->delete();

        $pricing = app(PricingService::class);
        $rooms = Room::query()->where('hotel_id', $hotel->id)->orderBy('sort_order')->get()->values();

        foreach ($rows as [$roomIndex, $in, $out, $name, $phone, $adults, $children, $status, $locale]) {
            $room = $rooms[$roomIndex] ?? $rooms->first();
            if (! $room) continue;

            $checkIn = today()->addDays($in);
            $checkOut = today()->addDays($out);
            $quote = $pricing->quote($room, $checkIn, $checkOut);

            Booking::query()->create([
                'reference' => 'MN'.strtoupper(Str::random(6)),
                'room_id' => $room->id,
                'guest_name' => $name,
                'guest_phone' => $phone,
                'check_in' => $checkIn->toDateString(),
                'check_out' => $checkOut->toDateString(),
                'nights' => $quote['count'],
                'total' => round($quote['total'], 2),
                'currency' => 'EGP',
                'status' => $status,
                'locale' => $locale,
                'source' => 'website',
                'created_at' => now()->subDays(rand(1, 12)),
            ]);
        }
    }
}
