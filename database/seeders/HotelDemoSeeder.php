<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Hotel;
use App\Models\HotelImage;
use App\Models\Room;
use App\Models\RatePeriod;
use App\Models\User;
use App\Services\PricingService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class HotelDemoSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@manara.test'],
            ['name' => 'مدير الفندق', 'password' => Hash::make('manara2026')],
        );

        $hotel = Hotel::query()->updateOrCreate(['id' => 1], [
            'name_ar' => 'فندق المنارة الذهبية',
            'name_en' => 'Al Manara Golden Hotel',
            'tagline_ar' => 'ضيافة هادئة على بُعد خطوات من الحرم',
            'tagline_en' => 'Quiet hospitality, steps from the Haram',
            'intro_ar' => 'في قلب مكة المكرمة، وعلى مسافة قصيرة من المسجد الحرام، يجمع فندق المنارة الذهبية بين هدوء الإقامة وقُرب المكان. غرف واسعة بتشطيبات دافئة، وفريق استقبال يعمل على مدار الساعة، وتفاصيل صغيرة تصنع فرقًا كبيرًا في رحلتك.',
            'intro_en' => 'In the heart of Makkah, a short walk from the Grand Mosque, Al Manara Golden Hotel pairs calm rooms with a location that keeps the Haram close. Warm finishes, a desk that never sleeps, and the small details that make a long journey feel easy.',
            'description_ar' => "يقع الفندق في شارع إبراهيم الخليل بحي أجياد، على بعد ٣٥٠ مترًا من ساحات الحرم، ما يجعله مناسبًا للعائلات وكبار السن الذين يفضّلون الوصول سيرًا على الأقدام.\n\nيضم الفندق ٤٢ غرفة وجناحًا موزعة على عشرة أدوار، جميعها معزولة صوتيًا ومجهزة بتكييف مركزي وواي فاي مجاني. يقدّم المطعم بوفيه إفطار شرقيًا وغربيًا كل صباح، وتعمل خدمة الغرف على مدار اليوم. كما يوفر الفندق حافلات مكيفة إلى الحرم على مدار الساعة، ومصلى هادئًا للرجال والنساء، وموقف سيارات خاصًا لنزلائه.",
            'description_en' => "The hotel sits on Ibrahim Al Khalil Street in Ajyad, 350 metres from the courtyards of the Grand Mosque, which makes it a comfortable base for families and older guests who prefer to walk.\n\nForty-two rooms and suites spread over ten floors, all soundproofed, with central air conditioning and free Wi-Fi. The restaurant serves an eastern and western breakfast buffet every morning, room service runs around the clock, and air-conditioned shuttles run to the Haram all day. There is a quiet prayer room, and private parking for guests.",
            'city_ar' => 'مكة المكرمة',
            'city_en' => 'Makkah',
            'address_ar' => 'شارع إبراهيم الخليل، حي أجياد، مكة المكرمة ٢٤٢٣١',
            'address_en' => 'Ibrahim Al Khalil Street, Ajyad, Makkah 24231',
            'distance_ar' => '٣٥٠ مترًا من الحرم',
            'distance_en' => '350 m from the Haram',
            'stars' => 5,
            'whatsapp' => '201225933893',
            'phone' => '+966 12 555 0140',
            'email' => 'reservations@manara-demo.example',
            'map_lat' => 21.4185000,
            'map_lng' => 39.8262000,
            'check_in_time' => '15:00',
            'check_out_time' => '12:00',
            'currency' => 'SAR',
            'amenities' => ['wifi', 'breakfast', 'shuttle', 'parking', 'front_desk', 'laundry', 'restaurant', 'room_service', 'prayer', 'elevator', 'family', 'concierge'],
            'policies_ar' => "تسجيل الوصول من ٣:٠٠ عصرًا، والمغادرة حتى ١٢:٠٠ ظهرًا.\nإلغاء مجاني حتى ٤٨ ساعة قبل الوصول، وبعدها تُحتسب ليلة واحدة.\nالدفع عند الوصول نقدًا أو بالبطاقة، ولا يُخصم أي مبلغ عند الحجز.\nيُمنع التدخين داخل الغرف، ويُسمح به في المناطق المخصصة فقط.",
            'policies_en' => "Check-in from 3:00 pm, check-out by 12:00 noon.\nFree cancellation up to 48 hours before arrival; after that one night is charged.\nPay on arrival by cash or card. Nothing is charged when you book.\nSmoking is not allowed inside the rooms.",
            'hero_image' => 'demo/hero.webp',
            'is_demo' => true,
        ]);

        $rooms = [
            [
                'name_ar' => 'غرفة ديلوكس مزدوجة',
                'name_en' => 'Deluxe Double Room',
                'description_ar' => 'غرفة هادئة بسرير كينج وتشطيبات خشبية دافئة، مناسبة للزوجين أو لمسافر واحد يبحث عن مساحة مريحة بعد يوم طويل.',
                'description_en' => 'A quiet room with a king bed and warm wood finishes, made for a couple or a single traveller who wants space to breathe after a long day.',
                'bed_ar' => 'سرير كينج',
                'bed_en' => 'King bed',
                'view_ar' => 'إطلالة على المدينة',
                'view_en' => 'City view',
                'size_m2' => 32,
                'adults' => 2,
                'children' => 1,
                'total_units' => 14,
                'base_price' => 780,
                'image' => 'demo/room-deluxe.webp',
                'amenities' => ['wifi', 'breakfast', 'room_service', 'prayer', 'elevator'],
                'sort_order' => 1,
            ],
            [
                'name_ar' => 'غرفة سوبيريور بإطلالة',
                'name_en' => 'Superior Room with a View',
                'description_ar' => 'غرفة أوسع بنافذة كبيرة تطل على أضواء المدينة، مع منطقة جلوس صغيرة ومكتب عمل.',
                'description_en' => 'A wider room with a large window over the city lights, a small seating corner and a proper desk.',
                'bed_ar' => 'سرير كينج',
                'bed_en' => 'King bed',
                'view_ar' => 'إطلالة على المدينة',
                'view_en' => 'City view',
                'size_m2' => 36,
                'adults' => 2,
                'children' => 1,
                'total_units' => 8,
                'base_price' => 950,
                'image' => 'demo/room-superior.webp',
                'amenities' => ['wifi', 'breakfast', 'shuttle', 'room_service', 'elevator'],
                'sort_order' => 2,
            ],
            [
                'name_ar' => 'جناح تنفيذي',
                'name_en' => 'Executive Suite',
                'description_ar' => 'جناح من غرفتين: غرفة نوم وصالة جلوس منفصلة، مع حمام رخامي وميني بار. مناسب للإقامات الطويلة وللعائلات الصغيرة.',
                'description_en' => 'A two-room suite with a separate living room, a marble bathroom and a minibar. Good for longer stays and small families.',
                'bed_ar' => 'سرير كينج + صالة',
                'bed_en' => 'King bed + living room',
                'view_ar' => 'إطلالة على المدينة',
                'view_en' => 'City view',
                'size_m2' => 58,
                'adults' => 3,
                'children' => 2,
                'total_units' => 4,
                'base_price' => 1450,
                'image' => 'demo/room-suite.webp',
                'amenities' => ['wifi', 'breakfast', 'shuttle', 'room_service', 'laundry', 'elevator', 'concierge'],
                'sort_order' => 3,
            ],
            [
                'name_ar' => 'غرفة عائلية',
                'name_en' => 'Family Room',
                'description_ar' => 'غرفة واسعة بسريرين كوين، تتسع لأربعة أشخاص، مع مساحة للعب الأطفال وخزانة كبيرة.',
                'description_en' => 'A wide room with two queen beds for four guests, with space for the children and a large wardrobe.',
                'bed_ar' => 'سريران كوين',
                'bed_en' => 'Two queen beds',
                'view_ar' => 'إطلالة على المدينة',
                'view_en' => 'City view',
                'size_m2' => 46,
                'adults' => 4,
                'children' => 2,
                'total_units' => 6,
                'base_price' => 1250,
                'image' => 'demo/room-family.webp',
                'amenities' => ['wifi', 'breakfast', 'shuttle', 'room_service', 'prayer', 'elevator', 'family'],
                'sort_order' => 4,
            ],
            [
                'name_ar' => 'غرفة توأم',
                'name_en' => 'Twin Room',
                'description_ar' => 'غرفة بسريرين منفصلين، خيار عملي للأصدقاء أو الزملاء، مع مكتب صغير وحمام خاص.',
                'description_en' => 'Two separate beds, a practical choice for friends or colleagues, with a small desk and a private bathroom.',
                'bed_ar' => 'سريران منفصلان',
                'bed_en' => 'Two single beds',
                'view_ar' => 'إطلالة جانبية',
                'view_en' => 'Side view',
                'size_m2' => 30,
                'adults' => 2,
                'children' => 0,
                'total_units' => 10,
                'base_price' => 720,
                'image' => 'demo/room-twin.webp',
                'amenities' => ['wifi', 'breakfast', 'elevator', 'prayer'],
                'sort_order' => 5,
            ],
        ];

        $roomModels = [];

        foreach ($rooms as $data) {
            $roomModels[] = Room::query()->updateOrCreate(
                ['name_en' => $data['name_en']],
                $data + ['is_active' => true],
            );
        }

        $roomGalleries = [
            ['demo/bath.webp', 'demo/lobby.webp'],
            ['demo/lobby.webp', 'demo/bath.webp'],
            ['demo/bath.webp', 'demo/restaurant.webp'],
            ['demo/bath.webp', 'demo/lobby.webp'],
            ['demo/bath.webp', 'demo/prayer.webp'],
        ];

        foreach ($roomModels as $i => $room) {
            $room->update(['gallery' => $roomGalleries[$i] ?? []]);
        }

        // Seasonal rates: a peak window and a quieter window, on top of the base price.
        $seasons = [
            ['label_ar' => 'موسم الذروة', 'label_en' => 'Peak season', 'starts_on' => '2026-12-25', 'ends_on' => '2027-01-05', 'factor' => 1.45, 'min_nights' => 2, 'priority' => 10],
            ['label_ar' => 'موسم منخفض', 'label_en' => 'Low season', 'starts_on' => '2027-02-01', 'ends_on' => '2027-03-15', 'factor' => 0.85, 'min_nights' => 1, 'priority' => 5],
            ['label_ar' => 'عطلة الربيع', 'label_en' => 'Spring break', 'starts_on' => '2027-03-20', 'ends_on' => '2027-04-05', 'factor' => 1.25, 'min_nights' => 2, 'priority' => 8],
        ];

        foreach ($roomModels as $room) {
            RatePeriod::query()->where('room_id', $room->id)->delete();

            foreach ($seasons as $season) {
                RatePeriod::query()->create([
                    'room_id' => $room->id,
                    'label_ar' => $season['label_ar'],
                    'label_en' => $season['label_en'],
                    'starts_on' => $season['starts_on'],
                    'ends_on' => $season['ends_on'],
                    'price' => round($room->base_price * $season['factor'] / 5) * 5,
                    'min_nights' => $season['min_nights'],
                    'priority' => $season['priority'],
                ]);
            }
        }

        // Gallery
        HotelImage::query()->delete();

        $gallery = [
            ['path' => 'demo/lobby.webp', 'caption_ar' => 'البهو الرئيسي', 'caption_en' => 'The lobby'],
            ['path' => 'demo/entrance.webp', 'caption_ar' => 'مدخل الفندق', 'caption_en' => 'Hotel entrance'],
            ['path' => 'demo/restaurant.webp', 'caption_ar' => 'المطعم', 'caption_en' => 'The restaurant'],
            ['path' => 'demo/prayer.webp', 'caption_ar' => 'المصلى', 'caption_en' => 'Prayer room'],
            ['path' => 'demo/bath.webp', 'caption_ar' => 'الحمام الرخامي', 'caption_en' => 'Marble bathroom'],
            ['path' => 'demo/room-suite.webp', 'caption_ar' => 'الجناح التنفيذي', 'caption_en' => 'Executive suite'],
        ];

        foreach ($gallery as $index => $image) {
            HotelImage::query()->create($image + ['sort_order' => $index]);
        }

        // A few bookings so the calendar and the dashboard have a real story.
        Booking::query()->delete();

        $pricing = app(PricingService::class);

        $sample = [
            ['room' => 1, 'in' => -2, 'out' => 1, 'name' => 'فهد الدوسري', 'phone' => '+966500000101', 'adults' => 2, 'children' => 0, 'status' => 'confirmed', 'locale' => 'ar'],
            ['room' => 0, 'in' => -1, 'out' => 2, 'name' => 'عبدالله الشمري', 'phone' => '+966500000102', 'adults' => 2, 'children' => 1, 'status' => 'confirmed', 'locale' => 'ar'],
            ['room' => 1, 'in' => 4, 'out' => 7, 'name' => 'Mohammed Al Otaibi', 'phone' => '+966500000103', 'adults' => 2, 'children' => 0, 'status' => 'confirmed', 'locale' => 'en'],
            ['room' => 3, 'in' => 9, 'out' => 11, 'name' => 'سارة الحربي', 'phone' => '+966500000104', 'adults' => 2, 'children' => 2, 'status' => 'pending', 'locale' => 'ar'],
            ['room' => 4, 'in' => 2, 'out' => 4, 'name' => 'خالد القحطاني', 'phone' => '+966500000105', 'adults' => 1, 'children' => 0, 'status' => 'cancelled', 'locale' => 'ar'],
            ['room' => 2, 'in' => 12, 'out' => 14, 'name' => 'Noura Al Harbi', 'phone' => '+966500000106', 'adults' => 2, 'children' => 1, 'status' => 'confirmed', 'locale' => 'en'],
        ];

        foreach ($sample as $row) {
            $room = $roomModels[$row['room']];
            $checkIn = today()->addDays($row['in']);
            $checkOut = today()->addDays($row['out']);
            $quote = $pricing->quote($room, $checkIn, $checkOut);

            Booking::query()->create([
                'reference' => 'MN'.strtoupper(Str::random(6)),
                'room_id' => $room->id,
                'guest_name' => $row['name'],
                'guest_phone' => $row['phone'],
                'check_in' => $checkIn->toDateString(),
                'check_out' => $checkOut->toDateString(),
                'nights' => $quote['count'],
                'total' => round($quote['total'], 2),
                'currency' => 'SAR',
                'status' => $row['status'],
                'locale' => $row['locale'],
                'source' => 'website',
                'created_at' => now()->subDays(rand(1, 12)),
            ]);
        }
    }
}
