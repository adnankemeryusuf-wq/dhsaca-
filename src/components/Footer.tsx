import { Link } from "react-router-dom";
import { ArrowUpRight, Clock3, Mail, MapPin, Phone } from "lucide-react";
import Reveal from "@/components/common/Reveal";
import { useT } from "@/lib/i18n";

const Footer = () => {
  const t = useT();
  return (
    <footer className="site-footer">
      <div className="footer-main">
        <Reveal className="footer-brand-col">
          <Link to="/" className="footer-brand"><img src="/dhsaca-mark.webp" alt="DHSACA crest" width="48" height="48" /><span><strong>DHSACA</strong><small>Deder High School Alumni Charitable Association</small></span></Link>
          <p>{t("footer.brand_copy", "Uniting graduates across Ethiopia and the world to support our school, strengthen opportunity and uplift our wider community.")}</p>
          <div className="footer-socials" aria-label="Contact DHSACA"><a href="mailto:info@dhsaca.org" aria-label="Email DHSACA"><Mail size={17} /></a><a href="tel:+251911000000" aria-label="Call DHSACA"><Phone size={17} /></a></div>
        </Reveal>
        <Reveal className="footer-links-col" delay={0.06}>
          <h3>{t("footer.explore", "Explore")}</h3>
          <Link to="/about">{t("footer.about", "About the association")}</Link>
          <Link to="/projects">{t("nav.projects", "Projects")}</Link>
          <Link to="/programmes">{t("footer.our_work", "Our work")}</Link>
          <Link to="/news">{t("footer.news_stories", "News and stories")}</Link>
          <Link to="/announcements">{t("home.latest_announcements", "Announcements")}</Link>
          <Link to="/events">{t("footer.events_meetings", "Events and meetings")}</Link>
          <Link to="/gallery">{t("footer.gallery", "Community gallery")}</Link>
        </Reveal>
        <Reveal className="footer-links-col" delay={0.12}>
          <h3>{t("footer.get_involved", "Get involved")}</h3>
          <Link to="/membership">{t("footer.register", "Register")}</Link>
          <Link to="/donate">{t("footer.make_donation", "Make a donation")}</Link>
          <Link to="/login">{t("footer.member_access", "Member access")}</Link>
          <Link to="/help-center">{t("footer.help_center", "Help center")}</Link>
          <Link to="/contact">{t("footer.contact_us", "Contact us")}</Link>
          <Link to="/privacy">{t("footer.privacy", "Privacy policy")}</Link>
          <Link to="/terms">{t("footer.terms", "Terms of use")}</Link>
        </Reveal>
        <Reveal className="footer-contact-col" delay={0.18}>
          <h3>{t("footer.get_in_touch", "Get in touch")}</h3>
          <a href="mailto:info@dhsaca.org"><Mail size={17} /> info@dhsaca.org</a>
          <a href="tel:+251911000000"><Phone size={17} /> +251 91 100 0000</a>
          <div><MapPin size={17} /><span>Deder, East Hararghe<br />Oromia, Ethiopia</span></div>
          <div><Clock3 size={17} /><span>Monday–Friday<br />09:00–17:00 EAT</span></div>
          <Link className="footer-contact-link" to="/contact">{t("utility.get_in_touch", "Get in touch")} <ArrowUpRight size={16} /></Link>
        </Reveal>
      </div>
      <div className="footer-bottom"><span>© {new Date().getFullYear()} Deder High School Alumni Charitable Association. {t("footer.all_rights_reserved", "All rights reserved.")}</span><span>{t("utility.motto", "United by our past · Committed to their future")}</span></div>
    </footer>
  );
};

export default Footer;
