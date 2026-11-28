# dhsaca-web

Public website for **DHSACA** — a React single-page application with a PHP backend for membership, programmes, news, events and donations.

## Tech stack

| Layer | Technology |
| --- | --- |
| Frontend | React 18, TypeScript, Vite 5, Tailwind CSS, shadcn/ui (Radix) |
| Routing / data | React Router 6, plain `fetch` API client (`src/lib/dhsacaApi.ts`), TanStack Query provider, react-hook-form + Zod for forms |
| Internationalisation | Custom React context in `src/lib/i18n.tsx` with catalogues in `src/locales` (English `en`, Afaan Oromoo `om`, Amharic `am`) |
| Backend | Plain PHP (no framework) under `backend/` |
| Tooling | ESLint 9, TypeScript 5, PostCSS |

## Project structure

```
.
├── src/
│   ├── pages/        # Route components (About, Membership, Events, ...)
│   ├── components/   # Navbar, Footer, layout + shadcn/ui primitives
│   ├── hooks/        # Shared React hooks
│   ├── lib/          # API client (dhsacaApi.ts), i18n, utils
│   ├── locales/      # en.json, am.json, om.json
│   ├── App.tsx       # Route table
│   └── index.css     # Tailwind entry styles
├── backend/
│   ├── app/          # api/, pages/, views/
│   ├── core/         # bootstrap, Auth, Csrf, Throttle, Validator, View
│   ├── config/       # routes and configuration
│   ├── index.php     # Front controller
│   ├── router.php    # Router for PHP's built-in dev server
│   └── .env.example  # Environment template
├── public/           # Static assets served by Vite
└── index.html        # Vite entry document
```

## Getting started

### Prerequisites

- Node.js 18+ and npm
- PHP 8.1+ (for the backend)

### Frontend

```bash
npm install
npm run dev        # http://localhost:8080
```

Requests to `/backend` are proxied to `http://127.0.0.1:8000` (override with `VITE_BACKEND_PROXY`).

Other scripts:

```bash
npm run lint       # ESLint
npm run build      # production build → dist/
npm run preview    # serve the production build
```

### Backend

```bash
cp backend/.env.example backend/.env   # then fill in your values
php -S 127.0.0.1:8000 backend/router.php
```

> **Important:** keep the existing production `APP_KEY`. Replacing it without a key-migration plan will break encrypted member fields. Never commit `backend/.env`.

See [SECURITY.md](SECURITY.md) for the security policy and vulnerability reporting.

## Main routes

`/` · `/about` · `/programmes` · `/our-works` · `/projects` · `/news` · `/announcements` · `/events` · `/gallery` · `/help-center` · `/contact` · `/membership` · `/donate` · `/login` · `/register` · `/forgot-password` · `/workspace` · `/privacy-policy` · `/terms`

Unknown paths render the `NotFound` page.

## License

MIT — see [LICENSE](LICENSE).
