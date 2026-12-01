import React, { useState } from 'react';

interface GameStageBackdropProps {
  bgImage: string;
  scrimClass?: string;
  className?: string;
  children: React.ReactNode;
}

export const GameStageBackdrop: React.FC<GameStageBackdropProps> = ({
  bgImage,
  scrimClass = 'bg-gradient-to-b from-slate-950/60 via-slate-950/35 to-slate-950/70',
  className = '',
  children,
}) => {
  const [failed, setFailed] = useState(false);

  return (
    <div className="flex-1 flex flex-col p-4 max-w-6xl w-full mx-auto">
      <div
        className={`relative flex-1 flex flex-col rounded-3xl overflow-hidden border border-white/20 shadow-2xl p-4 sm:p-6 ${className}`}
      >
        {!failed && (
          <>
            <img
              src={bgImage}
              alt=""
              aria-hidden="true"
              onError={() => setFailed(true)}
              className="absolute inset-0 w-full h-full object-cover pointer-events-none select-none"
            />
            <div className={`absolute inset-0 pointer-events-none ${scrimClass}`} />
          </>
        )}
        <div className="relative z-10 flex-1 flex flex-col gap-4">{children}</div>
      </div>
    </div>
  );
};
