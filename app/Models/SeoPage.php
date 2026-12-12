<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SeoPage extends Model
{
    protected $fillable = [
        'page_key',
        'page_name',
        'route_url',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'meta_robots',
    ];

    public static function defaults(): array
    {
        return [
            [
                'page_key'         => 'home',
                'page_name'        => 'Home Page',
                'route_url'        => '/',
                'meta_title'       => 'GastroWellness - Ayurvedic & Gastro Healthcare',
                'meta_description' => 'Doctor-formulated Ayurvedic remedies for piles, fissure, fistula, acidity, and liver wellness from Centre for Piles and Fistula (CPF).',
                'meta_keywords'    => 'ayurveda, gastro care, piles treatment, fissure, fistula, liver detox, gastrowellness',
                'meta_robots'      => 'index, follow',
            ],
            [
                'page_key'         => 'shop',
                'page_name'        => 'Shop All Products',
                'route_url'        => '/shop',
                'meta_title'       => 'Shop Ayurvedic Gastro & Piles Remedies | GastroWellness',
                'meta_description' => 'Explore doctor-verified Ayurvedic treatments for piles, fissure, fistula, constipation, acidity, and liver care. Order online with fast delivery.',
                'meta_keywords'    => 'ayurvedic medicines, piles capsules, fissure ointment, liver syrup, gut health',
                'meta_robots'      => 'index, follow',
            ],
            [
                'page_key'         => 'blog',
                'page_name'        => 'Health Blogs Hub',
                'route_url'        => '/blog',
                'meta_title'       => 'Ayurvedic Gastro & Digestive Health Blogs | GastroWellness',
                'meta_description' => 'Read clinical Ayurvedic guides on piles, fissure, fistula, gut microbiome, acidity, and liver detox written by CPF medical specialists.',
                'meta_keywords'    => 'ayurvedic health blog, piles diet, fissure care tips, gut health articles',
                'meta_robots'      => 'index, follow',
            ],
            [
                'page_key'         => 'about',
                'page_name'        => 'About Us',
                'route_url'        => '/about',
                'meta_title'       => 'About Us - Gastro Wellness Pvt. Ltd. (CPF)',
                'meta_description' => 'Gastro Wellness Pvt. Ltd. brings 22+ years of clinical excellence from Centre for Piles and Fistula (CPF) with doctor-formulated Ayurvedic care.',
                'meta_keywords'    => 'about gastrowellness, cpf clinic, ayurvedic proctology, gastro specialists',
                'meta_robots'      => 'index, follow',
            ],
            [
                'page_key'         => 'profile',
                'page_name'        => 'Doctor / Clinic Profile',
                'route_url'        => '/profile',
                'meta_title'       => 'CPF Clinical Specialists & Doctor Profile | GastroWellness',
                'meta_description' => 'Meet our experienced Ayurvedic proctology and gastro specialists with 22+ years of non-surgical piles, fissure, and fistula care.',
                'meta_keywords'    => 'cpf doctors, ayurvedic proctologist, piles specialist india',
                'meta_robots'      => 'index, follow',
            ],
            [
                'page_key'         => 'contact',
                'page_name'        => 'Contact Us',
                'route_url'        => '/contact',
                'meta_title'       => 'Contact GastroWellness - Free Doctor Consultation',
                'meta_description' => 'Get in touch with GastroWellness & CPF gastro specialists for confidential Ayurvedic consultation, order support, and treatment guidance.',
                'meta_keywords'    => 'contact gastrowellness, piles consultation helpline, cpf clinic contact',
                'meta_robots'      => 'index, follow',
            ],
            [
                'page_key'         => 'faq',
                'page_name'        => 'FAQ (Frequently Asked Questions)',
                'route_url'        => '/faq',
                'meta_title'       => 'Frequently Asked Questions | GastroWellness',
                'meta_description' => 'Find answers about GastroWellness Ayurvedic remedies, dosage, shipping, COD availability, and non-surgical piles & digestive care.',
                'meta_keywords'    => 'gastrowellness faq, ayurvedic medicine dosage, order shipping faq',
                'meta_robots'      => 'index, follow',
            ],
            [
                'page_key'         => 'order.track',
                'page_name'        => 'Track Order Page',
                'route_url'        => '/track-order',
                'meta_title'       => 'Track Your Order | GastroWellness',
                'meta_description' => 'Track your GastroWellness Ayurvedic medicine order live using your order number, AWB tracking ID, or registered mobile number.',
                'meta_keywords'    => 'track order, gastrowellness shipment tracking, shiprocket tracking',
                'meta_robots'      => 'index, follow',
            ],
        ];
    }

    public static function ensureSeeded(): void
    {
        foreach (self::defaults() as $row) {
            self::firstOrCreate(['page_key' => $row['page_key']], $row);
        }
    }

    public static function cachedMap(): array
    {
        return Cache::rememberForever('seo_pages_map', function () {
            self::ensureSeeded();
            return self::all()->keyBy('page_key')->toArray();
        });
    }

    public static function clearCache(): void
    {
        Cache::forget('seo_pages_map');
    }
}
