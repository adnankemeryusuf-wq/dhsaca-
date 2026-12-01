<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../includes/layout/helpers.php';
require_once __DIR__ . '/../includes/layout/components.php';
require_once __DIR__ . '/../includes/data/registration_options.php';

$leaders = [];

try {
    $leaders = db()->query(
        "SELECT m.id AS member_id, t.position_title, t.body, t.term_start,
                CONCAT_WS(' ', m.first_name, m.middle_name, m.last_name) AS name,
                CASE WHEN ps.show_profession = 1 THEN mp.profession END AS profession,
                CASE WHEN ps.show_employer = 1 THEN mp.employer END AS employer
           FROM board_terms t
           JOIN members m ON m.id = t.member_id
           LEFT JOIN member_profiles mp ON mp.member_id = m.id
           LEFT JOIN privacy_settings ps ON ps.member_id = m.id
          WHERE t.status = 'active'
            AND t.body IN ('board', 'executive')
            AND (t.term_end IS NULL OR t.term_end >= CURDATE())
          ORDER BY FIELD(t.body, 'executive', 'board'), t.id"
    )->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $exception) {
    error_log('[DHSACA ABOUT LEADERS] ' . $exception->getMessage());
}

$leadersAreSample = false;

if ($leaders === []) {
    /* Sample cards shown until real Board members are added in
       Admin > Governance > Board. They disappear automatically then. */
    $leadersAreSample = true;
    $tba = rt('Name to be announced', 'Maqaan ni beeksifama', 'ስም ይገለጻል');
    $leaders = [
        ['member_id' => 0, 'name' => 'Dr. Hussen Mohammed', 'position_title' => rt('Leader', 'Hogganaa', 'መሪ'), 'profession' => '', 'employer' => '', 'term_start' => ''],
        ['member_id' => 0, 'name' => $tba, 'position_title' => rt('Vice Chairperson', 'Itti Aanaa Dura Taa\'aa', 'ምክትል ሰብሳቢ'), 'profession' => '', 'employer' => '', 'term_start' => ''],
        ['member_id' => 0, 'name' => $tba, 'position_title' => rt('Secretary', 'Barreessaa', 'ጸሐፊ'), 'profession' => '', 'employer' => '', 'term_start' => ''],
    ];
}

$pageTitle = __('about.title');
require_once __DIR__ . '/../includes/layout/header.php';

page_banner(__('about.title'), __('about.intro'));
?>
<div class="about-page">

<section class="section school-intro" id="our-school">
    <div class="container">
        <div class="section-heading">
            <h2><?= e(rt('Our School', 'Mana Barumsaa Keenya', 'ትምህርት ቤታችን')) ?></h2>
            <p><?= e(rt('Deder High School · Since 1968', 'Mana Barumsaa Sadarkaa Lammaffaa Deder · Bara 1968 irraa', 'የደደር ሁለተኛ ደረጃ ትምህርት ቤት · ከ1968 ጀምሮ')) ?></p>
        </div>
        <div class="school-cards">
            <article class="school-card">
                <span class="school-card__icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M7 3v3M17 3v3M4 9h16M5 5h14a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1z"/><path d="M9 14l2 2 4-4"/></svg></span>
                <h3><?= e(rt('Established in 1968', 'Kan hundeeffame bara 1968', 'በ1968 የተመሠረተ')) ?></h3>
                <p><?= e(rt('Since 1968 our school has opened its doors to the young people of Deder and the communities around it, lighting the way toward knowledge, good character and hope.', 'Bara 1968 eegalee mana barumsaa keenyi daa\'imman Deder fi hawaasa naannoo isaa fuula isaanii duratti banee, daandii beekumsaa, amala gaarii fi abdii isaaniif ibsaa jira.', 'ከ1968 ጀምሮ ትምህርት ቤታችን የደደር እና የአካባቢው ወጣቶች በሩን ከፍቶ የእውቀት፣ የመልካም ሥነ ምግባርና የተስፋ መንገድን እያበራ ይገኛል።')) ?></p>
            </article>
            <article class="school-card">
                <span class="school-card__icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M3 9l9-5 9 5-9 5-9-5z"/><path d="M7 11.5V16c0 1.5 2.2 3 5 3s5-1.5 5-3v-4.5"/></svg></span>
                <h3><?= e(rt('Grades 9 to 12', 'Kutaa 9 hanga 12', 'ከ9ኛ እስከ 12ኛ ክፍል')) ?></h3>
                <p><?= e(rt('Deder High School welcomes students from Grade 9 to Grade 12, guiding them from their first steps in high school to the threshold of university and working life.', 'Mana Barumsaa Sadarkaa Lammaffaa Deder barattoota kutaa 9 hanga 12 simata; jalqaba barnoota sadarkaa lammaffaa irraa hanga balbala yunivarsiitii fi jireenya hojiitti isaan geessa.', 'የደደር ሁለተኛ ደረጃ ትምህርት ቤት ከ9ኛ እስከ 12ኛ ክፍል ያሉ ተማሪዎችን ይቀበላል፤ ከሁለተኛ ደረጃ የመጀመሪያ እርምጃ እስከ ዩኒቨርሲቲና የሥራ ሕይወት ደጃፍ ድረስ ይመራቸዋል።')) ?></p>
            </article>
            <article class="school-card">
                <span class="school-card__icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 21s7-6.2 7-11.5A7 7 0 0 0 5 9.5C5 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg></span>
                <h3><?= e(rt('Where we are', 'Bakka argamnu', 'የምንገኝበት')) ?></h3>
                <p><?= e(rt('Our school stands in Deder Town, East Hararge, at the heart of the community it has served for generations.', 'Mana barumsaa keenya Magaalaa Deder, Harargee Bahaa keessa, jidduu hawaasa dhaloota baay\'ee tajaajile keessatti argama.', 'ትምህርት ቤታችን ለትውልዶች ባገለገለው ማኅበረሰብ እምብርት፣ በምሥራቅ ሐረርጌ ደደር ከተማ ይገኛል።')) ?></p>
            </article>
            <article class="school-card">
                <span class="school-card__icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="9" cy="8" r="3"/><path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6"/><circle cx="17" cy="9" r="2.4"/><path d="M16 14.2c2.9.2 5 2.3 5 5.2"/></svg></span>
                <h3><?= e(rt('Generations of alumni', 'Dhaloota barattootaa', 'የምሩቃን ትውልዶች')) ?></h3>
                <p><?= e(rt('Graduates of the school carry its name across Ethiopia and beyond. This Association keeps that bond alive and turns it into support for the next generation.', 'Eebbifamtoonni mana barumsaa kanaa maqaa isaa Itiyoophiyaa fi biyyoota alaa keessatti baatu. Waldaan kun hariiroo sana jiraachisee, dhaloota itti aanuuf deeggarsatti jijjiira.', 'የትምህርት ቤቱ ምሩቃን ስሙን በኢትዮጵያና ከዚያም ባሻገር ይሸከማሉ። ይህ ማኅበር ያንን ትስስር በሕይወት አቆይቶ ለቀጣዩ ትውልድ ድጋፍ ያደርገዋል።')) ?></p>
            </article>
        </div>
        <p class="center school-intro__map">
            <a class="button button--primary" href="https://www.google.com/maps?q=<?= e((string) MAP_LAT) ?>,<?= e((string) MAP_LNG) ?>" target="_blank" rel="noopener noreferrer"><?= e(rt('View on map', 'Kaartaa irratti ilaali', 'በካርታ ይመልከቱ')) ?></a>
        </p>
    </div>
</section>


<section class="section" id="since">
    <div class="container">
        <span class="eyebrow-line"><?= e(__('home.since.eyebrow')) ?></span>
        <h2><?= e(__('home.since.title')) ?></h2>
        <p><?= e(__('home.since.text')) ?></p>
        <h3><?= e(__('home.world.title')) ?></h3>
        <p><?= e(__('home.world.text')) ?></p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="cards">
            <article class="card"><div class="card-body">
                <h3><?= e(__('home.vision.title')) ?></h3>
                <p><?= e(__('about.vision.full')) ?></p>
            </div></article>
            <article class="card"><div class="card-body">
                <h3><?= e(__('home.mission.title')) ?></h3>
                <p><?= e(__('about.mission.full')) ?></p>
            </div></article>
            <article class="card"><div class="card-body">
                <h3><?= e(__('about.purpose.title')) ?></h3>
                <p><?= e(__('about.purpose.text')) ?></p>
            </div></article>
        </div>
    </div>
</section>

<section class="section section--alt" id="main-goals">
    <div class="container">
        <div class="section-heading"><h2><?= e(__('goals.title')) ?></h2></div>
        <?php goals_showcase(); ?>
    </div>
</section>

<section class="section">
    <div class="container prose-grid">
        <div>
            <h2><?= e(__('home.objectives.title')) ?></h2>
            <?php list_from_key('home.objectives.list'); ?>
        </div>
        <div>
            <h2><?= e(__('about.history.title')) ?></h2>
            <p><?= e(__('about.history.text')) ?></p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container prose-grid">
        <div>
            <h2><?= e(__('about.membership.title')) ?></h2>
            <p><?= e(__('about.membership.text')) ?></p>
            <p><a class="button button--primary" href="/DHSACA/auth/register.php"><?= e(__('home.cta_join')) ?></a></p>
        </div>
        <div>
            <h2><?= e(__('about.governance.title')) ?></h2>
            <p><?= e(__('about.governance.text')) ?></p>
            <?php list_from_key('about.governance.roles'); ?>
        </div>
    </div>
</section>

<section class="section section--alt">
    <div class="container cards cards--2">
        <article class="card"><div class="card-body">
            <h3><?= e(__('about.rule.title')) ?></h3>
            <p><?= e(__('about.rule.text')) ?></p>
        </div></article>
        <article class="card"><div class="card-body">
            <h3><?= e(__('about.legal.title')) ?></h3>
            <p><?= e(__('about.legal.text')) ?></p>
        </div></article>
    </div>
</section>

<section class="section" id="leadership">
    <div class="container">
        <div class="section-heading">
            <h2><?= e(__('about.leadership.title')) ?></h2>
            <p><?= e(__('about.leadership.subtitle')) ?></p>
        </div>
        <?php if ($leaders === []): ?>
            <p class="center muted"><?= e(__('about.leadership.empty')) ?></p>
        <?php else: ?>
            <?php if ($leadersAreSample): ?>
                <p class="center muted leaders__note"><?= e(rt('Sample cards - they are replaced automatically once Board members are added.', 'Kaardiiwwan fakkeenya - miseensonni Boordii yeroo dabalaman ofumaan bakka bu\'u.', 'የናሙና ካርዶች - የቦርድ አባላት ሲጨመሩ በራስ-ሰር ይተካሉ።')) ?></p>
            <?php endif; ?>
            <div class="leaders">
                <?php foreach ($leaders as $leader): ?>
                    <?php
                    $parts   = preg_split('/\s+/u', trim((string) $leader['name'])) ?: [];
                    $initial = mb_strtoupper(mb_substr((string) ($parts[0] ?? '?'), 0, 1, 'UTF-8'), 'UTF-8');
                    $job     = implode(' &middot; ', array_map('e', array_filter([$leader['profession'], $leader['employer']])));
                    ?>
                    <article class="leader">
                        <span class="leader__photo" aria-hidden="true">
                            <svg class="leader__icon" viewBox="0 0 24 24" focusable="false"><circle cx="12" cy="8" r="4.2"/><path d="M3.5 21c0-4.6 3.8-8 8.5-8s8.5 3.4 8.5 8z"/></svg>
                            <?php if ((int) $leader['member_id'] > 0): ?>
                                <img src="/DHSACA/about/leader-photo.php?m=<?= (int) $leader['member_id'] ?>" alt="" loading="lazy" onerror="this.remove()">
                            <?php endif; ?>
                        </span>
                        <h3 class="leader__name"><?= e((string) $leader['name']) ?></h3>
                        <p class="leader__role"><?= e((string) $leader['position_title']) ?></p>
                        <?php if ($job !== ''): ?>
                            <p class="leader__job"><?= $job /* each part escaped above */ ?></p>
                        <?php endif; ?>
                        <?php if ((string) $leader['term_start'] !== ''): ?>
                            <p class="leader__since"><?= e(__('about.leadership.since')) ?> <?= e(date('M Y', strtotime((string) $leader['term_start']) ?: time())) ?></p>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

</div>

<?php require_once __DIR__ . '/../includes/layout/footer.php'; ?>
