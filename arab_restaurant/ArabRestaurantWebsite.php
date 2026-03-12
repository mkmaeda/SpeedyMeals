<?php

session_start();

// Language (EN)
if (!isset($_SESSION['lang'])) $_SESSION['lang'] = 'en';
if (isset($_GET['lang']) && in_array($_GET['lang'], ['en', 'ar'])) {
    $_SESSION['lang'] = $_GET['lang'];
    header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
    exit;
}
$lang = $_SESSION['lang'];
$isAr = ($lang === 'ar');
$dir  = $isAr ? 'rtl' : 'ltr';
$langToggleUrl = '?lang=' . ($isAr ? 'en' : 'ar');

// Translation to AR
$t = [
  'en' => [
    'site_name'    => 'SpeedyMeals',
    'tagline'      => 'Oriental Cuisine',
    'nav_menu'     => 'Menu',
    'nav_upload'   => 'Add Photos',
    'nav_order'    => 'Order',
    'nav_contact'  => 'Contact',
    'hero_badge'   => 'Oriental Cuisine · Authentic Filipino Flavors',
    'hero_title'   => 'Fast. <span>Delicious.</span> Always Fresh.',
    'hero_sub'     => 'From silog breakfasts to broasted chicken, soupy specials to seafood — we serve the flavors you love, fast.',
    'hero_btn'     => 'See Full Menu',
    'hero_btn2'    => 'Order Now',
    'menu_eye'     => 'Explore',
    'menu_title'   => 'Our Menu',
    'menu_sub'     => 'All meals served fresh — most come with a cup of rice',
    'allergen_msg' => '<strong>Allergen Notice:</strong> Some dishes may contain allergens. Please inform our staff if you have any allergies. Use the allergen icons on each dish to identify potential allergens.',
    'upload_eye'   => 'Gallery',
    'upload_title' => 'Add Your Food Photos',
    'upload_sub'   => 'Upload images for the hero banner and individual menu items',
    'upload_note'  => '<strong>How it works:</strong> Images are loaded live in your browser for preview. To make images permanent, place the uploaded files in the <code>images/</code> folder and update the filenames in the PHP menu data.',
    'upload_hero_label' => 'Hero Background Image',
    'upload_hero_hint'  => '📷 Click to upload a hero banner photo',
    'order_eye'    => 'Ready to Eat?',
    'order_title'  => 'Place Your Order',
    'order_sub'    => 'Fill out the form and we\'ll prepare your order',
    'contact_eye'  => 'Reach Us',
    'contact_title'=> 'Contact Us',
    'contact_sub'  => 'We\'d love to hear from you',
    'fname'        => 'Full Name',
    'phone'        => 'Phone Number',
    'email'        => 'Email Address',
    'items'        => 'Items to Order',
    'notes'        => 'Special Requests',
    'submit'       => 'Submit Order',
    'follow'       => 'Follow Us',
    'address'      => 'Find Us',
    'hours'        => 'Hours',
    'footer'       => '© 2026 SpeedyMeals. All rights reserved.',
    'success_msg'  => '✓ Order received! We\'ll get back to you soon.',
    'error_msg'    => '✗ Please fill in Name, Phone and Items.',
    'toggle_lang'  => 'عربي',
    'sr'           => 'SR',
  ],
  'ar' => [
    'site_name'    => 'سبيدي ميلز',
    'tagline'      => 'مطبخ شرقي',
    'nav_menu'     => 'القائمة',
    'nav_upload'   => 'أضف صوراً',
    'nav_order'    => 'اطلب',
    'nav_contact'  => 'اتصل بنا',
    'hero_badge'   => 'مطبخ شرقي · نكهات فلبينية أصيلة',
    'hero_title'   => 'سريع. <span>لذيذ.</span> طازج دائماً.',
    'hero_sub'     => 'من وجبات السيلوج إلى الدجاج المحمّر، ومن الشوربات إلى المأكولات البحرية — نقدم لك النكهات التي تحبها بسرعة.',
    'hero_btn'     => 'عرض القائمة',
    'hero_btn2'    => 'اطلب الآن',
    'menu_eye'     => 'استكشف',
    'menu_title'   => 'قائمتنا',
    'menu_sub'     => 'جميع الوجبات طازجة — معظمها يُقدَّم مع كوب أرز',
    'allergen_msg' => '<strong>تنبيه الحساسية:</strong> قد تحتوي بعض الأطباق على مواد مسببة للحساسية. يُرجى إعلام الموظفين إذا كان لديك أي حساسية.',
    'upload_eye'   => 'معرض الصور',
    'upload_title' => 'أضف صور الطعام',
    'upload_sub'   => 'ارفع صوراً للخلفية الرئيسية وعناصر القائمة',
    'upload_note'  => '<strong>كيف يعمل:</strong> تُحمَّل الصور مباشرة في المتصفح للمعاينة. لجعل الصور دائمة، ضع الملفات في مجلد <code>images/</code> وحدّث أسماء الملفات في بيانات PHP.',
    'upload_hero_label' => 'صورة الخلفية الرئيسية',
    'upload_hero_hint'  => '📷 انقر لرفع صورة البانر الرئيسي',
    'order_eye'    => 'جاهز للطلب؟',
    'order_title'  => 'قدّم طلبك',
    'order_sub'    => 'أكمل النموذج وسنجهّز طلبك',
    'contact_eye'  => 'تواصل معنا',
    'contact_title'=> 'اتصل بنا',
    'contact_sub'  => 'يسعدنا التواصل معك',
    'fname'        => 'الاسم الكامل',
    'phone'        => 'رقم الهاتف',
    'email'        => 'البريد الإلكتروني',
    'items'        => 'الأصناف المطلوبة',
    'notes'        => 'طلبات خاصة',
    'submit'       => 'إرسال الطلب',
    'follow'       => 'تابعونا',
    'address'      => 'موقعنا',
    'hours'        => 'ساعات العمل',
    'footer'       => '© ٢٠٢٦ سبيدي ميلز. جميع الحقوق محفوظة.',
    'success_msg'  => '✓ تم استلام طلبك! سنتواصل معك قريباً.',
    'error_msg'    => '✗ يرجى ملء الاسم والهاتف والأصناف.',
    'toggle_lang'  => 'English',
    'sr'           => 'ر.س',
  ],
];
$tr = $t[$lang];

$menu = [

  'breakfast' => [
    ['AB1', 'TapSilog',   'تاب سيلوج',  'SR20', '456 Cal', ['Egg','Soya'],          ''],
    ['AB2', 'LongSiLog',  'لونج سيلوج', 'SR20', '516 Cal', ['Egg','Soya'],          ''],
    ['AB3', 'BangSiLog',  'بانج سيلوج', 'SR20', '492 Cal', ['Egg','Sulphite'],      ''],
    ['AB4', 'LumpSiLog',  'لامب سيلوج', 'SR18', '407 Cal', ['Egg','Gluten'],        ''],
    ['AB5', 'TorSiLog',   'تور سيلوج',  'SR18', '378 Cal', ['Egg'],                 ''],
  ],

  'snacks' => [
    ['AS1', 'Pancit Bihon',      'بانسيت بيهون',    'SR20', '632 Cal', ['Crustacean','Egg','Gluten','Soya'], ''],
    ['AS2', 'Pancit Canton',     'بانسيت كانتون',   'SR20', '350 Cal', ['Crustacean','Egg','Gluten','Soya'], ''],
    ['AS3', 'Pancit Mix',        'بانسيت مكس',      'SR20', '491 Cal', ['Crustacean','Egg','Gluten','Soya'], ''],
    ['AS4', 'Chicken Chow Mein', 'تشاو مين دجاج',   'SR20', '513 Cal', ['Egg','Gluten','Soya'],              ''],
    ['AS5', 'Beef Lo Mein',      'لو مين لحم',      'SR20', '678 Cal', ['Egg','Gluten','Soya'],              ''],
    ['AS6', 'Beef Mami',         'بيف مامي',        'SR15', '345 Cal', ['Egg','Gluten'],                     ''],
    ['AS7', 'Chicken Mami',      'تشيكن مامي',      'SR15', '233 Cal', ['Egg','Gluten'],                     ''],
    ['AS8', 'Creamy Lomi',       'كريمي لومي',      'SR15', '636 Cal', ['Crustacean','Egg','Gluten','Sulphite'], ''],
  ],

  'broasted' => [
    ['BC1', 'Broast Regular',    'برويست عادي',          'SR22', '925 Cal',  ['Gluten'], ''],
    ['BC2', 'Broast Hot & Spicy','برويست حار وحريف',     'SR25', '1025 Cal', ['Gluten'], ''],
    ['BC3', 'Broast Igado',      'برويست إيغادو',        'SR22', '762 Cal',  ['Gluten','Soya'], ''],
    ['BC4', 'Broast Bopis',      'برويست بوبيس',         'SR22', '712 Cal',  ['Gluten','Soya','Sulphite'], ''],
    ['BC5', 'Broast Papaitan',   'برويست باباتان',       'SR22', '854 Cal',  ['Gluten','Soya'], ''],
    ['BC6', 'Broast Pakbet',     'برويست باكبيت',        'SR22', '791 Cal',  ['Crustacean','Gluten'], ''],
    ['BC7', 'Broast Chopsuey',   'برويست تشوبسوي',       'SR22', '781 Cal',  ['Crustacean','Egg','Gluten','Sulphite'], ''],
  ],

  'soups' => [
    ['SM1', 'Bulalo',           'بولالو',          'SR35', '514 Cal', ['Fish'],             ''],
    ['SM2', 'Spare Ribs Nigang','سبير ريبز نيغانج','SR30', '222 Cal', ['Fish'],             ''],
    ['SM3', 'Beef Nilaga',      'بيف نيلاغا',     'SR25', '288 Cal', ['Fish'],             ''],
    ['SM4', 'Shrimp Nigang',    'شريمب نيغانج',   'SR25', '144 Cal', ['Crustacean','Fish'],''],
    ['SM5', 'Fish Nigang',      'فيش نيغانج',     'SR25', '192 Cal', ['Fish'],             ''],
    ['SM6', 'Bangus Nigang',    'بانغوس نيغانج',  'SR25', '189 Cal', ['Fish'],             ''],
    ['SM7', 'Bangus Paksiw',    'بانغوس باكسيو',  'SR25', '346 Cal', ['Fish'],             ''],
    ['SM8', 'Chicken Tenola',   'تشيكن تينولا',   'SR25', '373 Cal', ['Fish'],             ''],
    ['SM9', 'Pinapaitan',       'بيناباتان',      'SR20', '478 Cal', ['Fish'],             ''],
  ],

  'beef' => [
    ['BM1',  'Beef Lechon Kawali', 'بيف ليتشون كاوالي', 'SR25', '424 Cal', ['Gluten'],                     ''],
    ['BM2',  'Sizzling Bopis',     'سيزلينج بوبيس',     'SR20', '193 Cal', ['Soya','Sulphite'],            ''],
    ['BM3',  'Lechon Kare-Kare',   'ليتشون كاري-كاري',  'SR40', '681 Cal', ['Crustacean','Gluten','Mollusc'],''],
    ['BM4',  'Beef Caldereta',     'بيف كالديريتا',     'SR25', '529 Cal', ['Mollusc','Soya','Sulphite'],   ''],
    ['BM5',  'Beef Pares',         'بيف باريس',         'SR25', '321 Cal', ['Crustacean','Soya','Sulphite'],''],
    ['BM6',  'Beef Szechuan',      'بيف سيشوان',        'SR20', '228 Cal', ['Crustacean','Soya','Sulphite'],''],
    ['BM7',  'Beef Broccoli',      'بيف بروكلي',        'SR20', '338 Cal', ['Crustacean','Mushroom','Soya','Sulphite'],''],
    ['BM8',  'Beef Bistek',        'بيف بيستيك',        'SR20', '478 Cal', ['Soya','Sulphite'],            ''],
    ['BM9',  'Beef Stir-fry',      'بيف ستير فراي',     'SR20', '204 Cal', ['Crustacean','Soya','Sulphite'],''],
    ['BM10', 'Beef Ampalaya',      'بيف أمبالايا',      'SR20', '234 Cal', ['Crustacean','Mushroom','Soya','Sulphite'],''],
    ['BM11', 'Igado',              'إيغادو',            'SR20', '294 Cal', ['Soya'],                       ''],
  ],

  'chicken' => [
    ['CM1', 'Adobo',              'أدوبو',              'SR25', '408 Cal', ['Soya'],                           ''],
    ['CM2', 'Sisig',              'سيسيج',              'SR25', '365 Cal', ['Egg','Soya','Sulphite'],          ''],
    ['CM3', 'Chicken Broccoli',   'دجاج بروكلي',        'SR20', '188 Cal', ['Crustacean','Mushroom','Soya','Sulphite'],''],
    ['CM4', 'Bicol Express',      'بيكول إكسبريس',      'SR20', '312 Cal', ['Milk'],                          ''],
    ['CM5', 'Sweet & Sour',       'حلو وحامض',          'SR20', '250 Cal', ['Gluten'],                        ''],
    ['CM6', 'Chicken Curry',      'كاري دجاج',          'SR20', '219 Cal', ['Milk','Sulphite'],               ''],
    ['CM7', 'Chicken Szechuan',   'دجاج سيشوان',        'SR20', '390 Cal', ['Crustacean','Gluten','Soya','Sulphite'],''],
    ['CM8', 'Teriyaki Stir-fry',  'تيرياكي ستير فراي', 'SR20', '255 Cal', ['Soya'],                          ''],
  ],

  'seafood' => [
    ['FS1', 'Gambas',                'غامباس',              'SR25', '354 Cal', ['Crustacean','Gluten','Sulphite'], ''],
    ['FS2', 'Hot & Spicy Prawns',    'روبيان حار وحريف',   'SR25', '397 Cal', ['Crustacean','Gluten'],            ''],
    ['FS3', 'Calamari Ring',         'حلقات كالاماري',     'SR25', '233 Cal', ['Crustacean','Egg','Gluten'],      ''],
    ['FS4', 'Daing Bangus',          'دايينج بانغوس',       'SR20', '427 Cal', ['Fish','Gluten'],                  ''],
    ['FS5', 'Szechuan Shrimp',       'روبيان سيشوان',       'SR25', '499 Cal', ['Crustacean','Gluten','Soya'],     ''],
    ['FS6', 'Sweet/Sour Shrimp',     'روبيان حلو وحامض',   'SR25', '560 Cal', ['Crustacean','Gluten'],            ''],
    ['FS7', 'Braised Fish Fillet',   'فيليه سمك مطهو',     'SR20', '366 Cal', ['Fish','Gluten','Soya'],           ''],
    ['FS8', 'Sweet/Sour Fish Fillet','فيليه سمك حلو وحامض','SR20', '430 Cal', ['Fish','Gluten'],                  ''],
  ],

  'veggie' => [
    ['VM1', 'Chopsuey',         'تشوبسوي',          'SR20', '333 Cal', ['Crustacean','Mushroom','Sulphite'],''],
    ['VM2', 'Pinakbet',         'بيناكبيت',         'SR20', '353 Cal', ['Crustacean'],                     ''],
    ['VM3', 'Sitaw Adobo',      'سيتاو أدوبو',      'SR20', '176 Cal', ['Soya'],                           ''],
    ['VM4', 'BroCauliflower',   'بروكلي وقرنبيط',   'SR18', '138 Cal', ['Crustacean','Soya','Sulphite'],   ''],
    ['VM5', 'Szechuan Talong',  'تالونج سيشوان',    'SR18', '319 Cal', ['Crustacean','Gluten','Soya','Sulphite'],''],
    ['VM6', 'Egg Ampalaya',     'أمبالايا بالبيض',  'SR16', '256 Cal', ['Egg'],                            ''],
    ['VM7', 'Tortang Talong',   'تورتانج تالونج',   'SR16', '147 Cal', ['Egg'],                            ''],
  ],

  'extras' => [
    ['EO1',  'Shrimp Fried Rice',  'أرز مقلي بالروبيان', 'SR20', '521 Cal', ['Crustacean','Egg'],     ''],
    ['EO2',  'Yang Chow Rice',     'أرز يانج تشاو',       'SR16', '400 Cal', ['Crustacean','Egg','Sulphite'],''],
    ['EO3',  'Garlic Rice',        'أرز بالثوم',          'SR8',  '294 Cal', ['Egg'],                  ''],
    ['EO4',  'Spring Rolls',       'لفائف ربيعية',        'SR15', '357 Cal', ['Fish','Gluten'],        ''],
    ['EO5',  'Shanghai Lumpia',    'لومبيا شانغهاي',      'SR12', '180 Cal', ['Egg','Gluten'],         ''],
    ['EO6',  'French Fries',       'بطاطس مقلية',         'SR10', '312 Cal', [],                       ''],
    ['EO7',  'Mushroom Soup',      'شوربة الفطر',         'SR15', '164 Cal', ['Mushroom','Gluten','Milk'],''],
    ['EO8',  'Hototai Soup',       'شوربة هوتوتاي',       'SR15', '225 Cal', ['Crustacean','Egg','Sulphite'],''],
    ['EO9',  'Egg-drop Soup',      'شوربة البيض',         'SR15', '132 Cal', ['Egg','Sulphite'],       ''],
    ['EO10', 'Plain Steam Rice',   'أرز أبيض مطهو',      'SR3',  '205 Cal', [],                       ''],
  ],

  'beverages' => [
    ['SW',  'Pan de Coco (4pcs)',   'خبز جوز الهند',     'SR7',  '532 Cal', [], ''],
    ['SW',  'Spanish Bread (4pcs)', 'خبز إسباني',        'SR7',  '672 Cal', [], ''],
    ['SW',  'Ensaymada (1pc)',      'إنسايمادا',         'SR7',  '578 Cal', [], ''],
    ['SW',  'Pan de Sal (8pcs)',    'بان دي سال',        'SR6',  '904 Cal', [], ''],
    ['SW',  'Pan de Siosa (10pcs)','بان دي سيوسا',      'SR10', '819 Cal', [], ''],
    ['SW',  'Leche Flan (1pc)',     'ليتشي فلان',        'SR10', '371 Cal', [], ''],
    ['SW',  'Halo-halo',           'هالو-هالو',         'SR15', '490 Cal', [], ''],
    ['SM',  'Smoothie – Avocado',  'سموذي أفوكادو',     'SR15', '368 Cal', [], ''],
    ['SM',  'Smoothie – Mango',    'سموذي مانغو',       'SR15', '330 Cal', [], ''],
    ['SM',  'Smoothie – Strawberry','سموذي فراولة',     'SR15', '215 Cal', [], ''],
    ['SM',  'Smoothie – Blueberry','سموذي توت أزرق',   'SR15', '219 Cal', [], ''],
    ['SM',  'Smoothie – Blackberry','سموذي توت أسود',   'SR15', '221 Cal', [], ''],
    ['SM',  'Smoothie – Mixed Berry','سموذي توت مشكل',  'SR15', '264 Cal', [], ''],
    ['BV',  'Soda (Coke/Sprite/Fanta)', 'صودا متنوعة',  'SR4',  '-',       [], ''],
    ['BV',  'Coffee – Black',      'قهوة سوداء',        'SR3',  '5 Cal',   [], ''],
    ['BV',  'Coffee – Creamy',     'قهوة كريمية',       'SR4',  '70 Cal',  [], ''],
    ['BV',  'Water (500ml)',        'ماء معدني 500مل',  'SR2',  '-',       [], ''],
  ],

];

$categories = [
  'breakfast' => ['🍳', 'All-time Breakfast',      'الإفطار اليومي'],
  'snacks'    => ['🍜', 'All-time Snacks',          'الوجبات الخفيفة'],
  'broasted'  => ['🍗', 'Broasted Chicken',         'الدجاج المحمّر'],
  'soups'     => ['🥣', 'Soupy Meals Special',      'الشوربات المميزة'],
  'beef'      => ['🥩', 'Beef Meals Special',       'وجبات اللحم'],
  'chicken'   => ['🍛', 'Chicken Meals Special',    'وجبات الدجاج'],
  'seafood'   => ['🦐', 'Fish & Seafood Meals',     'الأسماك والمأكولات البحرية'],
  'veggie'    => ['🥦', 'Veggie-Load Meals',        'الوجبات النباتية'],
  'extras'    => ['🍚', 'Extra Orders',             'الطلبات الإضافية'],
  'beverages' => ['🥤', 'Beverages & Sweets',       'المشروبات والحلويات'],
];

$orderSuccess = false;
$orderError   = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_order'])) {
    $name  = trim($_POST['fname']  ?? '');
    $phone = trim($_POST['phone']  ?? '');
    $email = trim($_POST['email']  ?? '');
    $items = trim($_POST['items']  ?? '');
    $notes = trim($_POST['notes']  ?? '');

    if ($name && $phone && $items) {
        
        $orderSuccess = true;
    } else {
        $orderError = true;
    }
}

// check if an image already exists on disk for this slot
function findSavedImage(string $slot): string {
    foreach (['jpg','png','webp','gif'] as $ext) {
        $path = __DIR__ . '/images/' . $slot . '.' . $ext;
        if (file_exists($path)) return 'images/' . $slot . '.' . $ext;
    }
    return '';
}

// build menu card HTML
function menuCard(array $item, bool $isAr): string {
    $code    = htmlspecialchars($item[0]);
    $name    = htmlspecialchars($isAr ? $item[2] : $item[1]);
    $price   = htmlspecialchars($item[3]);
    $cal     = htmlspecialchars($item[4]);
    $allergs = $item[5];
    $img     = $item[6] ?? '';
    $imgPath = $img ? "images/" . htmlspecialchars($img) : findSavedImage($code);

    $allergenHtml = '';
    foreach ($allergs as $a) {
        $allergenHtml .= '<span class="allergen-tag">' . htmlspecialchars($a) . '</span>';
    }

    if ($imgPath) {
        $imgHtml = '<img class="menu-card-img" src="' . $imgPath . '" alt="' . $name . '" loading="lazy"/>';
    } else {
        $imgHtml = '<div class="menu-card-img-placeholder" data-name="' . $name . '" data-slot="' . $code . '">'
                 . '<span class="upload-icon">📷</span>'
                 . '<span>Click to add photo</span>'
                 . '<input type="file" accept="image/*"/>'
                 . '</div>';
    }

    return '<div class="menu-card reveal">'
         . $imgHtml
         . '<div class="menu-card-body">'
         .   '<div class="menu-card-header">'
         .     '<div>'
         .       '<div class="menu-card-code">' . $code . '</div>'
         .       '<div class="menu-card-name">' . $name . '</div>'
         .     '</div>'
         .     '<span class="menu-card-price">' . $price . '</span>'
         .   '</div>'
         .   '<div class="menu-card-cal">' . $cal . '</div>'
         .   ($allergenHtml ? '<div class="allergen-icons">' . $allergenHtml . '</div>' : '')
         . '</div>'
         . '</div>';
}
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>" dir="<?= $dir ?>">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>SpeedyMeals — Oriental Cuisine</title>
  <link rel="stylesheet" href="style.css"/>
</head>
<body>

<div class="bg-texture" aria-hidden="true"></div>

<nav id="navbar">
  <div class="nav-brand">
    <span class="nav-brand-name">SpeedyMeals</span>
    <span class="nav-brand-sub">Oriental Cuisine</span>
  </div>
  <ul class="nav-menu">
    <li><a href="#menu"><?=   $tr['nav_menu']    ?></a></li>
    <li><a href="#upload"><?= $tr['nav_upload']  ?></a></li>
    <li><a href="#order"><?=  $tr['nav_order']   ?></a></li>
    <li><a href="#contact"><?=$tr['nav_contact'] ?></a></li>
    <li>
      <a href="<?= $langToggleUrl ?>">
        <button class="btn-lang"><?= $tr['toggle_lang'] ?></button>
      </a>
    </li>
  </ul>
</nav>

<section id="hero">
  <div class="hero-bg-fallback"></div>
  <?php $savedHero = findSavedImage('hero'); ?>
  <div class="hero-bg" id="hero-bg" <?= $savedHero ? 'style="background-image: linear-gradient(160deg, rgba(14,14,14,.72) 30%, rgba(139,0,0,.4)), url(\'' . $savedHero . '\')"' : '' ?>></div>
  <div class="hero-content">
    <p class="hero-badge"><?= $tr['hero_badge'] ?></p>
    <h1><?= $tr['hero_title'] ?></h1>
    <p><?= $tr['hero_sub'] ?></p>
    <div class="hero-contacts">
      <span class="hero-contact-pill">📞 055 989 2866</span>
      <span class="hero-contact-pill">📞 050 236 2962</span>
      <span class="hero-contact-pill">📞 014 422 6600</span>
      <span class="hero-contact-pill">📘 SpeedyMeals</span>
    </div>
    <div class="hero-actions">
      <a href="#menu"  class="btn btn-gold"><?=    $tr['hero_btn']  ?></a>
      <a href="#order" class="btn btn-outline"><?= $tr['hero_btn2'] ?></a>
    </div>
  </div>
</section>

<section id="menu" class="section">
  <p class="section-eyebrow reveal"><?= $tr['menu_eye'] ?></p>
  <h2 class="section-title reveal"><?= $tr['menu_title'] ?></h2>
  <p class="section-sub reveal"><?= $tr['menu_sub'] ?></p>

  <div class="allergen-banner reveal"><?= $tr['allergen_msg'] ?></div>

  <div class="menu-tabs">
    <?php foreach ($categories as $key => [$icon, $en, $ar]): ?>
      <?php $label = $isAr ? $ar : $en; $first = array_key_first($categories); ?>
      <button class="tab-btn <?= $key === $first ? 'active' : '' ?>"
              onclick="showTab('<?= $key ?>', this)">
        <?= $icon ?> <?= htmlspecialchars($label) ?>
      </button>
    <?php endforeach; ?>
  </div>

  <?php $first = true; foreach ($menu as $key => $items): ?>
  <div class="menu-panel <?= $first ? 'active' : '' ?>" id="panel-<?= $key ?>">
    <?php foreach ($items as $item) echo menuCard($item, $isAr); ?>
  </div>
  <?php $first = false; endforeach; ?>
</section>

<section id="upload" class="section">
  <p class="section-eyebrow reveal"><?= $tr['upload_eye'] ?></p>
  <h2 class="section-title reveal"><?= $tr['upload_title'] ?></h2>
  <p class="section-sub reveal"><?= $tr['upload_sub'] ?></p>

  <div class="upload-note reveal"><?= $tr['upload_note'] ?></div>

  <div class="upload-hero-box reveal">
    <div class="upload-icon">🖼️</div>
    <p><strong><?= $tr['upload_hero_label'] ?></strong></p>
    <p><?= $tr['upload_hero_hint'] ?></p>
    <input type="file" id="hero-file-input" accept="image/*"/>
    <img id="hero-preview" src="" alt="Hero preview"/>
  </div>
</section>

<section id="order" class="section">
  <p class="section-eyebrow reveal"><?= $tr['order_eye'] ?></p>
  <h2 class="section-title reveal"><?= $tr['order_title'] ?></h2>
  <p class="section-sub reveal"><?= $tr['order_sub'] ?></p>

  <div class="order-wrap reveal">
    <?php if ($orderSuccess): ?>
      <div class="alert alert-success"><?= $tr['success_msg'] ?></div>
    <?php elseif ($orderError): ?>
      <div class="alert alert-error"><?= $tr['error_msg'] ?></div>
    <?php endif; ?>

    <form method="POST" action="#order">
      <div class="form-row">
        <div class="form-group">
          <label><?= $tr['fname'] ?> <span class="req">*</span></label>
          <input type="text" name="fname" placeholder="<?= $tr['fname'] ?>"
                 value="<?= htmlspecialchars($_POST['fname'] ?? '') ?>" required/>
        </div>
        <div class="form-group">
          <label><?= $tr['phone'] ?> <span class="req">*</span></label>
          <input type="tel" name="phone" placeholder="055 XXX XXXX"
                 value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" required/>
        </div>
      </div>
      <div class="form-group">
        <label><?= $tr['email'] ?></label>
        <input type="email" name="email" placeholder="you@email.com"
               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"/>
      </div>
      <div class="form-group">
        <label><?= $tr['items'] ?> <span class="req">*</span></label>
        <textarea name="items" placeholder="e.g. AB1 TapSilog x2, BC1 Broast Regular x1..."
                  required><?= htmlspecialchars($_POST['items'] ?? '') ?></textarea>
      </div>
      <div class="form-group">
        <label><?= $tr['notes'] ?></label>
        <textarea name="notes" placeholder="Allergies, delivery address, etc."><?= htmlspecialchars($_POST['notes'] ?? '') ?></textarea>
      </div>
      <button type="submit" name="submit_order" class="btn-submit"><?= $tr['submit'] ?></button>
    </form>
  </div>
</section>

<section id="contact" class="section">
  <p class="section-eyebrow reveal"><?= $tr['contact_eye'] ?></p>
  <h2 class="section-title reveal"><?= $tr['contact_title'] ?></h2>
  <p class="section-sub reveal"><?= $tr['contact_sub'] ?></p>

  <div class="contact-grid">
    <div class="contact-card reveal">
      <div class="contact-card-icon">📞</div>
      <h3><?= $tr['address'] ?></h3>
      <p>055 989 2866<br>050 236 2962<br>014 422 6600</p>
    </div>
    <div class="contact-card reveal">
      <div class="contact-card-icon">🕐</div>
      <h3><?= $tr['hours'] ?></h3>
      <p>Daily: Open for<br>Breakfast, Lunch & Dinner</p>
    </div>
    <div class="contact-card reveal">
      <div class="contact-card-icon">📘</div>
      <h3><?= $tr['follow'] ?></h3>
      <div class="social-links">
        <a href="https://facebook.com/SpeedyMeals" target="_blank" rel="noopener" class="social-btn sb-fb">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.07C24 5.41 18.63 0 12 0S0 5.4 0 12.07C0 18.1 4.39 23.1 10.13 24v-8.44H7.08v-3.49h3.04V9.41c0-3.02 1.8-4.7 4.54-4.7 1.31 0 2.68.24 2.68.24v2.97h-1.51c-1.49 0-1.95.93-1.95 1.88v2.27h3.32l-.53 3.5h-2.79V24C19.62 23.1 24 18.1 24 12.07z"/></svg>
          SpeedyMeals
        </a>
      </div>
    </div>
  </div>
</section>

<footer id="footer">
  <span class="footer-brand">SpeedyMeals</span>
  <span class="footer-copy"><?= $tr['footer'] ?></span>
</footer>

<script src="script.js"></script>
</body>
</html>