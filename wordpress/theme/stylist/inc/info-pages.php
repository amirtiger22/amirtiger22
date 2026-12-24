<?php
/**
 * Copy for the informational pages (contact, shipping, returns, ...).
 *
 * Ported from src/pages/InfoPage.tsx so the seeded WordPress pages carry the
 * same Persian copy as the React storefront. page.php renders it, and
 * inc/seed.php uses it when it creates the pages.
 *
 * @package Stylist
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Title and HTML content for every informational page, keyed by page slug.
 *
 * @return array<string,array{title:string,content:string}>
 */
function stylist_info_pages() {
	$heading = 'text-[11px] font-semibold uppercase tracking-luxe';
	$body    = 'mt-2.5 max-w-xl text-[14px] leading-[1.75] text-ink/60';
	$table   = 'mt-4 w-full max-w-xl border-collapse text-[13px] text-ink/60';
	$th      = 'border-b border-line py-2 text-start text-[10px] font-semibold uppercase tracking-wide2 text-ink/50';
	$td      = 'border-b border-line py-2';

	return array(
		'contact'    => array(
			'title'   => 'تماس با ما',
			'content' => '<section>'
				. '<h2 class="' . $heading . '">استودیو</h2>'
				. '<p class="' . $body . '">خیابان رفشاله‌وی ۱۶۳، ۱۴۳۲ کپنهاگ، دانمارک</p>'
				. '</section>'
				. '<section>'
				. '<h2 class="' . $heading . '">ایمیل</h2>'
				. '<p class="' . $body . '">care@stylist.example — دوشنبه تا جمعه، ۹:۰۰ تا ۱۷:۰۰ به وقت اروپای مرکزی</p>'
				. '</section>'
				. '<section>'
				. '<h2 class="' . $heading . '">تلفن</h2>'
				. '<p class="' . $body . '">+45 32 96 00 00 — دوشنبه تا جمعه، ۱۰:۰۰ تا ۱۶:۰۰ به وقت اروپای مرکزی</p>'
				. '</section>',
		),
		'shipping'   => array(
			'title'   => 'ارسال و تحویل',
			'content' => '<section>'
				. '<h2 class="' . $heading . '">هزینه‌ها</h2>'
				. '<p class="' . $body . '">ارسال استاندارد برای همهٔ سفارش‌های بالای ۲ میلیون تومان رایگان است. برای سفارش‌های کمتر، هزینهٔ ارسال استاندارد ۸۰ هزار تومان است. ارسال سریع ۱۸۰ هزار تومان است و در ۱ تا ۲ روز کاری می‌رسد.</p>'
				. '</section>'
				. '<section>'
				. '<h2 class="' . $heading . '">مقاصد ارسال</h2>'
				. '<p class="' . $body . '">ما به ۴۰ کشور در اروپا، آمریکای شمالی، آسیا و استرالیا ارسال می‌کنیم. عوارض و مالیات برای مقاصد اتحادیهٔ اروپا، بریتانیا و آمریکا در مرحلهٔ تکمیل خرید محاسبه می‌شود.</p>'
				. '</section>'
				. '<section>'
				. '<h2 class="' . $heading . '">پیگیری مرسوله</h2>'
				. '<p class="' . $body . '">به محض خروج مرسوله از استودیو، پیوند پیگیری برای شما ارسال می‌شود. مرسوله‌ها با جبران کربن و در بسته‌بندی بازیافتی و بدون پلاستیک ارسال می‌شوند.</p>'
				. '</section>',
		),
		'returns'    => array(
			'title'   => 'مرجوعی',
			'content' => '<section>'
				. '<h2 class="' . $heading . '">نحوهٔ مرجوع کردن</h2>'
				. '<p class="' . $body . '">سفارش خود را در بخش حساب باز کنید و «مرجوع کردن اقلام» را انتخاب کنید، یا با شمارهٔ سفارش به care@stylist.example بنویسید. ما یک برچسب پیش‌پرداخت‌شده برای نشانی‌های اتحادیهٔ اروپا، بریتانیا و آمریکا ایمیل می‌کنیم.</p>'
				. '</section>'
				. '<section>'
				. '<h2 class="' . $heading . '">بازپرداخت</h2>'
				. '<p class="' . $body . '">بازپرداخت ظرف پنج روز کاری پس از رسیدن مرسوله به انبار ما، به روش پرداخت اولیه انجام می‌شود. هزینهٔ ارسال اولیه تنها برای اقلام معیوب بازگردانده می‌شود.</p>'
				. '</section>'
				. '<section>'
				. '<h2 class="' . $heading . '">تعویض</h2>'
				. '<p class="' . $body . '">تعویض برای سایز دیگر رایگان است. سفارش تازه‌ای ثبت کنید و سفارش اولیه را بازگردانید — به‌محض اینکه شرکت حمل آن را اسکن کند، مبلغ را بازمی‌گردانیم.</p>'
				. '</section>',
		),
		'size-guide' => array(
			'title'   => 'راهنمای سایز',
			'content' => '<section>'
				. '<h2 class="' . $heading . '">پوشاک زنانه</h2>'
				. '<table class="' . $table . '">'
				. '<thead><tr>'
				. '<th class="' . $th . '">سایز</th>'
				. '<th class="' . $th . '">بریتانیا</th>'
				. '<th class="' . $th . '">اروپا</th>'
				. '</tr></thead>'
				. '<tbody>'
				. '<tr><td class="' . $td . '">XS</td><td class="' . $td . '">۶</td><td class="' . $td . '">۳۴</td></tr>'
				. '<tr><td class="' . $td . '">S</td><td class="' . $td . '">۸</td><td class="' . $td . '">۳۶</td></tr>'
				. '<tr><td class="' . $td . '">M</td><td class="' . $td . '">۱۰</td><td class="' . $td . '">۳۸</td></tr>'
				. '<tr><td class="' . $td . '">L</td><td class="' . $td . '">۱۲</td><td class="' . $td . '">۴۰</td></tr>'
				. '<tr><td class="' . $td . '">XL</td><td class="' . $td . '">۱۴</td><td class="' . $td . '">۴۲</td></tr>'
				. '</tbody>'
				. '</table>'
				. '</section>'
				. '<section>'
				. '<h2 class="' . $heading . '">پوشاک مردانه</h2>'
				. '<table class="' . $table . '">'
				. '<thead><tr>'
				. '<th class="' . $th . '">سایز</th>'
				. '<th class="' . $th . '">دور سینه</th>'
				. '</tr></thead>'
				. '<tbody>'
				. '<tr><td class="' . $td . '">XS</td><td class="' . $td . '">۸۶ سانتی‌متر</td></tr>'
				. '<tr><td class="' . $td . '">S</td><td class="' . $td . '">۹۲ سانتی‌متر</td></tr>'
				. '<tr><td class="' . $td . '">M</td><td class="' . $td . '">۹۸ سانتی‌متر</td></tr>'
				. '<tr><td class="' . $td . '">L</td><td class="' . $td . '">۱۰۴ سانتی‌متر</td></tr>'
				. '<tr><td class="' . $td . '">XL</td><td class="' . $td . '">۱۱۰ سانتی‌متر</td></tr>'
				. '</tbody>'
				. '</table>'
				. '</section>'
				. '<section>'
				. '<h2 class="' . $heading . '">کفش</h2>'
				. '<p class="' . $body . '">کفش‌های ما با سایزبندی اروپا اندازهٔ واقعی دارند. اگر سایزتان نیم است، برای بوت‌ها سایز بزرگ‌تر و برای لافرها سایز کوچک‌تر را انتخاب کنید.</p>'
				. '</section>',
		),
		'faqs'       => array(
			'title'   => 'سوالات متداول',
			'content' => '<section>'
				. '<h3 class="' . $heading . '">سفارش من چه زمانی می‌رسد؟</h3>'
				. '<p class="' . $body . '">ارسال استاندارد در اروپا ۲ تا ۴ روز کاری و در سایر نقاط ۳ تا ۶ روز کاری طول می‌کشد. سفارش‌های سریع که پیش از ساعت ۱۴:۰۰ به وقت اروپای مرکزی ثبت شوند، همان روز ارسال می‌شوند.</p>'
				. '</section>'
				. '<section>'
				. '<h3 class="' . $heading . '">قطعه‌های تمام‌شده دوباره تأمین می‌شوند؟</h3>'
				. '<p class="' . $body . '">استایل‌های اصلی سالی دو بار تأمین مجدد می‌شوند. رنگ‌های فصلی و اقلام حراج فقط یک بار تولید می‌شوند و تکرار نمی‌شوند.</p>'
				. '</section>'
				. '<section>'
				. '<h3 class="' . $heading . '">می‌توانم پس از ثبت سفارش آن را تغییر دهم؟</h3>'
				. '<p class="' . $body . '">ظرف یک ساعت پس از ثبت سفارش برای ما بنویسید تا پیش از ارسال، سایز، رنگ یا آدرس را اصلاح کنیم.</p>'
				. '</section>'
				. '<section>'
				. '<h3 class="' . $heading . '">چگونه از بافت نگهداری کنم؟</h3>'
				. '<p class="' . $body . '">با آب سرد و شویندهٔ خنثی به‌صورت دستی بشویید، آب را در حوله‌ای بگیرید و به‌صورت صاف خشک کنید. بافت را هرگز آویزان نکنید — در ناحیهٔ شانه کش می‌آید.</p>'
				. '</section>',
		),
		'our-story'  => array(
			'title'   => 'داستان ما',
			'content' => '<section>'
				. '<h2 class="' . $heading . '">قطعه‌های کمتر، بهتر</h2>'
				. '<p class="' . $body . '">ما سالی دو کالکشن طراحی می‌کنیم، نه دوازده کالکشن. هر استایل پیش از ورود به تولید سه بار نمونه‌سازی می‌شود و هر چیزی که جای خود را در یک کمد واقعی به دست نیاورد، به سایت نمی‌رسد.</p>'
				. '</section>'
				. '<section>'
				. '<h2 class="' . $heading . '">الیاف طبیعی، کارخانه‌های قابل پیگیری</h2>'
				. '<p class="' . $body . '">پشم از بیلا، کشمیر از یک کارخانه در اسکاتلند، ابریشم از کومو، چرم از پوست‌های دباغی‌شدهٔ گیاهی در توسکانی. ما کارخانهٔ پشت هر پارچه را اعلام می‌کنیم و سالی دست‌کم یک بار از هر کدام بازدید می‌کنیم.</p>'
				. '</section>'
				. '<section>'
				. '<h2 class="' . $heading . '">ساخته‌شده برای تعمیر</h2>'
				. '<p class="' . $body . '">هر قطعهٔ پوشاک بیرونی و هر محصول چرمی با تعهد تعمیر مادام‌العمر ارائه می‌شود. آن را برای ما بفرستید تا آتلیهٔ ما دوباره دوخت، آستری یا کف آن را بازسازی کند — چون پایدارترین لباس همان است که پیش‌تر دارید.</p>'
				. '</section>',
		),
		'privacy'    => array(
			'title'   => 'حریم خصوصی',
			'content' => '<section>'
				. '<h2 class="' . $heading . '">چه اطلاعاتی جمع‌آوری می‌شود</h2>'
				. '<p class="' . $body . '">چیزی بیش از آنچه در فرم‌های این نسخهٔ آزمایشی می‌نویسید جمع نمی‌شود: محتوای سبد خرید، قطعه‌های ذخیره‌شده و جزئیات سفارش آزمایشی در حافظهٔ محلی مرورگر شما نوشته می‌شود تا تجربه پس از بازخوانی صفحه باقی بماند.</p>'
				. '</section>'
				. '<section>'
				. '<h2 class="' . $heading . '">کوکی‌ها</h2>'
				. '<p class="' . $body . '">این نسخهٔ آزمایشی هیچ کوکی تبلیغاتی یا آماری تنظیم نمی‌کند. حافظهٔ محلی مرورگر شما فقط برای وضعیت سبد خرید و علاقه‌مندی‌ها استفاده می‌شود.</p>'
				. '</section>'
				. '<section>'
				. '<h2 class="' . $heading . '">حقوق شما</h2>'
				. '<p class="' . $body . '">می‌توانید هر زمان همهٔ داده‌های آزمایشی را با پاک کردن حافظهٔ این سایت در تنظیمات مرورگر خود حذف کنید.</p>'
				. '</section>',
		),
		'terms'      => array(
			'title'   => 'شرایط و قوانین',
			'content' => '<section>'
				. '<h2 class="' . $heading . '">فقط برای نمایش</h2>'
				. '<p class="' . $body . '">STYLIST یک نمایش طراحی است. هیچ پرداختی انجام نمی‌شود، هیچ سفارشی تکمیل و هیچ کالایی ارسال نمی‌شود. فرایند تکمیل خرید به‌طور کامل شبیه‌سازی شده است.</p>'
				. '</section>'
				. '<section>'
				. '<h2 class="' . $heading . '">اطلاعات محصول</h2>'
				. '<p class="' . $body . '">نام‌ها، قیمت‌ها، پارچه‌ها و اندازه‌ها جنبهٔ نمایشی دارند. هر شباهتی به یک کاتالوگ واقعی در سبک عمدی است، نه در تجارت.</p>'
				. '</section>'
				. '<section>'
				. '<h2 class="' . $heading . '">مسئولیت</h2>'
				. '<p class="' . $body . '">این نسخهٔ آزمایشی «همان‌گونه که هست» برای ارزیابی و بازبینی طراحی ارائه می‌شود.</p>'
				. '</section>',
		),
	);
}
