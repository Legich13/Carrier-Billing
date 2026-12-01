import { RootProvider } from 'fumadocs-ui/provider/next';
import type { ReactNode } from 'react';
import './global.css';

export default function RootLayout({ children }: { children: ReactNode }) {
  return (
    <html lang="ru" suppressHydrationWarning>
      <body>
        <RootProvider search={{ enabled: false }} i18n={{ translations: {
          toc: 'На этой странице', nextPage: 'Далее', previousPage: 'Назад',
          chooseTheme: 'Выбрать тему', tocNoHeadings: 'Нет разделов',
        } }}>
          {children}
        </RootProvider>
      </body>
    </html>
  );
}
