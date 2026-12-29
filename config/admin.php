<?php

use App\Models\Article;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Feature;
use App\Models\Link;
use App\Models\Product;
use App\Models\Tab;

return [

    'resources' => [
        'products' => [
            'label' => 'محصولات',
            'singular' => 'محصول',
            'model' => Product::class,
            'title_field' => 'name',
            'order' => 'sort_order',
            'fields' => [
                'name' => ['label' => 'نام محصول', 'type' => 'text', 'required' => true],
                'category_id' => ['label' => 'دسته‌بندی', 'type' => 'relation', 'model' => Category::class],
                'tab_id' => ['label' => 'تب محصولات جدید (اختیاری)', 'type' => 'relation', 'model' => Tab::class],
                'meta' => ['label' => 'مشخصات کوتاه (مثل ۱۲ تکه · درب آب‌بند)', 'type' => 'text'],
                'image' => ['label' => 'عکس محصول', 'type' => 'image'],
                'contain' => ['label' => 'نمایش کامل عکس (بدون برش)', 'type' => 'bool'],
                'price' => ['label' => 'قیمت (تومان)', 'type' => 'money', 'required' => true],
                'old_price' => ['label' => 'قیمت قبل از تخفیف', 'type' => 'money'],
                'stock' => ['label' => 'موجودی', 'type' => 'number'],
                'rating' => ['label' => 'امتیاز کاربران (۰ تا ۵، مثل ۴٫۸)', 'type' => 'rating'],
                'description' => ['label' => 'توضیح', 'type' => 'textarea'],
                'is_amazing' => ['label' => 'در بخش محصولات تخفیف‌دار', 'type' => 'bool'],
                'sort_order' => ['label' => 'ترتیب', 'type' => 'number'],
                'is_active' => ['label' => 'نمایش در سایت', 'type' => 'bool'],
            ],
        ],
        'categories' => [
            'label' => 'دسته‌بندی‌ها',
            'singular' => 'دسته',
            'model' => Category::class,
            'title_field' => 'name',
            'order' => 'sort_order',
            'fields' => [
                'name' => ['label' => 'نام', 'type' => 'text', 'required' => true],
                'subtitle' => ['label' => 'زیرنویس', 'type' => 'text'],
                'image' => ['label' => 'عکس', 'type' => 'image'],
                'sort_order' => ['label' => 'ترتیب', 'type' => 'number'],
                'is_active' => ['label' => 'نمایش در سایت', 'type' => 'bool'],
            ],
        ],
        'tabs' => [
            'label' => 'تب‌های محصولات جدید',
            'singular' => 'تب',
            'model' => Tab::class,
            'title_field' => 'title',
            'order' => 'sort_order',
            'fields' => [
                'title' => ['label' => 'عنوان تب (مثل نظم‌دهنده)', 'type' => 'text', 'required' => true],
                'sort_order' => ['label' => 'ترتیب', 'type' => 'number'],
                'is_active' => ['label' => 'نمایش در سایت', 'type' => 'bool'],
            ],
        ],
        'banners' => [
            'label' => 'بنرهای تبلیغاتی',
            'singular' => 'بنر',
            'model' => Banner::class,
            'title_field' => 'title',
            'order' => 'sort_order',
            'fields' => [
                'title' => ['label' => 'عنوان', 'type' => 'text', 'required' => true],
                'subtitle' => ['label' => 'متن', 'type' => 'text', 'required' => true],
                'cta_label' => ['label' => 'متن دکمه', 'type' => 'text'],
                'link' => ['label' => 'لینک دکمه (مثل /product/12 یا /shop)', 'type' => 'text'],
                'image' => ['label' => 'عکس', 'type' => 'image'],
                'theme' => ['label' => 'رنگ زمینه', 'type' => 'select', 'options' => Banner::THEMES],
                'sort_order' => ['label' => 'ترتیب', 'type' => 'number'],
                'is_active' => ['label' => 'نمایش', 'type' => 'bool'],
            ],
        ],
        'features' => [
            'label' => 'مزیت‌ها (نوار ویژگی‌ها)',
            'singular' => 'مزیت',
            'model' => Feature::class,
            'title_field' => 'title',
            'order' => 'sort_order',
            'fields' => [
                'icon' => ['label' => 'نماد', 'type' => 'select', 'options' => Feature::ICONS],
                'title' => ['label' => 'عنوان', 'type' => 'text', 'required' => true],
                'subtitle' => ['label' => 'زیرنویس', 'type' => 'text', 'required' => true],
                'sort_order' => ['label' => 'ترتیب', 'type' => 'number'],
                'is_active' => ['label' => 'نمایش', 'type' => 'bool'],
            ],
        ],
        'articles' => [
            'label' => 'مقالات وبلاگ',
            'singular' => 'مقاله',
            'model' => Article::class,
            'title_field' => 'title',
            'order' => 'sort_order',
            'fields' => [
                'title' => ['label' => 'عنوان', 'type' => 'text', 'required' => true],
                'tag' => ['label' => 'برچسب (مثل راهنمای خرید)', 'type' => 'text'],
                'date_label' => ['label' => 'تاریخ و برچسب (مثل ۵ دی ۱۴۰۵ · راهنمای خرید)', 'type' => 'text'],
                'excerpt' => ['label' => 'خلاصه', 'type' => 'textarea'],
                'body' => ['label' => 'متن کامل مقاله', 'type' => 'textarea'],
                'image' => ['label' => 'عکس', 'type' => 'image'],
                'read_time' => ['label' => 'زمان مطالعه (مثل ۵ دقیقه مطالعه)', 'type' => 'text'],
                'sort_order' => ['label' => 'ترتیب', 'type' => 'number'],
                'is_active' => ['label' => 'نمایش در سایت', 'type' => 'bool'],
            ],
        ],
        'links' => [
            'label' => 'لینک‌های سایت',
            'singular' => 'لینک',
            'model' => Link::class,
            'title_field' => 'title',
            'order' => 'sort_order',
            'fields' => [
                'group' => ['label' => 'محل نمایش', 'type' => 'select', 'options' => Link::GROUPS],
                'title' => ['label' => 'عنوان', 'type' => 'text', 'required' => true],
                'url' => ['label' => 'آدرس مقصد (مثل /blog یا /#about یا /shop?q=قابلمه)', 'type' => 'text', 'required' => true],
                'sort_order' => ['label' => 'ترتیب', 'type' => 'number'],
                'is_active' => ['label' => 'نمایش در سایت', 'type' => 'bool'],
            ],
        ],
    ],

    'setting_groups' => [
        'general' => [
            'label' => 'اطلاعات فروشگاه',
            'fields' => [
                'site_name' => ['label' => 'نام فروشگاه', 'type' => 'text'],
                'site_title' => ['label' => 'عنوان صفحه', 'type' => 'text'],
                'default_description' => ['label' => 'توضیح متای صفحه', 'type' => 'textarea'],
                'search_placeholder' => ['label' => 'متن راهنمای جست‌وجو', 'type' => 'text'],
            ],
        ],
        'contact' => [
            'label' => 'تماس و نشانی',
            'fields' => [
                'phone_link' => ['label' => 'شماره برای تماس (مثل 982191008877+)', 'type' => 'text'],
                'phone_display' => ['label' => 'شماره برای نمایش', 'type' => 'text'],
                'phone_note' => ['label' => 'متن زیر شماره تلفن هدر', 'type' => 'text'],
                'address' => ['label' => 'نشانی', 'type' => 'text'],
                'email' => ['label' => 'ایمیل', 'type' => 'text'],
                'hours' => ['label' => 'ساعات کاری', 'type' => 'text'],
            ],
        ],
        'hero' => [
            'label' => 'هیرو',
            'fields' => [
                'hero_tag' => ['label' => 'برچسب بالای عنوان', 'type' => 'text'],
                'hero_ln1' => ['label' => 'عنوان — سطر ۱', 'type' => 'text'],
                'hero_ln2' => ['label' => 'عنوان — سطر ۲', 'type' => 'text'],
                'hero_text' => ['label' => 'متن زیر عنوان', 'type' => 'textarea'],
                'hero_cta1' => ['label' => 'دکمه ۱ — متن', 'type' => 'text'],
                'hero_cta1_link' => ['label' => 'دکمه ۱ — لینک', 'type' => 'text'],
                'hero_cta2' => ['label' => 'دکمه ۲ — متن', 'type' => 'text'],
                'hero_cta2_link' => ['label' => 'دکمه ۲ — لینک', 'type' => 'text'],
                'hero_stat1_b' => ['label' => 'آمار ۱ — عدد', 'type' => 'text'],
                'hero_stat1_t' => ['label' => 'آمار ۱ — متن', 'type' => 'text'],
                'hero_stat2_b' => ['label' => 'آمار ۲ — عدد', 'type' => 'text'],
                'hero_stat2_t' => ['label' => 'آمار ۲ — متن', 'type' => 'text'],
                'hero_stat3_b' => ['label' => 'آمار ۳ — عدد', 'type' => 'text'],
                'hero_stat3_t' => ['label' => 'آمار ۳ — متن', 'type' => 'text'],
                'hero_chip_b' => ['label' => 'کارت روی عکس — عنوان', 'type' => 'text'],
                'hero_chip_t' => ['label' => 'کارت روی عکس — متن', 'type' => 'text'],
                'hero_img_alt' => ['label' => 'توضیح عکس هیرو', 'type' => 'text'],
            ],
        ],
        'cats' => [
            'label' => 'بخش دسته‌بندی‌ها',
            'fields' => [
                'cats_title' => ['label' => 'عنوان', 'type' => 'text'],
                'cats_sub' => ['label' => 'متن زیر عنوان', 'type' => 'textarea'],
            ],
        ],
        'discount' => [
            'label' => 'بخش محصولات تخفیف‌دار',
            'fields' => [
                'discount_title' => ['label' => 'عنوان کارت (هر خط یک سطر)', 'type' => 'textarea'],
                'discount_note' => ['label' => 'متن زیر عنوان', 'type' => 'text'],
                'countdown_days' => ['label' => 'تعداد روز شمارش معکوس (از امروز)', 'type' => 'text'],
                'discount_more' => ['label' => 'متن لینک مشاهده همه', 'type' => 'text'],
            ],
        ],
        'newblock' => [
            'label' => 'بخش محصولات جدید',
            'fields' => [
                'new_title' => ['label' => 'عنوان', 'type' => 'text'],
                'new_text' => ['label' => 'متن', 'type' => 'textarea'],
                'new_more' => ['label' => 'متن لینک مشاهده همه', 'type' => 'text'],
            ],
        ],
        'blog' => [
            'label' => 'وبلاگ',
            'fields' => [
                'blog_title' => ['label' => 'عنوان صفحه وبلاگ', 'type' => 'text'],
                'blog_sub' => ['label' => 'متن زیر عنوان', 'type' => 'text'],
            ],
        ],
        'footer' => [
            'label' => 'فوتر و خبرنامه',
            'fields' => [
                'footer_about' => ['label' => 'معرفی در فوتر', 'type' => 'textarea'],
                'newsletter_title' => ['label' => 'خبرنامه — عنوان', 'type' => 'text'],
                'newsletter_text' => ['label' => 'خبرنامه — متن', 'type' => 'text'],
                'newsletter_placeholder' => ['label' => 'خبرنامه — متن راهنمای ایمیل', 'type' => 'text'],
                'newsletter_button' => ['label' => 'خبرنامه — متن دکمه', 'type' => 'text'],
                'newsletter_success' => ['label' => 'خبرنامه — پیام تشکر', 'type' => 'text'],
                'badge1' => ['label' => 'نماد ۱ (فوتر)', 'type' => 'text'],
                'badge2' => ['label' => 'نماد ۲ (فوتر)', 'type' => 'text'],
                'badge3' => ['label' => 'نماد ۳ (فوتر)', 'type' => 'text'],
                'copyright' => ['label' => 'کپی‌رایت', 'type' => 'text'],
            ],
        ],
        'shop' => [
            'label' => 'فروش و ارسال',
            'fields' => [
                'shipping_cost' => ['label' => 'هزینهٔ ارسال (تومان)', 'type' => 'text'],
                'free_shipping_from' => ['label' => 'ارسال رایگان از (تومان)', 'type' => 'text'],
                'free_shipping_note' => ['label' => 'یادداشت ارسال رایگان', 'type' => 'text'],
                'checkout_note' => ['label' => 'یادداشت صفحهٔ ثبت سفارش', 'type' => 'text'],
                'order_success_text' => ['label' => 'متن صفحهٔ موفقیت سفارش', 'type' => 'text'],
            ],
        ],
    ],
];
