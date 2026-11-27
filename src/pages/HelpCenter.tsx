import { Link } from "react-router-dom";
import { ArrowUpRight, CircleHelp } from "lucide-react";
import PageLayout from "@/components/PageLayout";
import Reveal from "@/components/common/Reveal";
import SectionHeading from "@/components/common/SectionHeading";
import { useT } from "@/lib/i18n";

const HelpCenter = () => {
  const t = useT();
  const faqs = [
    { q: "How do I become a member of DHSACA?", a: <>Register as a Deder High School alumnus on the <Link to="/register">Register</Link> page. New member accounts are reviewed by the association's board and become active once approved. Until then, you will see the pending-approval status on your dashboard.</> },
    { q: "What are the annual dues, and how do I pay them?", a: <>Membership fee amounts and validity periods have not been configured pending formal Association approval. Please contact DHSACA for confirmed information; no fixed annual fee is published here. You can use the <Link to="/contact">Contact</Link> page for questions.</> },
    { q: "How do I make a donation and get a receipt?", a: <>Use the <Link to="/donate">Donate Now</Link> page to review the Association's published campaigns and available contribution information. Payment confirmation and receipt availability depend on the payment method and backend processing.</> },
    { q: "I have a membership card — how do I verify one?", a: <>Each membership card carries a card number that can be checked using the <a href="/backend/verify">DHSACA verification page</a>. A member's card is available after the membership and payment workflow is completed and the card is issued.</> },
    { q: "How are donations and funds reported?", a: <>The Association records dues and donations and provides financial reporting through its governance and administration processes. Published campaign information appears on the <Link to="/donate">Donate</Link> page when it is available.</> },
    { q: "Who can I contact if I need help?", a: <>Use the <Link to="/contact">Contact</Link> page, email <a href="mailto:info@dhsaca.org">info@dhsaca.org</a>, or call <a href="tel:+251911000000">+251 91 100 0000</a>. Office hours are Monday–Friday, 09:00–17:00 EAT.</> },
  ];
  return <PageLayout>
    <section className="inner-hero"><div className="inner-hero-pattern"/><div className="container inner-hero-content"><Reveal><span className="eyebrow eyebrow-light">{t("footer.help_center")}</span><h1>{t("footer.help_center")}</h1><p>{t("contact.intro")}</p><div className="breadcrumb"><Link to="/">{t("nav.home")}</Link><span>/</span><strong>{t("footer.help_center")}</strong></div></Reveal></div></section>
    <section className="section"><div className="container"><SectionHeading eyebrow={t("footer.help_center")} title={t("footer.help_center")} description={t("contact.intro")}/><div className="faq-list">{faqs.map((faq, index) => <Reveal key={faq.q} delay={index * .05} className="faq-item"><h3><CircleHelp size={17}/> {faq.q}</h3><p>{faq.a}</p></Reveal>)}</div></div></section>
    <section className="closing-cta"><div className="container closing-cta-inner"><Reveal><span className="eyebrow">{t("contact.eyebrow")}</span><h2>{t("contact.title")}</h2><p>{t("contact.intro")}</p></Reveal><Reveal delay={.12} className="closing-actions"><Link to="/contact" className="button button-gold">{t("nav.contact")} <ArrowUpRight size={17}/></Link><Link to="/login" className="button button-outline-light">{t("nav.member_login")}</Link></Reveal></div></section>
  </PageLayout>;
};
export default HelpCenter;
