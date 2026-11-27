import { Link } from "react-router-dom";
import { ArrowLeft, Home } from "lucide-react";
import PageLayout from "@/components/PageLayout";
import Reveal from "@/components/common/Reveal";
const NotFound = () => <PageLayout><section className="not-found"><div className="container"><Reveal><span className="not-found-code">404</span><h1>This page could not be found.</h1><p>The page may have moved, or the address may be incorrect.</p><Link className="button button-primary" to="/"><Home size={16}/> Return home</Link></Reveal></div></section></PageLayout>;
export default NotFound;
