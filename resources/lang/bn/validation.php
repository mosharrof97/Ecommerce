<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    */

    'required' => ':attribute ফিল্ডটি আবশ্যক।',
    'string' => ':attribute ফিল্ডটি অবশ্যই একটি টেক্সট স্ট্রিং হতে হবে।',
    'max' => ':attribute ফিল্ডটিতে :max টির বেশি অক্ষর থাকতে পারবে না।',
    'min' => ':attribute ফিল্ডটিতে কমপক্ষে :min টি অক্ষর থাকতে হবে।',
    'image' => ':attribute ফিল্ডটিতে একটি ছবি নির্বাচন করতে হবে।',
    'mimes' => ':attribute অবশ্যই এই ধরনের ফাইল হতে হবে: :values।',
    'array' => ':attribute ফিল্ডটি অবশ্যই একটি অ্যারে (Array) হতে হবে।',
    'numeric' => ':attribute ফিল্ডটি অবশ্যই একটি সংখ্যা হতে হবে।',
    'integer' => ':attribute ফিল্ডটি অবশ্যই একটি পূর্ণসংখ্যা হতে হবে।',
    'lte' => ':attribute ফিল্ডটির মান :value এর সমান বা কম হতে হবে।',
    'regex' => ':attribute এর ফরম্যাটটি সঠিক নয়।',
    'confirmed' => ':attribute এর নিশ্চিতকরণ মিলছে না।',
    'incorrect_current_password' => 'বর্তমান পাসওয়ার্ডটি ভুল।',

    'password' => [
        'letters' => ':attribute এ কমপক্ষে একটি বর্ণ (Letter) থাকতে হবে।',
        'mixed' => ':attribute এ বড় হাতের ও ছোট হাতের অক্ষরের মিশ্রণ থাকতে হবে।',
        'numbers' => ':attribute এ কমপক্ষে একটি সংখ্যা থাকতে হবে।',
        'symbols' => ':attribute এ কমপক্ষে একটি চিহ্ন/চিহ্নযুক্ত অক্ষর (Symbol) থাকতে হবে।',
        'uncompromised' => 'প্রদত্ত :attribute টি ডেটা লিকে পাওয়া গেছে। অনুগ্রহ করে অন্য একটি :attribute বেছে নিন।',
    ],

    'custom' => [
        'password' => [
            'confirmed' => 'পাসওয়ার্ডের নিশ্চিতকরণ মিলছে না।',
            'min' => 'পাসওয়ার্ড অবশ্যই কমপক্ষে :min অক্ষরের হতে হবে।',
            'symbols' => 'পাসওয়ার্ডে কমপক্ষে একটি বিশেষ চিহ্ন (Symbol) থাকতে হবে।',
        ],
        'phone' => [
            'regex' => 'ফোন নম্বরটিতে শুধুমাত্র সংখ্যা, স্পেস, হাইফেন এবং একটি ঐচ্ছিক + চিহ্ন থাকতে পারে।',
        ],
        'email' => [
            'unique' => 'এই ইমেইলটি ইতিমধ্যে নিবন্ধিত হয়েছে।',
        ],
        'status' => [
            'in' => 'নির্বাচিত স্ট্যাটাসটি গ্রহণযোগ্য নয়।',
        ],
    ],

    'attributes' => [

        // Admin profile
        'current_password' => 'বর্তমান পাসওয়ার্ড',
        'profile_image' => 'প্রোফাইল ছবি',

        // Vendor fields
        'name' => 'নাম',
        'email' => 'ইমেইল',
        'password' => 'পাসওয়ার্ড',
        'password_confirmation' => 'পাসওয়ার্ড নিশ্চিতকরণ',
        'phone' => 'ফোন নম্বর',
        'status' => 'স্ট্যাটাস',

        // Social links
        'type' => 'প্ল্যাটফর্মের ধরন',
        'platform' => 'প্ল্যাটফর্মের নাম',
        'link' => 'প্ল্যাটফর্মের লিংক',

        // Menu fields
        'title' => 'মেনুর শিরোনাম',
        'order_number' => 'ক্রমিক নম্বর',

        // Dynamic variants
        'variants.*.name' => 'ভেরিয়েন্টের নাম',
        'variants.*.price' => 'ভেরিয়েন্টের মূল্য',
        'variants.*.discount_price' => 'ভেরিয়েন্টের ছাড়ের মূল্য',
        'variants.*.stock' => 'ভেরিয়েন্টের স্টক',
        'variants.*.SKU' => 'ভেরিয়েন্টের SKU',
        'variants.*.barcode' => 'ভেরিয়েন্টের বারকোড',
        'variants.*.weight' => 'ভেরিয়েন্টের ওজন',
        'variants.*.dimensions' => 'ভেরিয়েন্টের মাত্রা',
        'variants.*.language_code' => 'ভেরিয়েন্টের ভাষা কোড',
        'variants.*.size_id' => 'ভেরিয়েন্টের সাইজ',
        'variants.*.color_id' => 'ভেরিয়েন্টের রং',

        // Attribute name
        'name' => 'অ্যাট্রিবিউটের নাম',

        // Attribute values
        'values.*' => 'অ্যাট্রিবিউট মান',
        ...array_combine(
            array_map(fn ($i) => "values.$i", range(0, 49)),
            array_map(fn ($i) => "অ্যাট্রিবিউট মান $i", range(0, 49))
        ),

        // Attribute value translations (English)
        'translations.en.*' => 'মান (ইংরেজি)',
        ...array_combine(
            array_map(fn ($i) => "translations.en.$i", range(0, 49)),
            array_map(fn ($i) => "মান (ইংরেজি) $i", range(0, 49))
        ),

        // Attribute value translations (Arabic)
        'translations.ar.*' => 'মান (আরবি)',
        ...array_combine(
            array_map(fn ($i) => "translations.ar.$i", range(0, 49)),
            array_map(fn ($i) => "মান (আরবি) $i", range(0, 49))
        ),

        // Attribute value translations (German)
        'translations.de.*' => 'মান (জার্মান)',
        ...array_combine(
            array_map(fn ($i) => "translations.de.$i", range(0, 49)),
            array_map(fn ($i) => "মান (জার্মান) $i", range(0, 49))
        ),

        // Attribute value translations (Spanish)
        'translations.es.*' => 'মান (স্প্যানিশ)',
        ...array_combine(
            array_map(fn ($i) => "translations.es.$i", range(0, 49)),
            array_map(fn ($i) => "মান (স্প্যানিশ) $i", range(0, 49))
        ),

        // Attribute value translations (Persian)
        'translations.fa.*' => 'মান (ফারসি)',
        ...array_combine(
            array_map(fn ($i) => "translations.fa.$i", range(0, 49)),
            array_map(fn ($i) => "মান (ফারসি) $i", range(0, 49))
        ),

        // Attribute value translations (French)
        'translations.fr.*' => 'মান (ফরাসি)',
        ...array_combine(
            array_map(fn ($i) => "translations.fr.$i", range(0, 49)),
            array_map(fn ($i) => "মান (ফরাসি) $i", range(0, 49))
        ),

        // Attribute value translations (Hindi)
        'translations.hi.*' => 'মান (হিন্দি)',
        ...array_combine(
            array_map(fn ($i) => "translations.hi.$i", range(0, 49)),
            array_map(fn ($i) => "মান (হিন্দি) $i", range(0, 49))
        ),

        // Attribute value translations (Indonesian)
        'translations.id.*' => 'মান (ইন্দোনেশীয়)',
        ...array_combine(
            array_map(fn ($i) => "translations.id.$i", range(0, 49)),
            array_map(fn ($i) => "মান (ইন্দোনেশীয়) $i", range(0, 49))
        ),

        // Attribute value translations (Italian)
        'translations.it.*' => 'মান (ইতালীয়)',
        ...array_combine(
            array_map(fn ($i) => "translations.it.$i", range(0, 49)),
            array_map(fn ($i) => "মান (ইতালীয়) $i", range(0, 49))
        ),

        // Attribute value translations (Japanese)
        'translations.ja.*' => 'মান (জাপানি)',
        ...array_combine(
            array_map(fn ($i) => "translations.ja.$i", range(0, 49)),
            array_map(fn ($i) => "মান (জাপানি) $i", range(0, 49))
        ),

        // Attribute value translations (Korean)
        'translations.ko.*' => 'মান (কোরিয়ান)',
        ...array_combine(
            array_map(fn ($i) => "translations.ko.$i", range(0, 49)),
            array_map(fn ($i) => "মান (কোরিয়ান) $i", range(0, 49))
        ),

        // Attribute value translations (Dutch)
        'translations.nl.*' => 'মান (ডাচ)',
        ...array_combine(
            array_map(fn ($i) => "translations.nl.$i", range(0, 49)),
            array_map(fn ($i) => "মান (ডাচ) $i", range(0, 49))
        ),

        // Attribute value translations (Polish)
        'translations.pl.*' => 'মান (পোলিশ)',
        ...array_combine(
            array_map(fn ($i) => "translations.pl.$i", range(0, 49)),
            array_map(fn ($i) => "মান (পোলিশ) $i", range(0, 49))
        ),

        // Attribute value translations (Portuguese)
        'translations.pt.*' => 'মান (পর্তুগিজ)',
        ...array_combine(
            array_map(fn ($i) => "translations.pt.$i", range(0, 49)),
            array_map(fn ($i) => "মান (পর্তুগিজ) $i", range(0, 49))
        ),

        // Attribute value translations (Russian)
        'translations.ru.*' => 'মান (রুশ)',
        ...array_combine(
            array_map(fn ($i) => "translations.ru.$i", range(0, 49)),
            array_map(fn ($i) => "মান (রুশ) $i", range(0, 49))
        ),

        // Attribute value translations (Thai)
        'translations.th.*' => 'মান (থাই)',
        ...array_combine(
            array_map(fn ($i) => "translations.th.$i", range(0, 49)),
            array_map(fn ($i) => "মান (থাই) $i", range(0, 49))
        ),

        // Attribute value translations (Turkish)
        'translations.tr.*' => 'মান (তুর্কি)',
        ...array_combine(
            array_map(fn ($i) => "translations.tr.$i", range(0, 49)),
            array_map(fn ($i) => "মান (তুর্কি) $i", range(0, 49))
        ),

        // Attribute value translations (Vietnamese)
        'translations.vi.*' => 'মান (ভিয়েতনামী)',
        ...array_combine(
            array_map(fn ($i) => "translations.vi.$i", range(0, 49)),
            array_map(fn ($i) => "মান (ভিয়েতনামী) $i", range(0, 49))
        ),

        // Attribute value translations (Chinese)
        'translations.zh.*' => 'মান (চীনা)',
        ...array_combine(
            array_map(fn ($i) => "translations.zh.$i", range(0, 49)),
            array_map(fn ($i) => "মান (চীনা) $i", range(0, 49))
        ),

        // English
        'translations.en.name' => 'নাম (ইংরেজি)',
        'translations.en.description' => 'বিবরণ (ইংরেজি)',
        'translations.en.image' => 'ছবি (ইংরেজি)',
        'translations.en.title' => 'শিরোনাম (ইংরেজি)',
        'translations.en.content' => 'বিষয়বস্তু (ইংরেজি)',
        'languages.en.title' => 'ব্যানারের শিরোনাম (ইংরেজি)',
        'languages.en.description' => 'ব্যানারের বিবরণ (ইংরেজি)',
        'languages.en.image' => 'ব্যানারের ছবি (ইংরেজি)',
        'languages.en.name' => 'প্ল্যাটফর্মের নাম (ইংরেজি)',
        'title.en' => 'শিরোনাম (ইংরেজি)',

        // Arabic
        'translations.ar.name' => 'নাম (আরবি)',
        'translations.ar.description' => 'বিবরণ (আরবি)',
        'translations.ar.image' => 'ছবি (আরবি)',
        'translations.ar.title' => 'শিরোনাম (আরবি)',
        'translations.ar.content' => 'বিষয়বস্তু (আরবি)',
        'languages.ar.title' => 'ব্যানারের শিরোনাম (আরবি)',
        'languages.ar.description' => 'ব্যানারের বিবরণ (আরবি)',
        'languages.ar.image' => 'ব্যানারের ছবি (আরবি)',
        'languages.ar.name' => 'প্ল্যাটফর্মের নাম (আরবি)',
        'title.ar' => 'শিরোনাম (আরবি)',

        // German
        'translations.de.name' => 'নাম (জার্মান)',
        'translations.de.description' => 'বিবরণ (জার্মান)',
        'translations.de.image' => 'ছবি (জার্মান)',
        'translations.de.title' => 'শিরোনাম (জার্মান)',
        'translations.de.content' => 'বিষয়বস্তু (জার্মান)',
        'languages.de.title' => 'ব্যানারের শিরোনাম (জার্মান)',
        'languages.de.description' => 'ব্যানারের বিবরণ (জার্মান)',
        'languages.de.image' => 'ব্যানারের ছবি (জার্মান)',
        'languages.de.name' => 'প্ল্যাটফর্মের নাম (জার্মান)',
        'title.de' => 'শিরোনাম (জার্মান)',

        // Spanish
        'translations.es.name' => 'নাম (স্প্যানিশ)',
        'translations.es.description' => 'বিবরণ (স্প্যানিশ)',
        'translations.es.image' => 'ছবি (স্প্যানিশ)',
        'translations.es.title' => 'শিরোনাম (স্প্যানিশ)',
        'translations.es.content' => 'বিষয়বস্তু (স্প্যানিশ)',
        'languages.es.title' => 'ব্যানারের শিরোনাম (স্প্যানিশ)',
        'languages.es.description' => 'ব্যানারের বিবরণ (স্প্যানিশ)',
        'languages.es.image' => 'ব্যানারের ছবি (স্প্যানিশ)',
        'languages.es.name' => 'প্ল্যাটফর্মের নাম (স্প্যানিশ)',
        'title.es' => 'শিরোনাম (স্প্যানিশ)',

        // Persian
        'translations.fa.name' => 'নাম (ফারসি)',
        'translations.fa.description' => 'বিবরণ (ফারসি)',
        'translations.fa.image' => 'ছবি (ফারসি)',
        'translations.fa.title' => 'শিরোনাম (ফারসি)',
        'translations.fa.content' => 'বিষয়বস্তু (ফারসি)',
        'languages.fa.title' => 'ব্যানারের শিরোনাম (ফারসি)',
        'languages.fa.description' => 'ব্যানারের বিবরণ (ফারসি)',
        'languages.fa.image' => 'ব্যানারের ছবি (ফারসি)',
        'languages.fa.name' => 'প্ল্যাটফর্মের নাম (ফারসি)',
        'title.fa' => 'শিরোনাম (ফারসি)',

        // French
        'translations.fr.name' => 'নাম (ফরাসি)',
        'translations.fr.description' => 'বিবরণ (ফরাসি)',
        'translations.fr.image' => 'ছবি (ফরাসি)',
        'translations.fr.title' => 'শিরোনাম (ফরাসি)',
        'translations.fr.content' => 'বিষয়বস্তু (ফরাসি)',
        'languages.fr.title' => 'ব্যানারের শিরোনাম (ফরাসি)',
        'languages.fr.description' => 'ব্যানারের বিবরণ (ফরাসি)',
        'languages.fr.image' => 'ব্যানারের ছবি (ফরাসি)',
        'languages.fr.name' => 'প্ল্যাটফর্মের নাম (ফরাসি)',
        'title.fr' => 'শিরোনাম (ফরাসি)',

        // Hindi
        'translations.hi.name' => 'নাম (হিন্দি)',
        'translations.hi.description' => 'বিবরণ (হিন্দি)',
        'translations.hi.image' => 'ছবি (হিন্দি)',
        'translations.hi.title' => 'শিরোনাম (হিন্দি)',
        'translations.hi.content' => 'বিষয়বস্তু (হিন্দি)',
        'languages.hi.title' => 'ব্যানারের শিরোনাম (হিন্দি)',
        'languages.hi.description' => 'ব্যানারের বিবরণ (হিন্দি)',
        'languages.hi.image' => 'ব্যানারের ছবি (হিন্দি)',
        'languages.hi.name' => 'প্ল্যাটফর্মের নাম (হিন্দি)',
        'title.hi' => 'শিরোনাম (হিন্দি)',

        // Indonesian
        'translations.id.name' => 'নাম (ইন্দোনেশীয়)',
        'translations.id.description' => 'বিবরণ (ইন্দোনেশীয়)',
        'translations.id.image' => 'ছবি (ইন্দোনেশীয়)',
        'translations.id.title' => 'শিরোনাম (ইন্দোনেশীয়)',
        'translations.id.content' => 'বিষয়বস্তু (ইন্দোনেশীয়)',
        'languages.id.title' => 'ব্যানারের শিরোনাম (ইন্দোনেশীয়)',
        'languages.id.description' => 'ব্যানারের বিবরণ (ইন্দোনেশীয়)',
        'languages.id.image' => 'ব্যানারের ছবি (ইন্দোনেশীয়)',
        'languages.id.name' => 'প্ল্যাটফর্মের নাম (ইন্দোনেশীয়)',
        'title.id' => 'শিরোনাম (ইন্দোনেশীয়)',

        // Italian
        'translations.it.name' => 'নাম (ইতালীয়)',
        'translations.it.description' => 'বিবরণ (ইতালীয়)',
        'translations.it.image' => 'ছবি (ইতালীয়)',
        'translations.it.title' => 'শিরোনাম (ইতালীয়)',
        'translations.it.content' => 'বিষয়বস্তু (ইতালীয়)',
        'languages.it.title' => 'ব্যানারের শিরোনাম (ইতালীয়)',
        'languages.it.description' => 'ব্যানারের বিবরণ (ইতালীয়)',
        'languages.it.image' => 'ব্যানারের ছবি (ইতালীয়)',
        'languages.it.name' => 'প্ল্যাটফর্মের নাম (ইতালীয়)',
        'title.it' => 'শিরোনাম (ইতালীয়)',

        // Japanese
        'translations.ja.name' => 'নাম (জাপানি)',
        'translations.ja.description' => 'বিবরণ (জাপানি)',
        'translations.ja.image' => 'ছবি (জাপানি)',
        'translations.ja.title' => 'শিরোনাম (জাপানি)',
        'translations.ja.content' => 'বিষয়বস্তু (জাপানি)',
        'languages.ja.title' => 'ব্যানারের শিরোনাম (জাপানি)',
        'languages.ja.description' => 'ব্যানারের বিবরণ (জাপানি)',
        'languages.ja.image' => 'ব্যানারের ছবি (জাপানি)',
        'languages.ja.name' => 'প্ল্যাটফর্মের নাম (জাপানি)',
        'title.ja' => 'শিরোনাম (জাপানি)',

        // Korean
        'translations.ko.name' => 'নাম (কোরিয়ান)',
        'translations.ko.description' => 'বিবরণ (কোরিয়ান)',
        'translations.ko.image' => 'ছবি (কোরিয়ান)',
        'translations.ko.title' => 'শিরোনাম (কোরিয়ান)',
        'translations.ko.content' => 'বিষয়বস্তু (কোরিয়ান)',
        'languages.ko.title' => 'ব্যানারের শিরোনাম (কোরিয়ান)',
        'languages.ko.description' => 'ব্যানারের বিবরণ (কোরিয়ান)',
        'languages.ko.image' => 'ব্যানারের ছবি (কোরিয়ান)',
        'languages.ko.name' => 'প্ল্যাটফর্মের নাম (কোরিয়ান)',
        'title.ko' => 'শিরোনাম (কোরিয়ান)',

        // Dutch
        'translations.nl.name' => 'নাম (ডাচ)',
        'translations.nl.description' => 'বিবরণ (ডাচ)',
        'translations.nl.image' => 'ছবি (ডাচ)',
        'translations.nl.title' => 'শিরোনাম (ডাচ)',
        'translations.nl.content' => 'বিষয়বস্তু (ডাচ)',
        'languages.nl.title' => 'ব্যানারের শিরোনাম (ডাচ)',
        'languages.nl.description' => 'ব্যানারের বিবরণ (ডাচ)',
        'languages.nl.image' => 'ব্যানারের ছবি (ডাচ)',
        'languages.nl.name' => 'প্ল্যাটফর্মের নাম (ডাচ)',
        'title.nl' => 'শিরোনাম (ডাচ)',

        // Polish
        'translations.pl.name' => 'নাম (পোলিশ)',
        'translations.pl.description' => 'বিবরণ (পোলিশ)',
        'translations.pl.image' => 'ছবি (পোলিশ)',
        'translations.pl.title' => 'শিরোনাম (পোলিশ)',
        'translations.pl.content' => 'বিষয়বস্তু (পোলিশ)',
        'languages.pl.title' => 'ব্যানারের শিরোনাম (পোলিশ)',
        'languages.pl.description' => 'ব্যানারের বিবরণ (পোলিশ)',
        'languages.pl.image' => 'ব্যানারের ছবি (পোলিশ)',
        'languages.pl.name' => 'প্ল্যাটফর্মের নাম (পোলিশ)',
        'title.pl' => 'শিরোনাম (পোলিশ)',

        // Portuguese
        'translations.pt.name' => 'নাম (পর্তুগিজ)',
        'translations.pt.description' => 'বিবরণ (পর্তুগিজ)',
        'translations.pt.image' => 'ছবি (পর্তুগিজ)',
        'translations.pt.title' => 'শিরোনাম (পর্তুগিজ)',
        'translations.pt.content' => 'বিষয়বস্তু (পর্তুগিজ)',
        'languages.pt.title' => 'ব্যানারের শিরোনাম (পর্তুগিজ)',
        'languages.pt.description' => 'ব্যানারের বিবরণ (পর্তুগিজ)',
        'languages.pt.image' => 'ব্যানারের ছবি (পর্তুগিজ)',
        'languages.pt.name' => 'প্ল্যাটফর্মের নাম (পর্তুগিজ)',
        'title.pt' => 'শিরোনাম (পর্তুগিজ)',

        // Russian
        'translations.ru.name' => 'নাম (রুশ)',
        'translations.ru.description' => 'বিবরণ (রুশ)',
        'translations.ru.image' => 'ছবি (রুশ)',
        'translations.ru.title' => 'শিরোনাম (রুশ)',
        'translations.ru.content' => 'বিষয়বস্তু (রুশ)',
        'languages.ru.title' => 'ব্যানারের শিরোনাম (রুশ)',
        'languages.ru.description' => 'ব্যানারের বিবরণ (রুশ)',
        'languages.ru.image' => 'ব্যানারের ছবি (রুশ)',
        'languages.ru.name' => 'প্ল্যাটফর্মের নাম (রুশ)',
        'title.ru' => 'শিরোনাম (রুশ)',

        // Thai
        'translations.th.name' => 'নাম (থাই)',
        'translations.th.description' => 'বিবরণ (থাই)',
        'translations.th.image' => 'ছবি (থাই)',
        'translations.th.title' => 'শিরোনাম (থাই)',
        'translations.th.content' => 'বিষয়বস্তু (থাই)',
        'languages.th.title' => 'ব্যানারের শিরোনাম (থাই)',
        'languages.th.description' => 'ব্যানারের বিবরণ (থাই)',
        'languages.th.image' => 'ব্যানারের ছবি (থাই)',
        'languages.th.name' => 'প্ল্যাটফর্মের নাম (থাই)',
        'title.th' => 'শিরোনাম (থাই)',

        // Turkish
        'translations.tr.name' => 'নাম (তুর্কি)',
        'translations.tr.description' => 'বিবরণ (তুর্কি)',
        'translations.tr.image' => 'ছবি (তুর্কি)',
        'translations.tr.title' => 'শিরোনাম (তুর্কি)',
        'translations.tr.content' => 'বিষয়বস্তু (তুর্কি)',
        'languages.tr.title' => 'ব্যানারের শিরোনাম (তুর্কি)',
        'languages.tr.description' => 'ব্যানারের বিবরণ (তুর্কি)',
        'languages.tr.image' => 'ব্যানারের ছবি (তুর্কি)',
        'languages.tr.name' => 'প্ল্যাটফর্মের নাম (তুর্কি)',
        'title.tr' => 'শিরোনাম (তুর্কি)',

        // Vietnamese
        'translations.vi.name' => 'নাম (ভিয়েতনামী)',
        'translations.vi.description' => 'বিবরণ (ভিয়েতনামী)',
        'translations.vi.image' => 'ছবি (ভিয়েতনামী)',
        'translations.vi.title' => 'শিরোনাম (ভিয়েতনামী)',
        'translations.vi.content' => 'বিষয়বস্তু (ভিয়েতনামী)',
        'languages.vi.title' => 'ব্যানারের শিরোনাম (ভিয়েতনামী)',
        'languages.vi.description' => 'ব্যানারের বিবরণ (ভিয়েতনামী)',
        'languages.vi.image' => 'ব্যানারের ছবি (ভিয়েতনামী)',
        'languages.vi.name' => 'প্ল্যাটফর্মের নাম (ভিয়েতনামী)',
        'title.vi' => 'শিরোনাম (ভিয়েতনামী)',

        // Chinese
        'translations.zh.name' => 'নাম (চীনা)',
        'translations.zh.description' => 'বিবরণ (চীনা)',
        'translations.zh.image' => 'ছবি (চীনা)',
        'translations.zh.title' => 'শিরোনাম (চীনা)',
        'translations.zh.content' => 'বিষয়বস্তু (চীনা)',
        'languages.zh.title' => 'ব্যানারের শিরোনাম (চীনা)',
        'languages.zh.description' => 'ব্যানারের বিবরণ (চীনা)',
        'languages.zh.image' => 'ব্যানারের ছবি (চীনা)',
        'languages.zh.name' => 'প্ল্যাটফর্মের নাম (চীনা)',
        'title.zh' => 'শিরোনাম (চীনা)',
    ],
];