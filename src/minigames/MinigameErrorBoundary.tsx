import React from 'react';
import { tx } from '../i18n';

interface State {
  hasError: boolean;
  message: string;
}

export class MinigameErrorBoundary extends React.Component<
  { children: React.ReactNode },
  State
> {
  state: State = { hasError: false, message: '' };

  static getDerivedStateFromError(error: Error): State {
    return {
      hasError: true,
      message:
        error.message ||
        tx({
          vi: 'Lỗi hiển thị minigame',
          en: 'Minigame display error',
          zh: '小游戏加载出错',
        }),
    };
  }

  render(): React.ReactNode {
    if (this.state.hasError) {
      return (
        <div className="flex-1 flex flex-col items-center justify-center p-8 text-center gap-4">
          <div className="text-4xl">🛠️</div>
          <h3 className="text-xl font-black">
            {tx({
              vi: 'Đã xảy ra sự cố cục bộ ở trò chơi này',
              en: 'A local error occurred in this minigame',
              zh: '该小游戏发生局部异常',
            })}
          </h3>
          <p className="text-sm opacity-75 max-w-md">{this.state.message}</p>
          <button
            type="button"
            onClick={() => this.setState({ hasError: false, message: '' })}
            className="px-5 py-2.5 rounded-xl bg-indigo-600 text-white font-bold text-sm"
          >
            {tx({
              vi: 'Thử tải lại trò chơi',
              en: 'Retry loading game',
              zh: '重新加载游戏',
            })}
          </button>
        </div>
      );
    }
    return this.props.children;
  }
}
