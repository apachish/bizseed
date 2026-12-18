<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** Business presets. Add your own business type by copying the 'jewelry' block. */
function bizseed_presets() {
	return array(
		'jewelry' => array(
			'label' => array( 'en' => 'Gold & jewelry', 'fa' => 'طلا و جواهر' ),
			// Categories: plural name (p), singular item noun (s), gold weight range in grams (w).
			'cats' => array(
				'rings'     => array( 'q' => 'gold ring jewelry', 'w' => array( 2, 6 ),   'p' => array( 'fa' => 'انگشتر', 'ar' => 'خواتم', 'en' => 'Rings', 'hy' => 'Մատանիներ' ),
				                      's' => array( 'fa' => 'انگشتر', 'ar' => 'خاتم', 'en' => 'Ring', 'hy' => 'Մատանի' ) ),
				'necklaces' => array( 'q' => 'gold necklace jewelry', 'w' => array( 4, 14 ),  'p' => array( 'fa' => 'گردنبند', 'ar' => 'قلادات', 'en' => 'Necklaces', 'hy' => 'Վզնոցներ' ),
				                      's' => array( 'fa' => 'گردنبند', 'ar' => 'قلادة', 'en' => 'Necklace', 'hy' => 'Վզնոց' ) ),
				'earrings'  => array( 'q' => 'gold earrings jewelry', 'w' => array( 1.5, 5 ), 'p' => array( 'fa' => 'گوشواره', 'ar' => 'أقراط', 'en' => 'Earrings', 'hy' => 'Ականջօղեր' ),
				                      's' => array( 'fa' => 'گوشواره', 'ar' => 'أقراط', 'en' => 'Earrings', 'hy' => 'Ականջօղեր' ) ),
				'bracelets' => array( 'q' => 'gold bracelet jewelry', 'w' => array( 5, 18 ),  'p' => array( 'fa' => 'دستبند', 'ar' => 'أساور', 'en' => 'Bracelets', 'hy' => 'Ապարանջաններ' ),
				                      's' => array( 'fa' => 'دستبند', 'ar' => 'سوار', 'en' => 'Bracelet', 'hy' => 'Ապարանջան' ) ),
				'wedding'   => array( 'q' => 'wedding rings gold', 'w' => array( 8, 30 ),  'p' => array( 'fa' => 'ست عروسی', 'ar' => 'مجموعة الزفاف', 'en' => 'Wedding', 'hy' => 'Հարսանեկան' ),
				                      's' => array( 'fa' => 'ست عروسی', 'ar' => 'طقم زفاف', 'en' => 'Wedding Set', 'hy' => 'Հարսանեկան հավաքածու' ) ),
				'mens'      => array( 'q' => 'men gold ring jewelry', 'w' => array( 4, 12 ),  'p' => array( 'fa' => 'مجموعه آقایان', 'ar' => 'مجموعة الرجال', 'en' => 'Men’s Collection', 'hy' => 'Տղամարդկանց հավաքածու' ),
				                      's' => array( 'fa' => 'انگشتر مردانه', 'ar' => 'خاتم رجالي', 'en' => 'Men’s Ring', 'hy' => 'Տղամարդու մատանի' ) ),
				'gifts'     => array( 'q' => 'jewelry gift box', 'w' => array( 3, 10 ),  'p' => array( 'fa' => 'هدیه', 'ar' => 'هدايا', 'en' => 'Gifts', 'hy' => 'Նվերներ' ),
				                      's' => array( 'fa' => 'ست هدیه', 'ar' => 'طقم هدية', 'en' => 'Gift Set', 'hy' => 'Նվերի հավաքածու' ) ),
			),
			// Model names: combined with the item noun, e.g. "Luna Ring" / "انگشتر لونا".
			'styles' => array(
				array( 'fa' => 'لونا',   'ar' => 'لونا',    'en' => 'Luna',    'hy' => 'Լունա' ),
				array( 'fa' => 'آریا',   'ar' => 'آريا',    'en' => 'Aria',    'hy' => 'Արիա' ),
				array( 'fa' => 'استلا',  'ar' => 'ستيلا',   'en' => 'Stella',  'hy' => 'Ստելլա' ),
				array( 'fa' => 'رز',     'ar' => 'روز',     'en' => 'Rose',    'hy' => 'Ռոզա' ),
				array( 'fa' => 'ایریس',  'ar' => 'إيريس',   'en' => 'Iris',    'hy' => 'Իրիս' ),
				array( 'fa' => 'آمارا',  'ar' => 'أمارا',   'en' => 'Amara',   'hy' => 'Ամարա' ),
				array( 'fa' => 'سلست',   'ar' => 'سيليست',  'en' => 'Celeste', 'hy' => 'Սելեստ' ),
				array( 'fa' => 'اورورا', 'ar' => 'أورورا',  'en' => 'Aurora',  'hy' => 'Աուրորա' ),
			),
			'desc' => array(
				'fa' => 'طراحی جاودان، ساخته‌شده با دقت برای ارزشمندترین لحظه‌های شما.',
				'ar' => 'تصميم خالد، صُنع بعناية لأغلى لحظاتك.',
				'en' => 'Timeless design, crafted with care for your most precious moments.',
				'hy' => 'Անժամանակ դիզայն, պատրաստված հոգատարությամբ ձեր ամենաթանկ պահերի համար։',
			),
		),
	);
}
