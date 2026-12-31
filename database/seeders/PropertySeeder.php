<?php

namespace Database\Seeders;

use App\Models\Neighborhood;
use App\Models\Property;
use App\Models\PropertyCategory;
use App\Models\User;
use App\Support\DemoAccounts;
use Illuminate\Database\Seeder;

class PropertySeeder extends Seeder
{
    private const SEAFRONT_TOUR_URL = 'https://kuula.co/share/collection/7l2nJ';

    /** Tour URLs attached by the previous demo seed. */
    private const LEGACY_TOURS = [
        self::SEAFRONT_TOUR_URL,
        'https://my.matterport.com/show/?m=zEWsxhZpGba',
        'https://kuula.co/share/7Jd0M',
    ];

    public function run(): void
    {
        if (app()->isProduction() && Property::exists()) {
            return;
        }

        $agent = User::role('agent')->first()
            ?? User::where('email', DemoAccounts::email('super_admin'))->first();
        $teamId = 1;
        $categories = PropertyCategory::whereIn('name', ['sales', 'lettings', 'hmo'])->pluck('id', 'name');
        $neighborhoods = Neighborhood::pluck('id', 'name');

        // Keep the original inventory in its original order, then append new listings.
        $inventory = [
            ['sales', self::SALES],
            ['lettings', self::LETTINGS],
            ['hmo', $this->sharedHousing()],
            ['sales', self::MORE_SALES],
            ['lettings', self::MORE_LETTINGS],
        ];

        foreach ($inventory as [$category, $rows]) {
            foreach ($rows as $i => [$title, $type, $district, $beds, $baths, $area, $currency, $price, $description]) {
                $scene = $this->tourScene($type);
                $details = [
                    'description' => $description,
                    'location' => 'المكلا - '.$district,
                    'price' => $price,
                    'currency' => $currency,
                    'bedrooms' => $beds,
                    'bathrooms' => $baths,
                    'area_sqft' => $area,
                    'year_built' => $type === 'Land' ? null : 2008 + ($i * 3) % 18,
                    'postal_code' => '00967',
                    'country' => 'Yemen',
                    'latitude' => 14.5385 + ($i * 0.002),
                    'longitude' => 49.1235 + ($i * 0.002),
                    'neighborhood_id' => $neighborhoods->get($district),
                    'agent_id' => $agent?->id,
                ];

                if ($type !== 'Land') {
                    $details += [
                        'energy_rating' => 'B',
                        'energy_score' => 74 + $i % 7,
                        'energy_rating_date' => today()->subMonth(),
                    ];
                }

                $property = Property::withTrashed()->firstOrCreate([
                    'title' => $title,
                    'team_id' => $teamId,
                    'property_category_id' => $categories->get($category),
                ], $details + [
                    'property_type' => $type,
                    'user_id' => $agent?->id,
                    'status' => $category === 'sales' ? Property::STATUS_FOR_SALE : Property::STATUS_FOR_RENT,
                    'is_featured' => $category !== 'hmo' && $i % 3 === 0,
                    'list_date' => today()->subDays($i * 3),
                ]);

                if ($property->trashed()) {
                    continue;
                }

                foreach ($details as $key => $value) {
                    if (blank($property->$key) && filled($value)) {
                        $property->$key = $value;
                    }
                }

                $localTour = "/tours/{$scene}.json";
                $useOriginalTour = $category === 'sales' && $title === self::SALES[0][0];
                if (blank($property->virtual_tour_url)
                    || in_array($property->virtual_tour_url, self::LEGACY_TOURS, true)
                    || ($useOriginalTour && $property->demoTourFile() === $localTour)) {
                    $property->virtual_tour_url = $useOriginalTour ? self::SEAFRONT_TOUR_URL : $localTour;
                    $property->virtual_tour_provider = $useOriginalTour ? 'kuula' : 'demo_360';
                }

                if ($property->isDirty()) {
                    $property->save();
                }

                $this->attachGalleryPhotos($property, $scene, $i);
                $this->seedAmenities($property, $scene);

                if ($category === 'hmo') {
                    for ($room = 1; $room <= $beds; $room++) {
                        $property->rooms()->firstOrCreate(['room_number' => "غرفة {$room}"], [
                            'size' => 25,
                            'rent' => 40000 + $room * 5000,
                            'is_available' => true,
                        ]);
                    }
                }
            }
        }
    }

    private function tourScene(string $type): string
    {
        return match ($type) {
            'Villa', 'house' => 'villa',
            'Commercial' => 'commercial',
            'Land' => 'land',
            default => 'residential',
        };
    }

    private function attachGalleryPhotos(Property $property, string $scene, int $index): void
    {
        $photos = match ($scene) {
            'villa' => ['prop-1.jpg', 'prop-2.jpg', 'prop-5.jpg', 'prop-10.jpg', 'prop-11.jpg', 'prop-14.jpg'],
            'commercial', 'land' => ["{$scene}-1.jpg", "{$scene}-2.jpg", "{$scene}-3.jpg"],
            default => ['prop-6.jpg', 'prop-8.jpg', 'prop-9.jpg', 'prop-13.jpg', 'prop-15.jpg', 'prop-16.jpg'],
        };
        $existing = $property->getMedia('images');
        $added = $existing->count();

        if ($added >= 3) {
            return;
        }

        // Skip synchronous responsive-image generation for bundled demo photos.
        $property->skipResponsiveImagesForSeeding = true;

        foreach (array_keys($photos) as $i) {
            $photo = $photos[($index + $i) % count($photos)];
            $source = database_path('seeders/media/'.$photo);
            $sourceHash = hash_file('sha256', $source);

            if ($existing->contains(fn ($image) => $image->getCustomProperty('demo_source') === $photo
                || (is_file($image->getPath()) && hash_file('sha256', $image->getPath()) === $sourceHash))) {
                continue;
            }

            $property->addMedia($source)
                ->preservingOriginal()
                ->usingName($property->title)
                ->usingFileName('demo-'.$photo)
                ->withCustomProperties(['demo_source' => $photo])
                ->toMediaCollection('images');

            if (++$added >= 3) {
                break;
            }
        }
    }

    private function seedAmenities(Property $property, string $scene): void
    {
        $features = match ($scene) {
            'land' => ['شارع معبّد', 'حدود واضحة للقطعة', 'شبكات الخدمات قريبة'],
            'commercial' => ['مدخل مستقل', 'عداد كهرباء مستقل', 'مواقف قريبة'],
            'villa' => ['موقف سيارات خاص', 'خزان مياه مستقل', 'مساحة خارجية'],
            default => ['تهوية طبيعية', 'خزان مياه', 'خدمات يومية قريبة'],
        };

        if ($property->features()->exists()) {
            return;
        }

        foreach ($features as $feature) {
            $property->features()->firstOrCreate(['feature_name' => $feature], ['team_id' => $property->team_id]);
        }
    }

    /**
     * The demo inventory: every listing is one coherent record.
     *
     * Titles used to rotate independently of type, status and bedrooms, so
     * the demo showed "شقة عائلية 4 غرف" typed Commercial with 5 bedrooms,
     * shops with bedrooms, land with bathrooms, "…للبيع" titles on rentals
     * and duplicate titles. Each row below is [title, type, district,
     * bedrooms, bathrooms, area m², currency, price, description]; titles
     * carry no "for sale / for rent" wording because the status shows that
     * (and DemoWorkflowSeeder later marks some sold or rented).
     */
    private const SALES = [
        ['شقة فاخرة بإطلالة بحرية — 3 غرف', 'Apartment', 'حي السلام', 3, 2, 165, 'YER', 48000000, 'شقة بتشطيب سوبر لوكس في الدور الخامس بإطلالة مباشرة على البحر: 3 غرف نوم، مجلس واسع، حمامان ومطبخ مجهز. مصعد وموقف سيارة خاص.'],
        ['فيلا حديثة من دورين مع حوش واسع', 'Villa', 'فوه', 5, 4, 380, 'YER', 165000000, 'فيلا بتصميم معماري عصري من دورين، 5 غرف نوم و4 حمامات، حوش مبلط يتسع لسيارتين، خزان أرضي وعلوي مستقل، في حي هادئ قريب من الخدمات.'],
        ['أرض سكنية مستوية جاهزة للبناء', 'Land', 'الشرج', 0, 0, 400, 'YER', 32000000, 'أرض سكنية مستوية بصك ملكية سليم على شارع مسفلت، تتوفر بها خدمات الكهرباء والمياه وشبكة الاتصالات.'],
        ['شقة عائلية واسعة — 4 غرف', 'Apartment', 'الديس', 4, 3, 210, 'YER', 56000000, 'شقة عائلية في عمارة حديثة: 4 غرف نوم، صالة ومجلس منفصلان، 3 حمامات، قريبة من المدارس والمساجد ومجمع 22 مايو.'],
        ['محل تجاري على شارع رئيسي', 'Commercial', 'الديس', 0, 1, 60, 'YER', 38000000, 'محل تجاري جاهز للتشغيل فوراً في موقع حيوي مكتظ بالحركة، واجهة زجاجية وحمام خاص، يصلح لمختلف الأنشطة التجارية.'],
        ['فيلا راقية مع كراج وحديقة', 'Villa', 'خلف', 6, 5, 450, 'YER', 210000000, 'فيلا فاخرة: 6 غرف نوم، 5 حمامات، مجلس رجال ونساء، كراج مغلق وحديقة خلفية، على بعد دقائق من كورنيش خلف.'],
        ['عمارة استثمارية من 4 أدوار', 'Building', 'الشرج', 12, 8, 600, 'USD', 285000, 'عمارة استثمارية من 4 أدوار تضم 8 شقق مؤجرة بالكامل بعائد سنوي مستقر، على شارع تجاري رئيسي.'],
        ['أرض تجارية على شارعين', 'Land', 'فوه', 0, 0, 900, 'SAR', 780000, 'أرض تجارية زاوية على شارعين رئيسيين، تصلح لمجمع تجاري أو مبنى إداري، بصك ملكية جاهز للنقل.'],
        ['بيت شعبي مرمم بالكامل', 'house', 'بويش', 4, 2, 240, 'YER', 42000000, 'بيت شعبي تقليدي أعيد ترميمه بالكامل مع الحفاظ على طابعه الحضرمي: 4 غرف، حوش داخلي وسطح واسع.'],
        ['شقة تمليك — 3 غرف نوم', 'Apartment', 'بويش', 3, 2, 150, 'YER', 36000000, 'شقة تمليك في عمارة جديدة: 3 غرف نوم، صالة، حمامان، مطبخ راكب، مع خزان مياه مستقل وعداد كهرباء خاص.'],
        ['مكتب إداري في برج تجاري', 'Commercial', 'حي السلام', 0, 1, 95, 'YER', 45000000, 'مكتب إداري مجهز في برج تجاري حديث: صالة استقبال، 3 غرف مكاتب ومطبخ صغير، مع مواقف للزوار.'],
        ['شقة اقتصادية للأسر الصغيرة — غرفتان', 'Apartment', 'خلف', 2, 1, 95, 'YER', 24000000, 'شقة اقتصادية مناسبة للأسر الصغيرة: غرفتا نوم، صالة، حمام ومطبخ، في حي سكني هادئ وقريب من الخدمات.'],
    ];

    private const LETTINGS = [
        ['شقة مفروشة — غرفتان وصالة', 'Apartment', 'فوه', 2, 2, 110, 'YER', 220000, 'شقة مفروشة بالكامل جاهزة للسكن: غرفتا نوم، صالة، مطبخ مجهز بالأجهزة، إنترنت ومكيفات في جميع الغرف. الإيجار شهري.'],
        ['فيلا للعائلات مع حوش', 'Villa', 'حي السلام', 5, 4, 360, 'YER', 650000, 'فيلا عائلية واسعة: 5 غرف نوم، مجلسان، حوش مبلط وموقف لسيارتين، قريبة من المدارس الخاصة.'],
        ['أرض مسوّرة للتخزين أو المعارض', 'Land', 'الشرج', 0, 0, 800, 'YER', 300000, 'أرض مسوّرة بالكامل على طريق رئيسي، تصلح مستودعاً أو ساحة عرض سيارات أو معرضاً مؤقتاً. الإيجار شهري.'],
        ['شقة عائلية — 4 غرف', 'Apartment', 'الديس', 4, 3, 200, 'YER', 280000, 'شقة عائلية غير مفروشة: 4 غرف نوم، صالة واسعة، 3 حمامات، في عمارة نظيفة بها حارس وخزان مياه مركزي.'],
        ['محل تجاري في سوق الديس', 'Commercial', 'الديس', 0, 1, 45, 'YER', 180000, 'محل تجاري في قلب سوق الديس، مناسب للملابس أو الإلكترونيات أو الخدمات، بحركة زبائن عالية طوال اليوم.'],
        ['فيلا راقية مع مسبح', 'Villa', 'خلف', 6, 5, 480, 'USD', 1800, 'فيلا فاخرة بمسبح خاص وحديقة: 6 غرف نوم، 5 حمامات، مناسبة للعائلات الكبيرة أو مقرات الضيافة. الإيجار شهري.'],
        ['عمارة سكنية كاملة — 6 شقق', 'Building', 'بويش', 18, 12, 700, 'YER', 1500000, 'عمارة سكنية كاملة من 6 شقق، مناسبة لسكن موظفي الشركات والمنظمات، مع مواقف وخزانات مستقلة.'],
        ['مستودع على الطريق الدائري', 'Commercial', 'الشرج', 0, 1, 500, 'YER', 400000, 'مستودع بسقف مرتفع وبوابة واسعة لدخول الشاحنات، مناسب للتخزين والتوزيع، على الطريق الدائري مباشرة.'],
        ['شقة مفروشة للإيجار السنوي', 'Apartment', 'فوه', 2, 1, 95, 'USD', 450, 'شقة مفروشة أنيقة بعقد سنوي: غرفتا نوم، صالة ومطبخ، قريبة من جامعة حضرموت ومراكز التسوق.'],
        ['مكتب للشركات والمؤسسات', 'Commercial', 'حي السلام', 0, 2, 140, 'YER', 350000, 'مكتب بمساحة مفتوحة وغرفتي اجتماعات في مبنى تجاري حديث، مع مولد احتياطي وإنترنت عالي السرعة.'],
        ['بيت شعبي — 3 غرف', 'house', 'بويش', 3, 2, 180, 'YER', 160000, 'بيت شعبي مرمم بالكامل: 3 غرف نوم، حوش داخلي، مطبخ وحمامان، في حي هادئ قريب من البحر.'],
        ['شقة عائلية — 3 غرف نوم', 'Apartment', 'خلف', 3, 2, 140, 'YER', 200000, 'شقة عائلية مشمسة: 3 غرف نوم، صالة، حمامان، ومطبخ مجهز جزئياً، في عمارة بها مصعد.'],
    ];

    private const MORE_SALES = [
        ['شقة ركنية بشرفة مطلّة', 'Apartment', 'فوه', 3, 2, 158, 'YER', 41500000, 'شقة ركنية في الطابق الثالث تطل على الشارع العام، تضم ثلاث غرف نوم وشرفة مظللة ومطبخاً مستقلاً وحمامين. المدخل مزود بمصعد، وتتوفر مواقف بجوار المبنى.'],
        ['فيلا بحديقة داخلية ومجلس مستقل', 'Villa', 'بويش', 5, 5, 395, 'YER', 172000000, 'فيلا من طابقين تتوسطها حديقة داخلية وتضم مجلساً بمدخل مستقل وخمس غرف نوم. يحتوي الطابق العلوي على صالة عائلية، ويوجد موقف مغطى وخزان مياه مستقل.'],
        ['أرض زاوية بالقرب من كورنيش المكلا', 'Land', 'حي السلام', 0, 0, 510, 'YER', 62000000, 'قطعة أرض زاوية مستوية بواجهة على شارعين معبّدين. تقع على مسافة مشي من الكورنيش، مع توفر شبكات الكهرباء والمياه على حدود القطعة.'],
        ['معرض تجاري بواجهتين', 'Commercial', 'الشرج', 0, 2, 185, 'SAR', 545000, 'معرض أرضي بواجهتين زجاجيتين ومساحة داخلية مفتوحة. يضم مخزناً خلفياً ودورتي مياه ومدخلاً جانبياً للخدمة، وتتوفر مواقف للزوار على الشارع.'],
    ];

    private const MORE_LETTINGS = [
        ['شقة بإطلالة على الميناء — 3 غرف', 'Apartment', 'خلف', 3, 2, 142, 'YER', 260000, 'شقة للإيجار الشهري تطل صالتها على الميناء. تضم ثلاث غرف نوم وحمامين ومطبخاً مجهزاً بالخزائن، مع مصعد وخزان مشترك في المبنى.'],
        ['بيت مستقل بفناء مظلّل', 'house', 'الديس', 4, 3, 235, 'YER', 310000, 'بيت عائلي بمدخل مستقل وفناء مظلل، يضم أربع غرف نوم وصالة معيشة وثلاث دورات مياه. يقع على شارع جانبي قريب من الأسواق والمدارس.'],
        ['أرض تجارية قرب المدخل الغربي', 'Land', 'فوه', 0, 0, 660, 'YER', 290000, 'أرض تجارية للإيجار على شارع معبّد قرب المدخل الغربي للمكلا، بواجهة واسعة تسهّل دخول المركبات. شبكات الكهرباء والمياه قريبة من حدود القطعة.'],
        ['مكتب مجهز قرب المصارف', 'Commercial', 'الشرج', 0, 2, 122, 'YER', 320000, 'مكتب للإيجار الشهري يضم صالة استقبال وغرفتي اجتماعات ومساحة للعمل المشترك. يقع قرب المصارف مع مدخل مستقل ومواقف متاحة للزوار.'],
    ];

    private function sharedHousing(): array
    {
        $rows = [];

        for ($i = 1; $i <= 4; $i++) {
            $rows[] = ["مجمع غرف مفروشة للطلاب والشباب {$i}", 'HMO', 'فوه', 6, 3, 250, 'YER', 90000 + $i * 15000,
                'مجمع سكني بالقرب من كليات جامعة حضرموت يضم ست غرف مفروشة ومكيّفة وثلاثة حمامات مشتركة، مع مطبخ مجهز وإنترنت وخزان مياه.'];
        }

        return $rows;
    }
}
