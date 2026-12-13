import React, { useEffect, useMemo, useRef, useState } from 'react';
import { RefreshCw } from 'lucide-react';
import { useTranslation } from '../../i18n';
import { playBalloonPop, playDrumroll, unlockGameAudio } from '../../utils/gameAudio';
import { cryptoShuffle } from '../rosterStorage';
import { useMinigameStageSettings } from '../stageContext';
import type { RosterStudent } from '../types';

export interface GridPickEngineProps {
  students: RosterStudent[];
  muted: boolean;
  title: string;
  itemEmoji: string;
  openedEmoji: string;
  cardGradient: string;
  bgImage?: string;
  itemSprite?: string;
  openedSprite?: string;
  smashEffect?: boolean;
  floating?: boolean;
  onPickStudent: (student: RosterStudent) => void;
}

export const GridPickEngine: React.FC<GridPickEngineProps> = ({
  students,
  muted,
  title,
  itemEmoji,
  openedEmoji,
  cardGradient,
  bgImage,
  itemSprite,
  openedSprite,
  smashEffect = false,
  floating = false,
  onPickStudent,
}) => {
  const { tx } = useTranslation();
  const { paceMode } = useMinigameStageSettings();
  const [shuffleKey, setShuffleKey] = useState(0);
  const [openedIds, setOpenedIds] = useState<Record<string, boolean>>({});
  const [pendingItem, setPendingItem] = useState<{ stu: RosterStudent; num: number } | null>(null);
  const [shaking, setShaking] = useState(false);
  const [imgFailed, setImgFailed] = useState<Record<string, boolean>>({});
  const timerRef = useRef<number | null>(null);

  useEffect(() => {
    return () => {
      if (timerRef.current) window.clearTimeout(timerRef.current);
    };
  }, []);

  const cards = useMemo(() => {
    const shuffled = cryptoShuffle(students);
    return shuffled.slice(0, 24);
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [students, shuffleKey]);

  useEffect(() => {
    setOpenedIds({});
    setPendingItem(null);
  }, [shuffleKey]);

  const handleOpen = (stu: RosterStudent, num: number) => {
    if (openedIds[stu.id] || pendingItem) return;
    void unlockGameAudio();
    const waitMs =
      paceMode === 'EPIC'
        ? 5200
        : paceMode === 'NORMAL'
          ? 3200
          : paceMode === 'FAST'
            ? 1600
            : 600;
    setPendingItem({ stu, num });
    if (!muted) playDrumroll(waitMs - 100);

    timerRef.current = window.setTimeout(() => {
      setPendingItem(null);
      setOpenedIds((prev) => ({ ...prev, [stu.id]: true }));
      if (smashEffect) {
        if (!muted) playBalloonPop();
        setShaking(true);
        window.setTimeout(() => setShaking(false), 260);
      }
      onPickStudent(stu);
    }, waitMs);
  };

  const hasClosedSprite = Boolean(itemSprite && !imgFailed.closed);
  const hasOpenedSprite = Boolean(openedSprite && !imgFailed.opened);
  const hasBgImage = Boolean(bgImage && !imgFailed.bg);

  return (
    <div
      className={`flex-1 flex flex-col gap-4 p-4 sm:p-5 max-w-6xl w-full mx-auto relative transition-transform ${
        shaking ? 'translate-x-1.5 -translate-y-1.5' : ''
      }`}
    >
      {/* Center-Stage Suspense Zoom Overlay */}
      {pendingItem && (
        <div className="fixed inset-0 z-40 bg-slate-950/75 backdrop-blur-sm flex flex-col items-center justify-center gap-6 pointer-events-auto">
          <div className="relative flex items-center justify-center">
            <div
              className="w-80 h-80 rounded-full opacity-55 animate-sunburst"
              style={{
                background:
                  'conic-gradient(from 0deg, transparent 0deg 20deg, rgba(251,191,36,0.6) 20deg 40deg, transparent 40deg 60deg, rgba(251,191,36,0.6) 60deg 80deg, transparent 80deg 100deg, rgba(251,191,36,0.6) 100deg 120deg, transparent 120deg 140deg, rgba(251,191,36,0.6) 140deg 160deg, transparent 160deg 180deg, rgba(251,191,36,0.6) 180deg 200deg, transparent 200deg 220deg, rgba(251,191,36,0.6) 220deg 240deg, transparent 240deg 260deg, rgba(251,191,36,0.6) 260deg 280deg, transparent 280deg 300deg, rgba(251,191,36,0.6) 300deg 320deg, transparent 320deg 340deg, rgba(251,191,36,0.6) 340deg 360deg)',
              }}
            />
            <div
              className={`absolute w-48 h-48 rounded-3xl border-4 border-amber-300 shadow-[0_0_60px_rgba(251,191,36,0.75)] flex flex-col items-center justify-center gap-1 animate-wobble-suspense ${
                hasClosedSprite
                  ? 'bg-gradient-to-b from-white/25 to-slate-950/60 backdrop-blur-md p-3'
                  : `bg-gradient-to-br ${cardGradient}`
              }`}
            >
              {hasClosedSprite ? (
                <img
                  src={itemSprite}
                  alt={title}
                  className="w-32 h-32 object-contain drop-shadow-[0_12px_20px_rgba(0,0,0,0.5)] select-none pointer-events-none"
                />
              ) : (
                <span className="text-7xl drop-shadow-lg">{itemEmoji}</span>
              )}
              <span className="text-sm font-black px-3 py-0.5 rounded-full bg-black/55 text-amber-200 border border-amber-300/40">
                #{pendingItem.num}
              </span>
            </div>
          </div>
          <div className="text-2xl font-black text-amber-300 tracking-wider animate-pulse drop-shadow">
            {smashEffect
              ? tx({ vi: 'CHUẨN BỊ NỔ...', en: 'ABOUT TO POP...', zh: '即将爆开...' })
              : tx({ vi: 'ĐANG MỞ KẾT QUẢ...', en: 'REVEALING PICK...', zh: '正在揭晓结果...' })}
          </div>
        </div>
      )}

      {/* Illustrated 3D Stage Container */}
      <div className="relative flex-1 flex flex-col gap-4 rounded-3xl overflow-hidden border border-white/20 shadow-2xl p-4 sm:p-5">
        {hasBgImage && (
          <>
            <img
              src={bgImage}
              alt=""
              aria-hidden="true"
              onError={() => setImgFailed((p) => ({ ...p, bg: true }))}
              className="absolute inset-0 w-full h-full object-cover scale-[1.02] pointer-events-none select-none"
            />
            <div className="absolute inset-0 bg-gradient-to-b from-slate-950/55 via-slate-950/30 to-slate-950/65 pointer-events-none" />
          </>
        )}

        <div className="relative z-10 bg-slate-950/45 backdrop-blur-md border border-white/20 rounded-2xl p-3.5 sm:p-4 flex flex-wrap items-center justify-between gap-3 text-white">
          <div className="flex items-center gap-3 min-w-0">
            {hasClosedSprite ? (
              <img
                src={itemSprite}
                alt=""
                className="w-10 h-10 object-contain drop-shadow-md shrink-0"
              />
            ) : (
              <span className="text-2xl shrink-0">{itemEmoji}</span>
            )}
            <div className="min-w-0">
              <h2 className="font-black text-base sm:text-lg truncate drop-shadow-xs">
                {title}
              </h2>
              <p className="text-xs text-white/80">
                {tx({
                  vi: `Chạm vào một ô bất kỳ để mở tên học sinh ngẫu nhiên (${cards.length} ô đang hiển thị)`,
                  en: `Tap any tile to reveal a random student (${cards.length} tiles shown)`,
                  zh: `点击任意格子随机翻开一名学生（当前显示 ${cards.length} 格）`,
                })}
              </p>
            </div>
          </div>

          <button
            type="button"
            onClick={() => setShuffleKey((k) => k + 1)}
            className="px-4 py-2 rounded-xl bg-white/15 hover:bg-white/25 border border-white/20 text-xs font-bold flex items-center gap-1.5 backdrop-blur-xs transition"
          >
            <RefreshCw className="w-3.5 h-3.5" />{' '}
            {tx({ vi: 'Xáo trộn lại bảng', en: 'Shuffle Board', zh: '重新洗牌' })}
          </button>
        </div>

        {cards.length === 0 ? (
          <div className="relative z-10 flex-1 flex items-center justify-center font-bold text-white/85 py-12">
            {tx({ vi: 'Chưa có học sinh khả dụng.', en: 'No available students.', zh: '暂无可选学生。' })}
          </div>
        ) : (
          <div className="relative z-10 grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 gap-3 sm:gap-4 flex-1 content-center py-1">
            {cards.map((stu, idx) => {
              const opened = Boolean(openedIds[stu.id]);
              return (
                <button
                  key={stu.id}
                  type="button"
                  disabled={opened || Boolean(pendingItem)}
                  onClick={() => handleOpen(stu, idx + 1)}
                  className={`group relative overflow-hidden aspect-square rounded-3xl border flex flex-col items-center justify-between p-2.5 shadow-xl transition-all duration-300 ${
                    opened
                      ? 'bg-slate-950/75 border-amber-300/40 scale-95 backdrop-blur-md'
                      : hasClosedSprite
                        ? `bg-white/15 hover:bg-white/25 border-white/35 hover:border-amber-300/80 backdrop-blur-md hover:-translate-y-1 hover:scale-105 active:scale-95 hover:shadow-[0_14px_30px_rgba(0,0,0,0.45)] ${
                            floating ? 'animate-bounce' : ''
                          }`
                        : `bg-gradient-to-br ${cardGradient} border-white/25 hover:scale-105 active:scale-95 hover:shadow-2xl ${
                            floating ? 'animate-bounce' : ''
                          }`
                  }`}
                  style={
                    floating && !opened
                      ? { animationDuration: `${2.2 + (idx % 4) * 0.4}s` }
                      : undefined
                  }
                >
                  {!opened && (
                    <div className="absolute inset-0 bg-gradient-to-tr from-transparent via-white/25 to-transparent opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none" />
                  )}

                  <div className="flex-1 w-full flex items-center justify-center min-h-0">
                    {opened ? (
                      hasOpenedSprite ? (
                        <img
                          src={openedSprite}
                          alt={tx({ vi: 'Đã mở', en: 'Opened', zh: '已翻开' })}
                          onError={() => setImgFailed((p) => ({ ...p, opened: true }))}
                          className="w-16 h-16 sm:w-20 sm:h-20 object-contain drop-shadow-[0_6px_12px_rgba(0,0,0,0.45)] select-none pointer-events-none"
                        />
                      ) : (
                        <span className="text-4xl sm:text-5xl drop-shadow-md">{openedEmoji}</span>
                      )
                    ) : hasClosedSprite ? (
                      <img
                        src={itemSprite}
                        alt={tx({
                          vi: `Ô ${idx + 1}`,
                          en: `Tile ${idx + 1}`,
                          zh: `格子 ${idx + 1}`,
                        })}
                        onError={() => setImgFailed((p) => ({ ...p, closed: true }))}
                        className="w-[74%] h-[74%] object-contain drop-shadow-[0_10px_14px_rgba(0,0,0,0.45)] group-hover:scale-110 transition-transform duration-300 select-none pointer-events-none"
                      />
                    ) : (
                      <span className="text-4xl sm:text-5xl drop-shadow-md">{itemEmoji}</span>
                    )}
                  </div>

                  {opened ? (
                    <span className="w-full px-2 py-0.5 rounded-xl bg-amber-400/20 border border-amber-300/40 text-[11px] sm:text-xs font-black text-amber-200 text-center line-clamp-2 leading-tight">
                      {stu.name}
                    </span>
                  ) : (
                    <span className="text-xs sm:text-sm font-black px-2.5 py-0.5 rounded-full bg-slate-950/60 text-white border border-white/20 shadow-xs">
                      #{idx + 1}
                    </span>
                  )}
                </button>
              );
            })}
          </div>
        )}
      </div>
    </div>
  );
};
