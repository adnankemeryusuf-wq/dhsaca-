import { Link } from "react-router-dom";
import { ArrowUpRight } from "lucide-react";
import PageLayout from "@/components/PageLayout";
import Reveal from "@/components/common/Reveal";

const Terms = () => {
  const effectiveDate = new Date().toLocaleDateString("en-GB", { day: "2-digit", month: "short", year: "numeric" });
  return <PageLayout>
    <section className="inner-hero"><div className="inner-hero-pattern"/><div className="container inner-hero-content"><Reveal><span className="eyebrow eyebrow-light">Legal</span><h1>Terms of Use</h1><p>The rules that govern your use of the DHSACA member portal.</p><div className="breadcrumb"><Link to="/">Home</Link><span>/</span><strong>Terms of Use</strong></div></Reveal></div></section>
    <section className="section"><div className="container legal-document-wrap">
      <Reveal className="legal-meta-panel"><span><strong>Version:</strong> 1.0</span><span><strong>Effective:</strong> {effectiveDate}</span></Reveal>
      <Reveal className="legal-document">
        <h2>1. Acceptance</h2>
        <p>By registering for or using the DHSACA portal, you agree to these Terms of Use and to the <Link to="/privacy">Privacy Policy</Link>. If you do not agree, please do not use the system.</p>
        <h2>2. Eligibility</h2>
        <p>The portal is open to graduates of Deder High School and to persons expressly authorised by the Board. You must be at least 12 years old to register. Providing false information may result in account suspension.</p>
        <h2>3. Your Account</h2>
        <ul><li>You are responsible for keeping your password confidential.</li><li>You must not share your account or let others use your credentials.</li><li>You must notify the Work Manager immediately of any suspected unauthorised access.</li><li>One account per person is permitted.</li></ul>
        <h2>4. Acceptable Use</h2>
        <p>You agree <strong>not</strong> to:</p>
        <ul><li>Use the portal for any unlawful purpose</li><li>Harvest, scrape, or bulk-copy other members' contact details</li><li>Send unsolicited commercial messages to other members</li><li>Post abusive, defamatory, or discriminatory content</li><li>Attempt to break into restricted areas, bypass role checks, or probe the system for vulnerabilities without written authorisation</li><li>Upload malicious code or files</li></ul>
        <h2>5. Member Content</h2>
        <p>You own the personal information you submit. By providing it, you grant DHSACA permission to store and display it as described in the Privacy Policy. You are responsible for keeping your profile accurate and up to date.</p>
        <h2>6. Privacy Controls</h2>
        <p>You control what other members see via the privacy toggles in your profile: phone, email, employment, and address. You may also hide yourself entirely from the directory. The Work Manager, Accountant, Board, and Super Admin have access as described in the Privacy Policy for administrative purposes.</p>
        <h2>7. Financial Contributions</h2>
        <ul><li>Dues are set by the General Assembly and displayed in the portal.</li><li>All payments must be recorded accurately; misrepresenting a payment is a serious breach.</li><li>Receipts are issued automatically and are the official record of payment.</li><li>Refunds are at the discretion of the Board.</li></ul>
        <h2>8. Events and Meetings</h2>
        <ul><li>RSVPs are treated as a commitment to attend where reasonably possible.</li><li>Quorum thresholds for General Assembly meetings are set by the Association's rule book.</li><li>The Board may cancel or reschedule events; members will be notified.</li></ul>
        <h2>9. Intellectual Property</h2>
        <p>The DHSACA name, logo, and the content of this portal are the property of the Association. You may not reproduce or redistribute them without written permission.</p>
        <h2>10. Suspension and Termination</h2>
        <p>DHSACA may suspend or terminate your account for violating these Terms, for non-payment of dues where required, or for any behaviour that harms other members or the Association. You may close your own account at any time by contacting the Work Manager.</p>
        <h2>11. Disclaimers</h2>
        <p>The portal is provided “as is” without warranty of uninterrupted availability. While we take security seriously, no internet-based service can be perfectly secure. To the maximum extent permitted by law, DHSACA is not liable for indirect or consequential damages arising from use of the portal.</p>
        <h2>12. Changes to These Terms</h2>
        <p>We may update these Terms from time to time. Material changes will be announced on the homepage and, where appropriate, by email. Continued use after a change constitutes acceptance.</p>
        <h2>13. Governing Law</h2>
        <p>These Terms are governed by the laws of the Federal Democratic Republic of Ethiopia. Any dispute will be resolved in the competent courts of Oromia Region.</p>
        <h2>14. Contact</h2>
        <p>For questions about these Terms, contact the Work Manager via the <Link to="/contact">contact page</Link>.</p>
      </Reveal>
      <Reveal className="legal-actions"><Link to="/privacy" className="button button-primary">Read Privacy Policy <ArrowUpRight size={16}/></Link><Link to="/contact" className="button button-outline-dark">Contact us</Link></Reveal>
    </div></section>
  </PageLayout>;
};
export default Terms;
