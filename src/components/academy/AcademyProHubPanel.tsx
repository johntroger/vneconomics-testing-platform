import React from 'react';
import {
  Award,
  Brain,
  Film,
  Radar,
  Scale,
  Sparkles,
} from 'lucide-react';
import { useTranslation } from '../../i18n';
import type { AcademyProToolId } from '../../types/academyPro';
import type { Course, ExamAttempt, Question } from '../../types/exam';
import { InteractiveVideoStudioPanel } from './InteractiveVideoStudioPanel';
import { FsrsMemoryOverviewPanel } from './FsrsMemoryOverviewPanel';
import { ObeAccreditationPanel } from './ObeAccreditationPanel';
import { ExitTicketEarlyWarningPanel } from './ExitTicketEarlyWarningPanel';
import { CalibratedPeerApaPanel } from './CalibratedPeerApaPanel';

export interface AcademyProSubToolMeta {
  id: AcademyProToolId;
  code: string;
  label: { vi: string; en: string; zh: string };
  subtitle: { vi: string; en: string; zh: string };
  icon: typeof Film;
}

export const ACADEMY_PRO_SUBTOOLS: AcademyProSubToolMeta[] = [
  {
    id: 'VIDEO_STUDIO',
    code: '13.1',
    label: {
      vi: 'Video Tương tác (Edpuzzle)',
      en: 'Interactive Video Studio',
      zh: '互动教学视频',
    },
    subtitle: {
      vi: 'Chèn câu hỏi mốc giây, khóa tua & bản đồ nhiệt',
      en: 'Timeline quiz checkpoints & skip prevention',
      zh: '视频时间轴测验与防快进锁定',
    },
    icon: Film,
  },
  {
    id: 'FSRS_MEMORY',
    code: '13.2',
    label: {
      vi: 'Ôn Ngắt quãng FSRS-5',
      en: 'FSRS-5 Memory & Remediation',
      zh: 'FSRS-5 间隔记忆与补弱',
    },
    subtitle: {
      vi: 'Mô hình trí nhớ DSR & gợi ý ôn bù sau thi',
      en: 'DSR retention model & post-exam LMS bridge',
      zh: 'DSR 记忆模型与考后 LMS 补弱',
    },
    icon: Brain,
  },
  {
    id: 'OBE_AUNQA',
    code: '13.3',
    label: {
      vi: 'Chuẩn đầu ra OBE (AUN-QA)',
      en: 'OBE Accreditation (AUN-QA)',
      zh: 'OBE 成果认证 (AUN-QA)',
    },
    subtitle: {
      vi: 'Đo lường CLO–PLO trực tiếp/gián tiếp & xuất .docx',
      en: 'Direct/Indirect CLO-PLO & 1-click .docx export',
      zh: 'CLO-PLO 直接/间接评估与 .docx 导出',
    },
    icon: Award,
  },
  {
    id: 'EARLY_WARNING',
    code: '13.4',
    label: {
      vi: 'Exit Ticket & Cảnh báo Sớm',
      en: 'Exit Ticket & Early-Warning',
      zh: '课后反馈与学业预警',
    },
    subtitle: {
      vi: 'Phản hồi 60s cuối buổi, Radar nguy cơ & gửi thư',
      en: '60s reflections, risk radar & nudge emails',
      zh: '60 秒反馈聚类、预警雷达与关怀邮件',
    },
    icon: Radar,
  },
  {
    id: 'PEER_APA7',
    code: '13.5',
    label: {
      vi: 'Chấm Chéo & Rà APA 7',
      en: 'Calibrated Peer & APA 7 Coach',
      zh: '校准互评与 APA 7 校验',
    },
    subtitle: {
      vi: 'Double-blind Grading Power & kiểm tra trích dẫn',
      en: 'Double-blind grading power & APA 7 validator',
      zh: '双盲评分权重与 APA 第 7 版引用检查',
    },
    icon: Scale,
  },
];

interface Props {
  activeTool: AcademyProToolId;
  onSelectTool: (tool: AcademyProToolId) => void;
  selectedCourse: Course | undefined;
  questions: Question[];
  attempts: ExamAttempt[];
}

export const AcademyProHubPanel: React.FC<Props> = ({
  activeTool,
  onSelectTool,
  selectedCourse,
  questions,
  attempts,
}) => {
  const { tx } = useTranslation();

  return (
    <div data-tour="academy-pro-hub" className="space-y-4">
      {/* Quick Sub-tool Switcher Bar */}
      <div className="bg-white rounded-2xl border border-slate-200 p-3 flex flex-wrap items-center gap-2">
        <div className="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl bg-brand-50 text-brand-700 text-xs font-extrabold mr-1">
          <Sparkles className="w-3.5 h-3.5" />
          <span>
            {tx({
              vi: 'Bộ công cụ Học thuật Pro',
              en: 'Academic Pro Suite',
              zh: '教学进阶套件',
            })}
          </span>
        </div>
        {ACADEMY_PRO_SUBTOOLS.map((tool) => {
          const Icon = tool.icon;
          const active = activeTool === tool.id;
          return (
            <button
              key={tool.id}
              type="button"
              data-tour={`academy-pro-tool-${tool.id}`}
              onClick={() => onSelectTool(tool.id)}
              className={`px-3 py-1.5 rounded-xl text-xs font-bold inline-flex items-center gap-1.5 transition ${
                active
                  ? 'bg-brand-600 text-white shadow-sm'
                  : 'bg-slate-50 text-ink-700 hover:bg-slate-100 border border-slate-200'
              }`}
            >
              <Icon className="w-3.5 h-3.5 shrink-0" />
              <span>
                {tool.code} {tx(tool.label)}
              </span>
            </button>
          );
        })}
      </div>

      {activeTool === 'VIDEO_STUDIO' && (
        <InteractiveVideoStudioPanel questions={questions} />
      )}
      {activeTool === 'FSRS_MEMORY' && (
        <FsrsMemoryOverviewPanel questions={questions} attempts={attempts} />
      )}
      {activeTool === 'OBE_AUNQA' && (
        <ObeAccreditationPanel
          selectedCourse={selectedCourse}
          questions={questions}
          attempts={attempts}
        />
      )}
      {activeTool === 'EARLY_WARNING' && (
        <ExitTicketEarlyWarningPanel
          selectedCourse={selectedCourse}
          attempts={attempts}
        />
      )}
      {activeTool === 'PEER_APA7' && <CalibratedPeerApaPanel />}
    </div>
  );
};
