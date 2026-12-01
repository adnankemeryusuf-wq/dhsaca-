import { useEffect, useState } from "react";
import { Link } from "react-router-dom";
import { ArrowRight, ArrowUpRight, BookOpen, BriefcaseBusiness, Building2, CalendarDays, GraduationCap, HeartHandshake, Globe2, HeartPulse, ShieldAlert, Users, HandHeart, Sparkles, Compass, BadgeCheck, PlayCircle, Megaphone } from "lucide-react";
import { motion } from "framer-motion";
import PageLayout from "@/components/PageLayout";
import Reveal from "@/components/common/Reveal";
import SectionHeading from "@/components/common/SectionHeading";
import { getPublicOverview, type PublicOverview } from "@/lib/dhsacaApi";
import { useT } from "@/lib/i18n";

const goalIcons = [Globe2, GraduationCap, BriefcaseBusiness, HeartHandshake, HeartPulse, Building2, ShieldAlert];
const Home = () => {
  const t = useT();
  const [overview, setOverview] = useState<PublicOverview | null>(null);
  useEffect(() => { getPublicOverview().then(setOverview).catch(() => setOverview(null)); }, []);
  const stats = [
    { value: overview?.available ? overview.stats.members : undefined, label: t("home.registered_alumni"), icon: Users },
    { value: overview?.available ? overview.stats.batches : undefined, label: t("home.graduating_batches"), icon: GraduationCap },
    { value: overview?.available ? overview.stats.countries : undefined, label: t("home.countries"), icon: Globe2 },
    { value: overview?.available ? overview.stats.active : undefined, label: t("home.active_accounts"), icon: BadgeCheck },
  ];
  const goals = goalIcons.map((icon, index) => ({ icon, number: `0${index + 1}`, title: t(`home.goal_${index + 1}_title`), body: t(`home.goal_${index + 1}_text`) }));
  const points = [1, 2, 3, 4].map((n) => t(`home.community_point_${n}`));
  const features = [1, 2, 3, 4].map((n) => ({ icon: [Users, Globe2, CalendarDays, HandHeart][n - 1], title: t(`home.feature_${n}_title`), body: t(`home.feature_${n}_text`) }));
  const engagements = [1, 2, 3].map((n) => ({ icon: [Users, HeartHandshake, CalendarDays][n - 1], title: t(`home.engagement_${n}_title`), body: t(`home.engagement_${n}_text`), action: t(`home.engagement_${n}_action`), to: ["/membership", "/donate", "/events"][n - 1] }));

  return (
    <PageLayout>
      <div className="home-pro">
      <section className="home-hero">
        <div className="hero-backdrop" /><div className="hero-grid-pattern" />
        <div className="container hero-content">
          <div className="hero-copy">
            <motion.div className="hero-kicker" initial={{ opacity: 0, y: 12 }} animate={{ opacity: 1, y: 0 }} transition={{ delay: 0.15 }}><span className="kicker-dot" /> {t("home.hero_eyebrow")}</motion.div>
            <motion.h1 initial={{ opacity: 0, y: 24 }} animate={{ opacity: 1, y: 0 }} transition={{ duration: 0.72, delay: 0.22 }}>{t("home.hero_title", "United by our past. Committed to their future.").replace(". ", ".\n")}</motion.h1>
            <motion.p className="hero-lead" initial={{ opacity: 0, y: 20 }} animate={{ opacity: 1, y: 0 }} transition={{ duration: 0.65, delay: 0.34 }}>{t("home.hero_intro")}</motion.p>
            <motion.div className="hero-actions" initial={{ opacity: 0, y: 16 }} animate={{ opacity: 1, y: 0 }} transition={{ delay: 0.46 }}>
              <Link to="/membership" className="button button-gold">{t("home.cta_join")} <ArrowUpRight size={17} /></Link>
              <Link to="/about" className="button button-outline-light">{t("home.discover")} <ArrowRight size={17} /></Link>
            </motion.div>
            <motion.div className="hero-proof" initial={{ opacity: 0 }} animate={{ opacity: 1 }} transition={{ delay: 0.75 }}><div className="proof-mark"><GraduationCap size={18} /></div><span>{t("home.hero_note")}</span></motion.div>
          </div>
          <motion.div className="hero-visual" initial={{ opacity: 0, scale: 0.94, x: 28 }} animate={{ opacity: 1, scale: 1, x: 0 }} transition={{ duration: 0.85, delay: 0.35, ease: [0.22, 1, 0.36, 1] }}>
            <div className="hero-image-main"><img src="/dhsaca-gallery/com5.jpg" alt="Deder High School community gathered in the school grounds" /></div>
            <div className="hero-seal-card"><img src="/dhsaca-mark.webp" alt="DHSACA association crest" /><div><strong>DHSACA</strong><span>{t("utility.motto")}</span></div></div>
            <div className="hero-floating-note"><Sparkles size={15} /> {t("home.hero_note")}</div>
          </motion.div>
        </div><div className="hero-bottomline" />
      </section>

      <section className="hp-quick" aria-label={t("home.engagement_title")}><div className="container hp-quick-grid">
        {engagements.map((item, index) => { const Icon = item.icon; return <Reveal key={item.title} delay={index * .08} className="hp-quick-item"><Link to={item.to}><span className="hp-quick-icon"><Icon size={22} /></span><span className="hp-quick-text"><strong>{item.title}</strong><small>{item.action}</small></span><ArrowUpRight size={18} className="hp-quick-arrow" /></Link></Reveal>; })}
      </div></section>

      {overview?.available && (
      <section className="impact-strip" aria-label={t("home.reach")}><div className="container impact-grid">
        {stats.map((stat, index) => { const Icon = stat.icon; const display = typeof stat.value === "number" ? stat.value.toLocaleString() : "—"; return <Reveal key={stat.label} delay={index * .07} className="impact-item"><Icon size={20} /><div><strong>{display}</strong><span>{stat.label}</span></div></Reveal>; })}
      </div><div className="container"><p className="impact-source-note">{t("home.database_figures")}</p></div></section>
      )}

      <section className="section section-purpose"><div className="container report-intro-grid">
        <Reveal direction="left"><span className="eyebrow">{t("home.commitment")}</span><h2>{t("home.report_title")}</h2><p>{t("home.report_text")}</p><Link to="/about" className="text-link">{t("home.discover")} <ArrowUpRight size={17}/></Link></Reveal>
        <Reveal direction="right" className="report-intro-image"><img src="/dhsaca-gallery/com4.jpg" alt={t("home.community_gallery_aria")}/></Reveal>
      </div></section>

      <section className="section section-story"><div className="container story-grid">
        <Reveal className="story-image-wrap" direction="left"><div className="story-image"><img src="/dhsaca-gallery/com5.jpg" alt={t("home.community_gallery_aria")} /></div><div className="story-image-caption"><span>{t("home.one_community")}</span><strong>{t("home.community_title")}</strong></div></Reveal>
        <Reveal className="story-copy" direction="right"><span className="eyebrow">{t("home.vmp_eyebrow")}</span><h2>{t("home.community_title")}</h2><p>{t("home.community_text")}</p><ul className="community-points">{points.map((point) => <li key={point}>{point}</li>)}</ul><Link className="text-link" to="/about">{t("home.read_story")} <ArrowUpRight size={17} /></Link></Reveal>
      </div></section>

      <section className="section section-purpose"><div className="container">
        <SectionHeading eyebrow={t("home.vmp_eyebrow")} title={t("home.vmp_title")} description={t("home.vmp_intro")} />
        <div className="purpose-grid">
          {[
            { tag: t("vmp.vision_label"), title: t("vmp.vision_title"), text: t("vmp.vision"), tone: "blue", icon: Compass },
            { tag: t("vmp.mission_label"), title: t("vmp.mission_title"), text: t("vmp.mission"), tone: "green", icon: ArrowUpRight },
            { tag: t("vmp.purpose_label"), title: t("vmp.purpose_title"), text: t("vmp.purpose"), tone: "gold", icon: HeartHandshake },
          ].map((item, index) => { const Icon = item.icon; return <Reveal key={item.tag} delay={index * .1} className={`purpose-card purpose-${item.tone}`}><div className="purpose-icon"><Icon size={22} /></div><span>{item.tag}</span><h3>{item.title}</h3><p>{item.text}</p></Reveal>; })}
        </div>
      </div></section>

      <section className="section section-goals"><div className="container">
        <div className="goals-heading-row"><Reveal><SectionHeading eyebrow={t("home.goals_eyebrow")} title={t("home.goals_title")} description={t("home.goals_copy")} align="left" /></Reveal><Reveal delay={.12}><Link to="/programmes" className="button button-outline-dark">{t("home.explore_work")} <ArrowUpRight size={16} /></Link></Reveal></div>
        <div className="goals-grid">{goals.map((goal, index) => { const Icon = goal.icon; return <Reveal key={goal.number} delay={(index % 3) * .08} className={`goal-card ${index === 6 ? "goal-card-wide" : ""}`}><div className="goal-number">{goal.number}</div><div className="goal-icon"><Icon size={22} /></div><h3>{goal.title}</h3><p>{goal.body}</p></Reveal>; })}</div>
      </div></section>

      <section className="section section-initiatives"><div className="container">
        <SectionHeading eyebrow={t("home.engagement_eyebrow")} title={t("home.engagement_title")} description={t("home.engagement_text")} />
        <div className="initiative-grid">{engagements.map((item, index) => { const Icon = item.icon; return <Reveal key={item.title} delay={index * .09} className="initiative-card"><div className="initiative-icon"><Icon size={23} /></div><span>{t("home.engagement_eyebrow")}</span><h3>{item.title}</h3><p>{item.body}</p><Link to={item.to} aria-label={item.action}><span>{item.action}</span><ArrowUpRight size={18} /></Link></Reveal>; })}</div>
      </div></section>

      <section className="section home-ict" id="ict-center"><div className="container home-ict-grid">
        <Reveal direction="left" className="home-ict-figure"><img src="/assets/images/home/ict-center.jpg" alt={t("home.ict_alt")} loading="lazy" onError={(e) => { e.currentTarget.closest("section")?.classList.add("no-ict-image"); }} /></Reveal>
        <Reveal direction="right" className="home-ict-copy">
          <span className="eyebrow">{t("home.ict_eyebrow")}</span>
          <h2>{t("home.ict_title")}</h2>
          <p>{t("home.ict_text")}</p>
          <ul className="community-points">{[1, 2, 3].map((n) => <li key={n}>{t(`home.ict_point_${n}`)}</li>)}</ul>
          <div className="home-ict-appeal"><strong>{t("home.ict_need")}</strong><p>{t("home.ict_appeal")}</p></div>
          <div className="home-ict-actions">
            <Link to="/donate?purpose=ict-center" className="button button-gold">{t("home.ict_cta")} <ArrowUpRight size={17} /></Link>
            <Link to="/membership" className="button button-outline-dark">{t("home.cta_join")}</Link>
          </div>
        </Reveal>
      </div></section>

      <section className="section section-gallery"><div className="container">
        <SectionHeading eyebrow={t("home.platform_eyebrow")} title={t("home.platform_title")} description={t("home.platform_text")}/>
        <div className="platform-feature-grid">{features.map((item, index) => { const Icon = item.icon; return <Reveal key={item.title} delay={index * .07} className="initiative-card platform-feature-card"><div className="initiative-icon"><Icon size={23}/></div><h3>{item.title}</h3><p>{item.body}</p></Reveal>; })}</div>
      </div></section>

      <section className="section section-updates"><div className="container">
        <div className="updates-header"><SectionHeading eyebrow={t("home.stay_connected")} title={t("home.upcoming_events")} description={t("home.event_intro")} align="left" /><Link to="/events" className="text-link">{t("home.all_events")} <ArrowUpRight size={17} /></Link></div>
        <div className="updates-grid">{overview?.events?.length ? overview.events.slice(0, 3).map((event, index) => <Reveal key={event.id} delay={index * .08} className="update-card"><span className="update-date">{event.starts_at ? new Date(event.starts_at).toLocaleDateString(undefined, { day: "numeric", month: "short", year: "numeric" }) : ""}</span><h3>{event.title}</h3><p>{event.description || event.location || ""}</p><Link to="/events">{t("home.all_events")} <ArrowRight size={15}/></Link></Reveal>) : <Reveal className="empty-updates"><CalendarDays size={22}/><div><strong>{t("home.empty_events")}</strong><span>{t("home.meet_reconnect")}</span></div><Link to="/events">{t("home.all_events")} <ArrowRight size={16}/></Link></Reveal>}</div>
      </div></section>

      <section className="section section-updates"><div className="container">
        <div className="updates-header"><SectionHeading eyebrow={t("home.association_updates")} title={t("home.latest_announcements")} description={t("home.announcement_intro")} align="left" /><Link to="/news" className="text-link">{t("home.all_announcements")} <ArrowUpRight size={17} /></Link></div>
        <div className="updates-grid">{overview?.announcements?.length ? overview.announcements.slice(0, 3).map((item, index) => <Reveal key={item.id} delay={index * .08} className="update-card"><span className="update-date">{item.published_at ? new Date(item.published_at).toLocaleDateString(undefined, { day: "numeric", month: "short", year: "numeric" }) : ""}</span><h3>{item.title}</h3><p>{item.body}</p><Link to="/news">{t("home.read_updates")} <ArrowRight size={15}/></Link></Reveal>) : <Reveal className="empty-updates"><Megaphone size={22}/><div><strong>{t("home.empty_announcements")}</strong><span>{t("home.updates_text")}</span></div><Link to="/news">{t("home.read_updates")} <ArrowRight size={16}/></Link></Reveal>}</div>
      </div></section>

      <section className="section section-story section-story-alt"><div className="container story-grid">
        <Reveal className="story-image-wrap" direction="left"><div className="story-image"><img src="/dhsaca-gallery/com2.jpg" alt="Books and learning materials for students" /></div></Reveal>
        <Reveal className="story-copy" direction="right"><span className="eyebrow">{t("home.watch_intro")}</span><h2>{t("home.video_title")}</h2><p>{t("home.video_text")}</p><a className="text-link" href="https://www.facebook.com/61584643130862/videos/2023320154900352/" target="_blank" rel="noreferrer">{t("home.watch_video_aria")} <PlayCircle size={17}/></a></Reveal>
      </div></section>

      <section className="section home-faq" id="faq"><div className="container home-faq-wrap">
        <SectionHeading eyebrow="DHSACA" title={t("home.faq_title")} align="left" />
        <div className="home-faq-list">{[1, 2, 3, 4, 5].map((n) => <details key={n} className="home-faq-item"><summary>{t(`home.faq_${n}_q`)}</summary><p>{t(`home.faq_${n}_a`)}</p>{n === 5 && <p><Link to="/contact" className="button button-outline-dark">{t("nav.contact")}</Link></p>}</details>)}</div>
      </div></section>

      <section className="closing-cta"><div className="container closing-cta-inner"><Reveal><span className="eyebrow">{t("home.final_eyebrow")}</span><h2>{t("home.final_title")}</h2><p>{t("home.final_text")}</p></Reveal><Reveal delay={.12} className="closing-actions"><Link to="/membership" className="button button-gold">{t("home.join_dhsaca")} <ArrowUpRight size={17}/></Link><Link to="/donate" className="button button-outline-light">{t("home.support_association")} <HeartHandshake size={17}/></Link></Reveal></div></section>
      </div>
    </PageLayout>
  );
};
export default Home;
