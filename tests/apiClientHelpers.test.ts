import test from 'node:test';
import assert from 'node:assert/strict';
import {
  buildAttemptAuthHeaders,
  getStoredAttemptToken,
  pingPhpApi,
  setStoredAttemptToken,
} from '../src/services/apiClient.ts';

function createMemoryStorage() {
  const store = new Map<string, string>();
  return {
    getItem: (key: string) => store.get(key) ?? null,
    setItem: (key: string, val: string) => {
      store.set(key, val);
    },
    removeItem: (key: string) => {
      store.delete(key);
    },
    clear: () => {
      store.clear();
    },
  };
}

test('attemptToken helpers persist and build X-Attempt-Token headers cleanly', () => {
  const origWindow = (globalThis as { window?: unknown }).window;
  const origStorage = (globalThis as { localStorage?: unknown }).localStorage;
  const mem = createMemoryStorage();
  (globalThis as { window?: unknown }).window = { setTimeout, clearTimeout };
  (globalThis as { localStorage?: unknown }).localStorage = mem;

  try {
    assert.equal(getStoredAttemptToken('att_1'), null);
    assert.deepEqual(buildAttemptAuthHeaders('att_1'), {});

    setStoredAttemptToken('att_1', 'tok_abc.sig123');
    assert.equal(getStoredAttemptToken('att_1'), 'tok_abc.sig123');
    assert.deepEqual(buildAttemptAuthHeaders('att_1'), {
      'X-Attempt-Token': 'tok_abc.sig123',
    });
    assert.deepEqual(buildAttemptAuthHeaders('att_other'), {});
  } finally {
    (globalThis as { window?: unknown }).window = origWindow;
    (globalThis as { localStorage?: unknown }).localStorage = origStorage;
  }
});

test('pingPhpApi deduplicates concurrent calls and caches result with TTL', async () => {
  const origWindow = (globalThis as { window?: unknown }).window;
  const origFetch = globalThis.fetch;
  let fetchCalls = 0;

  (globalThis as { window?: unknown }).window = {
    location: {
      origin: 'https://staging-store.vneconomics.com',
      hostname: 'staging-store.vneconomics.com',
      protocol: 'https:',
      href: 'https://staging-store.vneconomics.com/',
    },
    setTimeout,
    clearTimeout,
  };
  globalThis.fetch = (async () => {
    fetchCalls++;
    await new Promise((r) => setTimeout(r, 15));
    return new Response(JSON.stringify({ ok: true }), {
      status: 200,
      headers: { 'content-type': 'application/json' },
    });
  }) as typeof fetch;

  try {
    const [a, b, c] = await Promise.all([
      pingPhpApi(true),
      pingPhpApi(),
      pingPhpApi(),
    ]);
    assert.equal(a, true);
    assert.equal(b, true);
    assert.equal(c, true);
    assert.equal(fetchCalls, 1);

    const cached = await pingPhpApi();
    assert.equal(cached, true);
    assert.equal(fetchCalls, 1);
  } finally {
    globalThis.fetch = origFetch;
    (globalThis as { window?: unknown }).window = origWindow;
  }
});
