import { useEffect, useState } from "react";
import { Link } from "react-router-dom";
import { ArrowUpRight, CalendarDays, MapPin } from "lucide-react";
import PageLayout from "@/components/PageLayout";
import Reveal from "@/components/common/Reveal";
import SectionHeading from "@/components/common/SectionHeading";
import { getPublicOverview, type PublicOverview } from "@/lib/dhsacaApi";
import { useT } from "@/lib/i18n";

const Events = () => {
  const t = useT();
  const [overview, setOverview] = useState<PublicOverview | null>(null);
  const [failed, setFailed] = useState(false);
  useEffect(() => { getPublicOverview().then(setOverview).catch(() => setFailed(true)); }, []);
  return <PageLayout>
    <section className="inner-hero"><div className="inner-hero-pattern"/><div className="container inner-hero-content"><Reveal><span className="eyebrow eyebrow-light">{t("nav.events")}</span><h1>{t("home.upcoming_events")}</h1><p>{t("home.event_intro")}</p><div className="breadcrumb"><Link to="/">{t("nav.home")}</Link><span>/</span><strong>{t("nav.events")}</strong></div></Reveal></div></section>
    <section className="section"><div className="container"><SectionHeading eyebrow={t("home.stay_connected")} title={t("home.upcoming_events")} description={t("home.event_intro")} align="left"/>
      {overview?.events?.length ? <div className="event-grid">{overview.events.map((event, index) => <Reveal key={event.id} delay={index * .07} className="event-card"><div className="event-card-date"><CalendarDays size={20}/><span>{event.starts_at ? new Date(event.starts_at).toLocaleDateString(undefined, { day: "2-digit", month: "short", year: "numeric" }) : ""}</span></div><div className="event-card-body"><span>{event.type || t("nav.events")}</span><h3>{event.title}</h3>{event.location && <p><MapPin size={14}/> {event.location}</p>}{event.description && <p>{event.description}</p>}<a href="/backend/events">{t("news.read_more")} <ArrowUpRight size={15}/></a></div></Reveal>)}</div> : <Reveal className="empty-state-panel"><CalendarDays size={30}/><h3>{failed ? t("home.empty_events") : t("home.no_events")}</h3><p>{failed ? t("home.empty_events") : t("home.meet_reconnect")}</p><a className="text-link" href="/backend/events">{t("home.open_member_space")} <ArrowUpRight size={17}/></a></Reveal>}
    </div></section>
  </PageLayout>;
};
export default Events;
