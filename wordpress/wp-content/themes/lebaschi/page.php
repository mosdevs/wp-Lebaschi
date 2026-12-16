<?php
/** Supplementary store and editorial pages. */
defined( 'ABSPATH' ) || exit;
get_header();
the_post();
$slug = get_post_field( 'post_name', get_the_ID() );
$selected_model = isset( $_GET['model'] ) && is_string( $_GET['model'] ) && 'manjil' === sanitize_key( wp_unslash( $_GET['model'] ) ) ? 'manjil' : 'aten';
$model_product = lc_product( $selected_model );
$model_data = $model_product && function_exists( 'lc_product_data' ) ? lc_product_data( $model_product ) : [];
$model_name = $model_product ? $model_product->get_name() : ( 'aten' === $selected_model ? 'بامبر آتن-آ' : 'بادگیر منجیل' );
$instagram = function_exists( 'lc_instagram_url' ) ? lc_instagram_url() : 'https://www.instagram.com/lebaschi__/';
?>
<div class="wrap">
  <nav class="breadcrumb" aria-label="مسیر صفحه"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">خانه</a><span aria-hidden="true">/</span><span aria-current="page"><?php the_title(); ?></span></nav>
</div>
<?php if ( 'collection' === $slug ) : ?>
<section class="wrap section collection-page" aria-labelledby="page-title">
  <header class="page-heading">
    <?php lc_eyebrow( 'THE COLLECTIONS / 2026' ); ?>
    <h1 id="page-title">دو مدل برای روزهای بیرون.</h1>
    <p class="intro">از پردهٔ قرمز تا تراس و راه‌پله. لباس را در حرکت ببین، بعد جزئیاتش را انتخاب کن.</p>
  </header>
  <nav class="size-model-tabs" aria-label="انتخاب مجموعه">
    <a class="button <?php echo 'aten' === $selected_model ? 'is-selected' : 'button-outline'; ?>" href="<?php echo esc_url( add_query_arg( 'model', 'aten', lc_url( 'collection' ) ) ); ?>" <?php if ( 'aten' === $selected_model ) { echo 'aria-current="page"'; } ?>>بامبر آتن-آ</a>
    <a class="button <?php echo 'manjil' === $selected_model ? 'is-selected' : 'button-outline'; ?>" href="<?php echo esc_url( add_query_arg( 'model', 'manjil', lc_url( 'collection' ) ) ); ?>" <?php if ( 'manjil' === $selected_model ) { echo 'aria-current="page"'; } ?>>بادگیر منجیل</a>
  </nav>
  <div class="campaign-band" dir="ltr"><span>LEBASCHI</span><strong><?php echo esc_html( $model_data['code'] ?? ( 'aten' === $selected_model ? 'ATEN_A' : 'MANJIL' ) ); ?></strong><span><?php echo esc_html( $model_data['season'] ?? ( 'aten' === $selected_model ? 'Autumn Collection /// 2026' : 'Winter Collection /// 2026' ) ); ?></span></div>
  <div class="photo-grid campaign-photos">
    <figure><?php lc_photo( 'aten' === $selected_model ? 'aten-5' : 'manjil-4', 'large', [ 'class' => 'campaign-photo', 'loading' => 'eager' ] ); ?><figcaption><?php echo 'aten' === $selected_model ? 'آتن-آ در رنگ سرمه‌ای، مقابل پردهٔ قرمز' : 'منجیل در رنگ خاکی، روی تراس'; ?></figcaption></figure>
    <figure><?php lc_photo( 'aten' === $selected_model ? 'aten-7' : 'duo-2', 'large', [ 'class' => 'campaign-photo' ] ); ?><figcaption><?php echo 'aten' === $selected_model ? 'از نزدیک، فرم یقه و زیپ آتن-آ' : 'کلاه و فرم منجیل در رنگ مشکی'; ?></figcaption></figure>
  </div>
  <div class="two-col collection-details">
    <div class="copy">
      <?php lc_eyebrow( 'MEET THE DETAILS' ); ?>
      <h2><?php echo esc_html( $model_name ); ?></h2>
      <?php if ( 'aten' === $selected_model ) : ?>
      <p>فرم یقه، زیپ و برش بامبر. آتن-آ با پارچهٔ <bdi dir="ltr">TC</bdi> از ترکیب پلی‌استر و پنبه و آستر معرفی شده است.</p>
      <p>سرمه‌ای، نسکافه‌ای و مشکی. یک انتخاب فری‌سایز با بازهٔ اعلام‌شدهٔ ۳۶ تا ۴۴. قبل از سفارش، اندازهٔ واقعی لباس را با یک لباس مشابه خودت مقایسه کن.</p>
      <?php else : ?>
      <p>بادگیر کلاه‌دار دولایه با آستر تنفسی. از تراس تا پیچ پله‌ها، منجیل را با فرم‌های مختلف تن‌خور ببین.</p>
      <p>دو رنگ خاکی و مشکی و دو سایز <bdi dir="ltr">S</bdi> و <bdi dir="ltr">M</bdi>. انتخاب رنگ و بررسی اندازه‌ها در صفحهٔ محصول انجام می‌شود.</p>
      <?php endif; ?>
      <a class="text-link" href="<?php echo esc_url( add_query_arg( 'model', $selected_model, lc_url( 'size-guide' ) ) ); ?>">راهنمای اندازه‌های این مدل <?php lc_icon( 'left' ); ?></a>
      <p class="note">قیمت و موجودی هر رنگ و سایز در دایرکت تأیید می‌شود.</p>
    </div>
    <div class="collection-product"><?php if ( $model_product ) { lc_card( $model_product ); } ?></div>
  </div>
</section>
<?php elseif ( 'about' === $slug ) : ?>
<section class="wrap section about-page" aria-labelledby="page-title">
  <header class="page-heading"><?php lc_eyebrow( 'LEBASCHI / MADE IN TEHRAN' ); ?><h1 id="page-title">حواسمون به لباست هست.</h1><p class="intro">لباسچی، تولید تهران. داستان‌مان از خودِ لباس شروع می‌شود و در خیابان ادامه پیدا می‌کند.</p></header>
  <div class="two-col editorial-grid">
    <div class="media-card"><?php lc_video( 'print-film', 'print-1', 'چاپ لیبل لباسچی' ); ?></div>
    <div class="copy"><?php lc_eyebrow( '01 / FROM THE LABEL' ); ?><h2>از همین نشان کوچک.</h2><p>کرهٔ نارنجی روی سینه، روی لیبل و حتی روی میکروفون مصاحبه‌ها تکرار می‌شود. نشان کوچکی که قاب‌های لباسچی را به هم وصل می‌کند.</p><p>چاپ لیبل را از نزدیک ببین. بخشی از مسیری که پشت هر عکس، پیش از پوشیدن لباس، طی می‌شود.</p><a class="text-link" href="<?php echo esc_url( lc_url( 'collection' ) ); ?>">دیدن مجموعه‌ها <?php lc_icon( 'left' ); ?></a></div>
  </div>
  <div class="two-col editorial-grid" id="behind-the-scenes">
    <div class="copy"><?php lc_eyebrow( '02 / BEHIND THE FRAME' ); ?><h2>قبل از آن عکس.</h2><p>یک پردهٔ سرخ در فضای باز. نور روز، جابه‌جاکردن پارچه و پیدا کردن یک قاب. پشت‌صحنه و نتیجهٔ عکاسی را کنار هم ببین.</p><p>برای شناختن لباس، فقط یک عکس کافی نیست. در صفحهٔ هر مدل، نمای باز، تن‌خور و جزئیات را کنار هم گذاشته‌ایم.</p><?php $aten = lc_product( 'aten' ); if ( $aten ) : ?><a class="text-link" href="<?php echo esc_url( $aten->get_permalink() ); ?>">آتن-آ از نزدیک <?php lc_icon( 'left' ); ?></a><?php endif; ?></div>
    <div class="media-card"><?php lc_video( 'bts-film', 'bts-1', 'پشت‌صحنه و نتیجهٔ عکاسی لباسچی' ); ?></div>
  </div>
  <div class="two-col editorial-grid">
    <div class="media-card"><?php lc_video( 'street1-film', 'street1-1', 'شما لباسچی پوشیدین؟' ); ?><p class="note video-caption-note">زیرنویس این ویدئو توصیف صحنه‌هاست. متن گفت‌وگو هنوز بازبینی نشده است.</p></div>
    <div class="copy"><?php lc_eyebrow( '03 / OUT IN THE CITY' ); ?><h2>شما لباسچی پوشیدین؟</h2><p>از قاب عکاسی بیرون می‌آییم و در خیابان گفت‌وگو می‌کنیم. میکروفون نارنجی، هوای آزاد و لباس‌هایی که در حرکت دیده می‌شوند.</p><?php $manjil = lc_product( 'manjil' ); if ( $manjil ) : ?><a class="text-link" href="<?php echo esc_url( $manjil->get_permalink() ); ?>">بادگیر منجیل <?php lc_icon( 'left' ); ?></a><?php endif; ?></div>
  </div>
</section>
<?php elseif ( 'size-guide' === $slug ) : ?>
<section class="wrap section size-guide-page" aria-labelledby="page-title">
  <header class="page-heading"><?php lc_eyebrow( 'FIND YOUR FIT' ); ?><h1 id="page-title">اندازهٔ لباسِ خودت را بشناس.</h1><p class="intro">یک لباس مشابه که تن‌خورش را دوست داری انتخاب کن. آن را روی سطح صاف بگذار و این سه اندازه را بگیر.</p></header>
  <nav class="size-model-tabs" aria-label="انتخاب مدل برای راهنمای سایز">
    <a class="button <?php echo 'aten' === $selected_model ? 'is-selected' : 'button-outline'; ?>" href="<?php echo esc_url( add_query_arg( 'model', 'aten', lc_url( 'size-guide' ) ) ); ?>" <?php if ( 'aten' === $selected_model ) { echo 'aria-current="page"'; } ?>>بامبر آتن-آ</a>
    <a class="button <?php echo 'manjil' === $selected_model ? 'is-selected' : 'button-outline'; ?>" href="<?php echo esc_url( add_query_arg( 'model', 'manjil', lc_url( 'size-guide' ) ) ); ?>" <?php if ( 'manjil' === $selected_model ) { echo 'aria-current="page"'; } ?>>بادگیر منجیل</a>
  </nav>
  <div class="two-col guide-layout">
    <figure class="measurement-figure">
      <div class="measurement-photo model-<?php echo esc_attr( $selected_model ); ?>"><?php lc_photo( 'aten' === $selected_model ? 'aten-5' : 'manjil-4', 'large', [ 'class' => 'guide-photo' ] ); ?><i class="measure-line measure-line-chest" aria-hidden="true"></i><i class="measure-line measure-line-length" aria-hidden="true"></i><span class="measure-marker measure-marker-1" aria-hidden="true">۱</span><span class="measure-marker measure-marker-2" aria-hidden="true">۲</span><span class="measure-marker measure-marker-3" aria-hidden="true">۳</span></div>
      <figcaption>محل کلی اندازه‌ها روی <?php echo esc_html( $model_name ); ?>. خط‌ها مقیاس اندازه‌گیری ندارند. اندازه‌گیری را روی لباس مشابهِ صاف پهن‌شده انجام بده.</figcaption>
    </figure>
    <div class="copy"><h2>سه اندازه، به سانتی‌متر.</h2><ol class="numbered-steps"><li><h3>عرض سینه</h3><p>لباس را بدون کشیدن پارچه صاف کن. از زیر بغل یک طرف تا زیر بغل طرف دیگر را اندازه بگیر. این عدد عرض لباس است.</p></li><li><h3>قد لباس</h3><p>از بالاترین نقطهٔ سرشانه کنار یقه تا پایین‌ترین لبهٔ لباس اندازه بگیر.</p></li><li><h3>قد آستین</h3><p>از درز اتصال آستین روی شانه تا انتهای سرآستین اندازه بگیر. محل شروع اندازه را همراه عدد برایمان بفرست.</p></li></ol><p class="note">برای مقایسهٔ دقیق، از لباس پهن‌شده کنار متر هم عکس بگیر. در مدل‌هایی با سرشانهٔ افتاده، محل درز می‌تواند روی اندازهٔ آستین اثر بگذارد.</p></div>
  </div>
  <section class="guide-table-section" aria-labelledby="size-table-title"><h2 id="size-table-title">اندازه‌های <?php echo esc_html( $model_name ); ?></h2>
    <p><?php echo 'aten' === $selected_model ? 'این مدل با یک سایز آزاد و بازهٔ اعلام‌شدهٔ ۳۶ تا ۴۴ معرفی شده است. اندازه‌های واقعی لباس معیار مناسب‌تری برای انتخاب‌اند.' : 'این مدل با دو سایز S و M معرفی شده است. اندازه‌های هر رنگ و سایز را پیش از نهایی‌کردن سفارش بررسی کن.'; ?></p>
    <div class="table-scroll" role="region" aria-label="جدول اندازه‌ها" tabindex="0"><table class="size-table"><caption>تمام اندازه‌ها به سانتی‌متر هستند. «استعلام» یعنی اندازهٔ تأییدشده هنوز درج نشده است.</caption><thead><tr><th scope="col">رنگ</th><th scope="col">سایز</th><th scope="col">عرض سینه</th><th scope="col">قد لباس</th><th scope="col">آستین</th></tr></thead><tbody>
    <?php if ( ! empty( $model_data['colors'] ) ) : foreach ( $model_data['colors'] as $color ) : foreach ( $color['sizes'] ?? [] as $size ) : ?>
      <tr><th scope="row"><?php echo esc_html( $color['name'] ); ?></th><td><bdi><?php echo esc_html( $size['name'] ); ?></bdi></td><?php foreach ( [ 'chest', 'length', 'sleeve' ] as $measurement ) : ?><td><?php $value = $size['measurements'][ $measurement ] ?? ''; echo '' !== (string) $value && is_numeric( $value ) ? esc_html( number_format_i18n( (float) $value, (float) $value === floor( (float) $value ) ? 0 : 1 ) ) : 'استعلام'; ?></td><?php endforeach; ?></tr>
    <?php endforeach; endforeach; else : ?>
      <tr><th scope="row">همهٔ رنگ‌ها</th><td><?php echo 'aten' === $selected_model ? 'فری‌سایز ۳۶ تا ۴۴' : '<bdi dir="ltr">S / M</bdi>'; ?></td><td>استعلام</td><td>استعلام</td><td>استعلام</td></tr>
    <?php endif; ?>
    </tbody></table></div><p class="note">اندازهٔ مدنظرت را در دایرکت بپرس و با لباس خودت مقایسه کن. بازهٔ سایز به‌تنهایی تضمین تن‌خور نیست.</p>
    <div class="button-row"><a class="button" href="<?php echo esc_url( $instagram ); ?>" target="_blank" rel="noopener noreferrer">پرسیدن اندازه‌ها در اینستاگرام <?php lc_icon( 'instagram' ); ?><span class="screen-reader-text">، در برگهٔ جدید</span></a><?php if ( $model_product ) : ?><a class="text-link" href="<?php echo esc_url( $model_product->get_permalink() ); ?>">برگشت به <?php echo esc_html( $model_name ); ?> <?php lc_icon( 'left' ); ?></a><?php endif; ?></div>
  </section>
  <section class="guide-order" aria-labelledby="order-guide-title"><h2 id="order-guide-title">حالا چطور سفارش بدهم؟</h2><ol class="numbered-steps"><li><h3>رنگ و سایز را انتخاب کن.</h3><p>در صفحهٔ محصول، عکس‌های رنگ مدنظرت را ببین و سایز را انتخاب کن.</p></li><li><h3>مشخصات را کپی کن.</h3><p>می‌توانی چند انتخاب را به فهرست سفارش اضافه کنی و یک پیام آماده داشته باشی.</p></li><li><h3>در دایرکت هماهنگ کن.</h3><p>پیام را خودت برای لباسچی بفرست. قیمت، موجودی، هزینه و زمان ارسال را پیش از پرداخت در همان گفت‌وگو تأیید کن.</p></li></ol><a class="text-link" href="<?php echo esc_url( lc_url( 'order' ) ); ?>">رفتن به فهرست سفارش <?php lc_icon( 'left' ); ?></a></section>
</section>
<?php elseif ( 'contact' === $slug ) : ?>
<section class="wrap section contact-page" aria-labelledby="page-title">
  <header class="page-heading"><?php lc_eyebrow( 'LET’S TALK' ); ?><h1 id="page-title">دربارهٔ لباست حرف بزنیم.</h1><p class="intro">برای انتخاب رنگ و سایز، پرسیدن قیمت و هماهنگی سفارش، در دایرکت اینستاگرام به لباسچی پیام بده.</p></header>
  <div class="two-col contact-layout"><figure><?php lc_photo( 'duo-3', 'large' ); ?><figcaption>منجیل در دو رنگ، در پیچ راه‌پله.</figcaption></figure><div class="copy"><?php lc_eyebrow( 'TEHRAN / IRAN' ); ?><h2>همین‌جا پیدامان می‌کنی.</h2><p>نام مدل، رنگ و سایز مدنظرت را همراه پیامت بفرست تا دربارهٔ همان انتخاب صحبت کنیم.</p><a class="button" href="<?php echo esc_url( $instagram ); ?>" target="_blank" rel="noopener noreferrer"><?php lc_icon( 'instagram' ); ?> <bdi dir="ltr">@lebaschi__</bdi><span class="screen-reader-text">، بازکردن اینستاگرام در برگهٔ جدید</span></a><p class="note">می‌توانی از فهرست سفارش، مشخصات چند لباس را یکجا کپی کنی.</p><a class="text-link" href="<?php echo esc_url( lc_url( 'order' ) ); ?>">فهرست سفارش من <?php lc_icon( 'left' ); ?></a></div></div>
  <div class="faq"><h2>قبل از فرستادن پیام</h2><details><summary>برای انتخاب سایز چه اطلاعاتی بفرستم؟</summary><p>نام مدل و اندازهٔ عرض سینه، قد و آستین یک لباس مشابه که تن‌خورش را دوست داری. <a href="<?php echo esc_url( lc_url( 'size-guide' ) ); ?>">راهنمای اندازه‌گیری</a> را ببین.</p></details><details><summary>قیمت و موجودی را از کجا بپرسم؟</summary><p>در صفحهٔ محصول، رنگ و سایز را انتخاب کن و متن آماده را در دایرکت بفرست. قیمت و موجودی همان انتخاب را پیش از پرداخت تأیید کن.</p></details><details><summary>هزینه و زمان ارسال چقدر است؟</summary><p>شهر مقصد را همراه انتخابت بنویس و هزینه و زمان ارسال را در دایرکت بپرس.</p></details><details><summary>چطور دربارهٔ تعویض یا بازگشت بپرسم؟</summary><p>شرایط تعویض و بازگشتِ همان سفارش را پیش از تأیید خرید در دایرکت هماهنگ کن. اگر دربارهٔ سفارشی که گرفته‌ای سؤال داری، مشخصات سفارش و تصویر لباس را بفرست.</p></details></div>
</section>
<?php elseif ( 'order' === $slug ) : ?>
<section class="wrap section order-page" aria-labelledby="page-title"><header class="page-heading"><?php lc_eyebrow( 'YOUR SELECTION' ); ?><h1 id="page-title">فهرست سفارش تو.</h1><p class="intro">انتخاب‌هایت را کنار هم ببین. پیام را کپی کن و برای پرسیدن قیمت و موجودی در دایرکت لباسچی بفرست.</p></header>
  <div class="empty-state" data-order-empty><p class="eyebrow">از کدام مدل شروع کنیم؟</p><h2>هنوز لباسی به فهرست اضافه نکرده‌ای.</h2><p>در صفحهٔ محصول رنگ و سایز را انتخاب کن و به فهرستت اضافه کن.</p><a class="button" href="<?php echo esc_url( lc_url( 'shop' ) ); ?>">دیدن لباس‌ها <?php lc_icon( 'left' ); ?></a></div>
  <div class="two-col order-layout" data-order-filled hidden><div><h2>انتخاب‌های من</h2><div data-order-list></div><button class="text-link" type="button" data-clear-order>پاک‌کردن فهرست</button></div><div class="order-summary"><h2>پیام آمادهٔ تو</h2><label for="inquiry-order-message">مشخصات انتخاب‌ها</label><textarea id="inquiry-order-message" data-order-text rows="9" readonly aria-describedby="order-help"></textarea><p id="order-help" class="note">این فهرست در همین مرورگر نگه داشته می‌شود. فرستادن پیام و تأیید سفارش در دایرکت انجام می‌شود.</p><div class="button-row"><button type="button" class="button" data-copy-order>کپی مشخصات</button><a class="button button-outline" href="<?php echo esc_url( $instagram ); ?>" target="_blank" rel="noopener noreferrer">سفارش در اینستاگرام <?php lc_icon( 'instagram' ); ?><span class="screen-reader-text">، در برگهٔ جدید</span></a></div><p role="status" aria-live="polite" data-copy-status></p><p class="note">قیمت، موجودی و زمان ارسال را پیش از پرداخت در گفت‌وگو تأیید کن.</p></div></div>
  <noscript><p class="note">برای ساخت فهرست در این صفحه، جاوااسکریپت مرورگر را فعال کن. می‌توانی نام مدل، رنگ و سایز را هم مستقیم در <a href="<?php echo esc_url( $instagram ); ?>" target="_blank" rel="noopener noreferrer">دایرکت اینستاگرام</a> بنویسی.</p></noscript>
  <a class="text-link continue-shopping" href="<?php echo esc_url( lc_url( 'shop' ) ); ?>">ادامهٔ دیدن لباس‌ها <?php lc_icon( 'left' ); ?></a>
</section>
<?php elseif ( 'favorites' === $slug ) : ?>
<section class="wrap section favorites-page" aria-labelledby="page-title"><header class="page-heading"><?php lc_eyebrow( 'SAVED FOR LATER' ); ?><h1 id="page-title">لباس‌هایی که چشم‌ات را گرفته.</h1><p class="intro">با علامت قلب، انتخاب‌هایت را برای بعد نگه دار. علاقه‌مندی‌ها در همین مرورگر ذخیره می‌شوند.</p></header><div class="empty-state" data-favorites-empty><h2>اولین علاقه‌مندی‌ات را پیدا کن.</h2><p>قلب کنار هر لباس را بزن تا اینجا ببینی‌اش.</p><a class="button" href="<?php echo esc_url( lc_url( 'shop' ) ); ?>">دیدن لباس‌ها <?php lc_icon( 'left' ); ?></a></div><div class="product-grid" data-favorites-grid></div><noscript><p class="note">برای ذخیره و دیدن علاقه‌مندی‌ها، جاوااسکریپت مرورگر را فعال کن.</p></noscript></section>
<?php else : ?>
<section class="wrap section page-body"><header class="page-heading"><h1 id="page-title"><?php the_title(); ?></h1></header><div class="prose"><?php the_content(); wp_link_pages(); ?></div></section>
<?php endif; ?>
<?php get_footer(); ?>
