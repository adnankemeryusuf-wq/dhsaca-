import { Link } from "react-router-dom";
import { ArrowUpRight, BookOpen, BriefcaseBusiness, Building2, HeartHandshake, HeartPulse, ShieldAlert, Users, GraduationCap } from "lucide-react";
import PageLayout from "@/components/PageLayout";
import Reveal from "@/components/common/Reveal";
import SectionHeading from "@/components/common/SectionHeading";
import { useT } from "@/lib/i18n";

const icons = [Users, BookOpen, BriefcaseBusiness, HeartHandshake, HeartPulse, Building2, ShieldAlert];
const Programmes = () => {
  const t = useT();
  return <PageLayout>
    <section className="inner-hero"><div className="inner-hero-pattern"/><div className="container inner-hero-content"><Reveal><span className="eyebrow eyebrow-light">{t("home.goals_eyebrow")}</span><h1>{t("home.goals_title")}</h1><p>{t("about.goals_intro")}</p><div className="breadcrumb"><Link to="/">{t("nav.home")}</Link><span>/</span><strong>{t("footer.our_work")}</strong></div></Reveal></div></section>
    <section className="section"><div className="container"><SectionHeading eyebrow={t("about.main_goals")} title={t("about.main_goals")} description={t("home.goals_copy")}/><div className="programme-list">{icons.map((Icon, index) => <Reveal key={index} delay={(index % 2) * .06} className="programme-row"><div className="programme-no">0{index + 1}</div><div className="programme-icon"><Icon size={24}/></div><div className="programme-main"><h3>{t(`about.goal_${index + 1}_title`)}</h3><p>{t(`about.goal_${index + 1}_text`)}</p></div><ArrowUpRight className="programme-arrow" size={21}/></Reveal>)}</div></div></section>
    <section className="section programme-image-band"><div className="container programme-image-grid"><Reveal className="programme-image-copy" direction="left"><span className="eyebrow">{t("projects.programme_areas")}</span><h2>{t("projects.all_programmes")}</h2><p>{t("projects.all_programmes_text")}</p><Link to="/projects" className="button button-primary">{t("nav.projects")} <ArrowUpRight size={16}/></Link></Reveal><Reveal className="programme-photo" direction="right"><img src="/dhsaca-gallery/com2.jpg" alt="Learning books and materials supporting education"/></Reveal></div></section>
    <section className="closing-cta"><div className="container closing-cta-inner"><Reveal><span className="eyebrow">{t("home.engagement_eyebrow")}</span><h2>{t("home.join_title")}</h2><p>{t("home.join_text")}</p></Reveal><Reveal delay={.12} className="closing-actions"><Link to="/membership" className="button button-gold">{t("about.join_network")} <ArrowUpRight size={17}/></Link><Link to="/contact" className="button button-outline-light">{t("nav.contact")}</Link></Reveal></div></section>
  </PageLayout>;
};
export default Programmes;
