import { Link } from "react-router-dom";
import { ArrowUpRight, BookOpen, GraduationCap, HeartPulse, Globe2, BriefcaseBusiness, Building2 } from "lucide-react";
import PageLayout from "@/components/PageLayout";
import Reveal from "@/components/common/Reveal";
import SectionHeading from "@/components/common/SectionHeading";
import { useT } from "@/lib/i18n";

const Projects = () => {
  const t = useT();
  const featured = [
    { icon: BookOpen, category: t("projects.education"), title: t("projects.education_title"), text: t("projects.education_text"), image: "/dhsaca-gallery/com2.jpg" },
    { icon: GraduationCap, category: t("projects.scholarships"), title: t("projects.scholarships_title"), text: t("projects.scholarships_text"), image: "/dhsaca-gallery/com5.jpg" },
    { icon: HeartPulse, category: t("projects.health"), title: t("projects.health_title"), text: t("projects.health_text"), image: "/dhsaca-deder.jpg" },
  ];
  const areas = [
    { icon: Globe2, title: t("projects.network_title"), text: t("projects.network_text") },
    { icon: BriefcaseBusiness, title: t("projects.youth_title"), text: t("projects.youth_text") },
    { icon: Building2, title: t("projects.infrastructure_title"), text: t("projects.infrastructure_text") },
  ];
  return <PageLayout>
    <section className="inner-hero"><div className="inner-hero-pattern"/><div className="container inner-hero-content"><Reveal><span className="eyebrow eyebrow-light">{t("projects.eyebrow")}</span><h1>{t("projects.title")}</h1><p>{t("projects.intro")}</p><div className="breadcrumb"><Link to="/">{t("nav.home")}</Link><span>/</span><strong>{t("projects.title")}</strong></div></Reveal></div></section>
    <section className="section"><div className="container"><SectionHeading eyebrow={t("projects.featured_title")} title={t("projects.featured_title")} description={t("projects.featured_intro")}/><div className="initiative-grid">{featured.map((project, index) => { const Icon = project.icon; return <Reveal key={project.title} delay={index * .08} className="initiative-card project-feature-card"><div className="project-feature-image"><img src={project.image} alt="" loading="lazy"/></div><div className="initiative-icon"><Icon size={23}/></div><span>{project.category}</span><h3>{project.title}</h3><p>{project.text}</p><Link to="/donate" aria-label={t("projects.support")}>{t("projects.support")} <ArrowUpRight size={17}/></Link></Reveal>; })}</div></div></section>
    <section className="section section-purpose"><div className="container"><SectionHeading eyebrow={t("projects.programme_areas")} title={t("projects.programme_areas")} description={t("projects.all_programmes_text")}/><div className="purpose-grid">{areas.map((area, index) => { const Icon = area.icon; return <Reveal key={area.title} delay={index * .07} className="purpose-card"><div className="purpose-icon"><Icon size={23}/></div><h3>{area.title}</h3><p>{area.text}</p></Reveal>; })}</div></div></section>
    <section className="closing-cta"><div className="container closing-cta-inner"><Reveal><span className="eyebrow">{t("projects.all_programmes")}</span><h2>{t("projects.all_programmes_text")}</h2><p>{t("about.goals_intro")}</p></Reveal><Reveal delay={.12} className="closing-actions"><Link to="/programmes" className="button button-gold">{t("projects.see_works")} <ArrowUpRight size={17}/></Link><Link to="/donate" className="button button-outline-light">{t("about.donate_cause")}</Link></Reveal></div></section>
  </PageLayout>;
};
export default Projects;
