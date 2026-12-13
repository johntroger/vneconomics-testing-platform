import { createContext, useContext } from 'react';
import { tx } from '../i18n/i18nService.ts';
import type { StageTheme } from './types';

export type PaceMode = 'TURBO' | 'FAST' | 'NORMAL' | 'EPIC';

export interface MinigameStageSettings {
  paceMode: PaceMode;
  render3D: boolean;
  theme: StageTheme;
  pickCount: number;
  setPickCount: (count: number) => void;
  plotTwistEnabled: boolean;
  secretTargetEnabled: boolean;
  secretTargetIds: string[];
}

export const PACE_META: Record<
  PaceMode,
  {
    label: string;
    shortLabel: string;
    wheelMs: number;
    raceSpeedMult: number;
    durationScale: number;
    badge: string;
  }
> = {
  TURBO: {
    get label() {
      return tx({ vi: 'Siêu tốc (~3s)', en: 'Turbo (~3s)', zh: '极速 (~3秒)' });
    },
    shortLabel: '🚀 3s',
    wheelMs: 3000,
    raceSpeedMult: 1.15,
    durationScale: 0.18,
    get badge() {
      return tx({ vi: 'Siêu tốc', en: 'Turbo', zh: '极速' });
    },
  },
  FAST: {
    get label() {
      return tx({ vi: 'Nhanh (~9s)', en: 'Fast (~9s)', zh: '快速 (~9秒)' });
    },
    shortLabel: '⚡ 9s',
    wheelMs: 9000,
    raceSpeedMult: 0.39,
    durationScale: 0.53,
    get badge() {
      return tx({ vi: 'Nhanh', en: 'Fast', zh: '快速' });
    },
  },
  NORMAL: {
    get label() {
      return tx({ vi: 'Chuẩn (~17s)', en: 'Normal (~17s)', zh: '标准 (~17秒)' });
    },
    shortLabel: '⏱️ 17s',
    wheelMs: 17000,
    raceSpeedMult: 0.22,
    durationScale: 1.0,
    get badge() {
      return tx({ vi: 'Chuẩn', en: 'Normal', zh: '标准' });
    },
  },
  EPIC: {
    get label() {
      return tx({ vi: 'Hồi hộp (~26s)', en: 'Epic (~26s)', zh: '悬念 (~26秒)' });
    },
    shortLabel: '🔥 26s',
    wheelMs: 26000,
    raceSpeedMult: 0.14,
    durationScale: 1.53,
    get badge() {
      return tx({ vi: 'Hồi hộp', en: 'Epic', zh: '悬念' });
    },
  },
};

export function scalePaceMs(normalMs: number, paceMode: PaceMode): number {
  return Math.round(normalMs * PACE_META[paceMode].durationScale);
}

export const MinigameStageContext = createContext<MinigameStageSettings>({
  paceMode: 'NORMAL',
  render3D: false,
  theme: 'NEON',
  pickCount: 1,
  setPickCount: () => {},
  plotTwistEnabled: false,
  secretTargetEnabled: false,
  secretTargetIds: [],
});

export function useMinigameStageSettings(): MinigameStageSettings {
  return useContext(MinigameStageContext);
}
