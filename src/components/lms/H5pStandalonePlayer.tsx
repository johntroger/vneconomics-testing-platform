import React, { useEffect, useRef, useState } from 'react';
import { Loader2, Puzzle } from 'lucide-react';
import { useTranslation } from '../../i18n';

interface H5pStandalonePlayerProps {
  /** Base URL of the extracted .h5p folder (e.g., https://cdn.vneconomics.com/h5p/<owner>/<id> or /uploads/h5p/<id>) */
  h5pFolderUrl: string;
  onXApiEvent?: (info: { completed: boolean; score: number | null; maxScore: number | null }) => void;
}

const H5P_STANDALONE_CDN = 'https://cdn.jsdelivr.net/npm/h5p-standalone@3.8.0/dist';

declare global {
  interface Window {
    H5PStandalone?: {
      H5P: new (el: HTMLElement, options: Record<string, unknown>) => Promise<unknown>;
    };
    H5P?: {
      externalDispatcher?: {
        on: (event: string, cb: (ev: unknown) => void) => void;
        off: (event: string, cb: (ev: unknown) => void) => void;
      };
    };
  }
}

function loadH5pStandaloneScript(): Promise<void> {
  if (window.H5PStandalone?.H5P) {
    return Promise.resolve();
  }
  return new Promise((resolve, reject) => {
    const existing = document.querySelector<HTMLScriptElement>('script[data-vne-h5p-standalone="1"]');
    if (existing) {
      existing.addEventListener('load', () => resolve(), { once: true });
      existing.addEventListener('error', () => reject(new Error('Failed to load h5p-standalone')), {
        once: true,
      });
      return;
    }
    const script = document.createElement('script');
    script.src = `${H5P_STANDALONE_CDN}/main.bundle.js`;
    script.async = true;
    script.dataset.vneH5pStandalone = '1';
    script.onload = () => resolve();
    script.onerror = () => reject(new Error('Failed to load h5p-standalone from CDN'));
    document.head.appendChild(script);
  });
}

export const H5pStandalonePlayer: React.FC<H5pStandalonePlayerProps> = ({
  h5pFolderUrl,
  onXApiEvent,
}) => {
  const { tx } = useTranslation();
  const containerRef = useRef<HTMLDivElement | null>(null);
  const onXApiRef = useRef(onXApiEvent);
  onXApiRef.current = onXApiEvent;

  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');

  useEffect(() => {
    const el = containerRef.current;
    const cleanUrl = (h5pFolderUrl || '').replace(/\/+$/, '');
    if (!el || !cleanUrl) {
      setLoading(false);
      setError(
        tx({
          vi: 'Thiếu đường dẫn gói H5P.',
          en: 'Missing H5P package URL.',
          zh: '缺少 H5P 内容包路径。',
        }),
      );
      return;
    }

    let cancelled = false;
    setLoading(true);
    setError('');
    el.innerHTML = '';

    const handleXApi = (event: unknown) => {
      const ev = event as {
        data?: {
          statement?: {
            verb?: { id?: string };
            result?: { completion?: boolean; score?: { raw?: number; max?: number } };
          };
        };
      };
      const stmt = ev?.data?.statement;
      if (!stmt) return;
      const verbId = String(stmt.verb?.id || '').toLowerCase();
      const rawScore = stmt.result?.score?.raw;
      const maxScore = stmt.result?.score?.max;
      const completed =
        stmt.result?.completion === true ||
        verbId.endsWith('/completed') ||
        verbId.endsWith('/passed');
      if (completed || typeof rawScore === 'number') {
        onXApiRef.current?.({
          completed,
          score: typeof rawScore === 'number' ? rawScore : null,
          maxScore: typeof maxScore === 'number' ? maxScore : null,
        });
      }
    };

    void loadH5pStandaloneScript()
      .then(async () => {
        if (cancelled || !containerRef.current || !window.H5PStandalone?.H5P) return;
        await new window.H5PStandalone.H5P(containerRef.current, {
          h5pJsonPath: cleanUrl,
          frameJs: `${H5P_STANDALONE_CDN}/frame.bundle.js`,
          frameCss: `${H5P_STANDALONE_CDN}/styles/h5p.css`,
          copyright: true,
          embed: false,
          export: false,
          icon: true,
        });
        window.H5P?.externalDispatcher?.on('xAPI', handleXApi);
      })
      .catch(() => {
        if (!cancelled) {
          setError(
            tx({
              vi: 'Không thể khởi tạo trình phát H5P Standalone. Vui lòng kiểm tra kết nối mạng hoặc CORS trên Cloudflare R2.',
              en: 'Unable to initialize H5P Standalone player. Please check network connectivity or CORS on Cloudflare R2.',
              zh: '无法初始化 H5P 播放器，请检查网络或 Cloudflare R2 的 CORS 设置。',
            }),
          );
        }
      })
      .finally(() => {
        if (!cancelled) setLoading(false);
      });

    return () => {
      cancelled = true;
      try {
        window.H5P?.externalDispatcher?.off('xAPI', handleXApi);
      } catch {
        // ignore cleanup errors
      }
    };
  }, [h5pFolderUrl]);

  return (
    <div className="rounded-2xl border border-cyan-200 bg-white overflow-hidden shadow-sm">
      <div className="px-4 py-2 bg-cyan-50 border-b border-cyan-200 flex items-center justify-between text-xs">
        <span className="font-extrabold text-cyan-900 flex items-center gap-1.5">
          <Puzzle className="w-3.5 h-3.5 text-cyan-600" />
          {tx({
            vi: 'Trình phát H5P Tương tác (Cloudflare R2)',
            en: 'H5P Interactive Player (Standalone)',
            zh: 'H5P 互动播放器（独立托管）',
          })}
        </span>
      </div>
      {loading && (
        <div className="p-8 flex items-center justify-center gap-2 text-xs font-bold text-cyan-800">
          <Loader2 className="w-4 h-4 animate-spin" />
          {tx({ vi: 'Đang tải gói tương tác H5P...', en: 'Loading H5P package...', zh: '正在加载 H5P 互动包...' })}
        </div>
      )}
      {error && (
        <div className="p-6 text-xs font-semibold text-rose-700 bg-rose-50">{error}</div>
      )}
      <div ref={containerRef} className="w-full min-h-[200px]" />
    </div>
  );
};
