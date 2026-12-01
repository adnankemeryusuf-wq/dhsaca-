<?php
declare(strict_types=1);

$homeShort = false; // false = full home page (all sections); set true for the short home page

/**
 * DHSACA
 * Public home page. Everything shown here is visible without login.
 * Members-only areas (Events, Jobs, Mentorship)
 * appear in the menu only after login.
 */

require_once __DIR__ . '/config/bootstrap.php';
require_once __DIR__ . '/includes/layout/helpers.php';
require_once __DIR__ . '/includes/layout/components.php';
require_once __DIR__ . '/includes/layout/gallery.php';
require_once __DIR__ . '/includes/layout/social.php';
require_once __DIR__ . '/includes/auth/session.php';
require_once __DIR__ . '/includes/auth/Auth.php';
require_once __DIR__ . '/includes/i18n/Language.php';
require_once __DIR__ . '/includes/data/registration_options.php';
require_once __DIR__ . '/includes/content/content.php';

$pageTitle = __('nav.home');
require_once __DIR__ . '/includes/layout/header.php';

$isLoggedIn = Auth::check();

/* Real numbers from the database; hidden when unavailable or zero. */
$stats = public_statistics();
$statItems = [];

if ($stats !== null) {
    $statItems = [
        [number_format((int) $stats['registered']),        rt('Registered Alumni', 'Barattoota duraanii galmaa\'an', 'የተመዘገቡ ምሩቃን')],
        [number_format((int) $stats['years']),              rt('Graduating Batches', 'Gareewwan eebbifaman', 'የተመረቁ ባቾች')],
        [number_format((int) ($stats['countries'] ?? 0)),   rt('Countries Represented', 'Biyyoota bakka bu\'aman', 'የተወከሉ አገሮች')],
        [number_format((int) $stats['members']),            rt('Active Members', 'Miseensota hojii irra jiran', 'ንቁ አባላት')],
    ];
} else {
    /* Database unavailable: still show the four counters. */
    $statItems = [
        ['0', rt('Registered Alumni', 'Barattoota duraanii galmaa\'an', 'የተመዘገቡ ምሩቃን')],
        ['0', rt('Graduating Batches', 'Gareewwan eebbifaman', 'የተመረቁ ባቾች')],
        ['0', rt('Countries Represented', 'Biyyoota bakka bu\'aman', 'የተወከሉ አገሮች')],
        ['0', rt('Active Members', 'Miseensota hojii irra jiran', 'ንቁ አባላት')],
    ];
}

$contactItems = [
    ['contact.office',   CONTACT_OFFICE],
    ['contact.phone',    CONTACT_PHONE],
    ['contact.email',    CONTACT_EMAIL],
    ['contact.location', CONTACT_LOCATION !== '' ? CONTACT_LOCATION : 'Deder, East Hararghe, Oromia, Ethiopia'],
];

$galleryPreview = array_slice(gallery_items(), 0, 4);

/* Next 3 published events (hidden when none or when the database is unavailable). */
try { require_once __DIR__ . '/includes/database/ensure_schema.php'; dhsaca_ensure_events(db()); } catch (Throwable $eventsSchemaError) { /* database unavailable */ }
$homeEvents = [];
try {
    $homeEvents = db()->query(
        "SELECT id, title, venue, start_datetime FROM events
          WHERE status = 'published' AND start_datetime >= NOW()
          ORDER BY start_datetime ASC LIMIT 3"
    )->fetchAll();
} catch (Throwable $homeEventsError) {
    $homeEvents = [];
}

?>

<!-- ================= HERO ================= -->
<section class="hero hero--photo" id="top">
    <div class="hero-slider">
        <div class="hero-slide is-active"><img src="/DHSACA/public/assets/images/ref/slide-home-hero.jpg" alt=""></div>
        <div class="hero-slide"><img src="/DHSACA/public/assets/images/ref/slide-alumni-books.jpg" alt="" loading="lazy"></div>
        <div class="hero-slide"><img src="/DHSACA/public/assets/images/ref/slide-school-corridor.jpg" alt="" loading="lazy"></div>
        <div class="hero-slide"><img src="/DHSACA/public/assets/images/ref/slide-meeting.jpg" alt="" loading="lazy"></div>
        <div class="hero-slide"><img src="/DHSACA/public/assets/images/ref/slide-school-gate.jpg" alt="" loading="lazy"></div>
    </div>
    <div class="hero-dots">
        <button type="button" class="hero-dot is-active" aria-label="Slide 1"></button>
        <button type="button" class="hero-dot" aria-label="Slide 2"></button>
        <button type="button" class="hero-dot" aria-label="Slide 3"></button>
        <button type="button" class="hero-dot" aria-label="Slide 4"></button>
        <button type="button" class="hero-dot" aria-label="Slide 5"></button>
    </div>
    <button type="button" class="hero-next" aria-label="Next slide">&rsaquo;</button>
    <div class="container">
        <div class="hero-copy">
            <span class="hero-eyebrow"><?= e(rt('Since 1968', 'Bara 1968 irraa eegalee', 'ከ1968 ጀምሮ')) ?></span>
            <h1><?= str_replace('Deder High School', '<span class="hl">Deder High School</span>', e(__('home.welcome'))) ?></h1>
            <p><?= e(__('home.hero.lead')) ?></p>

            <div class="hero-buttons">
                <?php if (!$isLoggedIn): ?>
                    <a href="/DHSACA/auth/register.php" class="btn btn-hero-ghost">
                        <?= e(__('home.cta_join')) ?> <span aria-hidden="true">&rarr;</span>
                    </a>
                <?php else: ?>
                    <a href="/DHSACA/donate/" class="btn btn-hero-ghost">
                        <?= e(__('home.cta_donate_now')) ?> <span aria-hidden="true">&#9825;</span>
                    </a>
                <?php endif; ?>
                <a href="/DHSACA/about/" class="btn btn-hero-outline"><?= e(__('home.learn_more')) ?></a>
            </div>
            <?php if (!$isLoggedIn): ?>
                <p class="hero-login"><?= e(rt('Already a member?', 'Duraan miseensa dha?', 'አባል ነዎት?')) ?>
                    <a href="/DHSACA/auth/login.php"><?= e(rt('Login', 'Seeni', 'ይግቡ')) ?></a></p>
            <?php endif; ?>
        </div>
    </div>
</section>
<script src="/DHSACA/public/assets/js/hero-slider.js" defer></script>

<!-- ================= FOUR PILLARS ================= -->
<section class="pillars" aria-label="<?= e(APP_SHORT_NAME) ?>">
    <div class="container pillars-grid">
        <div class="pillar">
            <span class="pillar-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3 1 9l4 2.2V16c0 1.7 3.1 3 7 3s7-1.3 7-3v-4.8l2-1.1V16h2V9L12 3zm0 2.3L17.9 9 12 12.2 6.1 9 12 5.3zM7 12.3l5 2.7 5-2.7V16c0 .3-2 1-5 1s-5-.7-5-1v-3.7z"/></svg></span>
            <div><h3><?= e(__('feat.edu.t')) ?></h3><p><?= e(__('feat.edu.d')) ?></p></div>
        </div>
        <div class="pillar">
            <span class="pillar-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 11a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm6.5 0a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5zM9 13c-2.7 0-8 1.3-8 4v2h16v-2c0-2.7-5.3-4-8-4zm6.5 0c-.4 0-.8 0-1.3.1 1.4.9 2.3 2.1 2.3 3.9v2H23v-2c0-2.4-4.4-4-7.5-4z"/></svg></span>
            <div><h3><?= e(__('feat.com.t')) ?></h3><p><?= e(__('feat.com.d')) ?></p></div>
        </div>
        <div class="pillar">
            <span class="pillar-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m12 21-1.5-1.3C5.4 15.1 2 12 2 8.5A5.5 5.5 0 0 1 7.5 3c1.7 0 3.4.8 4.5 2.1A6 6 0 0 1 16.5 3 5.5 5.5 0 0 1 22 8.5c0 3.5-3.4 6.6-8.5 11.2L12 21zm0-2.7c4.4-4 7-6.6 7-9.8A3.5 3.5 0 0 0 15.5 5c-1.4 0-2.7.9-3.2 2h-1.6C10.200 5.900 8.900 5 7.500 5A3.500 3.500 0 0 0 4 8.500c0 3.200 2.600 5.800 8 9.800z"/></svg></span>
            <div><h3><?= e(__('feat.cha.t')) ?></h3><p><?= e(__('feat.cha.d')) ?></p></div>
        </div>
        <div class="pillar">
            <span class="pillar-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 11l5-5 4 1 3-1 6 5v2l-2 2-2-1-3 3-3-1-2 2-2-2 1-2-3-2v-1zm16-1-3-2.500-3 1-3.500-1L4.500 11l2 1.300-.8 1.700.8.800 1.400-1.400 3.300 1 2.800-2.800 2.200 1 .8-.8V12l-1.200-1z"/></svg></span>
            <div><h3><?= e(__('feat.alu.t')) ?></h3><p><?= e(__('feat.alu.d')) ?></p></div>
        </div>
    </div>
</section>

<?php if ($statItems !== []): ?>
<!-- ================= STATISTICS (real data) ================= -->
<div class="stats">
    <div class="container">
        <div class="stats-grid" style="grid-template-columns: repeat(<?= count($statItems) ?>, 1fr);">
            <?php
            $statIcons = [
                'M9 11a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm6.500 0a2.500 2.500 0 1 0 0-5 2.500 2.500 0 0 0 0 5zM9 13c-2.700 0-8 1.300-8 4v2h16v-2c0-2.700-5.300-4-8-4zm6.500 0c-.4 0-.8 0-1.300.1 1.400.9 2.300 2.100 2.300 3.900v2H23v-2c0-2.400-4.400-4-7.500-4z',
                'M12 3C7.600 3 4 4.300 4 6s3.600 3 8 3 8-1.300 8-3-3.600-3-8-3zM4 9v3c0 1.700 3.600 3 8 3s8-1.300 8-3V9c0 1.700-3.600 3-8 3S4 10.700 4 9zm0 6v3c0 1.700 3.600 3 8 3s8-1.300 8-3v-3c0 1.700-3.600 3-8 3s-8-1.300-8-3z',
                'M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm6.900 9h-3a15.700 15.700 0 0 0-1.300-6A8 8 0 0 1 18.900 11zM12 4c.8 1 1.700 3.100 2 7h-4c.3-3.900 1.200-6 2-7zM9.400 5a15.700 15.700 0 0 0-1.300 6h-3A8 8 0 0 1 9.400 5zM5.100 13h3c.1 2.300.6 4.400 1.300 6a8 8 0 0 1-4.300-6zm4.900 0h4c-.3 3.900-1.200 6-2 7-.8-1-1.700-3.100-2-7zm4.600 6c.7-1.600 1.200-3.700 1.300-6h3a8 8 0 0 1-4.300 6z',
                'M12 2l2.900 6.100 6.600.8-4.900 4.600 1.300 6.600L12 16.800 6.100 20.100l1.300-6.600L2.500 8.900l6.600-.8L12 2z',
            ];
            foreach ($statItems as $statIdx => [$number, $label]): ?>
                <div class="stat">
                    <span class="stat-ico" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="<?= e($statIcons[$statIdx] ?? $statIcons[3]) ?>"/></svg></span>
                    <div class="stat-text">
                        <strong><?= e($number) ?></strong>
                        <span><?= e($label) ?></span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php endif; ?>

<?php if ($isLoggedIn): ?>
<!-- ================= MEMBER QUICK LINKS ================= -->
<section class="section" id="member-links">
    <div class="container">
        <div class="section-heading">
            <h2><?= e(rt('Welcome back', 'Baga nagaan dhuftan', 'እንኳን ደህና መጡ')) ?></h2>
        </div>
        <p class="section-action">
            <a class="btn btn-primary" href="<?= e($dashboardPath ?? '/DHSACA/member/dashboard/') ?>"><?= e(rt('My dashboard', 'Daashboordii koo', 'የእኔ ዳሽቦርድ')) ?></a>
            <a class="btn btn-outline" href="/DHSACA/events/"><?= e(rt('Events', 'Taateewwan', 'ዝግጅቶች')) ?></a>
            <a class="btn btn-outline" href="/DHSACA/jobs/"><?= e(rt('Jobs', 'Hojiiwwan', 'ሥራዎች')) ?></a>
        </p>
    </div>
</section>
<?php endif; ?>

<!-- ================= ABOUT ================= -->
<section id="about">
    <div class="container about-stack">

        <div class="about-grid about-grid--3">
            <div class="about-image">
                <img
                    src="/DHSACA/public/assets/images/home/about-photo.jpg"
                    alt="<?= e(__('gallery.cap.assembly')) ?>"
                    loading="lazy"
                >
            </div>

            <div class="about-content">
                <span class="eyebrow-line"><?= e(rt('About DHSACA', 'Waa\'ee DHSACA', 'ስለ DHSACA')) ?></span>
                <h2><?= e(__('app.name')) ?></h2>
                <p><?= e(__('home.about.long')) ?></p>
                <p class="section-action section-action--left">
                    <a class="btn btn-primary btn-details" href="/DHSACA/about/"><?= e(rt('View Details', 'Bal\'ina ilaali', 'ዝርዝር ይመልከቱ')) ?> <span aria-hidden="true">&rarr;</span></a>
                </p>
            </div>

            <aside class="mv-stack">
                <div class="mv-card">
                    <span class="mv-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a10 10 0 1 0 10 10h-2a8 8 0 1 1-8-8V2zm0 5a5 5 0 1 0 5 5h-2a3 3 0 1 1-3-3V7zm0 4a1 1 0 1 0 1 1h-1v-1zm1-1 7-7h2v2l-7 7z"/></svg></span>
                    <div><h3><?= e(__('home.mission.title')) ?></h3><p><?= e(__('home.mission.text')) ?></p></div>
                </div>
                <div class="mv-card">
                    <span class="mv-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5C6.500 5 2.700 9 1 12c1.700 3 5.500 7 11 7s9.300-4 11-7c-1.700-3-5.500-7-11-7zm0 11.500A4.500 4.500 0 1 1 12 7.500a4.500 4.500 0 0 1 0 9zm0-7a2.500 2.500 0 1 0 0 5 2.500 2.500 0 0 0 0-5z"/></svg></span>
                    <div><h3><?= e(__('home.vision.title')) ?></h3><p><?= e(__('home.vision.short')) ?></p></div>
                </div>
            </aside>
        </div>

    </div>
</section>

<?php if (!$homeShort): /* removed from short home page */ ?>
<!-- ================= PLANNED: DIS ICT CENTER ================= -->
<section class="section--alt" id="ict-center">
    <div class="container ict-grid">
        <figure class="ict-figure">
            <img src="/DHSACA/public/assets/images/home/ict-center.jpg"
                 alt="<?= e(rt('Concept design of the DIS ICT Center', 'Bifa karoora Giddugala ICT DIS', 'የDIS ICT ማዕከል የንድፍ ምስል')) ?>" loading="lazy">
            <figcaption><?= e(rt('Concept design', 'Bifa karoora (fakkii yaadaa)', 'የንድፍ ምስል')) ?></figcaption>
        </figure>
        <div class="ict-copy">
            <span class="eyebrow-line"><?= e(rt('Planned project', 'Pirojektii karoorfame', 'የታቀደ ፕሮጀክት')) ?></span>
            <h2><?= e(rt('DIS ICT Center', 'Giddugala ICT DIS', 'DIS ICT ማዕከል')) ?></h2>
            <p><?= e(rt('We plan to build a modern ICT Center for our school and community. It will give learners a place to study technology and build digital skills for tomorrow.', 'Mana barumsaa fi hawaasa keenyaaf Giddugala ICT ammayyaawaa ijaaruuf karoorfanneerra. Barattoonni teknooloojii itti baratanii fi dandeettii dijiitaalaa boruuf itti horatan ta\'a.', 'ለትምህርት ቤታችንና ለማህበረሰባችን ዘመናዊ የICT ማዕከል ለመገንባት አቅደናል። ተማሪዎች ቴክኖሎጂን የሚማሩበትና ለነገ የዲጂታል ክህሎት የሚያዳብሩበት ቦታ ይሆናል።')) ?></p>
            <ul class="ict-points">
                <li><?= e(rt('Modern computer classrooms', 'Kutaalee kompiyuuterii ammayyaawaa', 'ዘመናዊ የኮምፒውተር ክፍሎች')) ?></li>
                <li><?= e(rt('Digital skills training for students and the community', 'Leenjii dandeettii dijiitaalaa barattootaa fi hawaasaaf', 'ለተማሪዎችና ለማህበረሰብ የዲጂታል ክህሎት ሥልጠና')) ?></li>
                <li><?= e(rt('A lasting home for technology learning in Deder', 'Mana itti fufiinsa qabu barnoota teknooloojii Dedeerii', 'በደደር ለቴክኖሎጂ ትምህርት ዘላቂ ቤት')) ?></li>
            </ul>
            <div class="ict-appeal">
                <strong><?= e(rt('We need your support to build it.', 'Ijaaruuf deeggarsa keessan nu barbaachisa.', 'ለመገንባት የእርስዎ ድጋፍ ያስፈልገናል።')) ?></strong>
                <p><?= e(rt('Every gift brings the ICT Center closer. Give once or join as a member and help us build it together.', 'Gumaachi hundi Giddugala ICT gara dhiyootti nu fida. altokko gumaachi ykn miseensa ta\'ii waliin ijaarra.', 'እያንዳንዱ ስጦታ የICT ማዕከሉን ያቀርበዋል። አንድ ጊዜ ይለግሱ ወይም አባል ይሁኑና በጋራ እንገንባው።')) ?></p>
            </div>
            <p class="section-action section-action--left">
                <a class="btn btn-primary" href="/DHSACA/donate/?purpose=ict-center"><?= e(rt('Support the ICT Center', 'Giddugala ICT deeggari', 'የICT ማዕከሉን ይደግፉ')) ?> <span aria-hidden="true">&rarr;</span></a>
                <?php if (!$isLoggedIn): ?>
                    <a class="btn btn-outline" href="/DHSACA/auth/register.php"><?= e(__('home.cta_join')) ?></a>
                <?php endif; ?>
            </p>
        </div>
    </div>
</section>

<?php endif; /* end removed section */ ?>
<?php
/* Deder city photo: put the file at public/assets/images/home/deder-city.jpg
   (the section stays hidden until the file exists). */
$dederCityRel = 'public/assets/images/home/deder-city.jpg';
$dederCityOk  = is_file(__DIR__ . '/' . $dederCityRel);
?>
<?php if (!$homeShort && $dederCityOk): ?>
<!-- ================= DEDER AND OUR COMMUNITY (city photo only) ================= -->
<section class="section" id="deder-community">
    <div class="container ict-grid deder-grid">
        <figure class="ict-figure deder-city">
            <img src="/DHSACA/<?= e($dederCityRel) ?>"
                 alt="<?= e(rt('View of Deder town', 'Mul\'ata magaalaa Dedeer', 'የደደር ከተማ እይታ')) ?>"
                 loading="lazy">
        </figure>
        <div class="ict-copy">
            <span class="eyebrow-line"><?= e(rt('Land of peace', 'Biyya Daada Nagayaa', 'የሰላም ምድር')) ?></span>
            <h2><?= e(rt('Deder and our community', 'Deder fi hawaasa keenya', 'ደደር እና ማህበረሰባችን')) ?></h2>
            <p><?= e(rt('Deder is a town in East Hararghe, Oromia, known as a "Land of Peace". Generations of its people have studied, worked and grown here. Deder High School, teaching grades 9-12 since 1968, is where many well-known people began their studies and then spread across the country.', 'Deder magaalaa Harargee Bahaa, Oromiyaa keessa jirtu yoo taatu, "Biyya Daada Nagayaa" jedhamtee beekamti. Dhaloonni baay\'een asitti baratanii, hojjatanii fi guddatan. Mana Barumsaa Sadarkaa Lammaffaa Deder, bara 1968 irraa kaasee kutaa 9-12 barsiisu, iddoo namoonni beekamoon baay\'een barachuu jalqabanii biyya guutuu keessatti babal\'atan dha.', 'ደደር በምሥራቅ ሐረርጌ፣ ኦሮሚያ የምትገኝ ከተማ ስትሆን «የሰላም ምድር» በመባል ትታወቃለች። በርካታ ትውልዶች እዚህ ተምረዋል፣ ሠርተዋል፣ አድገዋል። ከ1968 ጀምሮ ከ9-12ኛ ክፍል የሚያስተምረው የደደር ሁለተኛ ደረጃ ትምህርት ቤት ብዙ ታዋቂ ሰዎች ትምህርታቸውን የጀመሩበትና በኋላ በመላው ሀገር የተሰራጩበት ነው።')) ?></p>
            <p><?= e(rt('DHSACA brings its alumni together to do what is expected of us for this community. Through education, community projects and support for those in need, we work hand in hand to strengthen the place that raised us.', 'DHSACA hawaasa kanaaf wanta nurraa eegamu hojjachuuf barattoota duraanii walitti fida. Barnootaan, pirojektoota hawaasaatiin fi deeggarsa warra rakkataniin, iddoo nu guddise cimsuuf harka wal qabnee hojjanna.', 'DHSACA ለዚህ ማኅበረሰብ ከእኛ የሚጠበቀውን ለማድረግ የቀድሞ ተማሪዎችን ያሰባስባል። በትምህርት፣ በማኅበረሰብ ፕሮጀክቶችና ለተቸገሩት በሚደረግ ድጋፍ፣ ያሳደገንን ቦታ ለማጠናከር እጅ ለእጅ ተያይዘን እንሠራለን።')) ?></p>
        </div>
    </div>
</section>
<style>
/* ICT Center and Deder sections: same layout and image size as "About DHSACA"
   (photo on the left, text on the right, one standard 3:2 photo size). */
body.is-home main :is(#ict-center, #deder-community) .ict-grid {
    display: grid; grid-template-columns: minmax(0, 388px) minmax(0, 1fr);
    gap: clamp(24px, 4vw, 48px); align-items: center;
}
body.is-home main :is(#ict-center, #deder-community) .ict-figure { order: 0 !important; margin: 0; width: 100%; max-width: 388px; justify-self: start; position: relative; }
body.is-home main :is(#ict-center, #deder-community) .ict-figure img {
    display: block; width: 100% !important; height: auto !important;
    aspect-ratio: 3 / 2; object-fit: cover; object-position: 50% 55%;
    border-radius: 18px; box-shadow: 0 10px 30px rgba(23, 50, 77, .12);
}
body.is-home main :is(#ict-center, #deder-community) .ict-copy { max-width: none; }
body.is-home main :is(#ict-center, #deder-community) .ict-copy h2 { margin-top: 6px; }
@media (max-width: 900px) {
    body.is-home main :is(#ict-center, #deder-community) .ict-grid { grid-template-columns: 1fr; }
    body.is-home main :is(#ict-center, #deder-community) .ict-figure { max-width: none; }
    body.is-home main :is(#ict-center, #deder-community) .ict-figure img { aspect-ratio: 4 / 3; }
}
</style>
<?php endif; ?>

<?php if (!$homeShort): /* removed from short home page */ ?>
<!-- ================= HOW TO JOIN ================= -->
<?php if (!$isLoggedIn): ?>
<section class="section" id="join">
    <div class="container">
        <div class="section-heading">
            <span><?= e(APP_SHORT_NAME) ?></span>
            <h2><?= e(rt('How to join', 'Akkamitti makamuu dandeessa', 'እንዴት መቀላቀል ይቻላል')) ?></h2>
            <p><?= e(rt('Joining takes three simple steps, from anywhere in the world.', 'Tarkaanfiiwwan salphaa sadiin, addunyaa irraa kamittuu makamuu dandeessa.', 'ከዓለም ማንኛውም ቦታ በሦስት ቀላል ደረጃዎች መቀላቀል ይችላሉ።')) ?></p>
        </div>
        <ol class="join-steps">
            <li><span class="join-num">1</span>
                <h3><?= e(rt('Register', 'Galmaa\'i', 'ተመዝገብ')) ?></h3>
                <p><?= e(rt('Fill in the short registration form.', 'Unka galmee gabaabaa guutii.', 'አጭሩን የምዝገባ ቅጽ ይሙሉ።')) ?></p></li>
            <li><span class="join-num">2</span>
                <h3><?= e(rt('Verify your email', 'Email kee mirkaneessi', 'ኢሜይልዎን ያረጋግጡ')) ?></h3>
                <p><?= e(rt('Open the link we send to your inbox.', 'Linkii inbox keetti ergamu bani.', 'ወደ ኢሜይልዎ የሚላከውን ሊንክ ይክፈቱ።')) ?></p></li>
            <li><span class="join-num">3</span>
                <h3><?= e(rt('Become a member', 'Miseensa ta\'i', 'አባል ይሁኑ')) ?></h3>
                <p><?= e(rt('Complete your profile, take part, give and connect.', 'Odeeffannoo kee guutii, hirmaadhu, gumaachi, walitti hidhami.', 'መገለጫዎን ያጠናቅቁ፣ ይሳተፉ፣ ይለግሱና ይገናኙ።')) ?></p></li>
        </ol>
        <p class="section-action">
            <a class="btn btn-primary" href="/DHSACA/auth/register.php"><?= e(__('home.cta_join')) ?> <span aria-hidden="true">&rarr;</span></a>
            <a class="btn btn-outline" href="/DHSACA/auth/login.php"><?= e(rt('Login', 'Seeni', 'ይግቡ')) ?></a>
        </p>
    </div>
</section>
<?php endif; ?>

<?php endif; /* end removed section */ ?>
<!-- ================= UPCOMING EVENTS (always shown) ================= -->
<section class="section" id="events">
    <div class="container">
        <div class="section-heading">
            <span><?= e(APP_SHORT_NAME) ?></span>
            <h2><?= e(__('events.upcoming')) ?></h2>
        </div>
        <?php if ($homeEvents === []): ?>
            <div class="cards cards--3">
                <article class="card"><div class="card-body">
                    <h3><?= e(rt('No upcoming events yet', 'Taateewwan dhufan ammaaf hin jiran', 'እስካሁን የሚመጡ ዝግጅቶች የሉም')) ?></h3>
                    <p class="muted"><?= e(rt('Please check back soon. New events will appear here as soon as they are published.', 'Maaloo dhiyeenyatti deebi\'ii ilaali. Taateewwan haaraan erga maxxanfamanii asitti mul\'atu.', 'እባክዎ በቅርቡ ተመልሰው ይመልከቱ። አዳዲስ ዝግጅቶች እንደታተሙ እዚህ ይታያሉ።')) ?></p>
                </div></article>
            </div>
        <?php else: ?>
        <div class="cards cards--3">
            <?php foreach ($homeEvents as $ev): ?>
                <article class="card"><div class="card-body">
                    <h3><?= e((string) $ev['title']) ?></h3>
                    <p><?= e(content_date_time((string) $ev['start_datetime'])) ?></p>
                    <?php if (!empty($ev['venue'])): ?><p class="muted"><?= e((string) $ev['venue']) ?></p><?php endif; ?>
                    <a class="btn btn-outline" href="/DHSACA/events/?event=<?= (int) $ev['id'] ?>"><?= e(__('events.view')) ?></a>
                </div></article>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        <p class="section-action"><a class="btn btn-primary" href="/DHSACA/events/"><?= e(__('events.upcoming')) ?></a></p>
    </div>
</section>

<?php if (!$homeShort): /* removed from short home page */ ?>
<!-- ================= WAYS TO GET INVOLVED ================= -->
<section class="section" id="involved">
    <div class="container">
        <div class="section-heading">
            <span><?= e(APP_SHORT_NAME) ?></span>
            <h2><?= e(rt('Ways to get involved', 'Karaawwan itti hirmaattan', 'የመሳተፊያ መንገዶች')) ?></h2>
            <p><?= e(rt('Every contribution, big or small, helps our school and community.', 'Gumaachi hundi, guddaas xiqqaas, mana barumsaa fi hawaasa keenya ni gargaara.', 'እያንዳንዱ አስተዋጽኦ፣ ትልቅም ይሁን ትንሽ፣ ትምህርት ቤታችንንና ማህበረሰባችንን ይረዳል።')) ?></p>
        </div>
        <div class="cards cards--3 involved-grid">
            <article class="card"><div class="card-body">
                <h3><?= e(rt('Donate', 'Gumaachi', 'ይለግሱ')) ?></h3>
                <p><?= e(rt('Support education, community and charity projects.', 'Pirojektoota barnootaa, hawaasaa fi araarsummaa deeggari.', 'የትምህርት፣ የማህበረሰብና የበጎ አድራጎት ፕሮጀክቶችን ይደግፉ።')) ?></p>
                <a class="text-link" href="/DHSACA/donate/"><?= e(__('nav.donate')) ?> <span aria-hidden="true">&rarr;</span></a>
            </div></article>
            <article class="card"><div class="card-body">
                <h3><?= e(rt('Become a member', 'Miseensa ta\'i', 'አባል ይሁኑ')) ?></h3>
                <p><?= e(rt('Join alumni from around the world and take part in our work.', 'Barattoota duraanii addunyaa irraa waliin makamii hojii keenyatti hirmaadhu.', 'ከዓለም ዙሪያ ካሉ ተማሪዎች ጋር ይቀላቀሉ።')) ?></p>
                <a class="text-link" href="<?= $isLoggedIn ? '/DHSACA/about/' : '/DHSACA/auth/register.php' ?>"><?= e($isLoggedIn ? __('home.learn_more') : __('home.cta_join')) ?> <span aria-hidden="true">&rarr;</span></a>
            </div></article>
            <article class="card"><div class="card-body">
                <h3><?= e(rt('Contact us', 'Nu qunnamaa', 'ያግኙን')) ?></h3>
                <p><?= e(rt('Ask a question, share an idea or offer to volunteer.', 'Gaaffii gaafadhu, yaada qoodi ykn tola ooluuf of dhiyeessi.', 'ጥያቄ ይጠይቁ፣ ሃሳብ ያካፍሉ ወይም በጎ ፈቃደኛ ይሁኑ።')) ?></p>
                <a class="text-link" href="/DHSACA/contact/"><?= e(__('nav.contact')) ?> <span aria-hidden="true">&rarr;</span></a>
            </div></article>
        </div>
    </div>
</section>

<?php endif; /* end removed section */ ?>

<?php
/* ---------- Alumni testimonials ----------
   Add real alumni quotes here (with their permission). The section stays
   hidden while this list is empty. Example of one entry:
   ['name' => 'Full name', 'role' => 'Batch 2005 · Doctor', 'text' => 'Their own words.'],
*/
$testimonials = [];
?>
<?php if (!$homeShort && $testimonials !== []): ?>
<!-- ================= ALUMNI TESTIMONIALS ================= -->
<section class="section--alt" id="testimonials">
    <div class="container">
        <div class="section-heading">
            <span><?= e(APP_SHORT_NAME) ?></span>
            <h2><?= e(rt('What our alumni say', 'Barattoonni duraanii maal jedhu', 'ምሩቃኖቻችን ምን ይላሉ')) ?></h2>
        </div>
        <div class="cards cards--3">
            <?php foreach (array_slice($testimonials, 0, 3) as $t): ?>
                <article class="card"><div class="card-body">
                    <p>&ldquo;<?= e((string) ($t['text'] ?? '')) ?>&rdquo;</p>
                    <h3><?= e((string) ($t['name'] ?? '')) ?></h3>
                    <?php if (!empty($t['role'])): ?><p class="muted"><?= e((string) $t['role']) ?></p><?php endif; ?>
                </div></article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if (!$homeShort): ?>
<!-- ================= FAQ ================= -->
<section class="section" id="faq">
    <div class="container faq-wrap">
        <div class="section-heading">
            <span><?= e(APP_SHORT_NAME) ?></span>
            <h2><?= e(rt('Frequently asked questions', 'Gaaffilee yeroo baay\'ee gaafataman', 'ተደጋግመው የሚጠየቁ ጥያቄዎች')) ?></h2>
        </div>
        <details class="faq-item">
            <summary><?= e(rt('Who can join?', 'Eenyutu makamuu danda\'a?', 'ማን መቀላቀል ይችላል?')) ?></summary>
            <p><?= e(rt('Anyone who studied at Deder High School can register, and everyone who believes in our mission can become a member.', 'Namni mana barumsaa Dedeeritti baratee hundi galmaa\'uu danda\'a; namni ergama keenya amanu hundis miseensa ta\'uu danda\'a.', 'በደደር ሁለተኛ ደረጃ ትምህርት ቤት የተማረ ማንኛውም ሰው መመዝገብ ይችላል፤ ተልዕኳችንን የሚያምን ሁሉ አባል መሆን ይችላል።')) ?></p>
        </details>
        <details class="faq-item">
            <summary><?= e(rt('How do I become a member?', 'Akkamitti miseensa nan ta\'a?', 'እንዴት አባል እሆናለሁ?')) ?></summary>
            <p><?= e(rt('Click "Become a Member", fill in the short registration form, verify your email from the link we send, then log in and complete your profile.', '"Miseensa ta\'i" cuqaasi, unka galmee gabaabaa guuti, linkii email keetti ergamu irraa email kee mirkaneessi, achiin booda seenii odeeffannoo kee guuti.', '"አባል ይሁኑ" የሚለውን ይጫኑ፣ አጭሩን የምዝገባ ቅጽ ይሙሉ፣ ከተላከልዎ ሊንክ ኢሜይልዎን ያረጋግጡ፣ ከዚያ ገብተው መገለጫዎን ያጠናቅቁ።')) ?></p>
        </details>
        <details class="faq-item">
            <summary><?= e(rt('Can I join from outside Ethiopia?', 'Biyya alaa irraa makamuu nan danda\'aa?', 'ከኢትዮጵያ ውጭ ሆኜ መቀላቀል እችላለሁ?')) ?></summary>
            <p><?= e(rt('Yes. Members take part, give and connect from wherever they live in the world.', 'Eeyyee. Miseensonni bakka jiraatan hundumaa irraa hirmaatu, gumaachu, walitti hidhamu.', 'አዎ። አባላት በዓለም ላይ በሚኖሩበት ቦታ ሆነው ይሳተፋሉ፣ ይለግሳሉ፣ ይገናኛሉ።')) ?></p>
        </details>
        <details class="faq-item">
            <summary><?= e(rt('Where does my donation go?', 'Gumaachi koo eessa deema?', 'ልገሳዬ የት ይደርሳል?')) ?></summary>
            <p><?= e(rt('Gifts support education, community projects that improve daily life in Deder, and help for families in need, including the planned DIS ICT Center.', 'Gumaachi barnoota, pirojektoota hawaasaa jireenya Dedeerii fooyyessan, maatii gargaarsa barbaadaniif gargaarsa, akkasumas Giddugala ICT DIS karoorfame deeggara.', 'ስጦታዎች ትምህርትን፣ በደደር የዕለት ኑሮን የሚያሻሽሉ የማህበረሰብ ፕሮጀክቶችን፣ ለችግረኛ ቤተሰቦች የሚደረግ ድጋፍንና የታቀደውን የDIS ICT ማዕከል ይደግፋሉ።')) ?></p>
        </details>
        <details class="faq-item">
            <summary><?= e(rt('I have a question. Who do I contact?', 'Gaaffii qaba. Eenyuun quunnama?', 'ጥያቄ አለኝ። ማንን ላነጋግር?')) ?></summary>
            <p><?= e(rt('Use the Contact page to ask a question, share an idea or offer to volunteer.', 'Fuula Quunnamtii fayyadamuun gaaffii gaafadhu, yaada kenni ykn of-kennuu mirkaneessi.', 'ጥያቄ ለመጠየቅ፣ ሐሳብ ለማካፈል ወይም በጎ ፈቃደኛ ለመሆን የመገናኛ ገጹን ይጠቀሙ።')) ?></p>
            <p><a class="btn btn-outline" href="/DHSACA/contact/"><?= e(__('nav.contact')) ?></a></p>
        </details>
    </div>
</section>
<?php endif; ?>

<script>
(function () {
    var de = document.documentElement;
    if (!('IntersectionObserver' in window)) { return; }
    var els = document.querySelectorAll('main .card, main .pillar, main .mv-card, main .join-steps li, main .faq-item, main .stat, main .verify-strip');
    de.classList.add('js-reveal');
    var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (en) {
            if (en.isIntersecting) { en.target.classList.add('is-in'); io.unobserve(en.target); }
        });
    }, { threshold: 0.12 });
    els.forEach(function (el) { el.setAttribute('data-reveal', ''); io.observe(el); });
})();
</script>

<?php require_once __DIR__ . '/includes/layout/footer.php'; ?>
