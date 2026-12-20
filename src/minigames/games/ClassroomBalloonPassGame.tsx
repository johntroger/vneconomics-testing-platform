import React, { useCallback, useEffect, useMemo, useRef, useState } from 'react';
import * as THREE from 'three';
import { disposeThreeScene } from '../utils/disposeThreeScene';
import {
  Eye,
  EyeOff,
  Play,
  RotateCcw,
  Search,
  Settings,
  Volume2,
  VolumeX,
  X,
} from 'lucide-react';
import { ConfettiBurst } from '../../components/game/ConfettiBurst';
import {
  playBalloonPop,
  playWheelTick,
  playWinnerFanfare,
  unlockGameAudio,
} from '../../utils/gameAudio';
import { cryptoRandomInt } from '../rosterStorage';
import { useMinigameStageSettings } from '../stageContext';
import type { MinigameProps, RosterStudent } from '../types';
import { useTranslation } from '../../i18n';

type BalloonPhase = 'IDLE' | 'PASSING' | 'POPPED';

interface SeatInfo {
  student: RosterStudent;
  worldX: number;
  worldY: number;
  worldZ: number;
  shortName: string;
}

interface ProjectedLabel {
  id: string;
  name: string;
  shortName: string;
  x: number;
  y: number;
  visible: boolean;
  isHolder: boolean;
  scale: number;
}

const DESK_NOTEBOOK_COLORS = [0x38bdf8, 0xf472b6, 0x4ade80, 0xfbbf24, 0xa78bfa, 0xfb7185];
const HAIR_COLORS = [0x1e293b, 0x3b2f2f, 0x111827, 0x451a03];
const SHIRT_ACCENTS = [0xef4444, 0x22c55e, 0x3b82f6, 0xf59e0b];

function getShortName(fullName: string): string {
  const parts = fullName.trim().split(/\s+/);
  if (parts.length <= 1) return fullName;
  return parts[parts.length - 1];
}

// Upbeat 8-bit chiptune step note for balloon passing
function playPassNote(step: number, urgent: boolean): void {
  try {
    const AudioCtx =
      window.AudioContext ||
      (window as unknown as { webkitAudioContext: typeof AudioContext }).webkitAudioContext;
    if (!AudioCtx) return;
    const ctx = new AudioCtx();
    const osc = ctx.createOscillator();
    const gain = ctx.createGain();
    const notes = urgent
      ? [523.25, 659.25, 783.99, 1046.5, 880, 987.77]
      : [392.0, 440.0, 523.25, 587.33, 659.25, 523.25];
    osc.type = urgent ? 'square' : 'triangle';
    const freq = notes[step % notes.length];
    osc.frequency.setValueAtTime(freq, ctx.currentTime);
    osc.frequency.exponentialRampToValueAtTime(freq * 1.12, ctx.currentTime + 0.08);
    gain.gain.setValueAtTime(urgent ? 0.06 : 0.075, ctx.currentTime);
    gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.14);
    osc.connect(gain);
    gain.connect(ctx.destination);
    osc.start();
    osc.stop(ctx.currentTime + 0.15);
    window.setTimeout(() => void ctx.close().catch(() => {}), 250);
  } catch {
    // Ignore audio errors
  }
}

export const ClassroomBalloonPassGame: React.FC<MinigameProps> = ({
  students,
  muted,
  onPickStudent,
}) => {
  const { secretTargetEnabled: hubSecretEnabled, secretTargetIds: hubSecretIds } =
    useMinigameStageSettings();
  const mountRef = useRef<HTMLDivElement | null>(null);
  const [phase, setPhase] = useState<BalloonPhase>('IDLE');
  const [durationSec, setDurationSec] = useState<number>(15);
  const [timeLeftMs, setTimeLeftMs] = useState<number>(15000);
  const [holderName, setHolderName] = useState<string>('');
  const [poppedStudent, setPoppedStudent] = useState<RosterStudent | null>(null);
  const [showBoom, setShowBoom] = useState(false);
  const [confetti, setConfetti] = useState(false);
  const [localBgmOn, setLocalBgmOn] = useState(true);
  const [labels, setLabels] = useState<ProjectedLabel[]>([]);

  // Secret Pre-Selection ("Chỉ định sẵn") — completely hidden from main stage!
  const [settingsOpen, setSettingsOpen] = useState(false);
  const [secretPanelExpanded, setSecretPanelExpanded] = useState(false);
  const [secretEnabled, setSecretEnabled] = useState(false);
  const [secretTargetIds, setSecretTargetIds] = useState<string[]>([]);
  const [secretSearch, setSecretSearch] = useState('');

  const activeStudents = useMemo(() => students.slice(0, 40), [students]);

  // Mutable refs for 60fps Three.js render loop
  const phaseRef = useRef<BalloonPhase>('IDLE');
  const seatsRef = useRef<SeatInfo[]>([]);
  const mutedRef = useRef(muted);
  mutedRef.current = muted;
  const localBgmRef = useRef(localBgmOn);
  localBgmRef.current = localBgmOn;

  const passStateRef = useRef({
    startMs: 0,
    durationMs: 15000,
    fromIdx: 0,
    toIdx: 0,
    hopStartMs: 0,
    hopDurationMs: 420,
    stepCount: 0,
    finalWinnerIdx: 0,
    poppedAtMs: 0,
  });

  // Compute seat layout (rows x deskColumns, 2 students per desk)
  const seats = useMemo<SeatInfo[]>(() => {
    const n = activeStudents.length;
    if (n === 0) return [];
    const deskCount = Math.ceil(n / 2);
    const deskCols = deskCount <= 6 ? 3 : deskCount <= 12 ? 4 : 5;
    const deskRows = Math.ceil(deskCount / deskCols);
    const colSpacing = 3.1;
    const rowSpacing = 2.45;
    const result: SeatInfo[] = [];

    for (let i = 0; i < n; i++) {
      const deskIdx = Math.floor(i / 2);
      const seatInDesk = i % 2; // 0 = left, 1 = right
      const r = Math.floor(deskIdx / deskCols);
      const c = deskIdx % deskCols;
      const deskX = (c - (deskCols - 1) / 2) * colSpacing;
      const deskZ = (r - (deskRows - 1) / 2) * rowSpacing + 0.6;
      const studentX = deskX + (seatInDesk === 0 ? -0.58 : 0.58);
      const studentZ = deskZ + 0.42;
      result.push({
        student: activeStudents[i],
        worldX: studentX,
        worldY: 1.55,
        worldZ: studentZ,
        shortName: getShortName(activeStudents[i].name),
      });
    }
    return result;
  }, [activeStudents]);

  seatsRef.current = seats;
  const { tx } = useTranslation();

  // Secret hotkey: Shift + P opens Settings with Secret Pre-Selection expanded
  useEffect(() => {
    const onKey = (e: KeyboardEvent) => {
      if (e.target instanceof HTMLInputElement || e.target instanceof HTMLTextAreaElement) return;
      if (e.shiftKey && (e.key === 'P' || e.key === 'p')) {
        e.preventDefault();
        setSettingsOpen(true);
        setSecretPanelExpanded(true);
      }
    };
    window.addEventListener('keydown', onKey);
    return () => window.removeEventListener('keydown', onKey);
  }, []);

  // Build & animate Three.js 3D Classroom
  useEffect(() => {
    const container = mountRef.current;
    if (!container) return;

    const width = Math.max(320, container.clientWidth);
    const height = Math.max(200, container.clientHeight);

    const scene = new THREE.Scene();
    scene.background = new THREE.Color(0xeef2f7);

    const camera = new THREE.PerspectiveCamera(44, width / height, 0.1, 100);
    const wideCamPos = new THREE.Vector3(0, 10.5, 13.8);
    const wideCamLook = new THREE.Vector3(0, 0.8, 0.2);
    camera.position.copy(wideCamPos);
    camera.lookAt(wideCamLook);
    const currentLook = wideCamLook.clone();

    const renderer = new THREE.WebGLRenderer({ antialias: true, powerPreference: 'high-performance' });
    renderer.setSize(width, height);
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
    renderer.shadowMap.enabled = true;
    renderer.shadowMap.type = THREE.PCFSoftShadowMap;
    container.replaceChildren(renderer.domElement);

    // Lighting
    const ambient = new THREE.AmbientLight(0xffffff, 0.78);
    scene.add(ambient);

    const sun = new THREE.DirectionalLight(0xfffbeb, 0.88);
    sun.position.set(10, 16, 8);
    sun.castShadow = true;
    sun.shadow.mapSize.set(1024, 1024);
    sun.shadow.camera.left = -14;
    sun.shadow.camera.right = 14;
    sun.shadow.camera.top = 14;
    sun.shadow.camera.bottom = -14;
    scene.add(sun);

    // Classroom Floor
    const floorMat = new THREE.MeshStandardMaterial({ color: 0xe2e8f0, roughness: 0.85 });
    const floor = new THREE.Mesh(new THREE.PlaneGeometry(26, 22), floorMat);
    floor.rotation.x = -Math.PI / 2;
    floor.receiveShadow = true;
    scene.add(floor);

    // Subtle tile grid lines on floor
    const grid = new THREE.GridHelper(26, 26, 0xcbd5e1, 0xdbe4ef);
    grid.position.y = 0.01;
    scene.add(grid);

    // Front Wall + Green Chalkboard
    const wallMat = new THREE.MeshStandardMaterial({ color: 0xf8fafc, roughness: 0.9 });
    const frontWall = new THREE.Mesh(new THREE.BoxGeometry(26, 7.5, 0.3), wallMat);
    frontWall.position.set(0, 3.75, -7.2);
    scene.add(frontWall);

    const boardFrame = new THREE.Mesh(
      new THREE.BoxGeometry(6.4, 2.2, 0.14),
      new THREE.MeshStandardMaterial({ color: 0x92400e, roughness: 0.7 }),
    );
    boardFrame.position.set(0, 3.1, -7.02);
    scene.add(boardFrame);

    const chalkboard = new THREE.Mesh(
      new THREE.BoxGeometry(6.0, 1.9, 0.16),
      new THREE.MeshStandardMaterial({ color: 0x166534, roughness: 0.85 }),
    );
    chalkboard.position.set(0, 3.1, -6.99);
    scene.add(chalkboard);

    // Right Wall with bright blue classroom windows
    const rightWall = new THREE.Mesh(new THREE.BoxGeometry(0.3, 7.5, 22), wallMat);
    rightWall.position.set(11.5, 3.75, 0);
    scene.add(rightWall);

    const winGlassMat = new THREE.MeshStandardMaterial({
      color: 0xbae6fd,
      emissive: 0x38bdf8,
      emissiveIntensity: 0.25,
    });
    const winFrameMat = new THREE.MeshStandardMaterial({ color: 0x475569 });
    for (let wz = -3.5; wz <= 3.5; wz += 3.5) {
      const wf = new THREE.Mesh(new THREE.BoxGeometry(0.18, 2.3, 2.2), winFrameMat);
      wf.position.set(11.32, 3.4, wz);
      scene.add(wf);
      const wg = new THREE.Mesh(new THREE.BoxGeometry(0.22, 2.0, 1.9), winGlassMat);
      wg.position.set(11.3, 3.4, wz);
      scene.add(wg);
    }

    // Build Desks + Cute 3D Chibi Students
    const deskTopMat = new THREE.MeshStandardMaterial({ color: 0xd99b52, roughness: 0.65 });
    const deskLegMat = new THREE.MeshStandardMaterial({ color: 0x64748b, roughness: 0.5 });
    const skinMat = new THREE.MeshStandardMaterial({ color: 0xfde6c4, roughness: 0.7 });
    const shirtMat = new THREE.MeshStandardMaterial({ color: 0xf8fafc, roughness: 0.75 });

    const studentHeadMeshes: THREE.Group[] = [];
    const currentSeats = seatsRef.current;
    const deskCount = Math.ceil(currentSeats.length / 2);
    const deskCols = deskCount <= 6 ? 3 : deskCount <= 12 ? 4 : 5;
    const deskRows = Math.ceil(deskCount / deskCols);

    for (let d = 0; d < deskCount; d++) {
      const r = Math.floor(d / deskCols);
      const c = d % deskCols;
      const dx = (c - (deskCols - 1) / 2) * 3.1;
      const dz = (r - (deskRows - 1) / 2) * 2.45 + 0.6;

      // Desk top
      const top = new THREE.Mesh(new THREE.BoxGeometry(2.35, 0.12, 0.95), deskTopMat);
      top.position.set(dx, 0.85, dz);
      top.castShadow = true;
      top.receiveShadow = true;
      scene.add(top);

      // Desk front panel
      const panel = new THREE.Mesh(new THREE.BoxGeometry(2.25, 0.55, 0.08), deskTopMat);
      panel.position.set(dx, 0.52, dz - 0.42);
      scene.add(panel);

      // 4 legs
      for (const lx of [-1.05, 1.05]) {
        for (const lz of [-0.38, 0.38]) {
          const leg = new THREE.Mesh(new THREE.BoxGeometry(0.08, 0.82, 0.08), deskLegMat);
          leg.position.set(dx + lx, 0.41, dz + lz);
          scene.add(leg);
        }
      }

      // Bench behind desk
      const bench = new THREE.Mesh(new THREE.BoxGeometry(2.2, 0.09, 0.42), deskTopMat);
      bench.position.set(dx, 0.48, dz + 0.52);
      bench.castShadow = true;
      scene.add(bench);
    }

    currentSeats.forEach((seat, idx) => {
      const g = new THREE.Group();
      g.position.set(seat.worldX, 0, seat.worldZ);

      // Torso (school shirt)
      const torso = new THREE.Mesh(new THREE.CylinderGeometry(0.24, 0.28, 0.55, 12), shirtMat);
      torso.position.y = 0.78;
      torso.castShadow = true;
      g.add(torso);

      // Colored collar / red scarf accent
      const scarf = new THREE.Mesh(
        new THREE.ConeGeometry(0.22, 0.22, 4),
        new THREE.MeshStandardMaterial({ color: SHIRT_ACCENTS[idx % SHIRT_ACCENTS.length] }),
      );
      scarf.rotation.x = Math.PI;
      scarf.position.set(0, 0.95, 0.14);
      g.add(scarf);

      // Head
      const head = new THREE.Mesh(new THREE.SphereGeometry(0.28, 16, 16), skinMat);
      head.position.y = 1.24;
      head.castShadow = true;
      g.add(head);

      // Hair cap
      const hair = new THREE.Mesh(
        new THREE.SphereGeometry(0.295, 16, 12, 0, Math.PI * 2, 0, Math.PI * 0.62),
        new THREE.MeshStandardMaterial({ color: HAIR_COLORS[idx % HAIR_COLORS.length], roughness: 0.8 }),
      );
      hair.position.y = 1.27;
      g.add(hair);

      // Notebook on desk in front of student
      const nb = new THREE.Mesh(
        new THREE.BoxGeometry(0.45, 0.04, 0.34),
        new THREE.MeshStandardMaterial({ color: DESK_NOTEBOOK_COLORS[idx % DESK_NOTEBOOK_COLORS.length] }),
      );
      nb.position.set(0, 0.93, -0.42);
      g.add(nb);

      scene.add(g);
      studentHeadMeshes.push(g);
    });

    // 3D Glossy Balloon Mesh + String
    const balloonGroup = new THREE.Group();
    const balloonMat = new THREE.MeshStandardMaterial({
      color: 0x22c55e,
      roughness: 0.2,
      metalness: 0.08,
      emissive: 0x16a34a,
      emissiveIntensity: 0.2,
    });
    const balloonSphere = new THREE.Mesh(new THREE.SphereGeometry(0.46, 24, 24), balloonMat);
    balloonSphere.scale.set(1, 1.16, 1);
    balloonSphere.castShadow = true;
    balloonGroup.add(balloonSphere);

    const balloonKnot = new THREE.Mesh(new THREE.ConeGeometry(0.08, 0.14, 8), balloonMat);
    balloonKnot.position.y = -0.56;
    balloonGroup.add(balloonKnot);

    balloonGroup.position.set(0, 2.3, 0);
    balloonGroup.visible = false;
    scene.add(balloonGroup);

    // 3D Confetti Shards for POP burst
    const shards: Array<{ mesh: THREE.Mesh; vel: THREE.Vector3 }> = [];
    const shardColors = [0xef4444, 0xfbbf24, 0x38bdf8, 0xec4899, 0x22c55e];
    for (let i = 0; i < 28; i++) {
      const m = new THREE.Mesh(
        new THREE.BoxGeometry(0.16, 0.16, 0.04),
        new THREE.MeshStandardMaterial({ color: shardColors[i % shardColors.length] }),
      );
      m.visible = false;
      scene.add(m);
      shards.push({ mesh: m, vel: new THREE.Vector3() });
    }

    const triggerShards = (origin: THREE.Vector3) => {
      shards.forEach((s) => {
        s.mesh.position.copy(origin);
        s.mesh.visible = true;
        const ang = Math.random() * Math.PI * 2;
        const spd = 2.5 + Math.random() * 4.5;
        s.vel.set(Math.cos(ang) * spd, 2.5 + Math.random() * 4, Math.sin(ang) * spd);
      });
    };

    const tempVec = new THREE.Vector3();
    const targetCamPos = new THREE.Vector3();
    const targetCamLook = new THREE.Vector3();
    let rafId = 0;
    let lastTs = performance.now();
    let lastLabelSync = 0;
    let shardsTriggeredForPop = false;

    const animate = (now: number) => {
      const dt = Math.min(0.05, (now - lastTs) / 1000);
      lastTs = now;

      const curPhase = phaseRef.current;
      const ps = passStateRef.current;
      const sList = seatsRef.current;

      // Gentle idle sway for students
      for (let i = 0; i < studentHeadMeshes.length; i++) {
        const m = studentHeadMeshes[i];
        m.position.y = Math.sin(now / 450 + i * 0.7) * 0.025;
      }

      if (curPhase === 'IDLE') {
        shardsTriggeredForPop = false;
        balloonGroup.visible = false;
        shards.forEach((s) => {
          s.mesh.visible = false;
        });
        // Subtle cinematic drift on wide overview
        targetCamPos.set(Math.sin(now / 3200) * 1.1, 10.4, 13.6);
        targetCamLook.set(0, 0.8, 0.3);
        camera.position.lerp(targetCamPos, Math.min(1, dt * 3.5));
        currentLook.lerp(targetCamLook, Math.min(1, dt * 3.5));
        camera.lookAt(currentLook);
      } else if (curPhase === 'PASSING' && sList.length > 0) {
        shardsTriggeredForPop = false;
        balloonGroup.visible = true;
        const elapsed = now - ps.startMs;
        const rem = Math.max(0, ps.durationMs - elapsed);
        const progress = Math.min(1, elapsed / Math.max(1, ps.durationMs));
        setTimeLeftMs(rem);

        // Advance hop when current hop finishes
        const hopElapsed = now - ps.hopStartMs;
        if (hopElapsed >= ps.hopDurationMs && rem > 0) {
          ps.fromIdx = ps.toIdx;
          ps.hopStartMs = now;
          ps.stepCount += 1;

          // Speed up hops as timer runs down
          const nextHopMs = Math.max(190, Math.round(440 - progress * 220));
          ps.hopDurationMs = nextHopMs;

          // If this is the final hop before 0:00, land EXACTLY on finalWinnerIdx!
          if (rem <= nextHopMs + 140) {
            ps.toIdx = ps.finalWinnerIdx;
          } else {
            let nextIdx = cryptoRandomInt(sList.length);
            if (sList.length > 1 && nextIdx === ps.fromIdx) {
              nextIdx = (nextIdx + 1) % sList.length;
            }
            // Avoid landing on final winner right before final hop if we have enough students
            if (sList.length > 2 && rem < 1200 && nextIdx === ps.finalWinnerIdx) {
              nextIdx = (nextIdx + 1) % sList.length;
            }
            ps.toIdx = nextIdx;
          }

          setHolderName(sList[ps.toIdx]?.student.name ?? '');
          if (!mutedRef.current && localBgmRef.current) {
            playPassNote(ps.stepCount, progress > 0.65);
          } else if (!mutedRef.current) {
            playWheelTick();
          }
        }

        // Interpolate parabolic arc from fromIdx -> toIdx
        const t = Math.min(1, (now - ps.hopStartMs) / Math.max(1, ps.hopDurationMs));
        const fromS = sList[ps.fromIdx] ?? sList[0];
        const toS = sList[ps.toIdx] ?? sList[0];
        const bx = fromS.worldX + (toS.worldX - fromS.worldX) * t;
        const bz = fromS.worldZ + (toS.worldZ - fromS.worldZ) * t;
        const arcH = Math.sin(t * Math.PI) * (1.75 - progress * 0.45);
        const by = 1.95 + arcH;

        // Swell balloon & shift color: Green -> Yellow/Orange -> Red
        let scale = 1.0 + progress * 0.72;
        if (progress < 0.45) {
          balloonMat.color.setHex(0x22c55e);
          balloonMat.emissive.setHex(0x16a34a);
        } else if (progress < 0.75) {
          balloonMat.color.setHex(0xf59e0b);
          balloonMat.emissive.setHex(0xd97706);
          scale += Math.sin(now / 70) * 0.06;
        } else {
          balloonMat.color.setHex(0xef4444);
          balloonMat.emissive.setHex(0xdc2626);
          scale += Math.sin(now / 35) * 0.12;
        }

        const jitter = progress > 0.72 ? (Math.random() - 0.5) * 0.14 : 0;
        balloonGroup.position.set(bx + jitter, by + jitter, bz);
        balloonGroup.scale.setScalar(scale);

        // Dynamic cinematic camera: starts wide, zooms closer to track balloon after 30% progress!
        if (progress < 0.28) {
          targetCamPos.set(0, 10.2, 13.5);
          targetCamLook.set(bx * 0.3, 1.2, bz * 0.3);
        } else {
          const zoomBlend = Math.min(1, (progress - 0.28) / 0.35);
          const closeX = bx * 0.75;
          const closeY = 4.2 + (1 - zoomBlend) * 5.8;
          const closeZ = bz + 5.2 + (1 - zoomBlend) * 7.8;
          targetCamPos.set(closeX, closeY, closeZ);
          targetCamLook.set(bx, 1.55, bz);
        }
        camera.position.lerp(targetCamPos, Math.min(1, dt * 4.2));
        currentLook.lerp(targetCamLook, Math.min(1, dt * 5.2));
        camera.lookAt(currentLook);

        // Check timer end -> POP!
        if (rem <= 0) {
          const winSeat = sList[ps.finalWinnerIdx] ?? sList[0];
          balloonGroup.position.set(winSeat.worldX, 2.1, winSeat.worldZ);
          balloonGroup.visible = false;
          phaseRef.current = 'POPPED';
          ps.poppedAtMs = now;
          setPhase('POPPED');
          setTimeLeftMs(0);
          setHolderName(winSeat.student.name);
          setPoppedStudent(winSeat.student);
          setShowBoom(true);
          setConfetti(true);
          if (!mutedRef.current) {
            playBalloonPop();
            window.setTimeout(() => playWinnerFanfare(), 320);
          }

          // Pop consumed secret target if applicable
          setSecretTargetIds((prev) => prev.filter((id) => id !== winSeat.student.id));

          window.setTimeout(() => {
            setShowBoom(false);
            setConfetti(false);
            onPickStudent(winSeat.student);
          }, 1700);
        }
      } else if (curPhase === 'POPPED') {
        balloonGroup.visible = false;
        if (!shardsTriggeredForPop) {
          shardsTriggeredForPop = true;
          const winSeat = sList[ps.finalWinnerIdx] ?? sList[0];
          if (winSeat) {
            triggerShards(new THREE.Vector3(winSeat.worldX, 2.1, winSeat.worldZ));
          }
        }
        shards.forEach((s) => {
          if (!s.mesh.visible) return;
          s.vel.y -= 9.8 * dt;
          s.mesh.position.addScaledVector(s.vel, dt);
          s.mesh.rotation.x += dt * 7;
          s.mesh.rotation.y += dt * 5;
          if (s.mesh.position.y < 0.05) {
            s.mesh.position.y = 0.05;
            s.vel.multiplyScalar(0.3);
          }
        });
      }

      renderer.render(scene, camera);

      // Project 3D seat positions to 2D DOM name tags (~20fps for crisp zero-jank labels)
      if (now - lastLabelSync > 48) {
        lastLabelSync = now;
        const w = renderer.domElement.clientWidth;
        const h = renderer.domElement.clientHeight;
        const projected: ProjectedLabel[] = sList.map((s, idx) => {
          tempVec.set(s.worldX, 1.85, s.worldZ);
          tempVec.project(camera);
          const visible = tempVec.z < 1 && tempVec.x > -1.05 && tempVec.x < 1.05 && tempVec.y > -1.05 && tempVec.y < 1.05;
          const isHolder =
            (curPhase === 'PASSING' && idx === ps.toIdx) ||
            (curPhase === 'POPPED' && idx === ps.finalWinnerIdx);
          const dist = camera.position.distanceTo(new THREE.Vector3(s.worldX, 1.5, s.worldZ));
          const scale = Math.max(0.72, Math.min(1.22, 11.5 / Math.max(5, dist)));
          return {
            id: s.student.id,
            name: s.student.name,
            shortName: s.shortName,
            x: (tempVec.x * 0.5 + 0.5) * w,
            y: (-tempVec.y * 0.5 + 0.5) * h,
            visible,
            isHolder,
            scale,
          };
        });
        setLabels(projected);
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
  }, [seats, onPickStudent]);

  const handleStart = useCallback(() => {
    const sList = seatsRef.current;
    if (sList.length === 0 || phaseRef.current === 'PASSING') return;
    void unlockGameAudio();

    // Determine final winner: check local OR shared Hub Secret Pre-Selection!
    let finalWinnerIdx = cryptoRandomInt(sList.length);
    const mergedSecretIds = [
      ...(secretEnabled ? secretTargetIds : []),
      ...(hubSecretEnabled ? hubSecretIds : []),
    ];
    if (mergedSecretIds.length > 0) {
      const firstId = mergedSecretIds.find((id) => sList.some((s) => s.student.id === id));
      if (firstId) {
        const matchedIdx = sList.findIndex((s) => s.student.id === firstId);
        if (matchedIdx >= 0) finalWinnerIdx = matchedIdx;
      }
    }

    const startIdx = cryptoRandomInt(sList.length);
    const now = performance.now();
    passStateRef.current = {
      startMs: now,
      durationMs: durationSec * 1000,
      fromIdx: startIdx,
      toIdx: startIdx,
      hopStartMs: now,
      hopDurationMs: 420,
      stepCount: 0,
      finalWinnerIdx,
      poppedAtMs: 0,
    };

    setPoppedStudent(null);
    setShowBoom(false);
    setTimeLeftMs(durationSec * 1000);
    setHolderName(sList[startIdx]?.student.name ?? '');
    phaseRef.current = 'PASSING';
    setPhase('PASSING');
    if (!muted) playPassNote(0, false);
  }, [durationSec, hubSecretEnabled, hubSecretIds, muted, secretEnabled, secretTargetIds]);

  const handleReset = useCallback(() => {
    phaseRef.current = 'IDLE';
    setPhase('IDLE');
    setShowBoom(false);
    setPoppedStudent(null);
    setHolderName('');
    setTimeLeftMs(durationSec * 1000);
  }, [durationSec]);

  const formattedTimer = useMemo(() => {
    const sec = Math.ceil(timeLeftMs / 1000);
    const m = Math.floor(sec / 60);
    const s = sec % 60;
    return `${m}:${String(s).padStart(2, '0')}`;
  }, [timeLeftMs]);

  const isUrgent = phase === 'PASSING' && timeLeftMs <= 5000;

  return (
    <div className="flex-1 flex flex-col items-center justify-center p-2 sm:p-4 gap-3 max-w-6xl mx-auto w-full">
      <ConfettiBurst active={confetti} />

      <div className="relative w-full aspect-[16/9] rounded-3xl overflow-hidden shadow-2xl border-4 border-white/25 bg-slate-100 select-none">
        {/* Three.js 3D WebGL Mount */}
        <div ref={mountRef} className="w-full h-full" />

        {/* Projected 3D->2D Crisp Vietnamese Name Tags */}
        <div className="absolute inset-0 pointer-events-none overflow-hidden">
          {labels.map((lb) =>
            lb.visible ? (
              <div
                key={lb.id}
                style={{
                  transform: `translate(-50%, -100%) translate(${lb.x}px, ${lb.y}px) scale(${lb.scale})`,
                }}
                className={`absolute top-0 left-0 px-2 py-0.5 rounded-lg text-[11px] font-black whitespace-nowrap shadow transition-colors ${
                  lb.isHolder
                    ? 'bg-rose-600 text-white ring-2 ring-amber-300 z-10'
                    : 'bg-white/92 text-slate-900 border border-slate-300'
                }`}
              >
                {lb.isHolder ? lb.name : lb.shortName}
              </div>
            ) : null,
          )}
        </div>

        {/* Top-left Remaining Roster Pill */}
        <div className="absolute top-3 left-3 z-20 flex items-center gap-2">
          <div className="px-3 py-1.5 rounded-full bg-white/95 text-slate-800 text-xs font-black shadow border border-slate-200">
            {tx({
              vi: `Còn ${activeStudents.length} HS chưa gọi`,
              en: `${activeStudents.length} students remaining`,
              zh: `剩余 ${activeStudents.length} 名未抽学生`,
            })}
          </div>
          {phase !== 'IDLE' && (
            <button
              type="button"
              onClick={handleReset}
              className="px-2.5 py-1.5 rounded-full bg-white/90 hover:bg-white text-slate-700 text-xs font-bold shadow border border-slate-200 flex items-center gap-1"
            >
              <RotateCcw className="w-3.5 h-3.5" />{' '}
              {tx({ vi: 'Đặt lại', en: 'Reset', zh: '重置' })}
            </button>
          )}
        </div>

        {/* Top-center Countdown Clock */}
        <div
          className={`absolute top-3 left-1/2 -translate-x-1/2 z-20 px-4 py-1.5 rounded-2xl text-sm sm:text-base font-black tabular-nums shadow-lg border-2 flex items-center gap-1.5 transition-colors ${
            isUrgent
              ? 'bg-rose-600 text-white border-amber-300 animate-pulse'
              : 'bg-slate-900/90 text-white border-white/25'
          }`}
        >
          <span>⏱️</span>
          <span>{formattedTimer}</span>
        </div>

        {/* Top-right Controls (Music + Discreet Settings / Secret Pre-Selection) */}
        <div className="absolute top-3 right-3 z-20 flex items-center gap-1.5">
          <button
            type="button"
            onClick={() => setLocalBgmOn((v) => !v)}
            className="p-2 rounded-full bg-white/90 hover:bg-white text-slate-800 shadow border border-slate-200"
            title={
              localBgmOn
                ? tx({
                    vi: 'Tắt nhạc truyền bóng',
                    en: 'Mute balloon music',
                    zh: '关闭传球音乐',
                  })
                : tx({
                    vi: 'Bật nhạc truyền bóng',
                    en: 'Unmute balloon music',
                    zh: '开启传球音乐',
                  })
            }
          >
            {localBgmOn ? <Volume2 className="w-4 h-4 text-indigo-600" /> : <VolumeX className="w-4 h-4 text-slate-400" />}
          </button>
          <button
            type="button"
            onClick={() => setSettingsOpen(true)}
            className="px-3 py-1.5 rounded-full bg-white/95 hover:bg-white text-slate-800 text-xs font-black shadow border border-slate-200 flex items-center gap-1"
            title={tx({
              vi: 'Cài đặt thời gian & Thiết lập riêng (Phím tắt: Shift+P)',
              en: 'Timer & Private Settings (Shortcut: Shift+P)',
              zh: '倒计时与私密预设（快捷键：Shift+P）',
            })}
          >
            <Settings className="w-3.5 h-3.5 text-indigo-600" />{' '}
            {tx({ vi: 'Cài đặt', en: 'Settings', zh: '设置' })}
          </button>
        </div>

        {/* Bottom Live Balloon Holder Ticker during PASSING */}
        {phase === 'PASSING' && holderName && (
          <div className="absolute bottom-4 left-1/2 -translate-x-1/2 z-20 px-5 py-2 rounded-full bg-rose-600/95 text-white text-xs sm:text-sm font-black shadow-xl border-2 border-amber-300 flex items-center gap-2">
            <span>🎈</span>
            <span>
              {tx({
                vi: `Bóng trên tay: ${holderName}!`,
                en: `Balloon in hand: ${holderName}!`,
                zh: `气球在手中：${holderName}！`,
              })}
            </span>
          </div>
        )}

        {/* Start CTA in IDLE */}
        {phase === 'IDLE' && (
          <div className="absolute bottom-5 left-1/2 -translate-x-1/2 z-20">
            <button
              type="button"
              disabled={activeStudents.length === 0}
              onClick={handleStart}
              className="px-7 py-3 rounded-2xl bg-gradient-to-r from-rose-500 via-pink-500 to-fuchsia-600 hover:from-rose-400 hover:to-fuchsia-500 text-white font-black text-sm sm:text-base shadow-2xl border-2 border-white/60 flex items-center gap-2 transition active:scale-95 disabled:opacity-40"
            >
              <Play className="w-5 h-5 fill-current" />{' '}
              {tx({
                vi: 'Bắt đầu truyền bóng!',
                en: 'Start Passing Balloon!',
                zh: '开始传递气球！',
              })}
            </button>
          </div>
        )}

        {/* Comic "BỤP!" Explosion Overlay */}
        {showBoom && (
          <div className="absolute inset-0 z-30 flex flex-col items-center justify-center bg-rose-600/25 pointer-events-none">
            <div className="px-10 py-6 rounded-full bg-gradient-to-br from-amber-300 via-orange-500 to-rose-600 border-4 border-white shadow-[0_0_60px_rgba(244,63,94,0.85)] animate-bounce text-center">
              <div className="text-4xl sm:text-6xl font-black text-white drop-shadow-lg tracking-wider">
                {tx({ vi: '💥 BỤP!', en: '💥 POP!', zh: '💥 嘭！' })}
              </div>
              {poppedStudent && (
                <div className="mt-1 text-base sm:text-xl font-black text-amber-100">
                  {poppedStudent.name}
                </div>
              )}
            </div>
          </div>
        )}
      </div>

      {/* Bottom Compact Timer & Info Bar */}
      <div className="w-full flex flex-wrap items-center justify-between gap-3 bg-white/10 backdrop-blur-md border border-white/15 rounded-2xl px-4 py-3">
        <div className="flex items-center gap-2 text-xs font-bold text-white/90">
          <span>
            {tx({
              vi: '🎈 Thời lượng truyền bóng:',
              en: '🎈 Pass Duration:',
              zh: '🎈 传球时长：',
            })}
          </span>
          {[10, 15, 20, 30].map((sec) => (
            <button
              key={sec}
              type="button"
              disabled={phase === 'PASSING'}
              onClick={() => {
                setDurationSec(sec);
                if (phase === 'IDLE') setTimeLeftMs(sec * 1000);
              }}
              className={`px-2.5 py-1 rounded-lg text-xs font-black transition ${
                durationSec === sec
                  ? 'bg-amber-400 text-slate-950 shadow'
                  : 'bg-white/10 hover:bg-white/20 text-white'
              }`}
            >
              {sec}s
            </button>
          ))}
        </div>

        <button
          type="button"
          disabled={activeStudents.length === 0 || phase === 'PASSING'}
          onClick={handleStart}
          className="px-5 py-2 rounded-xl bg-gradient-to-r from-rose-500 to-amber-500 hover:from-rose-400 hover:to-amber-400 text-white font-black text-xs sm:text-sm shadow flex items-center gap-1.5 disabled:opacity-40"
        >
          <Play className="w-4 h-4 fill-current" />
          {phase === 'POPPED'
            ? tx({ vi: 'Chơi lượt tiếp theo', en: 'Play Next Round', zh: '下一轮' })
            : tx({ vi: 'Truyền bóng ngay', en: 'Pass Balloon Now', zh: '立即传球' })}
        </button>
      </div>

      {/* Settings Modal with Discreet Secret Pre-Selection ("Thiết lập riêng") */}
      {settingsOpen && (
        <div className="fixed inset-0 z-50 bg-slate-950/65 backdrop-blur-xs flex items-center justify-center p-4">
          <div className="bg-white text-slate-900 rounded-3xl border border-slate-200 shadow-2xl w-full max-w-xl max-h-[86vh] flex flex-col overflow-hidden">
            <div className="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
              <h3 className="text-base font-black flex items-center gap-2">
                <Settings className="w-5 h-5 text-indigo-600" />
                {tx({ vi: 'Cài đặt lớp học 3D', en: '3D Classroom Settings', zh: '3D 课堂设置' })}
              </h3>
              <button
                type="button"
                onClick={() => setSettingsOpen(false)}
                className="p-1.5 rounded-xl hover:bg-slate-100 text-slate-500"
              >
                <X className="w-5 h-5" />
              </button>
            </div>

            <div className="p-5 overflow-y-auto space-y-5 flex-1">
              {/* Duration Picker */}
              <div className="space-y-2">
                <div className="text-xs font-extrabold text-slate-700">
                  {tx({
                    vi: 'Thời lượng đếm ngược',
                    en: 'Countdown Duration',
                    zh: '倒计时时长',
                  })}
                </div>
                <div className="flex flex-wrap gap-2">
                  {[10, 15, 20, 25, 30].map((sec) => (
                    <button
                      key={sec}
                      type="button"
                      onClick={() => {
                        setDurationSec(sec);
                        if (phase === 'IDLE') setTimeLeftMs(sec * 1000);
                      }}
                      className={`px-4 py-2 rounded-xl text-xs font-black border transition ${
                        durationSec === sec
                          ? 'bg-rose-500 text-white border-rose-500 shadow'
                          : 'bg-slate-50 text-slate-700 border-slate-200 hover:bg-slate-100'
                      }`}
                    >
                      {sec}s
                    </button>
                  ))}
                </div>
              </div>

              {/* Discreet Secret Pre-Selection Section ("Thiết lập riêng") */}
              <div className="border-t border-slate-200 pt-4 space-y-3">
                <div className="flex items-center justify-between">
                  <div className="text-xs font-extrabold text-slate-700">
                    {tx({
                      vi: 'Thiết lập riêng (chỉ dành cho giáo viên)',
                      en: 'Private Setup (Instructors only)',
                      zh: '私密预设（仅限教师）',
                    })}
                  </div>
                  <button
                    type="button"
                    onClick={() => setSecretPanelExpanded((v) => !v)}
                    className="text-xs font-bold text-indigo-600 hover:text-indigo-800 flex items-center gap-1"
                  >
                    {secretPanelExpanded ? (
                      <>
                        <EyeOff className="w-3.5 h-3.5" />{' '}
                        {tx({
                          vi: 'Ẩn thiết lập riêng',
                          en: 'Hide Private Setup',
                          zh: '隐藏私密预设',
                        })}
                      </>
                    ) : (
                      <>
                        <Eye className="w-3.5 h-3.5" />{' '}
                        {tx({
                          vi: 'Mở thiết lập riêng',
                          en: 'Open Private Setup',
                          zh: '展开私密预设',
                        })}
                      </>
                    )}
                  </button>
                </div>

                {secretPanelExpanded && (
                  <div className="bg-amber-50/70 border border-amber-200 rounded-2xl p-3.5 space-y-3">
                    <div className="flex flex-wrap items-center justify-between gap-2">
                      <label className="flex items-center gap-2 text-xs font-black text-amber-950 cursor-pointer">
                        <input
                          type="checkbox"
                          checked={secretEnabled}
                          onChange={(e) => setSecretEnabled(e.target.checked)}
                          className="accent-rose-600 w-4 h-4"
                        />
                        {tx({
                          vi: `Áp dụng chỉ định sẵn (${secretTargetIds.length} em)`,
                          en: `Apply Pre-selection (${secretTargetIds.length} selected)`,
                          zh: `启用指定队列（已选 ${secretTargetIds.length} 人）`,
                        })}
                      </label>
                      {secretTargetIds.length > 0 && (
                        <button
                          type="button"
                          onClick={() => setSecretTargetIds([])}
                          className="text-[11px] font-bold text-rose-600 hover:underline"
                        >
                          {tx({ vi: 'Bỏ chọn hết', en: 'Clear All', zh: '全部取消' })}
                        </button>
                      )}
                    </div>

                    <div className="relative">
                      <Search className="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" />
                      <input
                        type="text"
                        value={secretSearch}
                        onChange={(e) => setSecretSearch(e.target.value)}
                        placeholder={tx({
                          vi: 'Tìm tên học sinh cần chỉ định...',
                          en: 'Search student name to pre-select...',
                          zh: '搜索要指定的学生姓名...',
                        })}
                        className="w-full pl-8 pr-3 py-1.5 rounded-xl border border-amber-200 bg-white text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-rose-400"
                      />
                    </div>

                    <div className="max-h-48 overflow-y-auto grid grid-cols-1 sm:grid-cols-2 gap-1.5">
                      {activeStudents
                        .filter(
                          (s) =>
                            !secretSearch.trim() ||
                            s.name.toLowerCase().includes(secretSearch.trim().toLowerCase()),
                        )
                        .map((s) => {
                          const checked = secretTargetIds.includes(s.id);
                          return (
                            <label
                              key={s.id}
                              className={`px-2.5 py-1.5 rounded-xl border text-xs font-bold flex items-center gap-2 cursor-pointer transition ${
                                checked
                                  ? 'bg-rose-50 border-rose-400 text-rose-800'
                                  : 'bg-white border-slate-200 text-slate-700 hover:border-amber-300'
                              }`}
                            >
                              <input
                                type="checkbox"
                                checked={checked}
                                onChange={(e) => {
                                  if (e.target.checked) {
                                    setSecretTargetIds((prev) => [...prev, s.id]);
                                    setSecretEnabled(true);
                                  } else {
                                    setSecretTargetIds((prev) => prev.filter((id) => id !== s.id));
                                  }
                                }}
                                className="accent-rose-600"
                              />
                              <span className="truncate">{s.name}</span>
                            </label>
                          );
                        })}
                    </div>

                    <p className="text-[11px] text-amber-800 leading-relaxed">
                      💡{' '}
                      <strong>
                        {tx({ vi: 'Mẹo kín đáo:', en: 'Discreet Tip:', zh: '贴心提示：' })}
                      </strong>{' '}
                      {tx({
                        vi: 'Khi bật, bóng vẫn truyền ngẫu nhiên khắp lớp rồi nổ đúng tay học sinh đã chọn ở giây cuối (không hiển thị bất kỳ dấu hiệu nào trên màn hình chiếu). Sau mỗi lượt, hệ thống tự gạch tên đã nổ khỏi hàng đợi.',
                        en: 'When enabled, the balloon passes naturally across the class before popping in the chosen student’s hands at the last second (showing zero clues on the projector). Each popped name is automatically removed from the queue.',
                        zh: '开启后，气球仍会在全班随机传递，并在最后一秒恰好在已选定学生手中爆炸（投影大屏不显示任何提示）。每轮结束后系统会自动移出已抽中的名字。',
                      })}
                    </p>
                  </div>
                )}
              </div>
            </div>

            <div className="px-5 py-3.5 border-t border-slate-100 flex justify-end">
              <button
                type="button"
                onClick={() => setSettingsOpen(false)}
                className="px-5 py-2 rounded-xl bg-gradient-to-r from-indigo-600 to-blue-600 hover:from-indigo-700 hover:to-blue-700 text-white text-xs font-black shadow"
              >
                {tx({
                  vi: 'Lưu & Quay lại lớp học',
                  en: 'Save & Return to Class',
                  zh: '保存并返回课堂',
                })}
              </button>
            </div>
          </div>
        </div>
      )}
    </div>
  );
};

export default ClassroomBalloonPassGame;
