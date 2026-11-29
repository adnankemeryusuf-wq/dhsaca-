import React, { createContext, useCallback, useContext, useEffect, useMemo, useState } from "react";
import en from "@/locales/en.json";
import om from "@/locales/om.json";
import am from "@/locales/am.json";

export type Language = "en" | "om" | "am";
type Catalogue = Record<string, string>;
type LanguageContextValue = { language: Language; setLanguage: (language: Language) => void; t: (key: string, fallback?: string) => string };

const catalogues: Record<Language, Catalogue> = { en: en as Catalogue, om: om as Catalogue, am: am as Catalogue };
const LanguageContext = createContext<LanguageContextValue | null>(null);

function readInitialLanguage(): Language {
  try {
    const stored = window.localStorage.getItem("dhsaca-language");
    if (stored === "om" || stored === "am" || stored === "en") return stored;
  } catch { /* storage may be unavailable */ }
  return "en";
}

export function LanguageProvider({ children }: { children: React.ReactNode }) {
  const [language, setLanguageState] = useState<Language>(readInitialLanguage);
  const setLanguage = useCallback((next: Language) => {
    setLanguageState(next);
    try { window.localStorage.setItem("dhsaca-language", next); } catch { /* persistence is optional */ }
  }, []);
  useEffect(() => {
    document.documentElement.lang = language === "om" ? "om" : language;
  }, [language]);
  const t = useCallback((key: string, fallback?: string) => {
    return catalogues[language][key] ?? catalogues.en[key] ?? fallback ?? key;
  }, [language]);
  const value = useMemo(() => ({ language, setLanguage, t }), [language, setLanguage, t]);
  return <LanguageContext.Provider value={value}>{children}</LanguageContext.Provider>;
}

export function useLanguage() {
  const context = useContext(LanguageContext);
  if (!context) throw new Error("useLanguage must be used inside LanguageProvider");
  return context;
}

export function useT() {
  return useLanguage().t;
}
