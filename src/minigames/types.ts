import type React from 'react';
import { tx } from '../i18n/i18nService.ts';

export type MinigameCategory =
  | 'WHEEL_AIM'
  | 'RACE'
  | 'MYSTERY'
  | 'PHYSICS'
  | 'TEAM_ORDER'
  | 'VIETNAM'
  | 'CAMERA_AI';

export type StageTheme = 'NEON' | 'SUNNY' | 'GOLD';

export interface RosterStudent {
  id: string;
  name: string;
  studentCode?: string;
  gender?: string;
  avatarId: string;
  called: boolean;
  absent: boolean;
  bonusPoints: number;
  penaltyPoints?: number;
}

export interface PointCriterion {
  id: string;
  type: 'REWARD' | 'PENALTY';
  points: number;
  label: string;
  icon: string;
  custom?: boolean;
}

export interface RosterPreset {
  id: string;
  name: string;
  students: RosterStudent[];
  updatedAt: string;
}

export interface PickHistoryEntry {
  id: string;
  studentId: string;
  studentName: string;
  studentCode?: string;
  gameId: string;
  gameName: string;
  bonusAwarded: number;
  status: 'PICKED' | 'ABSENT';
  at: string;
}

export interface MinigameStateStore {
  version: number;
  activePresetName: string;
  activeFixedClassId?: string;
  activeFixedClassTitle?: string;
  excludeCalled: boolean;
  secretTargetEnabled?: boolean;
  secretTargetIds?: string[];
  courseId: string;
  students: RosterStudent[];
  presets: RosterPreset[];
  history: PickHistoryEntry[];
}

export interface MinigameProps {
  students: RosterStudent[];
  allStudents: RosterStudent[];
  muted: boolean;
  theme: StageTheme;
  onPickStudent: (student: RosterStudent, note?: string) => void;
  onPickStudents?: (students: RosterStudent[], note?: string) => void;
}

export interface MinigamePlugin {
  id: string;
  name: string;
  category: MinigameCategory;
  description: string;
  badge?: string;
  gradient: string;
  icon: string;
  ready: boolean;
  component: React.LazyExoticComponent<React.ComponentType<MinigameProps>>;
}

export const MINIGAME_CATEGORIES: Array<{
  id: MinigameCategory | 'ALL';
  label: string;
  icon: string;
}> = [
  {
    id: 'ALL',
    get label() {
      return tx({ vi: 'Tất cả', en: 'All', zh: '全部' });
    },
    icon: '✨',
  },
  {
    id: 'WHEEL_AIM',
    get label() {
      return tx({ vi: 'Vòng quay & Nhắm bắn', en: 'Wheels & Aiming', zh: '转盘与瞄准' });
    },
    icon: '🎯',
  },
  {
    id: 'RACE',
    get label() {
      return tx({ vi: 'Đường đua Tốc độ', en: 'Speed Races', zh: '极速竞速' });
    },
    icon: '🏎️',
  },
  {
    id: 'MYSTERY',
    get label() {
      return tx({ vi: 'Bí ẩn & Đập phá', en: 'Mystery & Reveal', zh: '神秘盲盒与敲击' });
    },
    icon: '🎁',
  },
  {
    id: 'PHYSICS',
    get label() {
      return tx({ vi: 'Vật lý & Sinh tồn', en: 'Physics & Survival', zh: '物理概率与淘汰' });
    },
    icon: '⚡',
  },
  {
    id: 'TEAM_ORDER',
    get label() {
      return tx({ vi: 'Chia nhóm & Thứ tự', en: 'Teams & Order', zh: '分组与排序' });
    },
    icon: '👥',
  },
  {
    id: 'VIETNAM',
    get label() {
      return tx({ vi: 'Game Việt', en: 'VN Campus & Folk', zh: '越南校园与民俗游戏' });
    },
    icon: '🇻🇳',
  },
  {
    id: 'CAMERA_AI',
    get label() {
      return tx({ vi: 'Camera AI', en: 'AI Camera', zh: 'AI 摄像头互动' });
    },
    icon: '📷',
  },
];
