import React, { useEffect, useRef, useState } from 'react';
import { Compass, Layers, Map } from 'lucide-react';
import { ADMIN_TAB_REGISTRY, type AdminTabId } from '../../data/adminGuideRegistry';

interface AdminTourMenuProps {
  activeTab: AdminTabId;
  onStartCurrentTabTour: () => void;
  onStartOverviewTour: () => void;
}

export const AdminTourMenu: React.FC<AdminTourMenuProps> = ({
  activeTab,
  onStartCurrentTabTour,
  onStartOverviewTour,
}) => {
  const [open, setOpen] = useState(false);
  const menuRef = useRef<HTMLDivElement | null>(null);

  const currentTabSpec = ADMIN_TAB_REGISTRY.find((t) => t.id === activeTab);

  useEffect(() => {
    if (!open) return;
    const onPointerDown = (e: PointerEvent) => {
      if (menuRef.current && !menuRef.current.contains(e.target as Node)) {
        setOpen(false);
      }
    };
    const onKeyDown = (e: KeyboardEvent) => {
      if (e.key === 'Escape') setOpen(false);
    };
    document.addEventListener('pointerdown', onPointerDown);
    window.addEventListener('keydown', onKeyDown);
    return () => {
      document.removeEventListener('pointerdown', onPointerDown);
      window.removeEventListener('keydown', onKeyDown);
    };
  }, [open]);

  return (
    <div ref={menuRef} className="relative shrink-0" data-tour="admin-tour-trigger">
      <button
        type="button"
        onClick={() => setOpen((prev) => !prev)}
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

      {open && (
        <div
          role="menu"
          className="absolute right-0 mt-1.5 w-64 rounded-2xl border border-slate-200 bg-white shadow-xl p-1.5 z-50 space-y-1 text-xs"
        >
          <div className="px-2.5 py-1.5 border-b border-slate-100">
            <p className="text-[11px] font-extrabold text-ink-900">Hướng dẫn tương tác (Spotlight)</p>
            <p className="text-[10.5px] text-ink-500">
              Làm nổi bật từng nút • Bấm Next hoặc Skip tùy ý
            </p>
          </div>

          <button
            type="button"
            role="menuitem"
            onClick={() => {
              setOpen(false);
              onStartCurrentTabTour();
            }}
            className="w-full text-left px-2.5 py-2 rounded-xl hover:bg-indigo-50 transition flex items-start gap-2"
          >
            <Layers className="w-4 h-4 text-indigo-600 shrink-0 mt-0.5" />
            <div>
              <p className="font-bold text-ink-900 leading-tight">
                Hướng dẫn tab hiện tại
              </p>
              <p className="text-[10.5px] text-ink-500 mt-0.5">
                {currentTabSpec?.baseLabel ?? 'Tab đang mở'}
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
                Xem lại bố cục 11 tab &amp; bộ lọc chính
              </p>
            </div>
          </button>
        </div>
      )}
    </div>
  );
};
