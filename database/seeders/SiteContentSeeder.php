<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Feature;
use App\Models\Link;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Tab;
use Illuminate\Database\Seeder;

class SiteContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedSettings();

        if (Category::exists() || Product::exists()) {
            return;
        }

        $catIds = $this->seedCategories();
        $tabIds = $this->seedTabs();
        $productIds = $this->seedProducts($catIds, $tabIds);
        $this->seedBanners($productIds);
        $this->seedFeatures();
        $this->seedArticles();
        $this->seedLinks();
    }

    private function seedSettings(): void
    {
        $settings = [
            'general' => [
                'site_name' => 'آوا هوم',
                'site_title' => 'آوا هوم | فروشگاه لوازم آشپزخانه',
                'default_description' => 'آوا هوم؛ فروشگاه لوازم آشپزخانه، نظم‌دهنده و سرویس قابلمه با خرید اقساطی و ارسال به سراسر کشور',
                'search_placeholder' => 'به دنبال چه می‌گردید؟',
            ],
            'contact' => [
                'phone_link' => '+982191008877',
                'phone_display' => '۰۲۱-۹۱۰۰ ۸۸ ۷۷',
                'phone_note' => 'پاسخگویی ۹ تا ۲۱',
                'address' => 'تهران، خیابان شوش، مجتمع تجاری نور، طبقه دوم، واحد ۲۱۴',
                'email' => 'support@avahome.ir',
                'hours' => 'شنبه تا پنجشنبه، ۹ صبح تا ۹ شب',
            ],
            'hero' => [
                'hero_tag' => 'جشنواره تابستانه آوا هوم',
                'hero_ln1' => 'خرید اقساطی بدون ضامن',
                'hero_ln2' => 'سرویس قابلمه نچسب آوا',
                'hero_text' => 'سرویس ۱۵ پارچه با پوشش نچسب سیلیکونی؛ ۴ قسط بدون بهره، با ارسال رایگان سراسری.',
                'hero_cta1' => 'مشاهده محصولات',
                'hero_cta1_link' => '/#discount',
                'hero_cta2' => 'شرایط خرید اقساطی',
                'hero_cta2_link' => '/#features',
                'hero_stat1_b' => '+۱۲٬۴۰۰',
                'hero_stat1_t' => 'مشتری راضی',
                'hero_stat2_b' => '+۸۵۰',
                'hero_stat2_t' => 'کالای متنوع',
                'hero_stat3_b' => '۷ روز',
                'hero_stat3_t' => 'ضمانت بازگشت',
                'hero_chip_b' => '۴ قسط بدون بهره',
                'hero_chip_t' => 'بدون ضامن و بدون پیش‌پرداخت',
                'hero_img_alt' => 'سرویس قابلمه سرمه‌ای آوا',
            ],
            'cats' => [
                'cats_title' => 'دسته‌بندی محصولات',
                'cats_sub' => 'از نظم‌دهنده کابینت تا سرویس قابلمه؛ هر چه برای خانه لازم دارید اینجاست',
            ],
            'discount' => [
                'discount_title' => "محصولات\nتخفیف‌دار",
                'discount_note' => 'تا پایان جشنواره تابستانه فقط:',
                'countdown_days' => '2',
                'discount_more' => 'مشاهده همه',
            ],
            'newblock' => [
                'new_title' => 'محصولات جدید',
                'new_text' => 'تازه‌ترین کالاهای فروشگاه را بر اساس دسته ببینید',
                'new_more' => 'مشاهده همه',
            ],
            'blog' => [
                'blog_title' => 'مجله آوا هوم',
                'blog_sub' => 'راهنمای چیدمان، نگهداری و خرید لوازم آشپزخانه.',
            ],
            'footer' => [
                'footer_about' => 'آوا هوم از سال ۱۳۹۸ لوازم آشپزخانه و نظم‌دهنده‌های خانگی را با ضمانت اصالت کالا و قیمت منصفانه به سراسر کشور ارسال می‌کند. هدف ما ساده است: خانه‌ای مرتب‌تر و آشپزی لذت‌بخش‌تر، بدون واسطه و با پشتیبانی واقعی.',
                'newsletter_title' => 'از تخفیف‌ها جا نمانید',
                'newsletter_text' => 'عضو خبرنامه شوید تا کد تخفیف اولین خرید را همین حالا دریافت کنید.',
                'newsletter_placeholder' => 'آدرس ایمیل شما',
                'newsletter_button' => 'عضویت',
                'newsletter_success' => 'عضویت شما ثبت شد.',
                'badge1' => 'نماد اعتماد الکترونیکی',
                'badge2' => 'درگاه پرداخت امن',
                'badge3' => '۷ روز ضمانت بازگشت',
                'copyright' => '© ۱۴۰۵ آوا هوم — تمامی حقوق محفوظ است.',
            ],
            'shop' => [
                'shipping_cost' => '350000',
                'free_shipping_from' => '3000000',
                'free_shipping_note' => 'ارسال برای سفارش‌های بالای ۳ میلیون تومان رایگان است.',
                'checkout_note' => 'پرداخت این نسخه در محل یا هماهنگی تلفنی است؛ درگاه بانکی بعداً وصل می‌شود.',
                'order_success_text' => 'سفارش شما ثبت شد. کارشناسان آوا هوم برای هماهنگی پرداخت و ارسال با شما تماس می‌گیرند.',
            ],
        ];

        foreach ($settings as $group => $items) {
            foreach ($items as $key => $value) {
                Setting::firstOrCreate(['key' => $key], ['value' => $value, 'group' => $group]);
            }
        }

        Setting::forgetCache();
    }

    /** @return array<string, int> */
    private function seedCategories(): array
    {
        $categories = [
            ['نظم‌دهنده', 'سازمان‌دهی کابینت، یخچال و کمد', 'cat-organizer.jpg'],
            ['سرویس مسافرتی', 'کیف، سبد و لوازم سفر', 'cat-travel-kit.webp'],
            ['ظروف نگهدارنده', 'نگهداری مواد غذایی و حبوبات', 'cat-food-containers.jpg'],
            ['قابلمه', 'سرویس و قابلمه نچسب', 'cat-pot.jpg'],
            ['ست بهداشتی', 'سرویس بهداشتی و حمام', 'cat-bath-set.jpg'],
            ['بطری‌ها', 'بطری، پارچ و فلاسک', 'cat-bottles.jpg'],
        ];

        $ids = [];
        foreach ($categories as $i => [$name, $subtitle, $image]) {
            $ids[$name] = Category::create([
                'name' => $name, 'subtitle' => $subtitle, 'image' => $image,
                'sort_order' => $i + 1, 'is_active' => true,
            ])->id;
        }

        return $ids;
    }

    /** @return array<string, int> */
    private function seedTabs(): array
    {
        $tabs = ['نظم‌دهنده', 'ظروف نگهدارنده', 'سرویس بهداشتی', 'سفر و کمپینگ'];

        $ids = [];
        foreach ($tabs as $i => $title) {
            $ids[$title] = Tab::create(['title' => $title, 'sort_order' => $i + 1, 'is_active' => true])->id;
        }

        return $ids;
    }

    /**
     * @param  array<string, int>  $catIds
     * @param  array<string, int>  $tabIds
     * @return array<string, int>
     */
    private function seedProducts(array $catIds, array $tabIds): array
    {
        $rows = [
            // Discounted products (home: "محصولات تخفیف‌دار")
            ['p-pitcher.jpg', true, 'پارچ شفاف پلاستیکی ۲ لیتری', '۲ لیتر · بدنه شفاف · درب آب‌بند', 235000, 310000, 4.8, 'بطری‌ها', null, ['is_amazing' => true]],
            ['p-food-containers.jpg', false, 'ست ظروف نگهدارنده غذا ۱۲ تکه', '۱۲ تکه · درب آب‌بند · مناسب یخچال و فریزر', 486000, 640000, 4.9, 'ظروف نگهدارنده', null, ['is_amazing' => true]],
            ['p-round-organizer.jpg', false, 'نظم‌دهنده گرد شفاف درب‌دار', 'گرد · درب‌دار · مناسب میوه و سبزیجات', 148000, 195000, 4.6, 'نظم‌دهنده', null, ['is_amazing' => true]],
            ['p-bottle-organizer.jpg', false, 'نظم‌دهنده بطری سه‌طبقه آوا', '۳ طبقه · جنس مقاوم · پایه‌دار', 318000, 420000, 4.7, 'نظم‌دهنده', null, ['is_amazing' => true]],

            // Tab 0 — نظم‌دهنده
            ['p-home-pitcher.webp', true, 'پارچ شفاف هوم‌کت', 'پارچ شفاف با درب · ۱٫۸ لیتر', 255000, null, 4.7, 'بطری‌ها', 'نظم‌دهنده', ['key' => 'home_pitcher']],
            ['p-grater.jpg', true, 'رنده ۶ ضلعی استیل', 'توری استیل · دسته ضدلیز', 185000, null, 4.8, 'نظم‌دهنده', 'نظم‌دهنده', []],
            ['p-silver-flask.webp', true, 'فلاسک نقره‌ای ۱ لیتری', '۱ لیتر · استیل دوجداره', 595000, null, 4.9, 'بطری‌ها', 'نظم‌دهنده', []],
            ['p-napkin-box.jpg', true, 'جعبه دستمال چوبی آوا', 'بدنه چوبی · جای دستمال پاکتی', 165000, null, 4.6, 'نظم‌دهنده', 'نظم‌دهنده', []],

            // Tab 1 — ظروف نگهدارنده
            ['cat-food-containers.jpg', false, 'ست ظرف شیشه‌ای درب‌دار', 'شیشه مقاوم · درب چوبی', 540000, null, 4.8, 'ظروف نگهدارنده', 'ظروف نگهدارنده', []],
            ['p-food-containers.jpg', false, 'ظرف نگهدارنده حبوبات', 'درب آب‌بند · مناسب حبوبات و غلات', 486000, null, 4.7, 'ظروف نگهدارنده', 'ظروف نگهدارنده', []],
            ['p-round-organizer.jpg', false, 'ظرف گرد نگهدارنده', 'گرد · درب‌دار · مناسب میوه', 148000, null, 4.6, 'ظروف نگهدارنده', 'ظروف نگهدارنده', []],
            ['cat-organizer.jpg', false, 'باکس نگهدارنده یخچال', 'جمع‌وجور · مناسب یخچال', 210000, null, 4.7, 'ظروف نگهدارنده', 'ظروف نگهدارنده', []],

            // Tab 2 — سرویس بهداشتی
            ['cat-bath-set.jpg', false, 'ست بهداشتی ۸ تکه سفید', '۸ تکه · پلاستیک درجه‌یک', 720000, null, 4.8, 'ست بهداشتی', 'سرویس بهداشتی', []],
            ['p-napkin-box.jpg', true, 'جا دستمالی سرویس بهداشتی', 'طراحی مینیمال · نصب رومیزی', 165000, null, 4.6, 'ست بهداشتی', 'سرویس بهداشتی', []],
            ['cat-bottles.jpg', true, 'بطری جای مایع دستشویی', '۵۰۰ میلی‌لیتر · پمپ ضدچکه', 98000, null, 4.5, 'بطری‌ها', 'سرویس بهداشتی', []],
            ['p-round-organizer.jpg', false, 'نظم‌دهنده لوازم آرایشی', 'چند طبقه · گرد · شفاف', 148000, null, 4.7, 'نظم‌دهنده', 'سرویس بهداشتی', []],

            // Tab 3 — سفر و کمپینگ
            ['banner-travel-bag.jpg', false, 'کیف مسافرتی آوا', 'جادار · سبک · ضدآب', 890000, null, 4.9, 'سرویس مسافرتی', 'سفر و کمپینگ', ['key' => 'travel_bag']],
            ['banner-picnic-set.webp', false, 'سبد پیک‌نیک خانوادگی', 'سبد کامل با ظروف و ابزار', 1150000, null, 4.8, 'سرویس مسافرتی', 'سفر و کمپینگ', ['key' => 'picnic']],
            ['cat-travel-kit.webp', false, 'ست نظم‌دهنده چمدان', '۶ تکه · جمع‌وجور', 340000, null, 4.7, 'سرویس مسافرتی', 'سفر و کمپینگ', []],
            ['p-silver-flask.webp', true, 'فلاسک سفری استیل', 'استیل دوجداره · درب پیچی', 595000, null, 4.9, 'بطری‌ها', 'سفر و کمپینگ', []],

            // Cookware (category: قابلمه) — shown in category/shop pages
            ['hero-cookware.jpg', true, 'سرویس قابلمه نچسب ۱۵ پارچه آوا', '۱۵ پارچه · پوشش نچسب سیلیکونی · ۴ قسط بدون بهره', 8950000, 11800000, 4.9, 'قابلمه', null, ['key' => 'cookware_set']],
            ['cat-pot.jpg', false, 'قابلمه دو دسته ۲۴ سانتی', 'بدنه ضخیم · درب شیشه‌ای', 1850000, null, 4.7, 'قابلمه', null, []],
            ['cat-pot.jpg', false, 'ست قابلمه ۱۰ پارچه', 'پوشش نچسب · مناسب جهیزیه', 3450000, 4200000, 4.6, 'قابلمه', null, []],
        ];

        $ids = [];
        foreach ($rows as $i => [$image, $contain, $name, $meta, $price, $old, $rating, $cat, $tab, $extra]) {
            $key = $extra['key'] ?? null;
            unset($extra['key']);

            $product = Product::create(array_merge([
                'category_id' => $catIds[$cat] ?? null,
                'tab_id' => $tab !== null ? ($tabIds[$tab] ?? null) : null,
                'name' => $name,
                'meta' => $meta,
                'image' => $image,
                'contain' => $contain,
                'price' => $price,
                'old_price' => $old,
                'stock' => 10,
                'rating' => $rating,
                'description' => $name.' از فروشگاه آوا هوم؛ '.$meta.".\n\nکالای اصل با ضمانت اصالت و ۷ روز مهلت بازگشت. برای مشاورهٔ پیش از خرید یا هماهنگی خرید اقساطی، با کارشناسان آوا هوم تماس بگیر.",
                'sort_order' => $i + 1,
                'is_active' => true,
            ], $extra));

            if ($key !== null) {
                $ids[$key] = $product->id;
            }
        }

        return $ids;
    }

    /** @param array<string, int> $productIds */
    private function seedBanners(array $productIds): void
    {
        $banners = [
            ['کیف مسافرتی آوا', 'جادار، سبک و ضدآب؛ همراه مطمئن سفرهای کوتاه و بلند شما', 'banner-travel-bag.jpg', 'dark', '/product/'.($productIds['travel_bag'] ?? '')],
            ['ست پیک‌نیک و جهیزیه آوا', 'سبد کامل با ظروف و ابزار؛ مناسب جهیزیه و سفر', 'banner-picnic-set.webp', 'blue', '/product/'.($productIds['picnic'] ?? '')],
        ];

        foreach ($banners as $i => [$title, $subtitle, $image, $theme, $link]) {
            Banner::create([
                'title' => $title, 'subtitle' => $subtitle, 'image' => $image, 'theme' => $theme,
                'cta_label' => 'مشاهده محصول', 'link' => $link, 'sort_order' => $i + 1, 'is_active' => true,
            ]);
        }
    }

    private function seedFeatures(): void
    {
        $features = [
            ['truck', 'ارسال سریع', 'تهران همان روز؛ شهرستان‌ها ۲ تا ۴ روز کاری'],
            ['shield', 'ضمانت اصالت کالا', 'ضمانت بازگشت ۷ روزه همه کالاها'],
            ['card', 'پرداخت اقساطی', '۴ قسط بدون بهره برای خریدهای بالای دو میلیون تومان'],
            ['headset', 'پشتیبانی واقعی', 'تلفنی و آنلاین، ۹ صبح تا ۹ شب'],
        ];

        foreach ($features as $i => [$icon, $title, $subtitle]) {
            Feature::create(['icon' => $icon, 'title' => $title, 'subtitle' => $subtitle, 'sort_order' => $i + 1, 'is_active' => true]);
        }
    }

    private function seedArticles(): void
    {
        $articles = [
            [
                'title' => 'راهنمای چیدمان کابینت با نظم‌دهنده‌ها',
                'tag' => 'چیدمان خانه',
                'date_label' => '۵ دی ۱۴۰۵ · چیدمان خانه',
                'excerpt' => 'با چند نظم‌دهنده ساده می‌توانید کابینت، یخچال و کمد را مرتب کنید و پیدا کردن هر وسیله را راحت‌تر کنید.',
                'image' => 'cat-organizer.jpg',
                'read_time' => '۵ دقیقه مطالعه',
                'body' => "شلوغی کابینت و یخچال فقط به‌خاطر کمبود جا نیست؛ بیشتر وقت‌ها وسایل بدون دسته‌بندی در کنار هم قرار گرفته‌اند. اولین قدم، خالی کردن کامل کابینت و دسته‌بندی وسایل بر اساس میزان استفاده است.\n\nوسایلی که هر روز استفاده می‌شوند باید در دسترس‌ترین قسمت باشند و وسایل کم‌مصرف در طبقات بالا یا پایین قرار بگیرند. نظم‌دهنده‌های گرد و باکس‌های درب‌دار برای حبوبات، مواد غذایی و میوه بهترین انتخاب هستند.\n\nدر یخچال هم از باکس‌های جمع‌وجور استفاده کنید؛ سبزیجات را در ظرف درب‌دار بگذارید تا تازه‌تر بمانند و بطری‌ها را در نظم‌دهنده سه‌طبقه بچینید. همین کار ساده فضای مفید یخچال را بیشتر می‌کند.\n\nدر پایان، برچسب زدن به ظروف و نظم‌دهنده‌ها را فراموش نکنید. وقتی هر وسیله جای مشخصی داشته باشد، مرتب نگه داشتن خانه خیلی راحت‌تر می‌شود.",
            ],
            [
                'title' => 'چطور از سرویس قابلمه نچسب درست نگهداری کنیم؟',
                'tag' => 'راهنمای خرید',
                'date_label' => '۲ دی ۱۴۰۵ · راهنمای خرید',
                'excerpt' => 'نگهداری درست از پوشش نچسب، عمر سرویس قابلمه را چند برابر می‌کند؛ چند نکته ساده برای استفاده روزمره.',
                'image' => 'cat-pot.jpg',
                'read_time' => '۴ دقیقه مطالعه',
                'body' => "سرویس قابلمه نچسب اگر درست استفاده شود، سال‌ها همراه آشپزخانه شما می‌ماند. مهم‌ترین نکته این است که هرگز از ابزار فلزی یا سیم ظرف‌شویی ساینده استفاده نکنید؛ قاشق و کفگیر چوبی یا سیلیکونی انتخاب امن‌تری هستند.\n\nهنگام پخت‌وپز، شعله را متوسط نگه دارید و از حرارت زیاد و خالی ماندن قابلمه روی آتش پرهیز کنید. گرمای شدید به‌مرور به پوشش نچسب آسیب می‌زند.\n\nبرای شست‌وشو، اجازه دهید قابلمه کامل خنک شود و بعد با اسفنج نرم و مایع ظرف‌شویی بشویید. شستن ناگهانی قابلمه داغ زیر آب سرد باعث افت سریع پوشش می‌شود.\n\nدر پایان، قابلمه‌ها را روی هم با فاصله قرار دهید یا از دستمال نرم بین آن‌ها استفاده کنید تا سطح نچسب خط نیفتد.",
            ],
            [
                'title' => 'لوازم ضروری سفر و پیک‌نیک خانوادگی',
                'tag' => 'سفر',
                'date_label' => '۲۸ آذر ۱۴۰۵ · سفر',
                'excerpt' => 'از کیف مسافرتی و سبد پیک‌نیک تا فلاسک و ظروف نگهدارنده؛ فهرست کوتاهی برای یک سفر راحت.',
                'image' => 'banner-picnic-set.webp',
                'read_time' => '۴ دقیقه مطالعه',
                'body' => "برای یک سفر یا پیک‌نیک خانوادگی، داشتن چند وسیله ساده تجربه سفر را خیلی راحت‌تر می‌کند. اول از همه یک کیف مسافرتی جادار و سبک انتخاب کنید که ضدآب باشد و وسایل شما را در برابر رطوبت محافظت کند.\n\nبرای غذا و نوشیدنی، فلاسک سفری و ظروف نگهدارنده درب‌دار ضروری‌اند. سبزیجات و میوه را در ظرف درب‌دار بگذارید و نوشیدنی‌ها را در فلاسک نگه دارید تا مدت بیشتری خنک یا گرم بمانند.\n\nست نظم‌دهنده چمدان هم کمک می‌کند لباس‌ها و وسایل کوچک مرتب بمانند و پیدا کردن هر وسیله راحت‌تر شود. سبد پیک‌نیک با ظروف و ابزار نیز برای سفرهای دسته‌جمعی گزینه‌ای کامل است.\n\nدر نهایت، کیسه زباله را فراموش نکنید و بعد از سفر طبیعت را همان‌طور تمیز که بود ترک کنید.",
            ],
        ];

        foreach ($articles as $i => $article) {
            Article::create($article + ['sort_order' => $i + 1, 'is_quick_link' => false, 'is_active' => true]);
        }
    }

    private function seedLinks(): void
    {
        $links = [
            // Header navigation
            ['nav_main', 'صفحه اصلی', '/'],
            ['nav_main', 'درباره ما', '/#about'],
            ['nav_main', 'پشتیبانی', '/#footer'],
            ['nav_main', 'رویه ارسال', '/#footer'],
            ['nav_main', 'برندها', '/#cats'],
            ['nav_main', 'وبلاگ', '/blog'],

            // Mobile drawer menu
            ['nav_drawer', 'صفحه اصلی', '/'],
            ['nav_drawer', 'دسته‌بندی محصولات', '/#cats'],
            ['nav_drawer', 'محصولات تخفیف‌دار', '/#discount'],
            ['nav_drawer', 'محصولات جدید', '/#new'],
            ['nav_drawer', 'درباره ما', '/#about'],
            ['nav_drawer', 'پشتیبانی', '/#footer'],
            ['nav_drawer', 'رویه ارسال', '/#footer'],
            ['nav_drawer', 'وبلاگ', '/blog'],

            // Footer — quick access
            ['footer_quick', 'صفحه اصلی', '/'],
            ['footer_quick', 'محصولات تخفیف‌دار', '/#discount'],
            ['footer_quick', 'محصولات جدید', '/#new'],
            ['footer_quick', 'دسته‌بندی‌ها', '/#cats'],
            ['footer_quick', 'وبلاگ', '/blog'],

            // Footer — customer services
            ['footer_service', 'رویه ارسال', '/#footer'],
            ['footer_service', 'شرایط بازگشت کالا', '/#footer'],
            ['footer_service', 'خرید اقساطی', '/#features'],
            ['footer_service', 'پرسش‌های متداول', '/#footer'],
            ['footer_service', 'پیگیری سفارش', '/track'],
        ];

        $order = [];
        foreach ($links as [$group, $title, $url]) {
            $order[$group] = ($order[$group] ?? 0) + 1;
            Link::create([
                'group' => $group, 'title' => $title, 'url' => $url,
                'sort_order' => $order[$group], 'is_active' => true,
            ]);
        }
    }
}
