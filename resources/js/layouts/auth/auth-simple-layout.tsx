import PublicLayout from '@/components/public-layout';
import type { AuthLayoutProps } from '@/types';

export default function AuthSimpleLayout({
    children,
    title,
    description,
}: AuthLayoutProps) {
    return (
        <PublicLayout>
            <div
                className="eatm-auth"
                style={{ maxWidth: 480, display: 'grid', gap: 32 }}
            >
                <div style={{ display: 'grid', gap: 12 }}>
                    <h1
                        style={{
                            fontFamily: 'var(--font-display)',
                            fontWeight: 700,
                            fontSize: 'clamp(2rem, 5vw, 2.75rem)',
                            lineHeight: 1.15,
                            margin: 0,
                        }}
                    >
                        {title}
                    </h1>
                    {description && (
                        <p style={{ margin: 0, color: 'var(--ink-700)' }}>
                            {description}
                        </p>
                    )}
                </div>
                {children}
            </div>
        </PublicLayout>
    );
}
