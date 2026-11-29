import { useEffect, useMemo, useState } from "react";
import { useNavigate } from "react-router-dom";
import {
  ArrowUpRight, BadgeCheck, Bell, CalendarDays, CreditCard, FileBarChart,
  HandCoins, LogOut, Megaphone, MessageSquare, ShieldCheck, Users, UserRound,
} from "lucide-react";
import PageLayout from "@/components/PageLayout";
import Reveal from "@/components/common/Reveal";
import { useT } from "@/lib/i18n";

type SessionData = {
  csrf: string;
  user: { name?: string; email?: string; role?: string; status?: string } | null;
};

type Shortcut = { icon: typeof UserRound; title: string; text: string; href: string };

const memberShortcuts: Shortcut[] = [
  { icon: UserRound, title: "nav.my_profile", text: "workspace.member_space", href: "/backend/profile" },
  { icon: Users, title: "nav.directory", text: "home.community_text", href: "/backend/directory" },
  { icon: Bell, title: "nav.announcements", text: "home.empty_announcements", href: "/backend/announcements" },
  { icon: CalendarDays, title: "nav.events", text: "home.event_intro", href: "/backend/events" },
  { icon: CreditCard, title: "nav.my_payments", text: "workspace.finance", href: "/backend/payments" },
  { icon: BadgeCheck, title: "nav.membership_card", text: "nav.my_account", href: "/backend/membership/card" },
];

const adminShortcuts: (Shortcut & { roles: string[] })[] = [
  { icon: Users, title: "nav.member_approvals", text: "about.governance_copy", href: "/backend/admin/members", roles: ["work_manager", "board", "super_admin"] },
  { icon: ShieldCheck, title: "nav.payment_approvals", text: "workspace.finance", href: "/backend/admin/approvals", roles: ["work_manager", "accountant", "board", "super_admin"] },
  { icon: CreditCard, title: "nav.payment_ledger", text: "workspace.finance", href: "/backend/admin/payments", roles: ["work_manager", "accountant", "board", "super_admin"] },
  { icon: HandCoins, title: "nav.dues_schedule", text: "projects.featured_intro", href: "/backend/admin/dues", roles: ["work_manager", "accountant", "board", "super_admin"] },
  { icon: Megaphone, title: "nav.manage_announcements", text: "home.empty_announcements", href: "/backend/admin/announcements", roles: ["work_manager", "board", "super_admin"] },
  { icon: MessageSquare, title: "nav.contact_inbox", text: "contact.intro", href: "/backend/admin/messages", roles: ["work_manager", "board", "super_admin"] },
  { icon: FileBarChart, title: "nav.reports", text: "workspace.association_workspace", href: "/backend/reports", roles: ["work_manager", "accountant", "board", "super_admin"] },
];

const Workspace = () => {
  const navigate = useNavigate();
  const t = useT();
  const [session, setSession] = useState<SessionData | null>(null);
  const [loading, setLoading] = useState(true);
  const role = session?.user?.role ?? "member";

  useEffect(() => {
    let active = true;
    fetch("/backend/api/session", { credentials: "include" })
      .then((response) => response.ok ? response.json() : null)
      .then((data: SessionData | null) => {
        if (!active) return;
        setSession(data);
        if (!data?.user) navigate("/login", { replace: true });
        else if (data.user.role === "member" && data.user.status !== "active") navigate("/backend/pending-approval", { replace: true });
      })
      .catch(() => { if (active) navigate("/login", { replace: true }); })
      .finally(() => { if (active) setLoading(false); });
    return () => { active = false; };
  }, [navigate]);

  const visibleAdminShortcuts = useMemo(
    () => adminShortcuts.filter((item) => item.roles.includes(role)),
    [role],
  );

  const logout = async () => {
    try {
      if (session?.csrf) {
        await fetch("/backend/api/logout", {
          method: "POST",
          credentials: "include",
          headers: { "X-CSRF-Token": session.csrf },
        });
      } else {
        await fetch("/backend/logout", { credentials: "include" });
      }
    } finally {
      navigate("/", { replace: true });
    }
  };

  return (
    <PageLayout>
      <section className="workspace-page">
        <div className="container">
          <Reveal className="workspace-welcome">
            <div>
              <span className="eyebrow">{t("workspace.member_space")}</span>
              <h1>{t("auth.welcome_back")}{session?.user?.name ? `, ${session.user.name}` : ""}.</h1>
              <p>{t("workspace.association_workspace")}</p>
            </div>
            <button className="button button-outline-dark" onClick={logout} disabled={loading}>
              <LogOut size={16} /> {t("nav.sign_out")}
            </button>
          </Reveal>

          {loading ? (
            <div className="empty-state-panel">Loading your secure workspace…</div>
          ) : (
            <>
              <div className="workspace-grid">
                {memberShortcuts.map((item, index) => {
                  const Icon = item.icon;
                  return (
                    <Reveal key={item.title} delay={index * 0.05} className="workspace-card">
                      <div className="workspace-card-icon"><Icon size={21} /></div>
                      <h3>{t(item.title)}</h3>
                      <p>{t(item.text)}</p>
                      <a href={item.href}>{t("home.open_member_space")} <ArrowUpRight size={16} /></a>
                    </Reveal>
                  );
                })}
              </div>

              {visibleAdminShortcuts.length > 0 && (
                <section className="workspace-admin-section">
                  <div className="workspace-section-heading">
                    <span className="eyebrow">{t("nav.admin")}</span>
                    <h2>{t("workspace.association_office")}</h2>
                    <p>{t("about.governance_copy")}</p>
                  </div>
                  <div className="workspace-grid">
                    {visibleAdminShortcuts.map((item, index) => {
                      const Icon = item.icon;
                      return (
                        <Reveal key={item.title} delay={index * 0.05} className="workspace-card workspace-admin-card">
                          <div className="workspace-card-icon"><Icon size={21} /></div>
                          <h3>{t(item.title)}</h3>
                          <p>{t(item.text)}</p>
                          <a href={item.href}>{t("nav.admin")} <ArrowUpRight size={16} /></a>
                        </Reveal>
                      );
                    })}
                  </div>
                </section>
              )}
            </>
          )}

          <p className="workspace-footnote">{t("workspace.signed_in_as")}: {session?.user?.name || session?.user?.email || "DHSACA member"}.</p>
        </div>
      </section>
    </PageLayout>
  );
};

export default Workspace;
