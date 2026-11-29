import { Link } from "react-router-dom";
import { ArrowUpRight, BookOpen, Users, HeartHandshake, GraduationCap } from "lucide-react";
import PageLayout from "@/components/PageLayout";
import Reveal from "@/components/common/Reveal";
import { useT } from "@/lib/i18n";

const News = () => {
  const t = useT();
  const stories = [
    { category: t("news.association"), title: t("news.story_1_title"), excerpt: t("news.story_1_excerpt"), meta: t("news.story_1_meta"), image: "/dhsaca-gallery/com5.jpg", link: "/about", icon: Users },
    { category: t("news.education"), title: t("news.story_2_title"), excerpt: t("news.story_2_excerpt"), meta: t("news.story_2_meta"), image: "/dhsaca-gallery/com2.jpg", link: "/programmes", icon: BookOpen },
    { category: t("news.community"), title: t("news.story_3_title"), excerpt: t("news.story_3_excerpt"), meta: t("news.story_3_meta"), image: "/dhsaca-gallery/com3.jpg", link: "/about", icon: GraduationCap },
    { category: t("news.charity"), title: t("news.story_4_title"), excerpt: t("news.story_4_excerpt"), meta: t("news.story_4_meta"), image: "/dhsaca-gallery/com4.jpg", link: "/donate", icon: HeartHandshake },
  ];
  const [featured, ...other] = stories;
  return <PageLayout>
    <section className="inner-hero"><div className="inner-hero-pattern"/><div className="container inner-hero-content"><Reveal><span className="eyebrow eyebrow-light">{t("news.eyebrow")}</span><h1>{t("news.title")}</h1><p>{t("news.intro")}</p><div className="breadcrumb"><Link to="/">{t("nav.home")}</Link><span>/</span><strong>{t("news.title")}</strong></div></Reveal></div></section>
    <section className="section"><div className="container">
      <Reveal className="editorial-feature"><Link to={featured.link} className="editorial-feature-image"><img src={featured.image} alt={featured.title}/></Link><div className="editorial-feature-body"><span className="eyebrow">{t("news.featured")} · {featured.category}</span><h2>{featured.title}</h2><p>{featured.excerpt}</p><span className="update-date">{featured.meta}</span><Link className="text-link" to={featured.link}>{t("news.read_more")} <ArrowUpRight size={17}/></Link></div></Reveal>
      <div className="editorial-grid">{other.map((story, index) => { const Icon = story.icon; return <Reveal key={story.title} delay={index * .07} className="editorial-card"><Link to={story.link} className="editorial-card-image"><img src={story.image} alt={story.title} loading="lazy"/></Link><div className="editorial-card-body"><span className="eyebrow"><Icon size={14}/> {story.category}</span><h3>{story.title}</h3><p>{story.excerpt}</p><div className="update-date">{story.meta}</div><Link to={story.link}>{t("news.read_more")} <ArrowUpRight size={15}/></Link></div></Reveal>; })}</div>
    </div></section>
    <section className="section section-purpose"><div className="container"><div className="updates-header"><div><span className="eyebrow">{t("home.association_updates")}</span><h2>{t("home.latest_announcements")}</h2><p>{t("home.announcement_intro")}</p></div><Link className="button button-outline-dark" to="/announcements">{t("home.all_announcements")} <ArrowUpRight size={16}/></Link></div></div></section>
  </PageLayout>;
};
export default News;
