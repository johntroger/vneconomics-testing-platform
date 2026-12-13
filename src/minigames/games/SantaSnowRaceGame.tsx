import React, { useEffect, useMemo, useRef, useState } from 'react';
import { Flag, Music, Pause, Play, RotateCcw, Trophy, Volume2, VolumeX } from 'lucide-react';
import { playRaceStartHorn, playWinnerFanfare, unlockGameAudio } from '../../utils/gameAudio';
import { cryptoShuffle } from '../rosterStorage';
import { useMinigameStageSettings } from '../stageContext';
import type { MinigameProps, RosterStudent } from '../types';
import { useTranslation } from '../../i18n';

const CANVAS_W = 1280;
const CANVAS_H = 720;

const ASSET_URLS = {
  bg: '/assets/minigames/cuoc-dua-ong-gia-noel/bg.jpg',
  runner: '/assets/minigames/cuoc-dua-ong-gia-noel/santa-runner.png',
  sleigh: '/assets/minigames/cuoc-dua-ong-gia-noel/santa-winner-sleigh.png',
  tree: '/assets/minigames/cuoc-dua-ong-gia-noel/pine-tree.png',
  pole: '/assets/minigames/cuoc-dua-ong-gia-noel/north-pole.png',
} as const;

type AssetKey = keyof typeof ASSET_URLS;
type RacePhase = 'IDLE' | 'RACING' | 'PAUSED' | 'FINISHED';

interface SantaRacer {
  student: RosterStudent;
  number: number;
  laneY: number;
  baseStartX: number;
  x: number;
  speed: number;
  targetSpeed: number;
  bobPhase: number;
  isWinner: boolean;
  winnerRank: number; // 0 = not winner, 1..K = rank
}

interface SnowFlake {
  x: number;
  y: number;
  r: number;
  vy: number;
  vx: number;
}

interface SceneryProp {
  x: number;
  y: number;
  kind: 'tree' | 'pole';
  scale: number;
}

/** Upbeat Jingle Bells + Sleigh Bells race soundtrack */
class SantaRaceMusic {
  private ctx: AudioContext | null = null;
  private gain: GainNode | null = null;
  private timer: number | null = null;
  private step = 0;
  private playing = false;
  private volume = 0.5;

  private readonly notes: Array<[number, number]> = [
    [76, 1], [76, 1], [76, 2],
    [76, 1], [76, 1], [76, 2],
    [76, 1], [79, 1], [72, 1.5], [74, 0.5],
    [76, 4],
    [77, 1], [77, 1], [77, 1.5], [77, 0.5],
    [77, 1], [76, 1], [76, 1], [76, 0.5], [76, 0.5],
    [79, 1], [79, 1], [77, 1], [74, 1],
    [72, 4],
  ];

  public setVolume(v: number): void {
    this.volume = Math.max(0, Math.min(1, v));
    if (this.gain && this.ctx) {
      this.gain.gain.setTargetAtTime(this.volume * 0.4, this.ctx.currentTime, 0.04);
    }
  }

  public start(vol: number): void {
    this.volume = Math.max(0, Math.min(1, vol));
    if (this.playing) {
      this.setVolume(vol);
      return;
    }
    try {
      const AC = window.AudioContext || (window as unknown as { webkitAudioContext: typeof AudioContext }).webkitAudioContext;
      if (!this.ctx) {
        this.ctx = new AC();
        this.gain = this.ctx.createGain();
        this.gain.gain.value = this.volume * 0.4;
        this.gain.connect(this.ctx.destination);
      }
      if (this.ctx.state === 'suspended') void this.ctx.resume();
      this.playing = true;
      this.step = 0;
      this.tick();
    } catch {
      // Ignore
    }
  }

  private tick(): void {
    if (!this.playing || !this.ctx || !this.gain) return;
    const beatMs = 215; // Fast energetic race tempo!
    const [midi, beats] = this.notes[this.step % this.notes.length];
    const durMs = beats * beatMs;
    const now = this.ctx.currentTime;

    const freq = 440 * Math.pow(2, (midi - 69) / 12);
    const osc = this.ctx.createOscillator();
    const g = this.ctx.createGain();
    osc.type = 'triangle';
    osc.frequency.setValueAtTime(freq, now);
    g.gain.setValueAtTime(0.001, now);
    g.gain.linearRampToValueAtTime(0.45, now + 0.012);
    g.gain.exponentialRampToValueAtTime(0.001, now + (durMs / 1000) * 0.95);
    osc.connect(g);
    g.connect(this.gain);
    osc.start(now);
    osc.stop(now + (durMs / 1000));

    // Crisp sleigh bell jingle
    const len = Math.floor(this.ctx.sampleRate * 0.045);
    const buf = this.ctx.createBuffer(1, len, this.ctx.sampleRate);
    const ch = buf.getChannelData(0);
    for (let i = 0; i < len; i++) ch[i] = (Math.random() * 2 - 1) * Math.exp(-i / (len * 0.35));
    const nSrc = this.ctx.createBufferSource();
    nSrc.buffer = buf;
    const filt = this.ctx.createBiquadFilter();
    filt.type = 'bandpass';
    filt.frequency.value = 7200;
    const ng = this.ctx.createGain();
    ng.gain.setValueAtTime(0.18, now);
    ng.gain.exponentialRampToValueAtTime(0.001, now + 0.045);
    nSrc.connect(filt);
    filt.connect(ng);
    ng.connect(this.gain);
    nSrc.start(now);

    this.step = (this.step + 1) % this.notes.length;
    this.timer = window.setTimeout(() => this.tick(), durMs);
  }

  public stop(): void {
    this.playing = false;
    if (this.timer !== null) {
      window.clearTimeout(this.timer);
      this.timer = null;
    }
  }

  public dispose(): void {
    this.stop();
    if (this.ctx) {
      void this.ctx.close().catch(() => {});
      this.ctx = null;
      this.gain = null;
    }
  }
}

function formatClock(secFloat: number): string {
  const s = Math.max(0, Math.ceil(secFloat));
  const mins = Math.floor(s / 60);
  const secs = s % 60;
  return `00:${String(mins).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;
}

function shortRaceName(name: string): string {
  const parts = name.trim().split(/\s+/);
  if (parts.length <= 2) return name.toUpperCase();
  return parts.slice(-2).join(' ').toUpperCase();
}

function buildRacers(students: RosterStudent[]): SantaRacer[] {
  const list = students.slice(0, 45);
  const n = list.length;
  if (n === 0) return [];
  const topY = 235;
  const botY = 640;
  return list.map((student, i) => {
    const t = n === 1 ? 0.5 : i / (n - 1);
    const laneY = topY + t * (botY - topY);
    // Slight diagonal start line matching Online-Stopwatch perspective!
    const baseStartX = 275 - t * 85;
    return {
      student,
      number: i + 1,
      laneY,
      baseStartX,
      x: baseStartX,
      speed: 0,
      targetSpeed: 0,
      bobPhase: Math.random() * Math.PI * 2,
      isWinner: false,
      winnerRank: 0,
    };
  });
}

export const SantaSnowRaceGame: React.FC<MinigameProps> = ({
  students,
  muted,
  onPickStudent,
  onPickStudents,
}) => {
  const { tx } = useTranslation();
  const { pickCount } = useMinigameStageSettings();
  const canvasRef = useRef<HTMLCanvasElement | null>(null);
  const imagesRef = useRef<Partial<Record<AssetKey, HTMLImageElement>>>({});
  const musicRef = useRef<SantaRaceMusic | null>(null);

  const [durationSec, setDurationSec] = useState<number>(10);
  const [phase, setPhase] = useState<RacePhase>('IDLE');
  const [clockText, setClockText] = useState<string>('00:00:10');
  const [musicEnabled, setMusicEnabled] = useState(true);
  const [musicVol, setMusicVol] = useState(0.5);
  const [winners, setWinners] = useState<RosterStudent[]>([]);

  const phaseRef = useRef<RacePhase>('IDLE');
  const racersRef = useRef<SantaRacer[]>([]);
  const winnersRef = useRef<SantaRacer[]>([]);
  const elapsedRef = useRef<number>(0);
  const durationRef = useRef<number>(10);
  const scrollXRef = useRef<number>(0);
  const snowRef = useRef<SnowFlake[]>([]);
  const propsRef = useRef<SceneryProp[]>([]);
  const sleighXRef = useRef<number>(-220);
  const revealTimerRef = useRef<number | null>(null);

  const activeStudents = useMemo(() => students.slice(0, 45), [students]);

  // Preload 5 Chibi 2D assets
  useEffect(() => {
    (Object.keys(ASSET_URLS) as AssetKey[]).forEach((k) => {
      const img = new Image();
      img.src = ASSET_URLS[k];
      img.onload = () => {
        imagesRef.current[k] = img;
      };
    });
  }, []);

  // Init snow & horizon props
  useEffect(() => {
    snowRef.current = Array.from({ length: 75 }, () => ({
      x: Math.random() * CANVAS_W,
      y: Math.random() * CANVAS_H,
      r: 1.5 + Math.random() * 3,
      vy: 30 + Math.random() * 45,
      vx: -35 - Math.random() * 25,
    }));
    propsRef.current = [
      { x: 160, y: 175, kind: 'tree', scale: 0.78 },
      { x: 370, y: 168, kind: 'tree', scale: 0.65 },
      { x: 640, y: 180, kind: 'pole', scale: 0.72 },
      { x: 960, y: 174, kind: 'tree', scale: 0.85 },
      { x: 1220, y: 178, kind: 'pole', scale: 0.7 },
      { x: 1460, y: 172, kind: 'tree', scale: 0.76 },
    ];
  }, []);

  useEffect(() => {
    const m = new SantaRaceMusic();
    musicRef.current = m;
    return () => {
      if (revealTimerRef.current !== null) window.clearTimeout(revealTimerRef.current);
      m.dispose();
    };
  }, []);

  useEffect(() => {
    const m = musicRef.current;
    if (!m) return;
    if (muted || !musicEnabled || phase !== 'RACING') {
      m.stop();
    } else {
      m.start(musicVol);
    }
  }, [muted, musicEnabled, musicVol, phase]);

  // Reset racers when student roster changes
  useEffect(() => {
    racersRef.current = buildRacers(activeStudents);
    winnersRef.current = [];
    elapsedRef.current = 0;
    scrollXRef.current = 0;
    setWinners([]);
    if (phaseRef.current !== 'RACING') {
      phaseRef.current = 'IDLE';
      setPhase('IDLE');
      setClockText(formatClock(durationSec));
    }
  }, [activeStudents, durationSec]);

  const handleStartRace = () => {
    if (activeStudents.length === 0) return;
    if (revealTimerRef.current !== null) {
      window.clearTimeout(revealTimerRef.current);
      revealTimerRef.current = null;
    }
    void unlockGameAudio();

    const list = buildRacers(activeStudents);
    const totalPick = Math.max(1, Math.min(pickCount, list.length));
    const shuffled = cryptoShuffle(list.map((_, i) => i));
    const winSet = new Map<number, number>();
    shuffled.slice(0, totalPick).forEach((idx, rank0) => {
      winSet.set(idx, rank0 + 1);
    });
    list.forEach((r, idx) => {
      const rk = winSet.get(idx) ?? 0;
      r.isWinner = rk > 0;
      r.winnerRank = rk;
    });

    racersRef.current = list;
    winnersRef.current = [];
    elapsedRef.current = 0;
    durationRef.current = durationSec;
    scrollXRef.current = 0;
    sleighXRef.current = -260;
    setWinners([]);
    setClockText(formatClock(durationSec));

    phaseRef.current = 'RACING';
    setPhase('RACING');
    if (!muted) playRaceStartHorn();
    if (!muted && musicEnabled) musicRef.current?.start(musicVol);
  };

  const handleTogglePause = () => {
    if (phaseRef.current === 'RACING') {
      phaseRef.current = 'PAUSED';
      setPhase('PAUSED');
    } else if (phaseRef.current === 'PAUSED') {
      phaseRef.current = 'RACING';
      setPhase('RACING');
    }
  };

  const handleReset = () => {
    if (revealTimerRef.current !== null) {
      window.clearTimeout(revealTimerRef.current);
      revealTimerRef.current = null;
    }
    racersRef.current = buildRacers(activeStudents);
    winnersRef.current = [];
    elapsedRef.current = 0;
    scrollXRef.current = 0;
    phaseRef.current = 'IDLE';
    setPhase('IDLE');
    setWinners([]);
    setClockText(formatClock(durationSec));
  };

  // Main 60fps Canvas loop
  useEffect(() => {
    const canvas = canvasRef.current;
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    if (!ctx) return;

    let rafId = 0;
    let lastTs = performance.now();
    let lastWholeSec = -1;

    const drawCheckeredLine = (topX: number, botX: number, topY: number, botY: number) => {
      const steps = 16;
      const w = 26;
      ctx.save();
      for (let i = 0; i < steps; i++) {
        const t0 = i / steps;
        const t1 = (i + 1) / steps;
        const x0 = topX + (botX - topX) * t0;
        const y0 = topY + (botY - topY) * t0;
        const x1 = topX + (botX - topX) * t1;
        const y1 = topY + (botY - topY) * t1;

        for (let col = 0; col < 2; col++) {
          const isBlack = (i + col) % 2 === 0;
          ctx.fillStyle = isBlack ? '#0f172a' : '#ffffff';
          ctx.beginPath();
          ctx.moveTo(x0 + col * (w / 2), y0);
          ctx.lineTo(x0 + (col + 1) * (w / 2), y0);
          ctx.lineTo(x1 + (col + 1) * (w / 2), y1);
          ctx.lineTo(x1 + col * (w / 2), y1);
          ctx.closePath();
          ctx.fill();
        }
      }
      ctx.restore();
    };

    const drawSpeechName = (text: string, x: number, y: number, highlight: boolean) => {
      ctx.save();
      ctx.font = highlight
        ? '900 13px system-ui, -apple-system, sans-serif'
        : '800 11px system-ui, -apple-system, sans-serif';
      const tw = ctx.measureText(text).width;
      const pw = Math.max(46, tw + 14);
      const ph = highlight ? 24 : 20;
      const rx = x - pw;
      const ry = y - ph / 2;

      ctx.fillStyle = highlight ? '#fef08a' : 'rgba(255,255,255,0.95)';
      ctx.strokeStyle = highlight ? '#d97706' : '#334155';
      ctx.lineWidth = highlight ? 2.2 : 1.4;
      ctx.beginPath();
      ctx.roundRect(rx, ry, pw, ph, 8);
      ctx.fill();
      ctx.stroke();

      ctx.fillStyle = highlight ? '#7c2d12' : '#0f172a';
      ctx.textAlign = 'center';
      ctx.textBaseline = 'middle';
      ctx.fillText(text, rx + pw / 2, y + 0.5);
      ctx.restore();
    };

    const render = (now: number) => {
      const dt = Math.min(0.05, (now - lastTs) / 1000);
      lastTs = now;

      // 1. Background snowfield
      const bgImg = imagesRef.current.bg;
      if (bgImg) {
        ctx.drawImage(bgImg, 0, 0, CANVAS_W, CANVAS_H);
      } else {
        ctx.fillStyle = '#e0f2fe';
        ctx.fillRect(0, 0, CANVAS_W, CANVAS_H);
      }

      // 2. Scroll horizon scenery (pine trees & North Pole markers)
      const isRacing = phaseRef.current === 'RACING';
      const scrollSpeed = isRacing ? 340 : 0;
      if (isRacing) {
        scrollXRef.current += scrollSpeed * dt;
      }

      for (const prop of propsRef.current) {
        if (isRacing) {
          prop.x -= scrollSpeed * 0.55 * dt;
          if (prop.x < -120) prop.x += CANVAS_W + 300;
        }
        const img = prop.kind === 'tree' ? imagesRef.current.tree : imagesRef.current.pole;
        if (img) {
          const h = (prop.kind === 'tree' ? 92 : 70) * prop.scale;
          const w = (img.width / Math.max(1, img.height)) * h;
          ctx.drawImage(img, prop.x - w / 2, prop.y - h, w, h);
        }
      }

      // 3. Update Race Simulation
      if (isRacing) {
        elapsedRef.current += dt;
        const remain = Math.max(0, durationRef.current - elapsedRef.current);
        const wholeSec = Math.ceil(remain);
        if (wholeSec !== lastWholeSec) {
          lastWholeSec = wholeSec;
          setClockText(formatClock(remain));
        }

        const progress = Math.min(1, elapsedRef.current / Math.max(1, durationRef.current));
        for (const r of racersRef.current) {
          r.bobPhase += dt * 16;
          // Exciting rubber-banding pack until final 22% when winners pull ahead!
          let targetX: number;
          if (progress < 0.75) {
            const wave = Math.sin(elapsedRef.current * 2.6 + r.number * 1.7) * 95;
            const wave2 = Math.cos(elapsedRef.current * 1.4 + r.number * 0.9) * 65;
            targetX = r.baseStartX + progress * 460 + wave + wave2;
          } else {
            const endT = (progress - 0.75) / 0.25;
            const winBoost = r.isWinner ? 310 - (r.winnerRank - 1) * 24 : 70 + (r.number % 7) * 20;
            targetX = r.baseStartX + 350 + endT * winBoost;
          }
          r.x += (targetX - r.x) * Math.min(1, dt * 4.2);
          r.x = Math.max(95, Math.min(CANVAS_W - 115, r.x));
        }

        if (elapsedRef.current >= durationRef.current) {
          phaseRef.current = 'FINISHED';
          setPhase('FINISHED');
          setClockText('00:00:00');
          const wonRacers = racersRef.current
            .filter((r) => r.isWinner)
            .sort((a, b) => a.winnerRank - b.winnerRank);
          winnersRef.current = wonRacers;
          const pickedStudents = wonRacers.map((w) => w.student);
          setWinners(pickedStudents);
          sleighXRef.current = 180;
          if (!muted) playWinnerFanfare();
          // Let the Reindeer Sleigh celebration play unobstructed for 2.6s before opening Winner Modal
          if (revealTimerRef.current !== null) window.clearTimeout(revealTimerRef.current);
          revealTimerRef.current = window.setTimeout(() => {
            revealTimerRef.current = null;
            if (phaseRef.current !== 'FINISHED') return;
            if (pickedStudents.length > 1 && onPickStudents) {
              onPickStudents(pickedStudents);
            } else if (pickedStudents[0]) {
              onPickStudent(pickedStudents[0]);
            }
          }, 2600);
        }
      }

      // 4. Start Line (slides off left when racing starts) & Finish Line (slides in at end)
      if (phaseRef.current === 'IDLE' || scrollXRef.current < 420) {
        const off = scrollXRef.current;
        drawCheckeredLine(345 - off, 255 - off, 210, 668);
      }
      if (isRacing) {
        const progress = elapsedRef.current / Math.max(1, durationRef.current);
        if (progress > 0.8) {
          const finT = (progress - 0.8) / 0.2;
          const fx = CANVAS_W + 80 - finT * 260;
          drawCheckeredLine(fx, fx - 90, 210, 668);
        }
      }

      // 5. Render Scene based on phase
      if (phaseRef.current === 'FINISHED') {
        // Iconic Winner Sleigh Celebration Scene (just like the video!)
        drawCheckeredLine(130, 50, 210, 668);

        sleighXRef.current += (CANVAS_W * 0.52 - sleighXRef.current) * Math.min(1, dt * 3.5);
        const sleighImg = imagesRef.current.sleigh;
        const winList = winnersRef.current;

        if (winList.length <= 1) {
          const w = winList[0];
          const cy = 445 + Math.sin(now * 0.005) * 8;
          if (sleighImg) {
            const sW = 520;
            const sH = (sleighImg.height / Math.max(1, sleighImg.width)) * sW;
            ctx.save();
            ctx.shadowColor = 'rgba(251, 191, 36, 0.55)';
            ctx.shadowBlur = 24;
            ctx.drawImage(sleighImg, sleighXRef.current - sW / 2, cy - sH / 2, sW, sH);
            ctx.restore();
          }
          if (w) {
            // Big winner speech bubble above Santa!
            ctx.save();
            const label = `${w.student.name} (#${w.number})`;
            ctx.font = '900 24px system-ui, -apple-system, sans-serif';
            const tw = ctx.measureText(label).width;
            const pw = tw + 36;
            const ph = 48;
            const bx = sleighXRef.current - 45 - pw / 2;
            const by = cy - 135;
            ctx.fillStyle = '#ffffff';
            ctx.strokeStyle = '#dc2626';
            ctx.lineWidth = 4;
            ctx.beginPath();
            ctx.roundRect(bx, by, pw, ph, 16);
            ctx.fill();
            ctx.stroke();
            ctx.fillStyle = '#991b1b';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillText(label, bx + pw / 2, by + ph / 2 + 1);
            ctx.restore();
          }
        } else {
          // Multi-winner sleigh parade!
          const showCount = Math.min(winList.length, 4);
          for (let i = 0; i < showCount; i++) {
            const w = winList[i];
            const col = i % 2;
            const row = Math.floor(i / 2);
            const sx = (showCount === 2 ? 390 + col * 500 : 390 + col * 490);
            const sy = (showCount <= 2 ? 440 : 345 + row * 215) + Math.sin(now * 0.005 + i) * 6;
            if (sleighImg) {
              const sW = showCount <= 2 ? 340 : 285;
              const sH = (sleighImg.height / Math.max(1, sleighImg.width)) * sW;
              ctx.drawImage(sleighImg, sx - sW / 2, sy - sH / 2, sW, sH);
            }
            drawSpeechName(`#${w.winnerRank} ${w.student.name}`, sx + 45, sy - 86, true);
          }
        }
      } else {
        // Draw all running Santas sorted by laneY (back to front)
        const runnerImg = imagesRef.current.runner;
        const racers = racersRef.current;
        // Identify Top 5 leaders to highlight clearly
        const leaderIds = new Set(
          [...racers]
            .sort((a, b) => b.x - a.x)
            .slice(0, 5)
            .map((r) => r.student.id),
        );

        const rSize = racers.length > 26 ? 68 : racers.length > 14 ? 82 : 96;

        for (const r of racers) {
          const bounceY = isRacing ? Math.abs(Math.sin(r.bobPhase)) * -10 : 0;
          const tilt = isRacing ? Math.sin(r.bobPhase) * 0.09 : 0;
          const isLeader = isRacing && leaderIds.has(r.student.id);

          ctx.save();
          ctx.translate(r.x, r.laneY + bounceY);
          ctx.rotate(tilt);
          if (runnerImg) {
            ctx.drawImage(runnerImg, -rSize / 2, -rSize / 2, rSize, rSize);
          } else {
            ctx.fillStyle = '#dc2626';
            ctx.beginPath();
            ctx.arc(0, 0, rSize * 0.35, 0, Math.PI * 2);
            ctx.fill();
          }
          // Number badge on sack
          ctx.fillStyle = '#fef3c7';
          ctx.strokeStyle = '#78350f';
          ctx.lineWidth = 1.5;
          ctx.beginPath();
          ctx.arc(-rSize * 0.24, rSize * 0.08, 11, 0, Math.PI * 2);
          ctx.fill();
          ctx.stroke();
          ctx.fillStyle = '#78350f';
          ctx.font = '900 10px system-ui, sans-serif';
          ctx.textAlign = 'center';
          ctx.textBaseline = 'middle';
          ctx.fillText(String(r.number), -rSize * 0.24, rSize * 0.08 + 0.5);
          ctx.restore();

          // Non-leader name bubbles first
          if (!isLeader) {
            drawSpeechName(shortRaceName(r.student.name), r.x - rSize * 0.44, r.laneY - rSize * 0.14, false);
          }
        }

        // Draw Top 5 leader name bubbles on top so they're NEVER obscured!
        if (isRacing) {
          for (const r of racers) {
            if (!leaderIds.has(r.student.id)) continue;
            drawSpeechName(shortRaceName(r.student.name), r.x - rSize * 0.46, r.laneY - rSize * 0.22, true);
          }
        }
      }

      // 6. Snowfall
      for (const f of snowRef.current) {
        f.y += f.vy * dt;
        f.x += (f.vx - (isRacing ? 90 : 0)) * dt;
        if (f.y > CANVAS_H + 8) {
          f.y = -8;
          f.x = Math.random() * CANVAS_W;
        }
        if (f.x < -8) f.x = CANVAS_W + 8;
        ctx.fillStyle = 'rgba(255,255,255,0.85)';
        ctx.beginPath();
        ctx.arc(f.x, f.y, f.r, 0, Math.PI * 2);
        ctx.fill();
      }

      rafId = requestAnimationFrame(render);
    };

    rafId = requestAnimationFrame(render);
    return () => cancelAnimationFrame(rafId);
  }, [muted, onPickStudent, onPickStudents]);

  return (
    <div className="flex-1 flex flex-col items-center justify-center gap-3 p-3 sm:p-4 max-w-6xl w-full mx-auto">
      {/* Main 16:9 Santa Snow Race Stage */}
      <div className="relative w-full aspect-[16/9] rounded-3xl overflow-hidden border-2 border-sky-200/60 shadow-[0_24px_65px_rgba(0,0,0,0.5)] bg-sky-100">
        <canvas
          ref={canvasRef}
          width={CANVAS_W}
          height={CANVAS_H}
          className="w-full h-full block"
        />

        {/* Top-center Giant Countdown Clock (signature look from reference video!) */}
        <div className="absolute top-3 left-1/2 -translate-x-1/2 z-20 px-6 py-1.5 rounded-2xl bg-white/85 backdrop-blur-md border-2 border-slate-300 shadow-lg flex items-center gap-3">
          <span className="font-mono font-black text-3xl sm:text-5xl tracking-wider text-slate-900 tabular-nums">
            {clockText}
          </span>
        </div>

        {/* Top-left Quick Music & Pause pill */}
        <div className="absolute top-3 left-3 z-20 flex items-center gap-2">
          <button
            type="button"
            onClick={() => setMusicEnabled((v) => !v)}
            className="px-3 py-1.5 rounded-xl bg-slate-900/75 hover:bg-slate-900 text-white text-xs font-extrabold flex items-center gap-1.5 shadow"
            title={tx({
              vi: 'Bật / Tắt nhạc Giáng Sinh',
              en: 'Toggle Christmas Music',
              zh: '开启 / 关闭圣诞音乐',
            })}
          >
            {musicEnabled && !muted ? (
              <Volume2 className="w-4 h-4 text-emerald-400" />
            ) : (
              <VolumeX className="w-4 h-4 text-rose-400" />
            )}
            <Music className="w-3.5 h-3.5" />
          </button>
          {(phase === 'RACING' || phase === 'PAUSED') && (
            <button
              type="button"
              onClick={handleTogglePause}
              className="px-3 py-1.5 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-950 text-xs font-black flex items-center gap-1 shadow"
            >
              {phase === 'PAUSED' ? <Play className="w-3.5 h-3.5" /> : <Pause className="w-3.5 h-3.5" />}
              {phase === 'PAUSED'
                ? tx({ vi: 'Tiếp tục', en: 'Resume', zh: '继续' })
                : tx({ vi: 'Tạm dừng', en: 'Pause', zh: '暂停' })}
            </button>
          )}
        </div>

        {/* Top-right Race Duration Selector (5s / 10s / 15s / 20s) */}
        <div className="absolute top-3 right-3 z-20 bg-slate-900/75 backdrop-blur-md rounded-xl p-1 flex items-center gap-1 text-[11px] font-black text-white shadow">
          {[5, 10, 15, 20].map((sec) => (
            <button
              key={sec}
              type="button"
              disabled={phase === 'RACING'}
              onClick={() => {
                setDurationSec(sec);
                if (phase === 'IDLE') setClockText(formatClock(sec));
              }}
              className={`px-2 py-1 rounded-lg transition ${
                durationSec === sec ? 'bg-rose-500 text-white' : 'text-white/75 hover:text-white'
              }`}
            >
              {sec}s
            </button>
          ))}
        </div>
      </div>

      {/* Bottom Controls Bar */}
      <div className="w-full flex flex-wrap items-center justify-between gap-3 bg-white/10 backdrop-blur-md border border-white/15 rounded-2xl px-4 py-3">
        <div className="text-xs sm:text-sm font-bold text-white/90 flex items-center gap-2 flex-wrap">
          <Trophy className="w-4 h-4 text-amber-400 shrink-0" />
          {winners.length > 0 ? (
            <span>
              {tx({
                vi: 'Về đích trên Xe Tuần Lộc:',
                en: 'Finished on the Reindeer Sleigh:',
                zh: '乘驯鹿雪橇冲过终点：',
              })}{' '}
              <strong className="text-amber-300">
                {winners.map((w) => w.name).join(' • ')}
              </strong>
            </span>
          ) : (
            <span>
              <strong>{activeStudents.length}</strong>{' '}
              {tx({
                vi: 'Ông già Noel sẵn sàng tại vạch xuất phát (chọn Top',
                en: 'Santas lined up at the starting line (picking Top',
                zh: '位圣诞老人已在起跑线就绪（选取前',
              })}{' '}
              <strong className="text-amber-300">{pickCount}</strong>{' '}
              {tx({ vi: 'lên bảng)', en: 'to step up)', zh: '名上台）' })}
            </span>
          )}
        </div>

        <div className="flex items-center gap-2">
          <input
            type="range"
            min={0}
            max={1}
            step={0.05}
            value={musicVol}
            onChange={(e) => setMusicVol(Number(e.target.value))}
            aria-label={tx({ vi: 'Âm lượng nhạc', en: 'Music volume', zh: '音乐音量' })}
            className="w-20 accent-emerald-400 hidden sm:block"
          />
          {phase !== 'IDLE' && (
            <button
              type="button"
              onClick={handleReset}
              className="px-3.5 py-2.5 rounded-xl bg-white/15 hover:bg-white/25 text-white font-bold text-xs flex items-center gap-1.5"
            >
              <RotateCcw className="w-3.5 h-3.5" />{' '}
              {tx({ vi: 'Xếp lại vạch', en: 'Line Up Again', zh: '重新排队' })}
            </button>
          )}
          <button
            type="button"
            disabled={phase === 'RACING' || activeStudents.length === 0}
            onClick={handleStartRace}
            className="px-7 py-2.5 rounded-xl bg-gradient-to-r from-red-500 via-rose-500 to-amber-500 hover:from-red-400 hover:to-amber-400 text-white font-black text-sm sm:text-base shadow-xl shadow-rose-500/30 flex items-center gap-2 transition active:scale-95 disabled:opacity-45"
          >
            <Flag className="w-4 h-4" />
            {phase === 'RACING'
              ? tx({ vi: 'Đang đua trên tuyết...', en: 'Racing in the snow...', zh: '雪地冲刺中...' })
              : phase === 'FINISHED'
                ? tx({ vi: 'ĐUA LẠI (RACE AGAIN)!', en: 'RACE AGAIN!', zh: '再来一局！' })
                : tx({ vi: 'XUẤT PHÁT (START)!', en: 'START RACE!', zh: '立即开跑！' })}
          </button>
        </div>
      </div>
    </div>
  );
};

export default SantaSnowRaceGame;
