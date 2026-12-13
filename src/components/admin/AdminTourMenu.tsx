import React, { useCallback, useEffect, useRef, useState } from 'react';
import { createPortal } from 'react-dom';
import { ChevronDown, ChevronRight, Compass, Layers, Map, Play } from 'lucide-react';
import { ADMIN_TAB_REGISTRY, getLocalizedAdminTabLabel, type AdminTabId } from '../../data/adminGuideRegistry';
import { buildAdminTabTourSteps } from '../../data/adminGuidedTours';
import { useTranslation } from '../../i18n';

interface AdminTourMenuProps {
  activeTab: AdminTabId;
  onStartCurrentTabTour: () => void;
  onStartOverviewTour: () => void;
  onStartSpecificTabTour: (tabId: AdminTabId, startStepSelector?: string) => void;
}

export const AdminTourMenu: React.FC<AdminTourMenuProps> = ({
  activeTab,
  onStartCurrentTabTour,
  onStartOverviewTour,
  onStartSpecificTabTour,
}) => {
  const { tx } = useTranslation();
  const [open, setOpen] = useState(false);
  const [expandedTabId, setExpandedTabId] = useState<AdminTabId | null>(null);
  const btnRef = useRef<HTMLButtonElement | null>(null);
  const menuRef = useRef<HTMLDivElement | null>(null);
  const [coords, setCoords] = useState<{ top: number; left: number; width: number }>({
    top: 0,
    left: 0,
    width: 330,
  });

  const currentTabSpec = ADMIN_TAB_REGISTRY.find((t) => t.id === activeTab);

  const updatePosition = useCallback(() => {
    const el = btnRef.current;
    if (!el) return;
    const rect = el.getBoundingClientRect();
    const margin = 12;
    const menuWidth = Math.min(340, window.innerWidth - margin * 2);
    const rawLeft = rect.right - menuWidth;
    const left = Math.max(margin, Math.min(rawLeft, window.innerWidth - menuWidth - margin));
    setCoords({ top: rect.bottom + 8, left, width: menuWidth });
  }, []);

  const handleToggle = () => {
    if (!open) {
      updatePosition();
      setExpandedTabId(activeTab);
    }
    setOpen((prev) => !prev);
  };

  useEffect(() => {
    if (!open) return;
    const onResize = () => updatePosition();
    const onPointerDown = (e: PointerEvent) => {
      const target = e.target as Node;
      if (
        btnRef.current &&
        !btnRef.current.contains(target) &&
        menuRef.current &&
        !menuRef.current.contains(target)
      ) {
        setOpen(false);
      }
    };
    const onKeyDown = (e: KeyboardEvent) => {
      if (e.key === 'Escape') setOpen(false);
    };
    window.addEventListener('resize', onResize);
    document.addEventListener('pointerdown', onPointerDown);
    window.addEventListener('keydown', onKeyDown);
    return () => {
      window.removeEventListener('resize', onResize);
      document.removeEventListener('pointerdown', onPointerDown);
      window.removeEventListener('keydown', onKeyDown);
    };
  }, [open, updatePosition]);

  return (
    <div className="relative shrink-0" data-tour="admin-tour-trigger">
      <button
        ref={btnRef}
        type="button"
        onClick={handleToggle}
        title={tx({
          vi: 'Hướng dẫn tương tác từng nút trên màn hình',
          en: 'Interactive button-by-button screen guide',
          zh: '屏幕按钮交互式分步导览',
        })}
        aria-expanded={open}
        aria-haspopup="menu"
        className={`h-9 px-3 rounded-xl border text-xs font-bold flex items-center gap-1.5 shrink-0 whitespace-nowrap transition ${
          open
            ? 'border-indigo-500 bg-indigo-600 text-white shadow-sm'
            : 'border-indigo-200 bg-indigo-50 text-indigo-700 hover:bg-indigo-100'
        }`}
      >
        <Compass className="w-3.5 h-3.5" />
        <span className="hidden sm:inline">{tx({ vi: 'Tour', en: 'Tour', zh: '导览' })}</span>
      </button>

      {open &&
        createPortal(
          <div
            ref={menuRef}
            role="menu"
            style={{
              position: 'fixed',
              top: coords.top,
              left: coords.left,
              width: coords.width,
              zIndex: 9999,
            }}
            className="rounded-2xl border border-slate-200 bg-white shadow-2xl p-2 text-xs max-h-[78vh] flex flex-col"
          >
            <div className="px-2.5 py-1.5 border-b border-slate-100 shrink-0">
              <p className="text-[11.5px] font-extrabold text-ink-900">
                {tx({
                  vi: 'Hướng dẫn cầm tay chỉ việc (Spotlight)',
                  en: 'Interactive Step-by-Step Guide (Spotlight)',
                  zh: '手把手交互式导览（聚光灯指引）',
                })}
              </p>
              <p className="text-[10.5px] text-ink-500">
                {tx({
                  vi: 'Bấm từng Tab để xổ danh sách nút cần học • Bấm Next/Skip tùy ý',
                  en: 'Click any Tab to expand its controls • Click Next/Skip anytime',
                  zh: '点击任意标签页展开操作步骤 • 可随时点击下一步或跳过',
                })}
              </p>
            </div>

            <div className="py-1 space-y-1 shrink-0 border-b border-slate-100">
              <button
                type="button"
                role="menuitem"
                onClick={() => {
                  setOpen(false);
                  onStartCurrentTabTour();
                }}
                className="w-full text-left px-2.5 py-2 rounded-xl bg-indigo-50/80 hover:bg-indigo-100/80 transition flex items-start gap-2"
              >
                <Layers className="w-4 h-4 text-indigo-600 shrink-0 mt-0.5" />
                <div className="min-w-0">
                  <p className="font-extrabold text-indigo-950 leading-tight">
                    {tx({
                      vi: 'Hướng dẫn tab đang mở',
                      en: 'Tour Current Tab',
                      zh: '导览当前标签页',
                    })}
                  </p>
                  <p className="text-[10.5px] text-indigo-700 mt-0.5 truncate">
                    {currentTabSpec
                      ? getLocalizedAdminTabLabel(currentTabSpec.id)
                      : tx({ vi: 'Tab hiện tại', en: 'Current Tab', zh: '当前标签页' })}
                  </p>
                </div>
              </button>

              <button
                type="button"
                role="menuitem"
                onClick={() => {
                  setOpen(false);
                  onStartOverviewTour();
                }}
                className="w-full text-left px-2.5 py-2 rounded-xl hover:bg-brand-50 transition flex items-start gap-2"
              >
                <Map className="w-4 h-4 text-brand-600 shrink-0 mt-0.5" />
                <div>
                  <p className="font-bold text-ink-900 leading-tight">
                    {tx({
                      vi: 'Tour tổng quan Cổng Giảng viên',
                      en: 'Instructor Portal Overview Tour',
                      zh: '教师端总览导览',
                    })}
                  </p>
                  <p className="text-[10.5px] text-ink-500 mt-0.5">
                    {tx({
                      vi: 'Nắm nhanh bố cục & quy trình 5 bước thi cử',
                      en: 'Quickly learn the layout & 5-step exam workflow',
                      zh: '快速掌握界面布局与 5 步组卷考试流程',
                    })}
                  </p>
                </div>
              </button>
            </div>

            <div className="pt-1.5 overflow-y-auto flex-1 space-y-1 pr-0.5">
              <p className="px-2.5 pb-1 text-[10px] font-extrabold uppercase tracking-wider text-ink-400">
                {tx({
                  vi: 'Chọn Tab để xổ menu hướng dẫn chi tiết (11 Tab)',
                  en: 'Select a Tab to view step-by-step guides (11 Tabs)',
                  zh: '选择标签页查看详细步骤导览（共 11 项）',
                })}
              </p>
              {ADMIN_TAB_REGISTRY.map((spec) => {
                const isCurrent = spec.id === activeTab;
                const isExpanded = expandedTabId === spec.id;
                const tabSteps = isExpanded ? buildAdminTabTourSteps(spec.id) : [];

                return (
                  <div
                    key={spec.id}
                    className={`rounded-xl border transition ${
                      isExpanded
                        ? 'border-indigo-200 bg-indigo-50/35'
                        : 'border-transparent'
                    }`}
                  >
                    <button
                      type="button"
                      aria-expanded={isExpanded}
                      onClick={() =>
                        setExpandedTabId((prev) => (prev === spec.id ? null : spec.id))
                      }
                      className={`w-full text-left px-2.5 py-2 rounded-xl transition flex items-center justify-between gap-2 ${
                        isExpanded
                          ? 'text-indigo-800 font-extrabold'
                          : isCurrent
                            ? 'bg-slate-100 text-brand-700 font-bold hover:bg-slate-200/70'
                            : 'text-ink-700 hover:bg-slate-50 font-semibold'
                      }`}
                    >
                      <span className="truncate">{getLocalizedAdminTabLabel(spec.id)}</span>
                      {isExpanded ? (
                        <ChevronDown className="w-4 h-4 text-indigo-600 shrink-0" />
                      ) : (
                        <ChevronRight className="w-4 h-4 text-ink-400 shrink-0" />
                      )}
                    </button>

                    {isExpanded && (
                      <div className="px-2 pb-2 pt-0.5 space-y-1">
                        <button
                          type="button"
                          role="menuitem"
                          onClick={() => {
                            setOpen(false);
                            onStartSpecificTabTour(spec.id);
                          }}
                          className="w-full text-left px-2.5 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white font-bold flex items-center gap-1.5 transition shadow-2xs"
                        >
                          <Play className="w-3 h-3 fill-current shrink-0" />
                          <span>
                            {tx({
                              vi: `Chạy toàn bộ (${tabSteps.length} bước)`,
                              en: `Run Full Tour (${tabSteps.length} steps)`,
                              zh: `运行完整导览（${tabSteps.length} 步）`,
                            })}
                          </span>
                        </button>

                        <div className="pl-1 space-y-0.5 border-l-2 border-indigo-200 ml-2">
                          {tabSteps.map((step, idx) => (
                            <button
                              key={`${spec.id}-${idx}`}
                              type="button"
                              role="menuitem"
                              onClick={() => {
                                setOpen(false);
                                onStartSpecificTabTour(spec.id, step.selector);
                              }}
                              className="w-full text-left px-2 py-1.5 rounded-lg text-[11px] text-ink-700 hover:bg-white hover:text-indigo-700 font-medium transition flex items-start gap-1.5 leading-snug"
                            >
                              <span className="text-[10px] font-bold text-indigo-500 mt-0.5 shrink-0">
                                {idx + 1}.
                              </span>
                              <span>{step.title}</span>
                            </button>
                          ))}
                        </div>
                      </div>
                    )}
                  </div>
                );
              })}
            </div>
          </div>,
          document.body,
        )}
    </div>
  );
};
