import { useEffect, useState } from "react";
import { Link, useNavigate } from "react-router-dom";
import { ArrowLeft, ArrowUpRight, Eye, EyeOff, LockKeyhole, Mail } from "lucide-react";
import { motion } from "framer-motion";
import { toast } from "sonner";
import PageLayout from "@/components/PageLayout";
import { useT } from "@/lib/i18n";

type SessionData = { csrf: string; user: { name?: string; role?: string } | null };
const Login = () => {
  const navigate = useNavigate();
  const t = useT();
  const [csrf, setCsrf] = useState("");
  const [email, setEmail] = useState("");
  const [password, setPassword] = useState("");
  const [showPassword, setShowPassword] = useState(false);
  const [loading, setLoading] = useState(false);

  useEffect(() => {
    fetch("/backend/api/session", { credentials: "include" }).then((r) => r.ok ? r.json() : null).then((data: SessionData | null) => {
      if (data?.csrf) setCsrf(data.csrf);
      if (data?.user) navigate("/workspace", { replace: true });
    }).catch(() => undefined);
  }, [navigate]);

  const submit = async (event: React.FormEvent) => {
    event.preventDefault();
    if (!csrf) { toast.error(t("auth.login_intro")); return; }
    setLoading(true);
    try {
      const response = await fetch("/backend/api/login", { method: "POST", credentials: "include", headers: { "Content-Type": "application/json", Accept: "application/json", "X-CSRF-Token": csrf }, body: JSON.stringify({ email, password }) });
      const result = await response.json();
      if (!response.ok) throw new Error(result.message || t("auth.login_action"));
      toast.success(result.message || t("auth.welcome_back"));
      navigate(result.redirect === "pending" ? "/backend/pending-approval" : "/workspace", { replace: true });
    } catch (error) {
      toast.error(error instanceof Error ? error.message : t("auth.login_action"));
    } finally { setLoading(false); }
  };

  return (
    <PageLayout>
      <section className="auth-page">
        <div className="auth-background" />
        <div className="container auth-container">
          <motion.div className="auth-shell" initial={{ opacity: 0, y: 22 }} animate={{ opacity: 1, y: 0 }} transition={{ duration: 0.58, ease: "easeOut" }}>
            <aside className="auth-presentation">
              <img className="auth-presentation-image" src="/dhsaca-gallery/com5.jpg" alt="Deder community landscape" />
              <div className="auth-presentation-overlay" />
              <div className="auth-presentation-content">
                <Link to="/" className="auth-presentation-brand" aria-label="DHSACA homepage"><img src="/dhsaca-mark.webp" alt="DHSACA crest" /><span><strong>DHSACA</strong><small>Deder High School Alumni Charitable Association</small></span></Link>
                <div className="auth-presentation-message">
                  <span className="auth-presentation-kicker">{t("home.our_community")}</span>
                  <h2>{t("home.hero_title")}</h2>
                  <p>{t("home.community_text")}</p>
                </div>
                <div className="auth-presentation-foot"><span className="auth-presentation-mark" /> {t("utility.motto")}</div>
              </div>
            </aside>
            <motion.div className="auth-card" initial={{ opacity: 0, x: 18 }} animate={{ opacity: 1, x: 0 }} transition={{ duration: 0.62, delay: 0.08 }}>
              <Link to="/" className="auth-back"><ArrowLeft size={16}/> {t("home.discover")}</Link>
              <div className="auth-brand"><img src="/dhsaca-mark.webp" alt="DHSACA crest"/><span><strong>DHSACA</strong><small>{t("workspace.member_space")}</small></span></div>
              <span className="eyebrow">{t("auth.welcome_back")}</span>
              <h1>{t("auth.login_welcome")}</h1>
              <p className="auth-intro">{t("auth.login_intro")}</p>
              <form onSubmit={submit}>
                <label>{t("auth.email_label")}<div className="auth-input-wrap"><Mail size={17}/><input type="email" value={email} onChange={(e) => setEmail(e.target.value)} autoComplete="username" required placeholder={t("auth.email_placeholder")}/></div></label>
                <label>{t("auth.password")}<div className="auth-input-wrap"><LockKeyhole size={17}/><input type={showPassword ? "text" : "password"} value={password} onChange={(e) => setPassword(e.target.value)} autoComplete="current-password" required placeholder={t("auth.password")}/><button type="button" onClick={() => setShowPassword((value) => !value)} aria-label={showPassword ? "Hide password" : "Show password"}>{showPassword ? <EyeOff size={17}/> : <Eye size={17}/>}</button></div></label>
                <div className="auth-options"><a href="/backend/forgot-password">{t("auth.forgot_password")}</a></div>
                <button className="button button-primary auth-submit" disabled={loading}>{loading ? `${t("auth.login_action")}…` : t("auth.login_action")}<ArrowUpRight size={17}/></button>
              </form>
              <div className="auth-register">{t("auth.new_here")} <a href="/backend/register">{t("auth.create_account_link")} <ArrowUpRight size={14}/></a></div>
              <p className="auth-legal">{t("auth.protection_note")}</p>
            </motion.div>
          </motion.div>
        </div>
      </section>
    </PageLayout>
  );
};
export default Login;
