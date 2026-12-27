import React from 'react';
import { useTranslation } from '../../i18n';

/** Câu tuyên bố giấy phép nội dung (CC BY 4.0). Không áp dụng cho tài liệu của bên thứ ba. */
export const ContentLicenseNotice: React.FC<{ className?: string }> = ({ className = '' }) => {
  const { tx } = useTranslation();
  return (
    <p className={`text-[11px] leading-relaxed text-ink-500 ${className}`}>
      {tx({
        vi: 'Trừ khi có ghi chú khác, nội dung do VNEconomics biên soạn trên website này được cấp phép theo',
        en: 'Except where otherwise noted, content created by VNEconomics on this website is licensed under',
        zh: '除另有说明外，本网站由 VNEconomics 编写的内容采用以下许可协议：',
      })}{' '}
      <a
        href={tx({
          vi: 'https://creativecommons.org/licenses/by/4.0/deed.vi',
          en: 'https://creativecommons.org/licenses/by/4.0/deed.en',
          zh: 'https://creativecommons.org/licenses/by/4.0/deed.zh-hans',
        })}
        target="_blank"
        rel="license noopener noreferrer"
        className="font-bold text-brand-700 hover:underline"
      >
        {tx({
          vi: 'Creative Commons Ghi công 4.0 Quốc tế (CC BY 4.0)',
          en: 'Creative Commons Attribution 4.0 International (CC BY 4.0)',
          zh: '知识共享 署名 4.0 国际 (CC BY 4.0)',
        })}
      </a>
      {tx({
        vi: '. Tài liệu, video và hình ảnh của bên thứ ba giữ nguyên giấy phép riêng.',
        en: '. Third-party documents, videos and images keep their own licenses.',
        zh: '。第三方文档、视频和图片仍适用其各自的许可。',
      })}
    </p>
  );
};

/** Chân trang gọn cho các trang nội dung không có footer riêng. */
export const ContentLicenseFooter: React.FC = () => (
  <footer className="mt-auto bg-white/95 border-t border-slate-200/80 px-4 sm:px-6 lg:px-8 py-4 print:hidden">
    <ContentLicenseNotice className="text-center" />
  </footer>
);
