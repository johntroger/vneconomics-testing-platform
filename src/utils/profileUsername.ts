/**
 * Derive a clean URL-safe profile username from a registered email address.
 * Example: "tranthanhtung37@gmail.com" -> "tranthanhtung37"
 */
export function extractUsernameFromEmail(email: string | null | undefined): string {
  const raw = (email || '').trim().toLowerCase();
  if (!raw) return '';
  const atIndex = raw.indexOf('@');
  const localPart = atIndex >= 0 ? raw.slice(0, atIndex) : raw;
  // Keep letters, digits, dots, underscores, hyphens (standard Gmail/email local-part chars)
  const cleaned = localPart.replace(/[^a-z0-9._-]/g, '');
  return cleaned;
}

export function normalizeProfileUsername(raw: string | null | undefined): string {
  return decodeURIComponent(raw || '')
    .trim()
    .toLowerCase()
    .replace(/^@+/, '')
    .replace(/[^a-z0-9._-]/g, '');
}

export function buildInstructorProfilePath(emailOrUsername: string | null | undefined): string {
  const username = extractUsernameFromEmail(emailOrUsername);
  return username ? `/gv/${encodeURIComponent(username)}` : '/admin';
}

export function buildStudentProfilePath(emailOrUsername: string | null | undefined): string {
  const username = extractUsernameFromEmail(emailOrUsername);
  return username ? `/sv/${encodeURIComponent(username)}` : '/lms';
}
