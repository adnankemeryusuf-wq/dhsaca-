import { Link } from "react-router-dom";
import { ArrowUpRight, BadgeCheck, CheckCircle2, Users } from "lucide-react";
import PageLayout from "@/components/PageLayout";
import Reveal from "@/components/common/Reveal";
import SectionHeading from "@/components/common/SectionHeading";
import { useT } from "@/lib/i18n";

const Membership = () => {
  const t = useT();
  const steps = [
    ["01", t("auth.create_account"), t("auth.register_intro")],
    ["02", t("auth.email"), t("auth.email_help")],
    ["03", t("auth.personal_details"), t("auth.batch_year")],
    ["04", t("about.governance"), t("about.governance_copy")],
  ];
  return <PageLayout>
    <section className="inner-hero"><div className="inner-hero-pattern"/><div className="container inner-hero-content"><Reveal><span className="eyebrow eyebrow-light">{t("about.join_network")}</span><h1>{t("about.join_network")}</h1><p>{t("auth.register_intro")}</p><div className="breadcrumb"><Link to="/">{t("nav.home")}</Link><span>/</span><strong>{t("about.join_network")}</strong></div></Reveal></div></section>
    <section className="section"><div className="container membership-intro-grid"><Reveal className="membership-intro-copy" direction="left"><span className="eyebrow">{t("home.our_community")}</span><h2>{t("home.community_title")}</h2><p>{t("about.intro")}</p><p>{t("home.community_text")}</p><div className="membership-benefits">{[1,2,3,4,5].map((n) => <span key={n}><CheckCircle2 size={17}/>{t(`about.benefit_${n}`)}</span>)}</div><Link to="/register" className="button button-primary">{t("auth.create_account_btn")} <ArrowUpRight size={17}/></Link></Reveal><Reveal className="membership-image" direction="right"><img src="/dhsaca-gallery/com5.jpg" alt={t("home.community_gallery_aria")}/><div className="membership-image-note"><Users size={19}/><span><strong>{t("home.one_community")}</strong><small>{t("home.one_purpose")}</small></span></div></Reveal></div></section>
    <section className="section section-purpose"><div className="container"><SectionHeading eyebrow={t("auth.register_title")} title={t("auth.register_title")} description={t("auth.register_intro")}/><div className="steps-grid">{steps.map(([no,title,text], index) => <Reveal key={no} delay={index * .08} className="step-card"><span>{no}</span><h3>{title}</h3><p>{text}</p></Reveal>)}</div></div></section>
    <section className="section"><div className="container membership-help"><Reveal><div className="membership-help-icon"><BadgeCheck size={26}/></div><span className="eyebrow">{t("auth.already_registered")}</span><h2>{t("auth.login_welcome")}</h2><p>{t("auth.login_intro")}</p><div className="membership-help-actions"><Link to="/register" className="button button-primary">{t("auth.create_account_btn")} <ArrowUpRight size={16}/></Link><Link to="/login" className="button button-outline-dark">{t("auth.login_action")}</Link></div></Reveal></div></section>
  </PageLayout>;
};
export default Membership;
