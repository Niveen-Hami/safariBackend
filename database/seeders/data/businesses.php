<?php

// The types are meant to stay. The businesses are invented, phone numbers included: delete them before launch.
$t = fn (string $en, string $ar, string $ckb, string $kmr) => compact('en', 'ar', 'ckb', 'kmr');

return [

    'types' => [
        ['restaurant', 'eat', $t('Restaurant', 'مطعم', 'چێشتخانە', 'Xwaringeh')],
        ['cafe', 'eat', $t('Café', 'مقهى', 'کافێ', 'Qawexane')],
        ['sweets', 'eat', $t('Sweet shop', 'محل حلويات', 'شیرینیفرۆشی', 'Şîranîfiroş')],
        ['bakery', 'eat', $t('Bakery', 'مخبز', 'نانەواخانە', 'Firin')],
        ['hotel', 'stay', $t('Hotel', 'فندق', 'هوتێل', 'Otêl')],
        ['cabin', 'stay', $t('Cabin', 'شاليه', 'کابینە', 'Kabîn')],
        ['campsite', 'stay', $t('Campsite', 'مخيم', 'کەمپ', 'Kampgeh')],
        ['games-hall', 'play', $t('Games hall', 'صالة ترفيهية', 'هۆڵی یاری', 'Salona lîstikan')],
        ['boat-trips', 'play', $t('Boat trips', 'جولات بالقارب', 'گەشتی بەلەم', 'Gera bi qeyikê')],
        ['market', 'service', $t('Market', 'سوق', 'بازاڕ', 'Bazar')],
        ['pharmacy', 'service', $t('Pharmacy', 'صيدلية', 'دەرمانخانە', 'Dermanxane')],
        ['fuel', 'service', $t('Fuel station', 'محطة وقود', 'بەنزینخانە', 'Benzînxane')],
    ],

    // slug, type, governorate, position, price level, names, summary, ratings
    'businesses' => [
        ['demo-waterfall-grill', 'restaurant', 'erbil', 36.6345, 44.4452, 2, $t('Waterfall Grill (demo)', 'مشاوي الشلال (تجريبي)', 'برژاوی تاڤگە (تاقیکردنەوە)', 'Biraştina Sûlavê (ceribandin)'), $t('Grilled trout and kebab beside the water.', 'سمك مشوي وكباب بجانب الماء.', 'ماسی برژاو و کەباب لە تەنیشت ئاو.', 'Masiyê biraştî û kebab li kêleka avê.'), [5, 4, 5]],
        ['demo-canyon-bakery', 'bakery', 'erbil', 36.6300, 44.4510, 1, $t('Canyon Bakery (demo)', 'مخبز الوادي (تجريبي)', 'نانەواخانەی دۆڵ (تاقیکردنەوە)', 'Firina Gelî (ceribandin)'), $t('Hot flatbread from six in the morning.', 'خبز ساخن من السادسة صباحًا.', 'نانی گەرم لە شەشی بەیانییەوە.', 'Nanê germ ji şeşê sibê ve.'), [4]],
        ['demo-gali-hotel', 'hotel', 'erbil', 36.6210, 44.4700, 2, $t('Gali Hotel (demo)', 'فندق كلي (تجريبي)', 'هوتێلی گەلی (تاقیکردنەوە)', 'Otêla Gelî (ceribandin)'), $t('Family rooms with a balcony over the valley.', 'غرف عائلية بشرفة تطل على الوادي.', 'ژووری خێزانی بە باڵکۆنی ڕوو لە دۆڵ.', 'Odeyên malbatî bi balkoneke li ser gelî.'), [4, 3]],
        ['demo-citadel-sweets', 'sweets', 'erbil', 36.1902, 44.0110, 1, $t('Citadel Sweets (demo)', 'حلويات القلعة (تجريبي)', 'شیرینی قەڵا (تاقیکردنەوە)', 'Şîraniyên Kelehê (ceribandin)'), $t('Baklava and tea two minutes from the gate.', 'بقلاوة وشاي على بعد دقيقتين من البوابة.', 'پاقلاوە و چا، دوو خولەک لە دەروازەوە.', 'Baqlawa û çay, du deqe ji dergehî.'), [5, 5]],
        ['demo-lake-boats', 'boat-trips', 'sulaymaniyah', 35.9552, 44.9560, 2, $t('Lake Boats (demo)', 'قوارب البحيرة (تجريبي)', 'بەلەمی دەریاچە (تاقیکردنەوە)', 'Qeyikên Golê (ceribandin)'), $t('Half-hour rounds on the lake, life jackets included.', 'جولات نصف ساعة في البحيرة مع سترات نجاة.', 'گەشتی نیو کاتژمێری لە دەریاچە، لەگەڵ جلیقەی ڕزگاری.', 'Gerên nîv saetî li golê, bi êlegên rizgariyê.'), [4, 5]],
        ['demo-dukan-cabins', 'cabin', 'sulaymaniyah', 35.9490, 44.9610, 3, $t('Dukan Cabins (demo)', 'شاليهات دوكان (تجريبي)', 'کابینەکانی دوکان (تاقیکردنەوە)', 'Kabînên Dukanê (ceribandin)'), $t('Wooden cabins with a kitchen, right on the shore.', 'شاليهات خشبية بمطبخ على الشاطئ مباشرة.', 'کابینەی دارین بە چێشتخانەوە، ڕێک لە کەنار.', 'Kabînên darîn bi metbexê, rast li peravê.'), []],
        ['demo-bridge-cafe', 'cafe', 'duhok', 37.1378, 42.6955, 1, $t('Bridge Café (demo)', 'مقهى الجسر (تجريبي)', 'کافێی پرد (تاقیکردنەوە)', 'Qawexaneya Pirê (ceribandin)'), $t('Tea on the river bank, facing the old bridge.', 'شاي على ضفة النهر أمام الجسر القديم.', 'چا لە کەناری ڕووبار، بەرامبەر پردە کۆنەکە.', 'Çay li qeraxa çem, li hember pira kevn.'), [4]],
        ['demo-hawraman-games', 'games-hall', 'halabja', 35.1822, 45.9835, 1, $t('Hawraman Games Hall (demo)', 'صالة هورامان للألعاب (تجريبي)', 'هۆڵی یاری هەورامان (تاقیکردنەوە)', 'Salona Lîstikan a Hewraman (ceribandin)'), $t('Table football, billiards and a corner for small children.', 'كرة قدم طاولة وبلياردو وركن للأطفال.', 'تۆپی پێی سەر مێز و بیلیارد و گۆشەیەک بۆ منداڵان.', 'Fûtbola maseyê, bîlardo û quncikek ji bo zarokan.'), [3]],
    ],

];
