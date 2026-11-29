import { useEffect, useState } from "react";
import { Link } from "react-router-dom";
import { ArrowUpRight, CheckCircle2, Clock3, Mail, MapPin, Phone, Send } from "lucide-react";
import PageLayout from "@/components/PageLayout";
import Reveal from "@/components/common/Reveal";
import SectionHeading from "@/components/common/SectionHeading";
import { useT } from "@/lib/i18n";

type SessionInfo = { csrf: string; user: { name?: string; email?: string } | null };
const Contact = () => {
  const t = useT();
  const [session, setSession] = useState<SessionInfo | null>(null);
  const [status, setStatus] = useState<"idle" | "sending" | "success" | "error">("idle");
  const [message, setMessage] = useState("");
  const [values, setValues] = useState({ name: "", email: "", phone: "", subject: "", message: "" });
  useEffect(() => {
    fetch("/backend/api/session", { credentials: "include" }).then((response) => response.ok ? response.json() : null).then((data: SessionInfo | null) => {
      if (data) { setSession(data); if (data.user) setValues((current) => ({ ...current, name: current.name || data.user?.name || "", email: current.email || data.user?.email || "" })); }
    }).catch(() => undefined);
  }, []);
  const update = (field: keyof typeof values) => (event: React.ChangeEvent<HTMLInputElement | HTMLTextAreaElement | HTMLSelectElement>) => setValues((current) => ({ ...current, [field]: event.target.value }));
  const submit = async (event: React.FormEvent<HTMLFormElement>) => {
    event.preventDefault();
    if (!session?.csrf) { setStatus("error"); setMessage("The secure form could not be initialized. Please refresh and try again."); return; }
    setStatus("sending"); setMessage("");
    try {
      const response = await fetch("/backend/api/contact", { method: "POST", credentials: "include", headers: { "Content-Type": "application/json", Accept: "application/json", "X-CSRF-Token": session.csrf }, body: JSON.stringify(values) });
      const data = await response.json();
      if (!response.ok) throw new Error(data.message || "Your message could not be sent.");
      setStatus("success"); setMessage(data.message || "Thank you. Your message has been received.");
      setValues((current) => ({ ...current, subject: "", message: "" }));
    } catch (error) { setStatus("error"); setMessage(error instanceof Error ? error.message : "Unable to send your message."); }
  };
  const topics = [
    ["Membership question", "contact.subject_membership"], ["Profile help", "contact.subject_profile"], ["Dues or payment question", "contact.subject_dues"], ["Donation enquiry", "contact.subject_donation"], ["Event or meeting", "contact.subject_event"], ["Report a problem", "contact.subject_problem"], ["Other", "contact.subject_other"],
  ] as const;
  return <PageLayout>
    <section className="inner-hero"><div className="inner-hero-pattern"/><div className="container inner-hero-content"><Reveal><span className="eyebrow eyebrow-light">{t("contact.eyebrow")}</span><h1>{t("contact.title")}</h1><p>{t("contact.intro")}</p><div className="breadcrumb"><Link to="/">{t("nav.home")}</Link><span>/</span><strong>{t("contact.title")}</strong></div></Reveal></div></section>
    <section className="section"><div className="container"><SectionHeading eyebrow={t("contact.eyebrow")} title={t("contact.form_title")} description={t("contact.intro")}/><div className="contact-layout">
      <Reveal className="contact-details contact-info-panel" direction="left"><div className="contact-info-image"/><div className="contact-info-content"><span className="contact-info-kicker">DHSACA · DEDER, ETHIOPIA</span><h2>{t("utility.get_in_touch")}</h2><p className="contact-info-lead">{t("contact.intro")}</p><div className="contact-info-items">
        <a className="contact-info-item" href="mailto:info@dhsaca.org"><span className="contact-info-icon"><Mail size={18}/></span><span><small>{t("contact.email")}</small><strong>info@dhsaca.org</strong></span><ArrowUpRight size={15}/></a>
        <a className="contact-info-item" href="tel:+251911000000"><span className="contact-info-icon"><Phone size={18}/></span><span><small>{t("contact.phone")}</small><strong>+251 91 100 0000</strong></span><ArrowUpRight size={15}/></a>
        <div className="contact-info-item"><span className="contact-info-icon"><MapPin size={18}/></span><span><small>{t("contact.address")}</small><strong>Deder, East Hararghe<br/>Oromia, Ethiopia</strong></span></div>
        <div className="contact-info-item"><span className="contact-info-icon"><Clock3 size={18}/></span><span><small>{t("contact.hours")}</small><strong>{t("contact.hours")}</strong></span></div>
      </div><div className="contact-note"><strong>{t("nav.member_login")}</strong><p>{t("auth.login_intro")}</p><Link to="/login">{t("nav.member_login")} <ArrowUpRight size={15}/></Link></div></div></Reveal>
      <Reveal className="contact-form-card" direction="right"><form onSubmit={submit}><div className="form-heading"><span className="eyebrow">{t("contact.eyebrow")}</span><h2>{t("contact.form_title")}</h2><p>{t("contact.required_note")}</p></div>
        <div className="form-two-col"><label>{t("contact.name")} *<input value={values.name} onChange={update("name")} required maxLength={120} placeholder={t("contact.name")}/></label><label>{t("contact.email")} *<input type="email" value={values.email} onChange={update("email")} required placeholder="you@example.com"/></label></div>
        <div className="form-two-col"><label>{t("contact.phone_optional")}<input value={values.phone} onChange={update("phone")} maxLength={40} placeholder="+251"/></label><label>{t("contact.subject")} *<select value={values.subject} onChange={update("subject")} required><option value="">{t("contact.choose_topic")}</option>{topics.map(([value, key]) => <option key={key} value={value}>{t(key)}</option>)}</select></label></div>
        <label>{t("contact.message")} *<textarea value={values.message} onChange={update("message")} required minLength={10} rows={5} placeholder={t("contact.message_placeholder")}/><small>{t("contact.message_min")}</small></label>
        {message && <div className={`form-feedback ${status === "success" ? "success" : "error"}`}>{status === "success" ? <CheckCircle2 size={17}/> : null}{message}</div>}
        <button className="button button-primary form-submit" disabled={status === "sending"}>{status === "sending" ? `${t("contact.send")}…` : t("contact.send")} <Send size={16}/></button>
        <p className="form-privacy">{t("contact.data_protection_copy")} <Link to="/privacy-policy">{t("footer.privacy")}</Link></p>
      </form></Reveal>
    </div></div></section>
  </PageLayout>;
};
export default Contact;
