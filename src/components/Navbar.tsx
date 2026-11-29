import { useEffect, useState, type MouseEvent } from "react";
import { Link, NavLink, useLocation } from "react-router-dom";
import { Menu, X, ChevronDown, ArrowUpRight, Globe2 } from "lucide-react";
import { motion, AnimatePresence } from "framer-motion";
import { cn } from "@/lib/utils";
import { useLanguage } from "@/lib/i18n";

const Navbar = () => {
  const [isScrolled, setIsScrolled] = useState(false);
  const [isMenuOpen, setIsMenuOpen] = useState(false);
  const [resourcesOpen, setResourcesOpen] = useState(false);
  const location = useLocation();
  const { language, setLanguage, t } = useLanguage();
  const navItems = [
    { label: t("nav.home", "Home"), to: "/" },
    { label: t("nav.about", "About"), to: "/about" },
    { label: t("nav.projects", "Projects"), to: "/projects" },
    { label: t("nav.news", "News & stories"), to: "/news" },
    { label: t("nav.events", "Events"), to: "/events" },
    { label: t("nav.contact", "Contact"), to: "/contact" },
  ];

  const handleBrandClick = (event: MouseEvent<HTMLAnchorElement>) => {
    if (location.pathname === "/" && event.button === 0 && !event.metaKey && !event.ctrlKey && !event.shiftKey && !event.altKey) {
      event.preventDefault();
      window.scrollTo({ top: 0, behavior: "smooth" });
    }
  };

  useEffect(() => {
    const handleScroll = () => setIsScrolled(window.scrollY > 16);
    handleScroll();
    window.addEventListener("scroll", handleScroll, { passive: true });
    return () => window.removeEventListener("scroll", handleScroll);
  }, []);

  useEffect(() => {
    setIsMenuOpen(false);
    setResourcesOpen(false);
  }, [location.pathname]);

  const languageControl = (
    <label className="language-switch" aria-label={t("nav.language", "Language")}>
      <Globe2 size={15} aria-hidden="true" />
      <select value={language} onChange={(event) => setLanguage(event.target.value as "en" | "om" | "am")} aria-label={t("nav.language", "Language")}>
        <option value="en">EN</option>
        <option value="om">OR</option>
        <option value="am">አማ</option>
      </select>
    </label>
  );

  return (
    <motion.header className={cn("site-header", isScrolled && "site-header-scrolled")} initial={{ y: -24, opacity: 0 }} animate={{ y: 0, opacity: 1 }} transition={{ duration: 0.55, ease: "easeOut" }}>
      <div className="nav-shell">
        <Link to="/" onClick={handleBrandClick} className="brand-lockup" aria-label="DHSACA home">
          <img src="/dhsaca-mark.webp" alt="DHSACA crest" width="48" height="48" />
          <span className="brand-copy"><strong>DHSACA</strong><small>Deder High School Alumni</small></span>
        </Link>

        <nav className="desktop-nav" aria-label="Main navigation">
          {navItems.map((item) => <NavLink key={item.to} to={item.to} end={item.to === "/"} className={({ isActive }) => cn("nav-link", isActive && "nav-link-active")}>{item.label}</NavLink>)}
          <div className="nav-dropdown-wrap">
            <button type="button" className={cn("nav-link nav-dropdown-trigger", resourcesOpen && "nav-link-active")} onClick={() => setResourcesOpen((open) => !open)} aria-expanded={resourcesOpen}>
              {t("nav.community", "Community")} <ChevronDown size={15} />
            </button>
            <AnimatePresence>
              {resourcesOpen && <motion.div className="nav-dropdown" initial={{ opacity: 0, y: 8, scale: 0.98 }} animate={{ opacity: 1, y: 0, scale: 1 }} exit={{ opacity: 0, y: 8, scale: 0.98 }} transition={{ duration: 0.16 }}>
                <Link to="/membership"><strong>{t("about.join_network", "Join the network")}</strong><span>{t("home.engagement_1_text", "Reconnect with classmates and take part.")}</span></Link>
                <Link to="/programmes"><strong>{t("projects.all_programmes", "Our programmes")}</strong><span>{t("home.goals_copy", "Seven goals guide the Association's work.")}</span></Link>
                <Link to="/announcements"><strong>{t("home.latest_announcements", "Announcements")}</strong><span>{t("home.announcement_intro", "News and important information from the DHSACA community.")}</span></Link>
                <Link to="/gallery"><strong>{t("footer.gallery", "Community gallery")}</strong><span>{t("home.community_gallery_aria", "DHSACA community photographs")}</span></Link>
                <Link to="/help-center"><strong>{t("footer.help_center", "Help center")}</strong><span>{t("utility.get_in_touch", "Get in touch")}</span></Link>
              </motion.div>}
            </AnimatePresence>
          </div>
        </nav>

        <div className="nav-actions">
          {languageControl}
          <Link className="nav-login" to="/login">{t("nav.member_login", "Member login")}</Link>
          <Link className="button button-primary nav-join" to="/donate" aria-label={t("nav.donate", "Donate now")}>{t("nav.donate", "Donate now")} <ArrowUpRight size={16} /></Link>
        </div>

        <button type="button" className="mobile-menu-toggle" onClick={() => setIsMenuOpen((open) => !open)} aria-label={isMenuOpen ? "Close menu" : t("nav.open_menu", "Open main navigation")} aria-expanded={isMenuOpen}>
          {isMenuOpen ? <X size={22} /> : <Menu size={22} />}
        </button>
      </div>

      <AnimatePresence>
        {isMenuOpen && <motion.nav className="mobile-nav" initial={{ opacity: 0, height: 0 }} animate={{ opacity: 1, height: "auto" }} exit={{ opacity: 0, height: 0 }} transition={{ duration: 0.22 }} aria-label="Mobile navigation">
          {navItems.map((item) => <NavLink key={item.to} to={item.to} end={item.to === "/"} className={({ isActive }) => cn("mobile-nav-link", isActive && "active")}>{item.label}</NavLink>)}
          <NavLink to="/programmes" className="mobile-nav-link">{t("projects.all_programmes", "Our programmes")}</NavLink>
          <NavLink to="/announcements" className="mobile-nav-link">{t("home.latest_announcements", "Announcements")}</NavLink>
          <NavLink to="/gallery" className="mobile-nav-link">{t("footer.gallery", "Community gallery")}</NavLink>
          <NavLink to="/membership" className="mobile-nav-link">{t("about.join_network", "Join the network")}</NavLink>
          <NavLink to="/login" className="mobile-nav-link">{t("nav.member_login", "Member login")} ↗</NavLink>
          <div className="mobile-language-row">{languageControl}</div>
          <Link to="/donate" className="button button-primary mobile-join">{t("nav.donate", "Donate now")} <ArrowUpRight size={16} /></Link>
        </motion.nav>}
      </AnimatePresence>
    </motion.header>
  );
};

export default Navbar;
