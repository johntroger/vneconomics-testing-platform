import React, { useCallback, useEffect, useMemo, useRef, useState } from 'react';
import * as THREE from 'three';
import { disposeThreeScene } from '../utils/disposeThreeScene';
import { Play, RotateCcw, Sparkles } from 'lucide-react';
import { ConfettiBurst } from '../../components/game/ConfettiBurst';
import {
  playBalloonPop,
  playWheelTick,
  playWinnerFanfare,
  unlockGameAudio,
} from '../../utils/gameAudio';
import { cryptoRandomInt, cryptoShuffle } from '../rosterStorage';
import { useMinigameStageSettings } from '../stageContext';
import type { MinigameProps, RosterStudent } from '../types';
import { useTranslation } from '../../i18n';

type SquidPhase = 'IDLE' | 'GREEN' | 'RED_SCAN' | 'FINISHED';
type PlayerState = 'RUNNING' | 'TWITCHING' | 'SAFE' | 'ELIMINATED';

interface RunnerEntity {
  student: RosterStudent;
  numberLabel: string;
  mesh: THREE.Group;
  leftLeg: THREE.Mesh;
  rightLeg: THREE.Mesh;
  leftArm: THREE.Mesh;
  rightArm: THREE.Mesh;
  x: number;
  z: number;
  baseSpeed: number;
  stridePhase: number;
  state: PlayerState;
  fallProgress: number;
  isPreSelectedLoser: boolean;
  eliminatedOrder: number;
}

interface ProjectedTag {
  id: string;
  name: string;
  x: number;
  y: number;
  visible: boolean;
  state: PlayerState;
  scale: number;
}

const START_Z = 9.5;
const FINISH_Z = -4.2;

// Synthesize the iconic playful Korean "Mugunghwa Kkoci Pieot Seumnida" rhythm
function playDollChant(durationSec: number): void {
  try {
    const AudioCtx =
      window.AudioContext ||
      (window as unknown as { webkitAudioContext: typeof AudioContext }).webkitAudioContext;
    if (!AudioCtx) return;
    const ctx = new AudioCtx();
    // 10 syllables: Mu-gung-hwa kko-ci pi-eot seum-ni-da
    const notes = [440, 587.33, 587.33, 587.33, 523.25, 587.33, 587.33, 523.25, 440, 440];
    const step = Math.max(0.14, (durationSec * 0.88) / notes.length);
    notes.forEach((freq, i) => {
      const t0 = ctx.currentTime + i * step;
      const osc = ctx.createOscillator();
      const gain = ctx.createGain();
      osc.type = 'triangle';
      osc.frequency.setValueAtTime(freq, t0);
      gain.gain.setValueAtTime(0.08, t0);
      gain.gain.exponentialRampToValueAtTime(0.001, t0 + step * 0.85);
      osc.connect(gain);
      gain.connect(ctx.destination);
      osc.start(t0);
      osc.stop(t0 + step * 0.9);
    });
    window.setTimeout(() => void ctx.close().catch(() => {}), (durationSec + 0.5) * 1000);
  } catch {
    // Ignore audio errors
  }
}

function playLaserZap(): void {
  try {
    const AudioCtx =
      window.AudioContext ||
      (window as unknown as { webkitAudioContext: typeof AudioContext }).webkitAudioContext;
    if (!AudioCtx) return;
    const ctx = new AudioCtx();
    const osc = ctx.createOscillator();
    const gain = ctx.createGain();
    osc.type = 'sawtooth';
    osc.frequency.setValueAtTime(980, ctx.currentTime);
    osc.frequency.exponentialRampToValueAtTime(190, ctx.currentTime + 0.22);
    gain.gain.setValueAtTime(0.09, ctx.currentTime);
    gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.24);
    osc.connect(gain);
    gain.connect(ctx.destination);
    osc.start();
    osc.stop(ctx.currentTime + 0.25);
    window.setTimeout(() => void ctx.close().catch(() => {}), 350);
  } catch {
    // Ignore audio errors
  }
}

function createBackNumberTexture(numStr: string): THREE.CanvasTexture {
  const c = document.createElement('canvas');
  c.width = 128;
  c.height = 128;
  const ctx = c.getContext('2d');
  if (ctx) {
    ctx.fillStyle = '#0891b2';
    ctx.fillRect(0, 0, 128, 128);
    // White tracksuit side stripes
    ctx.fillStyle = '#e0f2fe';
    ctx.fillRect(0, 0, 12, 128);
    ctx.fillRect(116, 0, 12, 128);
    // White number patch
    ctx.fillStyle = '#ffffff';
    ctx.fillRect(22, 34, 84, 54);
    ctx.fillStyle = '#0f172a';
    ctx.font = '900 34px system-ui, sans-serif';
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';
    ctx.fillText(numStr, 64, 62);
  }
  const tex = new THREE.CanvasTexture(c);
  tex.needsUpdate = true;
  return tex;
}

export const SquidGame3D: React.FC<MinigameProps> = ({
  students,
  muted,
  onPickStudent,
  onPickStudents,
}) => {
  const { tx } = useTranslation();
  const { paceMode, pickCount, secretTargetEnabled, secretTargetIds } = useMinigameStageSettings();
  const mountRef = useRef<HTMLDivElement | null>(null);

  const [phase, setPhase] = useState<SquidPhase>('IDLE');
  const [timeLeftSec, setTimeLeftSec] = useState<number>(18);
  const [aliveCount, setAliveCount] = useState<number>(students.length);
  const [safeCount, setSafeCount] = useState<number>(0);
  const [statusMsg, setStatusMsg] = useState<{ vi: string; en: string; zh: string }>({
    vi: '🟢 Sẵn sàng! Bấm Bắt đầu để chạy Đèn Đỏ Đèn Xanh',
    en: '🟢 Ready! Press Start to play Red Light, Green Light',
    zh: '🟢 准备就绪！点击开始进行“一二三木头人”挑战',
  });
  const [elimFeed, setElimFeed] = useState<Array<{ kind: 'TWITCH' | 'LAST'; name: string }>>([]);
  const [tags, setTags] = useState<ProjectedTag[]>([]);
  const [confetti, setConfetti] = useState(false);

  const activeStudents = useMemo(() => students.slice(0, 40), [students]);

  const phaseRef = useRef<SquidPhase>('IDLE');
  const runnersRef = useRef<RunnerEntity[]>([]);
  const timersRef = useRef<number[]>([]);
  const mutedRef = useRef(muted);
  mutedRef.current = muted;

  const gameStateRef = useRef({
    dollTargetYaw: Math.PI, // Math.PI = facing tree (Green Light), 0 = facing players (Red Light)
    dollCurrentYaw: Math.PI,
    laserTargets: [] as THREE.Vector3[],
    laserActiveUntil: 0,
    endMs: 0,
    elimCounter: 0,
    plannedLoserIndices: [] as number[],
  });

  const clearTimers = useCallback(() => {
    timersRef.current.forEach((id) => window.clearTimeout(id));
    timersRef.current = [];
  }, []);

  useEffect(() => {
    setAliveCount(activeStudents.length);
    setSafeCount(0);
  }, [activeStudents.length]);

  useEffect(() => {
    return () => clearTimers();
  }, [clearTimers]);

  // Build 3D Squid Game Arena (Three.js 60fps)
  useEffect(() => {
    const container = mountRef.current;
    if (!container) return;

    const width = Math.max(320, container.clientWidth);
    const height = Math.max(200, container.clientHeight);

    const scene = new THREE.Scene();
    scene.background = new THREE.Color(0x60c5ff);
    scene.fog = new THREE.Fog(0x7dd3fc, 28, 65);

    const camera = new THREE.PerspectiveCamera(46, width / height, 0.1, 120);
    camera.position.set(0, 7.6, 15.8);
    camera.lookAt(0, 1.4, 0.5);

    const renderer = new THREE.WebGLRenderer({ antialias: true, powerPreference: 'high-performance' });
    renderer.setSize(width, height);
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
    renderer.shadowMap.enabled = true;
    renderer.shadowMap.type = THREE.PCFSoftShadowMap;
    container.replaceChildren(renderer.domElement);

    // Bright daylight lighting
    scene.add(new THREE.AmbientLight(0xffffff, 0.78));
    const sun = new THREE.DirectionalLight(0xfffbeb, 0.92);
    sun.position.set(12, 20, 12);
    sun.castShadow = true;
    sun.shadow.mapSize.set(1024, 1024);
    sun.shadow.camera.left = -18;
    sun.shadow.camera.right = 18;
    sun.shadow.camera.top = 18;
    sun.shadow.camera.bottom = -18;
    scene.add(sun);

    // Sandy Court Ground
    const sand = new THREE.Mesh(
      new THREE.PlaneGeometry(34, 28),
      new THREE.MeshStandardMaterial({ color: 0xf1ece1, roughness: 0.92 }),
    );
    sand.rotation.x = -Math.PI / 2;
    sand.receiveShadow = true;
    scene.add(sand);

    // Green Hills Backdrop
    const hillMat = new THREE.MeshStandardMaterial({ color: 0x22c55e, roughness: 0.9 });
    const hillPositions: Array<[number, number, number, number]> = [
      [-14, -1.8, -14, 9],
      [0, -2.5, -16, 11],
      [14, -1.8, -14, 9],
      [-20, -2.2, -4, 8],
      [20, -2.2, -4, 8],
    ];
    hillPositions.forEach(([hx, hy, hz, r]) => {
      const h = new THREE.Mesh(new THREE.SphereGeometry(r, 18, 12), hillMat);
      h.scale.set(1.5, 0.55, 1);
      h.position.set(hx, hy, hz);
      scene.add(h);
    });

    // Fluffy Clouds
    const cloudMat = new THREE.MeshStandardMaterial({ color: 0xffffff, roughness: 1 });
    const cloudPos: Array<[number, number, number]> = [
      [-10, 9.5, -14],
      [8, 10.5, -15],
      [0, 11.2, -18],
    ];
    cloudPos.forEach(([cx, cy, cz]) => {
      const cg = new THREE.Group();
      for (const ox of [-1.2, 0, 1.2]) {
        const puff = new THREE.Mesh(new THREE.SphereGeometry(1.15 - Math.abs(ox) * 0.25, 10, 10), cloudMat);
        puff.position.set(ox, ox === 0 ? 0.35 : 0, 0);
        cg.add(puff);
      }
      cg.position.set(cx, cy, cz);
      scene.add(cg);
    });

    // Red-Yellow Finish Line
    const finishLine = new THREE.Mesh(
      new THREE.BoxGeometry(24, 0.05, 0.36),
      new THREE.MeshStandardMaterial({ color: 0xef4444 }),
    );
    finishLine.position.set(0, 0.03, FINISH_Z);
    scene.add(finishLine);

    const yellowStripe = new THREE.Mesh(
      new THREE.BoxGeometry(24, 0.06, 0.14),
      new THREE.MeshStandardMaterial({ color: 0xfacc15 }),
    );
    yellowStripe.position.set(0, 0.035, FINISH_Z + 0.16);
    scene.add(yellowStripe);

    // Side Boundary Posts (Yellow-Red pillars like video)
    for (const px of [-10.8, 10.8]) {
      const post = new THREE.Mesh(
        new THREE.CylinderGeometry(0.24, 0.28, 2.2, 12),
        new THREE.MeshStandardMaterial({ color: 0xfacc15 }),
      );
      post.position.set(px, 1.1, FINISH_Z);
      post.castShadow = true;
      scene.add(post);

      const cap = new THREE.Mesh(
        new THREE.SphereGeometry(0.32, 12, 12),
        new THREE.MeshStandardMaterial({ color: 0xef4444 }),
      );
      cap.position.set(px, 2.35, FINISH_Z);
      scene.add(cap);
    }

    // Giant Stylized Green Tree behind Doll
    const treeGroup = new THREE.Group();
    const trunk = new THREE.Mesh(
      new THREE.CylinderGeometry(0.75, 1.0, 5.2, 10),
      new THREE.MeshStandardMaterial({ color: 0x78350f, roughness: 0.9 }),
    );
    trunk.position.y = 2.6;
    trunk.castShadow = true;
    treeGroup.add(trunk);

    const foliageMat = new THREE.MeshStandardMaterial({ color: 0x15803d, roughness: 0.85 });
    const canopyMain = new THREE.Mesh(new THREE.BoxGeometry(5.6, 3.2, 3.2), foliageMat);
    canopyMain.position.y = 6.2;
    canopyMain.castShadow = true;
    treeGroup.add(canopyMain);

    const canopyTop = new THREE.Mesh(new THREE.BoxGeometry(3.8, 1.8, 2.6), foliageMat);
    canopyTop.position.y = 8.1;
    treeGroup.add(canopyTop);
    treeGroup.position.set(0, 0, -9.8);
    scene.add(treeGroup);

    // Giant Young-hee Doll (with 180-degree rotating head & glowing eyes!)
    const dollGroup = new THREE.Group();
    dollGroup.position.set(0, 0, -6.5);

    // Pedestal
    const pedestal = new THREE.Mesh(
      new THREE.CylinderGeometry(1.5, 1.7, 0.35, 20),
      new THREE.MeshStandardMaterial({ color: 0x334155 }),
    );
    pedestal.position.y = 0.175;
    dollGroup.add(pedestal);

    // Legs & white socks
    const skinMat = new THREE.MeshStandardMaterial({ color: 0xfde6c4, roughness: 0.65 });
    const whiteMat = new THREE.MeshStandardMaterial({ color: 0xffffff });
    for (const lx of [-0.42, 0.42]) {
      const leg = new THREE.Mesh(new THREE.CylinderGeometry(0.24, 0.22, 1.4, 10), whiteMat);
      leg.position.set(lx, 1.0, 0);
      dollGroup.add(leg);
    }

    // Orange Dress (cone/trapezoid) + Yellow Shirt
    const dress = new THREE.Mesh(
      new THREE.CylinderGeometry(0.72, 1.32, 2.55, 16),
      new THREE.MeshStandardMaterial({ color: 0xf97316, roughness: 0.55 }),
    );
    dress.position.y = 2.65;
    dress.castShadow = true;
    dollGroup.add(dress);

    const collar = new THREE.Mesh(
      new THREE.CylinderGeometry(0.68, 0.78, 0.85, 16),
      new THREE.MeshStandardMaterial({ color: 0xfacc15, roughness: 0.55 }),
    );
    collar.position.y = 4.15;
    dollGroup.add(collar);

    // Doll Arms
    for (const ax of [-1.02, 1.02]) {
      const arm = new THREE.Mesh(new THREE.CylinderGeometry(0.2, 0.18, 1.75, 10), skinMat);
      arm.position.set(ax, 3.2, 0);
      arm.rotation.z = ax < 0 ? 0.12 : -0.12;
      dollGroup.add(arm);
    }

    // Rotating Doll Head Group
    const dollHeadGroup = new THREE.Group();
    dollHeadGroup.position.set(0, 5.25, 0);
    const headBox = new THREE.Mesh(new THREE.BoxGeometry(1.55, 1.5, 1.45), skinMat);
    headBox.castShadow = true;
    dollHeadGroup.add(headBox);

    // Bob Hair + Pigtails + Pink Clips
    const hairMat = new THREE.MeshStandardMaterial({ color: 0x0f172a, roughness: 0.8 });
    const hairTop = new THREE.Mesh(new THREE.BoxGeometry(1.66, 0.52, 1.56), hairMat);
    hairTop.position.y = 0.56;
    dollHeadGroup.add(hairTop);
    const hairBack = new THREE.Mesh(new THREE.BoxGeometry(1.66, 1.35, 0.55), hairMat);
    hairBack.position.set(0, 0.05, -0.58);
    dollHeadGroup.add(hairBack);
    for (const side of [-1, 1]) {
      const pigtail = new THREE.Mesh(new THREE.SphereGeometry(0.42, 10, 10), hairMat);
      pigtail.position.set(side * 0.98, 0.15, -0.15);
      dollHeadGroup.add(pigtail);
      const clip = new THREE.Mesh(
        new THREE.BoxGeometry(0.24, 0.12, 0.12),
        new THREE.MeshStandardMaterial({ color: 0xec4899 }),
      );
      clip.position.set(side * 0.52, 0.36, 0.74);
      dollHeadGroup.add(clip);
    }

    // Eyes (glow red during Red Light scan!)
    const eyeMat = new THREE.MeshStandardMaterial({
      color: 0x0f172a,
      emissive: 0x000000,
      emissiveIntensity: 0,
    });
    const leftEye = new THREE.Mesh(new THREE.BoxGeometry(0.26, 0.24, 0.08), eyeMat);
    leftEye.position.set(-0.34, 0.08, 0.73);
    dollHeadGroup.add(leftEye);
    const rightEye = new THREE.Mesh(new THREE.BoxGeometry(0.26, 0.24, 0.08), eyeMat);
    rightEye.position.set(0.34, 0.08, 0.73);
    dollHeadGroup.add(rightEye);

    // Cute rosy cheeks + mouth
    const cheekMat = new THREE.MeshStandardMaterial({ color: 0xfb7185 });
    for (const cx of [-0.48, 0.48]) {
      const cheek = new THREE.Mesh(new THREE.BoxGeometry(0.18, 0.1, 0.06), cheekMat);
      cheek.position.set(cx, -0.18, 0.73);
      dollHeadGroup.add(cheek);
    }
    const mouth = new THREE.Mesh(
      new THREE.BoxGeometry(0.26, 0.1, 0.06),
      new THREE.MeshStandardMaterial({ color: 0xe11d48 }),
    );
    mouth.position.set(0, -0.34, 0.73);
    dollHeadGroup.add(mouth);

    dollHeadGroup.rotation.y = Math.PI; // Initially facing tree
    dollGroup.add(dollHeadGroup);
    scene.add(dollGroup);

    // 2 Cute Pink Guards flanking the finish line
    const guardMat = new THREE.MeshStandardMaterial({ color: 0xf43f5e, roughness: 0.6 });
    const maskMat = new THREE.MeshStandardMaterial({ color: 0x0f172a, roughness: 0.4 });
    for (const gx of [-8.2, 8.2]) {
      const guard = new THREE.Group();
      const body = new THREE.Mesh(new THREE.BoxGeometry(0.95, 1.35, 0.6), guardMat);
      body.position.y = 1.05;
      body.castShadow = true;
      guard.add(body);
      const hood = new THREE.Mesh(new THREE.BoxGeometry(0.85, 0.85, 0.8), guardMat);
      hood.position.y = 2.05;
      guard.add(hood);
      const mask = new THREE.Mesh(new THREE.BoxGeometry(0.68, 0.68, 0.08), maskMat);
      mask.position.set(0, 2.05, 0.41);
      guard.add(mask);
      guard.position.set(gx, 0, -5.8);
      scene.add(guard);
    }

    // Dual Laser Beams from Doll's Eyes (dynamic meshes updated during RED_SCAN)
    const laserMat = new THREE.MeshBasicMaterial({
      color: 0xff3b3b,
      transparent: true,
      opacity: 0.78,
    });
    const laserCoreMat = new THREE.MeshBasicMaterial({
      color: 0xffffff,
      transparent: true,
      opacity: 0.88,
    });
    const laserPool: Array<{ outer: THREE.Mesh; inner: THREE.Mesh }> = [];
    for (let i = 0; i < 6; i++) {
      const outer = new THREE.Mesh(new THREE.CylinderGeometry(0.08, 0.45, 1, 8), laserMat);
      const inner = new THREE.Mesh(new THREE.CylinderGeometry(0.04, 0.16, 1, 8), laserCoreMat);
      outer.visible = false;
      inner.visible = false;
      scene.add(outer);
      scene.add(inner);
      laserPool.push({ outer, inner });
    }

    // Build 3D Blocky-Chibi Tracksuit Players
    const runners: RunnerEntity[] = [];
    const n = activeStudents.length;
    const cols = Math.min(10, Math.max(4, Math.ceil(Math.sqrt(n * 2))));
    const pantMat = new THREE.MeshStandardMaterial({ color: 0x0e7490, roughness: 0.7 });
    const hairColors = [0x0f172a, 0x3b2f2f, 0x451a03, 0x1e293b];

    activeStudents.forEach((student, idx) => {
      const r = Math.floor(idx / cols);
      const c = idx % cols;
      const rowSize = Math.min(cols, n - r * cols);
      const xSpread = Math.min(17.5, rowSize * 1.75);
      const x = rowSize === 1 ? 0 : (c / (rowSize - 1) - 0.5) * xSpread + (Math.random() - 0.5) * 0.35;
      const z = START_Z - r * 1.15 + (Math.random() - 0.5) * 0.25;
      const numStr = String(idx + 1).padStart(3, '0');

      const g = new THREE.Group();
      const torsoMat = new THREE.MeshStandardMaterial({
        map: createBackNumberTexture(numStr),
        roughness: 0.65,
      });
      const torso = new THREE.Mesh(new THREE.BoxGeometry(0.68, 0.74, 0.42), torsoMat);
      torso.position.y = 0.92;
      torso.castShadow = true;
      g.add(torso);

      const head = new THREE.Mesh(new THREE.BoxGeometry(0.56, 0.56, 0.56), skinMat);
      head.position.y = 1.62;
      head.castShadow = true;
      g.add(head);

      const hair = new THREE.Mesh(
        new THREE.BoxGeometry(0.6, 0.22, 0.6),
        new THREE.MeshStandardMaterial({ color: hairColors[idx % hairColors.length] }),
      );
      hair.position.y = 1.88;
      g.add(hair);

      const leftLeg = new THREE.Mesh(new THREE.BoxGeometry(0.24, 0.56, 0.26), pantMat);
      leftLeg.position.set(-0.18, 0.28, 0);
      g.add(leftLeg);

      const rightLeg = new THREE.Mesh(new THREE.BoxGeometry(0.24, 0.56, 0.26), pantMat);
      rightLeg.position.set(0.18, 0.28, 0);
      g.add(rightLeg);

      const leftArm = new THREE.Mesh(new THREE.BoxGeometry(0.18, 0.58, 0.22), pantMat);
      leftArm.position.set(-0.44, 0.92, 0);
      g.add(leftArm);

      const rightArm = new THREE.Mesh(new THREE.BoxGeometry(0.18, 0.58, 0.22), pantMat);
      rightArm.position.set(0.44, 0.92, 0);
      g.add(rightArm);

      g.position.set(x, 0, z);
      scene.add(g);

      runners.push({
        student,
        numberLabel: numStr,
        mesh: g,
        leftLeg,
        rightLeg,
        leftArm,
        rightArm,
        x,
        z,
        baseSpeed: 1.45 + Math.random() * 0.55,
        stridePhase: Math.random() * Math.PI * 2,
        state: 'RUNNING',
        fallProgress: 0,
        isPreSelectedLoser: false,
        eliminatedOrder: 0,
      });
    });

    runnersRef.current = runners;

    const positionLaser = (mesh: THREE.Mesh, from: THREE.Vector3, to: THREE.Vector3) => {
      const dir = new THREE.Vector3().subVectors(to, from);
      const len = dir.length();
      mesh.position.copy(from).addScaledVector(dir, 0.5);
      mesh.scale.set(1, len, 1);
      mesh.quaternion.setFromUnitVectors(new THREE.Vector3(0, 1, 0), dir.normalize());
      mesh.visible = true;
    };

    const tempVec = new THREE.Vector3();
    const leftEyeWorld = new THREE.Vector3(-0.34, 5.33, -5.75);
    const rightEyeWorld = new THREE.Vector3(0.34, 5.33, -5.75);

    let rafId = 0;
    let lastTs = performance.now();
    let lastTagSync = 0;

    const animate = (now: number) => {
      const dt = Math.min(0.05, (now - lastTs) / 1000);
      lastTs = now;

      const curPhase = phaseRef.current;
      const gs = gameStateRef.current;
      const rList = runnersRef.current;

      // Smoothly rotate Doll Head (180 deg snap!)
      gs.dollCurrentYaw += (gs.dollTargetYaw - gs.dollCurrentYaw) * Math.min(1, dt * 11);
      dollHeadGroup.rotation.y = gs.dollCurrentYaw;

      // Glowing red eyes on Red Light
      if (curPhase === 'RED_SCAN') {
        eyeMat.color.setHex(0xff1e1e);
        eyeMat.emissive.setHex(0xff0000);
        eyeMat.emissiveIntensity = 1.6;
      } else {
        eyeMat.color.setHex(0x0f172a);
        eyeMat.emissive.setHex(0x000000);
        eyeMat.emissiveIntensity = 0;
      }

      // Laser beams from doll's eyes to eliminated targets
      const showLasers = now < gs.laserActiveUntil && gs.laserTargets.length > 0;
      laserPool.forEach((lp, idx) => {
        if (!showLasers) {
          lp.outer.visible = false;
          lp.inner.visible = false;
          return;
        }
        const targetIdx = Math.floor(idx / 2);
        const targetPos = gs.laserTargets[targetIdx];
        if (!targetPos) {
          lp.outer.visible = false;
          lp.inner.visible = false;
          return;
        }
        const eyeOrigin = idx % 2 === 0 ? leftEyeWorld : rightEyeWorld;
        positionLaser(lp.outer, eyeOrigin, targetPos);
        positionLaser(lp.inner, eyeOrigin, targetPos);
      });

      // Update Runners
      let aliveNow = 0;
      let safeNow = 0;
      for (const r of rList) {
        if (r.state === 'RUNNING') {
          aliveNow += 1;
          if (curPhase === 'GREEN') {
            // Planned losers run slightly slower so they stay behind the finish line when time runs out
            const spd = r.isPreSelectedLoser ? r.baseSpeed * 0.56 : r.baseSpeed * 1.12;
            r.z -= spd * dt;
            r.stridePhase += dt * 13;
            const swing = Math.sin(r.stridePhase) * 0.65;
            r.leftLeg.rotation.x = swing;
            r.rightLeg.rotation.x = -swing;
            r.leftArm.rotation.x = -swing * 0.8;
            r.rightArm.rotation.x = swing * 0.8;
            r.mesh.position.set(r.x, Math.abs(Math.sin(r.stridePhase)) * 0.14, r.z);

            if (r.z <= FINISH_Z - 0.35 && !r.isPreSelectedLoser) {
              r.state = 'SAFE';
              r.z = FINISH_Z - 0.7 - Math.random() * 1.1;
              r.mesh.position.set(r.x, 0, r.z);
              r.leftLeg.rotation.x = 0;
              r.rightLeg.rotation.x = 0;
              r.leftArm.rotation.x = -2.4; // Raise arms celebrating!
              r.rightArm.rotation.x = -2.4;
            }
          } else {
            // Frozen stiffly during Red Light!
            r.mesh.position.y = 0;
          }
        } else if (r.state === 'TWITCHING') {
          // Visibly caught stumbling / moving during Red Light!
          aliveNow += 1;
          r.stridePhase += dt * 22;
          r.z -= 0.75 * dt;
          const wobble = Math.sin(r.stridePhase) * 0.85;
          r.leftLeg.rotation.x = wobble;
          r.rightLeg.rotation.x = -wobble;
          r.leftArm.rotation.x = -wobble;
          r.rightArm.rotation.x = wobble;
          r.mesh.rotation.z = Math.sin(r.stridePhase * 1.3) * 0.22;
          r.mesh.position.set(r.x, Math.abs(Math.sin(r.stridePhase)) * 0.2, r.z);
        } else if (r.state === 'SAFE') {
          safeNow += 1;
          aliveNow += 1;
          // Happy little hop past finish line
          r.mesh.position.y = Math.abs(Math.sin(now / 260 + r.stridePhase)) * 0.18;
        } else if (r.state === 'ELIMINATED') {
          // Comical cartoon topple flat onto sand
          r.fallProgress = Math.min(1, r.fallProgress + dt * 4.8);
          r.mesh.rotation.x = -r.fallProgress * (Math.PI / 2);
          r.mesh.position.y = 0.22 * r.fallProgress;
        }
      }

      // Update countdown clock during active play
      if (curPhase === 'GREEN' || curPhase === 'RED_SCAN') {
        const remSec = Math.max(0, Math.ceil((gs.endMs - now) / 1000));
        setTimeLeftSec(remSec);
        setAliveCount(aliveNow);
        setSafeCount(safeNow);
      }

      // Subtle dynamic camera sway
      const camX = Math.sin(now / 2800) * 0.65;
      camera.position.x += (camX - camera.position.x) * Math.min(1, dt * 2.5);
      camera.lookAt(0, 1.35, 0.2);

      renderer.render(scene, camera);

      // Project crisp 2D name tags (~20fps)
      if (now - lastTagSync > 48) {
        lastTagSync = now;
        const w = renderer.domElement.clientWidth;
        const h = renderer.domElement.clientHeight;
        const projected: ProjectedTag[] = rList.map((r) => {
          tempVec.set(r.x, r.state === 'ELIMINATED' ? 0.85 : 2.32, r.z);
          tempVec.project(camera);
          const visible = tempVec.z < 1 && tempVec.x > -1.06 && tempVec.x < 1.06 && tempVec.y > -1.06 && tempVec.y < 1.06;
          const dist = camera.position.distanceTo(new THREE.Vector3(r.x, 1.5, r.z));
          const scale = Math.max(0.68, Math.min(1.12, 13.5 / Math.max(6, dist)));
          return {
            id: r.student.id,
            name: r.student.name,
            x: (tempVec.x * 0.5 + 0.5) * w,
            y: (-tempVec.y * 0.5 + 0.5) * h,
            visible,
            state: r.state,
            scale,
          };
        });
        setTags(projected);
      }

      rafId = requestAnimationFrame(animate);
    };

    rafId = requestAnimationFrame(animate);

    const onResize = () => {
      if (!container) return;
      const nw = Math.max(320, container.clientWidth);
      const nh = Math.max(200, container.clientHeight);
      camera.aspect = nw / nh;
      camera.updateProjectionMatrix();
      renderer.setSize(nw, nh);
    };
    window.addEventListener('resize', onResize);

    return () => {
      cancelAnimationFrame(rafId);
      window.removeEventListener('resize', onResize);
      disposeThreeScene(scene, renderer);
    };
  }, [activeStudents]);

  const resetArena = useCallback(() => {
    clearTimers();
    const rList = runnersRef.current;
    const n = rList.length;
    const cols = Math.min(10, Math.max(4, Math.ceil(Math.sqrt(n * 2))));
    rList.forEach((r, idx) => {
      const row = Math.floor(idx / cols);
      const c = idx % cols;
      const rowSize = Math.min(cols, n - row * cols);
      const xSpread = Math.min(17.5, rowSize * 1.75);
      r.x = rowSize === 1 ? 0 : (c / (rowSize - 1) - 0.5) * xSpread + (Math.random() - 0.5) * 0.35;
      r.z = START_Z - row * 1.15;
      r.state = 'RUNNING';
      r.fallProgress = 0;
      r.isPreSelectedLoser = false;
      r.eliminatedOrder = 0;
      r.mesh.rotation.set(0, 0, 0);
      r.mesh.position.set(r.x, 0, r.z);
      r.leftLeg.rotation.x = 0;
      r.rightLeg.rotation.x = 0;
      r.leftArm.rotation.x = 0;
      r.rightArm.rotation.x = 0;
    });
    gameStateRef.current.dollTargetYaw = Math.PI;
    gameStateRef.current.laserTargets = [];
    gameStateRef.current.laserActiveUntil = 0;
    phaseRef.current = 'IDLE';
    setPhase('IDLE');
    setElimFeed([]);
    setAliveCount(rList.length);
    setSafeCount(0);
    setStatusMsg({
      vi: '🟢 Sẵn sàng! Bấm Bắt đầu để chạy Đèn Đỏ Đèn Xanh',
      en: '🟢 Ready! Press Start to play Red Light, Green Light',
      zh: '🟢 准备就绪！点击开始进行“一二三木头人”挑战',
    });
  }, [clearTimers]);

  const startRound = useCallback(() => {
    const rList = runnersRef.current;
    if (rList.length === 0 || phaseRef.current === 'GREEN' || phaseRef.current === 'RED_SCAN') {
      return;
    }

    resetArena();
    void unlockGameAudio();

    const k = Math.max(1, Math.min(pickCount, rList.length));
    const totalSec = paceMode === 'TURBO' ? 10 : paceMode === 'FAST' ? 14 : paceMode === 'EPIC' ? 24 : 18;
    const totalCycles = paceMode === 'TURBO' ? 2 : paceMode === 'FAST' ? 3 : 4;

    // Choose planned final losers (respecting Secret Pre-Selection from Hub!)
    const allIndices = cryptoShuffle(rList.map((_, i) => i));
    let loserIndices = allIndices.slice(0, k);
    if (secretTargetEnabled && secretTargetIds.length > 0) {
      const queuedIndices = secretTargetIds
        .map((id) => rList.findIndex((r) => r.student.id === id))
        .filter((idx) => idx >= 0);
      if (queuedIndices.length > 0) {
        const chosen = queuedIndices.slice(0, k);
        const chosenSet = new Set(chosen);
        const fill = allIndices.filter((idx) => !chosenSet.has(idx));
        loserIndices = [...chosen, ...fill].slice(0, k);
      }
    }
    const loserSet = new Set(loserIndices);
    rList.forEach((r, idx) => {
      r.isPreSelectedLoser = loserSet.has(idx);
    });

    gameStateRef.current.plannedLoserIndices = loserIndices;
    gameStateRef.current.elimCounter = 0;
    gameStateRef.current.endMs = performance.now() + totalSec * 1000;
    setTimeLeftSec(totalSec);

    const cycleMs = Math.floor((totalSec * 1000) / totalCycles);
    const greenMs = Math.floor(cycleMs * 0.56);

    // Authentic Squid Game variety:
    // 50% chance someone visibly twitches on a Red Light (ending as soon as k are caught),
    // 50% chance everyone freezes well until 0s -> last-place student(s) behind the finish line get called!
    const willCatchMover = cryptoRandomInt(2) === 0;
    const catchCycleIdx = willCatchMover
      ? Math.max(0, totalCycles - 1 - cryptoRandomInt(Math.min(2, totalCycles)))
      : -1;
    const caughtLosers: RosterStudent[] = [];

    const finishWithLosers = (
      chosenStudents: RosterStudent[],
      reasonLabel: { vi: string; en: string; zh: string },
    ) => {
      phaseRef.current = 'FINISHED';
      setPhase('FINISHED');
      setStatusMsg(reasonLabel);
      setConfetti(true);
      if (!mutedRef.current) playWinnerFanfare();

      const modalTid = window.setTimeout(() => {
        setConfetti(false);
        if (chosenStudents.length > 1 && onPickStudents) {
          onPickStudents(chosenStudents);
        } else if (chosenStudents[0]) {
          onPickStudent(chosenStudents[0]);
        }
      }, 1450);
      timersRef.current.push(modalTid);
    };

    const runCycle = (cycleIdx: number) => {
      // 1. GREEN LIGHT: Doll faces tree, players sprint!
      phaseRef.current = 'GREEN';
      setPhase('GREEN');
      gameStateRef.current.dollTargetYaw = Math.PI;
      gameStateRef.current.laserTargets = [];
      setStatusMsg({
        vi: '🟢 ĐÈN XANH — Mugunghwa Kkoci Pieot Seumnida… CHẠY!',
        en: '🟢 GREEN LIGHT — Mugunghwa Kkoci Pieot Seumnida… RUN!',
        zh: '🟢 绿灯通行 — 木头人转头中……快跑！',
      });
      if (!mutedRef.current) playDollChant(greenMs / 1000);

      // 2. RED LIGHT: Doll snaps 180° around & scans!
      const redTid = window.setTimeout(() => {
        phaseRef.current = 'RED_SCAN';
        setPhase('RED_SCAN');
        gameStateRef.current.dollTargetYaw = 0;
        setStatusMsg({
          vi: '🔴 ĐÈN ĐỎ — ĐỨNG IM!',
          en: '🔴 RED LIGHT — FREEZE!',
          zh: '🔴 红灯警告 — 别动！',
        });
        if (!mutedRef.current) playWheelTick();

        const isFinalCycle = cycleIdx === totalCycles - 1;
        const shouldTwitchThisTurn = willCatchMover && cycleIdx === catchCycleIdx;

        // If someone slips up this Red Light, make them VISIBLY TWITCH first so the class sees it!
        const twitchers: RunnerEntity[] = [];
        if (shouldTwitchThisTurn) {
          loserIndices.forEach((idx) => {
            const r = rList[idx];
            if (r && r.state === 'RUNNING') {
              r.state = 'TWITCHING';
              twitchers.push(r);
            }
          });
          if (twitchers.length > 0) {
            const twitchNames = twitchers.map((t) => t.student.name).join(', ');
            setStatusMsg({
              vi: `👀 PHÁT HIỆN CỬ ĐỘNG! (${twitchNames})`,
              en: `👀 MOVEMENT DETECTED! (${twitchNames})`,
              zh: `👀 检测到微动！(${twitchNames})`,
            });
          }
        }

        const scanTid = window.setTimeout(() => {
          // Case A: Someone visibly moved during Red Light -> Zap them & call them up!
          if (twitchers.length > 0) {
            gameStateRef.current.laserTargets = twitchers.map(
              (r) => new THREE.Vector3(r.x, 1.1, r.z),
            );
            gameStateRef.current.laserActiveUntil = performance.now() + 1000;
            if (!mutedRef.current) {
              playLaserZap();
              playBalloonPop();
            }
            twitchers.forEach((r) => {
              r.state = 'ELIMINATED';
              r.mesh.rotation.z = 0;
              gameStateRef.current.elimCounter += 1;
              r.eliminatedOrder = gameStateRef.current.elimCounter;
              caughtLosers.push(r.student);
            });
            setElimFeed((prev) =>
              [
                ...twitchers.map((r) => ({ kind: 'TWITCH' as const, name: r.student.name })),
                ...prev,
              ].slice(0, 6),
            );

            const endTid = window.setTimeout(() => {
              const names = caughtLosers.map((s) => s.name).join(', ');
              finishWithLosers(
                caughtLosers.slice(0, k),
                caughtLosers.length > 1
                  ? {
                      vi: `🎯 Phát hiện cử động! Mời ${caughtLosers.length} bạn lên bảng!`,
                      en: `🎯 Movement spotted! ${caughtLosers.length} students step up!`,
                      zh: `🎯 抓到动作！请 ${caughtLosers.length} 位同学上台！`,
                    }
                  : {
                      vi: `🎯 Phát hiện cử động! Mời bạn ${names} lên bảng!`,
                      en: `🎯 Movement spotted! Step up, ${names}!`,
                      zh: `🎯 抓到动作！请 ${names} 上台！`,
                    },
              );
            }, 1150);
            timersRef.current.push(endTid);
            return;
          }

          // Case B: Final turn & nobody got caught moving -> Time's up! Last-place student(s) behind line get called!
          if (isFinalCycle) {
            // Sort remaining un-crossed runners by furthest behind finish line (highest z), honoring pre-selected losers
            const stillRunning = rList.filter((r) => r.state === 'RUNNING');
            const finalTargets =
              stillRunning.length >= k
                ? [
                    ...stillRunning.filter((r) => r.isPreSelectedLoser),
                    ...stillRunning
                      .filter((r) => !r.isPreSelectedLoser)
                      .sort((a, b) => b.z - a.z),
                  ].slice(0, k)
                : loserIndices
                    .map((idx) => rList[idx])
                    .filter((r): r is RunnerEntity => Boolean(r))
                    .slice(0, k);

            gameStateRef.current.laserTargets = finalTargets.map(
              (r) => new THREE.Vector3(r.x, 1.1, r.z),
            );
            gameStateRef.current.laserActiveUntil = performance.now() + 1000;
            if (!mutedRef.current) {
              playLaserZap();
              playBalloonPop();
            }
            finalTargets.forEach((r) => {
              r.state = 'ELIMINATED';
              gameStateRef.current.elimCounter += 1;
              r.eliminatedOrder = gameStateRef.current.elimCounter;
            });
            setElimFeed((prev) =>
              [
                ...finalTargets.map((r) => ({ kind: 'LAST' as const, name: r.student.name })),
                ...prev,
              ].slice(0, 6),
            );

            const chosenStudents = finalTargets.map((r) => r.student);
            const endTid = window.setTimeout(() => {
              finishWithLosers(
                chosenStudents,
                chosenStudents.length > 1
                  ? {
                      vi: `⏱️ Hết giờ! ${chosenStudents.length} bạn về chót chưa qua đích lên bảng!`,
                      en: `⏱️ Time's up! ${chosenStudents.length} trailing students step up!`,
                      zh: `⏱️ 时间到！未冲线的最后 ${chosenStudents.length} 位同学上台！`,
                    }
                  : {
                      vi: `⏱️ Hết giờ! Về chót chưa qua đích — Mời ${chosenStudents[0]?.name ?? ''}!`,
                      en: `⏱️ Time's up! Trailing behind the line — Step up, ${chosenStudents[0]?.name ?? ''}!`,
                      zh: `⏱️ 时间到！未及时冲线 — 有请 ${chosenStudents[0]?.name ?? ''}！`,
                    },
              );
            }, 1150);
            timersRef.current.push(endTid);
            return;
          }

          // Case C: Nobody moved on this Red Light -> Everyone survives safely!
          setStatusMsg({
            vi: '😮‍💨 Không ai cử động! Cả lớp thoát nạn!',
            en: '😮‍💨 Nobody moved! Everyone stays safe!',
            zh: '😮‍💨 全员静止不动！安全过关！',
          });
          const nextTid = window.setTimeout(
            () => runCycle(cycleIdx + 1),
            Math.max(700, cycleMs - greenMs - 680),
          );
          timersRef.current.push(nextTid);
        }, 680);
        timersRef.current.push(scanTid);
      }, greenMs);
      timersRef.current.push(redTid);
    };

    runCycle(0);
  }, [
    mutedRef,
    onPickStudent,
    onPickStudents,
    paceMode,
    pickCount,
    resetArena,
    secretTargetEnabled,
    secretTargetIds,
  ]);

  return (
    <div className="flex-1 flex flex-col items-center justify-center p-2 sm:p-4 gap-3 max-w-6xl mx-auto w-full">
      <ConfettiBurst active={confetti} />

      <div className="relative w-full aspect-[16/9] rounded-3xl overflow-hidden shadow-2xl border-4 border-white/25 bg-sky-300 select-none">
        {/* Three.js 3D WebGL Arena */}
        <div ref={mountRef} className="w-full h-full" />

        {/* Projected 3D->2D Crisp Vietnamese Name Tags */}
        <div className="absolute inset-0 pointer-events-none overflow-hidden">
          {tags.map((t) =>
            t.visible ? (
              <div
                key={t.id}
                style={{
                  transform: `translate(-50%, -100%) translate(${t.x}px, ${t.y}px) scale(${t.scale})`,
                }}
                className={`absolute top-0 left-0 px-2 py-0.5 rounded-md text-[10px] font-black whitespace-nowrap shadow ${
                  t.state === 'ELIMINATED'
                    ? 'bg-rose-600/95 text-white line-through'
                    : t.state === 'TWITCHING'
                      ? 'bg-amber-400 text-slate-950 ring-2 ring-rose-500 animate-bounce'
                      : t.state === 'SAFE'
                        ? 'bg-emerald-600/95 text-white'
                        : 'bg-slate-900/85 text-white border border-white/25'
                }`}
              >
                {t.state === 'TWITCHING' ? `⚡ ${t.name}` : t.name}
              </div>
            ) : null,
          )}
        </div>

        {/* Top HUD Bar (matching reference video style!) */}
        <div className="absolute top-3 left-3 right-3 z-20 flex flex-wrap items-start justify-between gap-2 pointer-events-none">
          <div className="flex items-center gap-2">
            <div className="px-3 py-1.5 rounded-xl bg-slate-950/80 backdrop-blur-md border border-white/20 text-white text-center">
              <div className="text-[9px] font-bold uppercase text-sky-300">
                {tx({ vi: 'Sống sót', en: 'Alive', zh: '存活' })}
              </div>
              <div className="text-base font-black tabular-nums leading-tight">{aliveCount}</div>
            </div>
            <div className="px-3 py-1.5 rounded-xl bg-slate-950/80 backdrop-blur-md border border-white/20 text-white text-center">
              <div className="text-[9px] font-bold uppercase text-emerald-300">
                {tx({ vi: 'Qua đích', en: 'Safe', zh: '过线' })}
              </div>
              <div className="text-base font-black tabular-nums leading-tight">{safeCount}</div>
            </div>
            <div
              className={`px-3.5 py-1.5 rounded-xl backdrop-blur-md border text-center ${
                phase === 'RED_SCAN'
                  ? 'bg-rose-600/95 border-amber-300 text-white animate-pulse'
                  : 'bg-slate-950/80 border-white/20 text-white'
              }`}
            >
              <div className="text-[9px] font-bold uppercase text-amber-300">
                {tx({ vi: 'Thời gian', en: 'Time', zh: '倒计时' })}
              </div>
              <div className="text-base font-black tabular-nums leading-tight">{timeLeftSec}s</div>
            </div>
          </div>

          <div
            className={`px-4 py-2 rounded-2xl backdrop-blur-md border-2 text-xs sm:text-sm font-black shadow-lg ${
              phase === 'RED_SCAN'
                ? 'bg-rose-600/95 border-white text-white'
                : phase === 'GREEN'
                  ? 'bg-emerald-600/95 border-white/60 text-white'
                  : 'bg-slate-950/80 border-white/25 text-white'
            }`}
          >
            {tx(statusMsg)}
          </div>
        </div>

        {/* Right-side Elimination Feed (like video!) */}
        {elimFeed.length > 0 && (
          <div className="absolute top-20 right-3 z-20 flex flex-col gap-1.5 items-end pointer-events-none">
            {elimFeed.map((item, i) => (
              <div
                key={`${item.kind}_${item.name}_${i}`}
                className="px-3 py-1 rounded-xl bg-slate-950/85 border border-rose-400/70 text-rose-200 text-[11px] font-black shadow-lg"
              >
                {item.kind === 'TWITCH'
                  ? tx({
                      vi: `❌ Cử động: ${item.name}`,
                      en: `❌ Moved: ${item.name}`,
                      zh: `❌ 乱动淘汰：${item.name}`,
                    })
                  : tx({
                      vi: `⏱️ Về chót: ${item.name}`,
                      en: `⏱️ Last place: ${item.name}`,
                      zh: `⏱️ 未冲线：${item.name}`,
                    })}
              </div>
            ))}
          </div>
        )}

        {/* Start Button in IDLE */}
        {phase === 'IDLE' && (
          <div className="absolute bottom-5 left-1/2 -translate-x-1/2 z-20">
            <button
              type="button"
              disabled={activeStudents.length === 0}
              onClick={startRound}
              className="px-7 py-3 rounded-2xl bg-gradient-to-r from-rose-600 via-pink-600 to-fuchsia-600 hover:from-rose-500 hover:to-fuchsia-500 text-white font-black text-sm sm:text-base shadow-2xl border-2 border-white/60 flex items-center gap-2 transition active:scale-95 disabled:opacity-40"
            >
              <Play className="w-5 h-5 fill-current" />{' '}
              {tx({
                vi: 'Bắt đầu Đèn Đỏ Đèn Xanh!',
                en: 'Start Red Light, Green Light!',
                zh: '开始一二三木头人！',
              })}
            </button>
          </div>
        )}
      </div>

      {/* Bottom Action Bar */}
      <div className="w-full flex flex-wrap items-center justify-between gap-3 bg-white/10 backdrop-blur-md border border-white/15 rounded-2xl px-4 py-3">
        <div className="text-xs font-bold text-white/90 flex items-center gap-2">
          <Sparkles className="w-4 h-4 text-rose-400 shrink-0" />
          <span>
            {tx({
              vi: 'Sân chơi 3D có',
              en: '3D arena has',
              zh: '3D 赛场共',
            })}{' '}
            <strong>{activeStudents.length}</strong>{' '}
            {tx({
              vi: 'học sinh · Gọi',
              en: 'students · Picking',
              zh: '名学生 · 抽取',
            })}{' '}
            <strong>{pickCount}</strong>{' '}
            {tx({
              vi: 'bạn bị loại / về chót lên bảng',
              en: 'eliminated / trailing students',
              zh: '名淘汰 / 垫底学生上台',
            })}
          </span>
        </div>

        <div className="flex items-center gap-2">
          <button
            type="button"
            disabled={activeStudents.length === 0 || phase === 'GREEN' || phase === 'RED_SCAN'}
            onClick={startRound}
            className="px-5 py-2.5 rounded-xl bg-gradient-to-r from-rose-500 to-pink-600 hover:from-rose-400 hover:to-pink-500 text-white font-black text-xs sm:text-sm shadow flex items-center gap-1.5 disabled:opacity-40"
          >
            <Play className="w-4 h-4 fill-current" />
            {phase === 'FINISHED'
              ? tx({ vi: 'Chơi lượt mới', en: 'Play Next Round', zh: '再玩一局' })
              : tx({ vi: 'Bắt đầu ngay', en: 'Start Now', zh: '立即开始' })}
          </button>
          {phase !== 'IDLE' && (
            <button
              type="button"
              onClick={resetArena}
              className="px-3.5 py-2.5 rounded-xl bg-white/15 hover:bg-white/25 text-white text-xs font-bold flex items-center gap-1"
            >
              <RotateCcw className="w-3.5 h-3.5" />{' '}
              {tx({ vi: 'Đặt lại', en: 'Reset', zh: '重置' })}
            </button>
          )}
        </div>
      </div>
    </div>
  );
};

export default SquidGame3D;
