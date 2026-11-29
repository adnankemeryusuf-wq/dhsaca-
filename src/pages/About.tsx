import { Link } from "react-router-dom";
import { ArrowUpRight, Compass, GraduationCap, HeartHandshake, ShieldCheck, Users, Building2 } from "lucide-react";
import { useEffect, useState } from "react";
import PageLayout from "@/components/PageLayout";
import Reveal from "@/components/common/Reveal";
import SectionHeading from "@/components/common/SectionHeading";
import { useT } from "@/lib/i18n";
import { getPublicOverview, type PublicOverview } from "@/lib/dhsacaApi";

const About = () => {
  const t = useT();
  const [overview, setOverview] = useState<PublicOverview | null>(null);
  useEffect(() => { getPublicOverview().then(setOverview).catch(() => setOverview(null)); }, []);
  const goalIcons = [Users, GraduationCap, Building2, HeartHandshake, ShieldCheck, Compass, HeartHandshake];
  const glance = [
    [t("about.type_label"), t("about.type_value")], [t("about.founded_by_label"), t("about.founded_by_value")],
    [t("about.founded_label"), t("about.founded_value")], [t("about.registered_label"), t("about.registered_value")],
    [t("about.headquarters_label"), t("about.headquarters_value")], [t("about.legal_label"), t("about.legal_value")],
  ];
  const roles = [
    [t("about.role_assembly"), t("about.role_assembly_text")], [t("about.role_board"), t("about.role_board_text")],
    [t("about.role_manager"), t("about.role_manager_text")], [t("about.role_accountant"), t("about.role_accountant_text")],
    [t("about.role_admin"), t("about.role_admin_text")],
  ];
  return (
    <PageLayout>
      <section className="inner-hero"><div className="inner-hero-pattern"/><div className="container inner-hero-content"><Reveal><span className="eyebrow eyebrow-light">{t("about.eyebrow")}</span><h1>{t("about.title")}</h1><p>{t("about.intro")}</p><div className="breadcrumb"><Link to="/">{t("nav.home")}</Link><span>/</span><strong>{t("about.eyebrow")}</strong></div></Reveal></div></section>
      <section className="section"><div className="container story-grid about-intro-grid"><Reveal className="story-image-wrap" direction="left"><div className="story-image"><img src="/dhsaca-gallery/com5.jpg" alt="Deder High School students and school community" /></div><div className="story-image-caption"><span>{t("home.one_community")}</span><strong>{t("utility.motto")}</strong></div></Reveal><Reveal className="story-copy" direction="right"><span className="eyebrow">{t("about.guiding_title")}</span><h2>{t("home.community_title")}</h2><p>{t("about.intro")}</p><p>{t("home.community_text")}</p><Link className="text-link" to="/programmes">{t("home.explore_work")} <ArrowUpRight size={17}/></Link></Reveal></div></section>
      <section className="section section-purpose"><div className="container"><SectionHeading eyebrow={t("home.vmp_eyebrow")} title={t("about.guiding_title")} description={t("about.guiding_intro")}/><div className="purpose-grid">
        {[
          { label: t("vmp.vision_label"), title: t("vmp.vision_title"), text: t("vmp.vision"), icon: Compass, tone: "blue" },
          { label: t("vmp.mission_label"), title: t("vmp.mission_title"), text: t("vmp.mission"), icon: GraduationCap, tone: "green" },
          { label: t("vmp.purpose_label"), title: t("vmp.purpose_title"), text: t("vmp.purpose"), icon: HeartHandshake, tone: "gold" },
        ].map((item, index) => { const Icon = item.icon; return <Reveal key={item.label} delay={index * .1} className={`purpose-card purpose-${item.tone}`}><div className="purpose-icon"><Icon size={22}/></div><span>{item.label}</span><h3>{item.title}</h3><p>{item.text}</p></Reveal>; })}
      </div></div></section>
      <section className="section section-goals"><div className="container"><SectionHeading eyebrow={t("about.main_goals")} title={t("home.goals_title")} description={t("about.goals_intro")}/><div className="goals-grid">{goalIcons.map((Icon, index) => <Reveal key={index} delay={(index % 3) * .07} className={`goal-card ${index === 6 ? "goal-card-wide" : ""}`}><div className="goal-number">0{index + 1}</div><div className="goal-icon"><Icon size={22}/></div><h3>{t(`about.goal_${index + 1}_title`)}</h3><p>{t(`about.goal_${index + 1}_text`)}</p></Reveal>)}</div></div></section>
      <section className="section"><div className="container"><SectionHeading eyebrow={t("about.governance")} title={t("about.governance")} description={t("about.governance_copy")}/><div className="value-grid">{roles.map(([title, body], index) => <Reveal key={title} delay={index * .06} className="value-card"><h3>{title}</h3><p>{body}</p></Reveal>)}</div></div></section>
      <section className="section section-purpose"><div className="container"><SectionHeading eyebrow={t("about.at_glance")} title={t("about.at_glance")} description={t("about.type_value")}/><div className="purpose-grid">{glance.map(([label, value], index) => <Reveal key={label} delay={index * .04} className="purpose-card"><span>{label}</span><h3>{value}</h3></Reveal>)}<Reveal className="purpose-card"><span>{t("about.registered_alumni")}</span><h3>{overview?.available ? overview.stats.members.toLocaleString() : "—"}</h3></Reveal><Reveal className="purpose-card"><span>{t("about.graduating_batches")}</span><h3>{overview?.available ? overview.stats.batches.toLocaleString() : "—"}</h3></Reveal><Reveal className="purpose-card"><span>{t("about.countries")}</span><h3>{overview?.available ? overview.stats.countries.toLocaleString() : "—"}</h3></Reveal></div></div></section>
      <section className="closing-cta"><div className="container closing-cta-inner"><Reveal><span className="eyebrow">{t("about.why_join")}</span><h2>{t("home.join_title")}</h2><p>{[1,2,3,4,5].map((n) => t(`about.benefit_${n}`)).join(" · ")}</p></Reveal><Reveal delay={.12} className="closing-actions"><Link to="/membership" className="button button-gold">{t("about.create_account")} <ArrowUpRight size={17}/></Link><Link to="/donate" className="button button-outline-light">{t("about.donate_cause")}</Link></Reveal></div></section>
    </PageLayout>
  );
};
export default About;
