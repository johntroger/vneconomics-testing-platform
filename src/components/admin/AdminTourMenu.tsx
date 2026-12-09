import React, { useCallback, useEffect, useRef, useState } from 'react';
import { createPortal } from 'react-dom';
import { ChevronRight, Compass, Layers, Map } from 'lucide-react';
import { ADMIN_TAB_REGISTRY, type AdminTabId } from '../../data/adminGuideRegistry';

interface AdminTourMenuProps {
  activeTab: AdminTabId;
  onStartCurrentTabTour: () => void;
  onStartOverviewTour: () => void;
  onStartSpecificTabTour: (tabId: AdminTabId) => void;
}

export const AdminTourMenu: React.FC<AdminTourMenuProps> = ({
  activeTab,
  onStartCurrentTabTour,
  onStartOverviewTour,
  onStartSpecificTabTour,
}) => {
  const [open, setOpen] = useState(false);
  const btnRef = useRef<HTMLButtonElement | null>(null);
  const menuRef = useRef<HTMLDivElement | null>(null);
  const [coords, setCoords] = useState<{ top: number; left: number; width: number }>({
    top: 0,
    left: 0,
    width: 300,
  });

  const currentTabSpec = ADMIN_TAB_REGISTRY.find((t) => t.id === activeTab);

  const updatePosition = useCallback(() => {
    const el = btnRef.current;
    if (!el) return;
    const rect = el.getBoundingClientRect();
    const margin = 12;
    const menuWidth = Math.min(310, window.innerWidth - margin * 2);
    const rawLeft = rect.right - menuWidth;
    const left = Math.max(margin, Math.min(rawLeft, window.innerWidth - menuWidth - margin));
    setCoords({ top: rect.bottom + 8, left, width: menuWidth });
  }, []);

  const handleToggle = () => {
    if (!open) {
      updatePosition();
    }
    setOpen((prev) => !prev);
  };

  useEffect(() => {
    if (!open) return;
    const onScrollOrResize = () => updatePosition();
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
    window.addEventListener('scroll', onScrollOrResize, true);
    window.addEventListener('resize', onScrollOrResize);
    document.addEventListener('pointerdown', onPointerDown);
    window.addEventListener('keydown', onKeyDown);
    return () => {
      window.removeEventListener('scroll', onScrollOrResize, true);
      window.removeEventListener('resize', onScrollOrResize);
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
        title="Hướng dẫn tương tác từng nút trên màn hình"
        aria-expanded={open}
        aria-haspopup="menu"
        className={`h-9 px-3 rounded-xl border text-xs font-bold flex items-center gap-1.5 shrink-0 whitespace-nowrap transition ${
          open
            ? 'border-indigo-500 bg-indigo-600 text-white shadow-sm'
            : 'border-indigo-200 bg-indigo-50 text-indigo-700 hover:bg-indigo-100'
        }`}
      >
        <Compass className="w-3.5 h-3.5" />
        <span className="hidden sm:inline">Tour</span>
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
            className="rounded-2xl border border-slate-200 bg-white shadow-2xl p-2 text-xs max-h-[75vh] flex flex-col"
          >
            <div className="px-2.5 py-1.5 border-b border-slate-100 shrink-0">
              <p className="text-[11.5px] font-extrabold text-ink-900">
                Hướng dẫn cầm tay chỉ việc (Spotlight)
              </p>
              <p className="text-[10.5px] text-ink-500">
                Làm nổi bật từng nút • Bấm Tiếp theo hoặc Bỏ qua tùy ý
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
                className="w-full text-left px-2.5 py-2 rounded-xl bg-indigo-50/70 hover:bg-indigo-100/80 transition flex items-start gap-2"
              >
                <Layers className="w-4 h-4 text-indigo-600 shrink-0 mt-0.5" />
                <div className="min-w-0">
                  <p className="font-extrabold text-indigo-950 leading-tight">
                    Hướng dẫn tab đang mở
                  </p>
                  <p className="text-[10.5px] text-indigo-700 mt-0.5 truncate">
                    {currentTabSpec?.baseLabel ?? 'Tab hiện tại'}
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
                    Tour tổng quan Cổng Giảng viên
                  </p>
                  <p className="text-[10.5px] text-ink-500 mt-0.5">
                    Nắm nhanh bố cục &amp; quy trình 4 bước thi cử
                  </p>
                </div>
              </button>
            </div>

            <div className="pt-1.5 overflow-y-auto flex-1 space-y-0.5">
              <p className="px-2.5 pb-1 text-[10px] font-extrabold uppercase tracking-wider text-ink-400">
                Chọn hướng dẫn theo từng Tab (11 chức năng)
              </p>
              {ADMIN_TAB_REGISTRY.map((spec) => {
                const isCurrent = spec.id === activeTab;
                return (
                  <button
                    key={spec.id}
                    type="button"
                    role="menuitem"
                    onClick={() => {
                      setOpen(false);
                      onStartSpecificTabTour(spec.id);
                    }}
                    className={`w-full text-left px-2.5 py-1.5 rounded-lg transition flex items-center justify-between gap-2 ${
                      isCurrent
                        ? 'bg-slate-100 text-brand-700 font-bold'
                        : 'text-ink-700 hover:bg-slate-50 font-semibold'
                    }`}
                  >
                    <span className="truncate">{spec.baseLabel}</span>
                    <ChevronRight className="w-3.5 h-3.5 text-ink-400 shrink-0" />
                  </button>
                );
              })}
            </div>
          </div>,
          document.body,
        )}
    </div>
  );
};
