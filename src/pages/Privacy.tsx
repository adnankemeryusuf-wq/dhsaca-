import { Link } from "react-router-dom";
import { ArrowUpRight, Mail, MapPin } from "lucide-react";
import PageLayout from "@/components/PageLayout";
import Reveal from "@/components/common/Reveal";

const Privacy = () => {
  const effectiveDate = new Date().toLocaleDateString("en-GB", { day: "2-digit", month: "short", year: "numeric" });
  return <PageLayout>
    <section className="inner-hero"><div className="inner-hero-pattern"/><div className="container inner-hero-content"><Reveal><span className="eyebrow eyebrow-light">Legal</span><h1>Privacy Policy</h1><p>How DHSACA collects, uses, stores, and protects your personal information under Ethiopian law.</p><div className="breadcrumb"><Link to="/">Home</Link><span>/</span><strong>Privacy Policy</strong></div></Reveal></div></section>
    <section className="section"><div className="container legal-document-wrap">
      <Reveal className="legal-meta-panel"><span><strong>Version:</strong> 1.0</span><span><strong>Effective:</strong> {effectiveDate}</span><span><strong>Framework:</strong> Ethiopian PDP Proclamation No. 1321/2024</span></Reveal>
      <Reveal className="legal-document">
        <h2>1. Who We Are</h2>
        <p>The <strong>Deder High School Alumni Charitable Association</strong> (DHSACA) is a member-based charitable association registered in Ethiopia. For the purposes of the Ethiopian Personal Data Protection Proclamation No. 1321/2024, DHSACA is the <strong>data controller</strong> of the personal information held in this system.</p>
        <h2>2. What Information We Collect</h2>
        <p>When you register and use this platform, we collect:</p>
        <ul>
          <li><strong>Identity:</strong> name (first, father, grandfather), sex, date of birth</li>
          <li><strong>Contact:</strong> email, phone, current country and city, address</li>
          <li><strong>Education:</strong> primary school, secondary school (Deder High School), batch year, stream, section, higher-education degrees and institutions</li>
          <li><strong>Career:</strong> current and past employers, positions, sectors</li>
          <li><strong>Financial:</strong> dues payments, donations, receipt numbers, transaction references</li>
          <li><strong>Event:</strong> RSVPs and attendance records</li>
          <li><strong>Technical:</strong> IP address and login timestamps (for security and audit)</li>
        </ul>
        <h2>3. Why We Collect It</h2>
        <p>Your data is used strictly for the following purposes:</p>
        <ul>
          <li><strong>Membership administration</strong> — maintaining the official alumni directory</li>
          <li><strong>Communication</strong> — sending notices, invitations, and Association updates</li>
          <li><strong>Event coordination</strong> — RSVPs, attendance, and quorum tracking for General Assembly meetings</li>
          <li><strong>Financial management</strong> — processing dues, donations, and generating receipts</li>
          <li><strong>Reporting</strong> — producing aggregate reports for the General Assembly, Board, and auditors</li>
          <li><strong>Security</strong> — protecting member accounts and preventing fraud</li>
        </ul>
        <p>We never use your data for advertising or for sale to third parties.</p>
        <h2>4. Legal Basis</h2>
        <p>We process personal data on the basis of your <strong>explicit consent</strong>, which you provide when you check the consent box at registration. You may withdraw consent at any time by contacting the Work Manager, though doing so may end your ability to use certain features.</p>
        <h2>5. Who Can See Your Data</h2>
        <p>Access is restricted by role:</p>
        <ul>
          <li><strong>Other members</strong> — only what you allow via your privacy settings (directory visibility, phone, email, employment, address)</li>
          <li><strong>Work Manager</strong> — full profile and event records, needed to administer membership</li>
          <li><strong>Accountant</strong> — financial information only</li>
          <li><strong>Board</strong> — aggregate and financial reports</li>
          <li><strong>Super Admin</strong> — system access, restricted to a designated officer</li>
        </ul>
        <p>All access is logged in an audit trail. Anonymised or aggregated statistics may be shared publicly (e.g. “how many alumni in each batch”) but never individual contact details without your consent.</p>
        <h2>6. Where Your Data Is Stored</h2>
        <p>Data is stored on servers controlled by the Association. Where the Proclamation requires domestic storage, we retain data on <strong>Ethiopian infrastructure</strong>. If we ever need to use a foreign-hosted service, we will ensure the receiving jurisdiction offers adequate protection or obtain your explicit consent.</p>
        <h2>7. How Long We Keep It</h2>
        <ul>
          <li><strong>Active membership:</strong> retained while you are a member</li>
          <li><strong>After leaving:</strong> retained for up to 7 years for financial and legal record-keeping, then anonymised or deleted</li>
          <li><strong>Financial records:</strong> retained for the period required by Ethiopian accounting law</li>
          <li><strong>Audit logs:</strong> retained for 5 years</li>
          <li><strong>Contact form messages:</strong> retained for 2 years</li>
        </ul>
        <h2>8. Your Rights</h2>
        <p>Under the Proclamation, you have the right to:</p>
        <ul>
          <li><strong>Access</strong> your personal data at any time via your profile page</li>
          <li><strong>Correct</strong> any inaccuracy by editing your profile</li>
          <li><strong>Request erasure</strong> of your data (subject to legal retention obligations)</li>
          <li><strong>Withdraw consent</strong> for future processing</li>
          <li><strong>Object</strong> to specific processing activities</li>
          <li><strong>Complain</strong> to the Ethiopian Communications Authority, the supervisory body under the Proclamation</li>
        </ul>
        <p>To exercise any of these rights, contact the Work Manager via the <Link to="/contact">contact page</Link>.</p>
        <h2>9. Security Measures</h2>
        <p>DHSACA protects your data with:</p>
        <ul>
          <li><strong>Encrypted passwords</strong> (bcrypt)</li>
          <li><strong>Role-based access control</strong> — nobody sees more than they need</li>
          <li><strong>Separation of duties</strong> — no single officer can approve a payment they recorded</li>
          <li><strong>HTTPS</strong> encryption in transit</li>
          <li><strong>Automatic audit logging</strong> of every consequential action</li>
          <li><strong>Regular backups</strong> stored off-server</li>
        </ul>
        <h2>10. Data Breaches</h2>
        <p>In the unlikely event of a data breach affecting your rights, we will notify the Ethiopian Communications Authority and affected individuals without undue delay, in accordance with the Proclamation.</p>
        <h2>11. Cookies</h2>
        <p>We use a single session cookie to keep you logged in. We do not use advertising or tracking cookies.</p>
        <h2>12. Changes to This Policy</h2>
        <p>If this policy changes materially, we will notify members by email and on the homepage. Your continued use of the system constitutes acceptance.</p>
        <h2>13. Contact</h2>
        <p>For privacy questions, contact the Work Manager:</p>
        <p className="legal-contact-line"><Mail size={16}/><a href="mailto:privacy@dhsaca.org">privacy@dhsaca.org</a></p>
        <p className="legal-contact-line"><MapPin size={16}/>Deder, East Hararghe, Oromia, Ethiopia</p>
      </Reveal>
      <Reveal className="legal-actions"><Link to="/contact" className="button button-primary">Contact the Work Manager <ArrowUpRight size={16}/></Link><Link to="/terms" className="button button-outline-dark">Read Terms of Use</Link></Reveal>
    </div></section>
  </PageLayout>;
};
export default Privacy;
