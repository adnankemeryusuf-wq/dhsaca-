export type PublicEvent = {
  id: number;
  title: string;
  type?: string;
  starts_at?: string;
  location?: string;
  description?: string;
};

export type PublicAnnouncement = {
  id: number;
  title: string;
  body: string;
  published_at?: string;
  pinned?: number;
};

export type PublicOverview = {
  stats: { members: number; batches: number; countries: number; active: number };
  events: PublicEvent[];
  announcements: PublicAnnouncement[];
  available: boolean;
};

export async function getPublicOverview(): Promise<PublicOverview> {
  const response = await fetch("/backend/api/public", {
    credentials: "include",
    headers: { Accept: "application/json" },
  });
  if (!response.ok) throw new Error(`Unable to load association data (${response.status})`);
  return response.json() as Promise<PublicOverview>;
}
