import { Link } from "react-router-dom";
import { ArrowUpRight, Image as ImageIcon } from "lucide-react";
import PageLayout from "@/components/PageLayout";
import Reveal from "@/components/common/Reveal";
import { useT } from "@/lib/i18n";

const Gallery = () => {
  const t = useT();
  return <PageLayout>
    <section className="inner-hero"><div className="inner-hero-pattern"/><div className="container inner-hero-content"><Reveal><span className="eyebrow eyebrow-light">{t("home.community_eyebrow")}</span><h1>{t("footer.gallery")}</h1><p>{t("home.community_gallery_aria")}</p><div className="breadcrumb"><Link to="/">{t("nav.home")}</Link><span>/</span><strong>{t("footer.gallery")}</strong></div></Reveal></div></section>
    <section className="section"><div className="container"><Reveal className="gallery-empty"><ImageIcon size={34}/><h2>{t("home.community_eyebrow")}</h2><p>No photos have been published to the public gallery yet. Published gallery items will appear here when the Association makes them available.</p><a className="text-link" href="/backend/gallery">Open the DHSACA gallery <ArrowUpRight size={17}/></a></Reveal></div></section>
  </PageLayout>;
};
export default Gallery;
