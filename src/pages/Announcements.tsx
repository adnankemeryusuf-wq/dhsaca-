import { useEffect, useState } from "react";
import { Link } from "react-router-dom";
import { ArrowUpRight, Megaphone } from "lucide-react";
import PageLayout from "@/components/PageLayout";
import Reveal from "@/components/common/Reveal";
import SectionHeading from "@/components/common/SectionHeading";
import { getPublicOverview, type PublicOverview } from "@/lib/dhsacaApi";
import { useT } from "@/lib/i18n";

const Announcements = () => {
  const t = useT();
  const [overview, setOverview] = useState<PublicOverview | null>(null);
  const [failed, setFailed] = useState(false);
  useEffect(() => { getPublicOverview().then(setOverview).catch(() => setFailed(true)); }, []);
  const items = overview?.announcements ?? [];
  return <PageLayout>
    <section className="inner-hero"><div className="inner-hero-pattern"/><div className="container inner-hero-content"><Reveal><span className="eyebrow eyebrow-light">{t("home.association_updates")}</span><h1>{t("home.latest_announcements")}</h1><p>{t("home.announcement_intro")}</p><div className="breadcrumb"><Link to="/">{t("nav.home")}</Link><span>/</span><strong>{t("home.latest_announcements")}</strong></div></Reveal></div></section>
    <section className="section"><div className="container"><SectionHeading eyebrow={t("home.association_updates")} title={t("home.latest_announcements")} description={t("home.announcement_intro")} align="left"/>
      {items.length ? <div className="updates-grid">{items.map((item, index) => <Reveal key={item.id} delay={index * .06} className="update-card"><span className="update-date">{item.published_at ? new Date(item.published_at).toLocaleDateString(undefined, { day: "numeric", month: "long", year: "numeric" }) : t("home.association_updates")}</span><h3>{item.title}</h3><p>{item.body}</p><span className="news-type">{t("news.association")}</span></Reveal>)}</div> : <Reveal className="empty-state-panel"><Megaphone size={30}/><h3>{failed ? t("home.empty_announcements") : t("home.no_announcements")}</h3><p>{t("home.updates_text")}</p></Reveal>}
    </div></section>
    <section className="closing-cta"><div className="container closing-cta-inner"><Reveal><span className="eyebrow">{t("home.keep_connected")}</span><h2>{t("home.final_title")}</h2><p>{t("home.final_text")}</p></Reveal><Reveal delay={.12} className="closing-actions"><Link to="/membership" className="button button-gold">{t("home.join_dhsaca")} <ArrowUpRight size={17}/></Link><Link to="/contact" className="button button-outline-light">{t("nav.contact")}</Link></Reveal></div></section>
  </PageLayout>;
};
export default Announcements;
