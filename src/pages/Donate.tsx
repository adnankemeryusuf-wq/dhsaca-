import { useEffect, useState } from "react";
import { Link } from "react-router-dom";
import { ArrowUpRight, GraduationCap, HandCoins, HeartHandshake } from "lucide-react";
import PageLayout from "@/components/PageLayout";
import Reveal from "@/components/common/Reveal";
import SectionHeading from "@/components/common/SectionHeading";
import { useT } from "@/lib/i18n";

type Campaign = { id: number; title: string; description?: string; goal_amount?: number | string; raised_amount?: number | string; currency?: string; ends_at?: string; cover_image?: string };
const Donate = () => {
  const t = useT();
  const [campaigns, setCampaigns] = useState<Campaign[]>([]);
  const [loaded, setLoaded] = useState(false);
  useEffect(() => { fetch("/backend/api/public", { credentials: "include" }).then((response) => response.ok ? response.json() : null).then((data) => setCampaigns(data?.campaigns || [])).catch(() => undefined).finally(() => setLoaded(true)); }, []);
  return <PageLayout>
    <section className="inner-hero"><div className="inner-hero-pattern"/><div className="container inner-hero-content"><Reveal><span className="eyebrow eyebrow-light">{t("home.donate_eyebrow")}</span><h1>{t("projects.featured_title")}</h1><p>{t("projects.featured_intro")}</p><div className="breadcrumb"><Link to="/">{t("nav.home")}</Link><span>/</span><strong>{t("footer.make_donation")}</strong></div></Reveal></div></section>
    <section className="section"><div className="container"><SectionHeading eyebrow={t("home.together_more")} title={t("home.support_association")} description={t("home.video_text")}/><div className="donation-use-grid">
      <Reveal className="donation-use-card"><div><GraduationCap size={23}/></div><h3>{t("projects.education_title")}</h3><p>{t("projects.education_text")}</p></Reveal>
      <Reveal delay={.08} className="donation-use-card"><div><HeartHandshake size={23}/></div><h3>{t("projects.scholarships_title")}</h3><p>{t("projects.scholarships_text")}</p></Reveal>
      <Reveal delay={.16} className="donation-use-card"><div><HandCoins size={23}/></div><h3>{t("projects.health_title")}</h3><p>{t("projects.health_text")}</p></Reveal>
    </div></div></section>
    <section className="section section-purpose"><div className="container"><div className="updates-header"><SectionHeading eyebrow={t("home.support_association")} title={t("projects.featured_title")} description={t("projects.featured_intro")} align="left"/></div>
      {campaigns.length ? <div className="campaign-grid">{campaigns.map((campaign, index) => { const goal = Number(campaign.goal_amount || 0); const raised = Number(campaign.raised_amount || 0); const percent = goal > 0 ? Math.min(100, Math.round((raised / goal) * 100)) : 0; return <Reveal key={campaign.id} delay={index * .08} className="campaign-card"><div className="campaign-image"><img src={campaign.cover_image ? `/backend/storage/uploads/campaigns/${encodeURIComponent(campaign.cover_image)}` : "/dhsaca-gallery/com2.jpg"} alt=""/></div><div className="campaign-content"><span className="campaign-eyebrow">DHSACA campaign</span><h3>{campaign.title}</h3><p>{campaign.description || t("projects.featured_intro")}</p>{goal > 0 && <><div className="campaign-progress"><span style={{ width: `${percent}%` }}/></div><div className="campaign-progress-meta"><strong>{campaign.currency || "ETB"} {raised.toLocaleString()}</strong><span>{t("home.support_association")}</span></div></>}<a href={`/backend/donate?campaign_id=${campaign.id}`} className="button button-primary">{t("projects.support")} <ArrowUpRight size={16}/></a></div></Reveal>; })}</div> : <Reveal className="empty-state-panel"><HeartHandshake size={30}/><h3>{loaded ? t("home.empty_announcements") : t("home.stay_connected")}</h3><p>{loaded ? t("projects.featured_intro") : "Connecting to the association campaign list."}</p><a className="text-link" href="/backend/donations">{t("footer.donations")} <ArrowUpRight size={17}/></a></Reveal>}
    </div></section>
    <section className="closing-cta"><div className="container closing-cta-inner"><Reveal><span className="eyebrow">{t("home.together_more")}</span><h2>{t("home.join_title")}</h2><p>{t("home.join_text")}</p></Reveal><Reveal delay={.12} className="closing-actions"><a href="/backend/donations" className="button button-gold">{t("footer.make_donation")} <ArrowUpRight size={17}/></a><Link to="/contact" className="button button-outline-light">{t("nav.contact")}</Link></Reveal></div></section>
  </PageLayout>;
};
export default Donate;
