import React from 'react';
import { Outlet } from 'react-router-dom';
import { ExamProvider } from '../../context/ExamContext';

/**
 * Route-scoped layout that mounts ExamProvider only for routes that require
 * exam/admin context, keeping high-concurrency student QR routes (/vote, /attend,
 * /play, /peer, /thao-luan-nhom, /tra-cuu, /founder) completely lightweight.
 */
export const ExamScopeLayout: React.FC = () => (
  <ExamProvider>
    <Outlet />
  </ExamProvider>
);
